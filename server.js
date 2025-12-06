const express = require('express');
const http = require('http');
const socketIO = require('socket.io');
const cors = require('cors');
const fs = require('fs');
const path = require('path');
const config = require('./config');
const CleanupManager = require('./utils/cleanup');
const QRGenerator = require('./utils/qr-generator');

const app = express();
const server = http.createServer(app);
const io = socketIO(server, {
    cors: {
        origin: "*",
        methods: ["GET", "POST"]
    }
});

// Middleware
app.use(cors());
app.use(express.json());
app.use(express.static('public'));
app.use('/admin', express.static('admin'));

// Gerenciadores
const cleanupManager = new CleanupManager();
const baseUrl = process.env.BASE_URL || 'http://localhost:3000';
const qrGenerator = new QRGenerator(baseUrl);

// Funções auxiliares
function loadJSON(filePath) {
    try {
        const data = fs.readFileSync(filePath, 'utf8');
        return JSON.parse(data);
    } catch (error) {
        console.error(`Erro ao carregar ${filePath}:`, error);
        return null;
    }
}

function saveJSON(filePath, data) {
    try {
        fs.writeFileSync(filePath, JSON.stringify(data, null, 2));
        return true;
    } catch (error) {
        console.error(`Erro ao salvar ${filePath}:`, error);
        return false;
    }
}

function updateAnalytics(type, data = {}) {
    const analytics = loadJSON(config.ANALYTICS_FILE);
    const today = new Date().toISOString().split('T')[0];

    if (!analytics.daily[today]) {
        analytics.daily[today] = {
            messagesSent: 0,
            drinksSent: 0,
            revenue: 0,
            peakUsers: 0
        };
    }

    const dailyStats = analytics.daily[today];

    switch (type) {
        case 'message':
            dailyStats.messagesSent++;
            analytics.summary.totalMessages++;
            break;
        case 'drink':
            dailyStats.drinksSent++;
            dailyStats.revenue += data.price || 0;
            analytics.summary.totalDrinks++;
            analytics.summary.totalRevenue += data.price || 0;
            break;
        case 'userCount':
            if (data.count > dailyStats.peakUsers) {
                dailyStats.peakUsers = data.count;
            }
            if (data.count > analytics.summary.peakUsers) {
                analytics.summary.peakUsers = data.count;
            }
            break;
    }

    saveJSON(config.ANALYTICS_FILE, analytics);
}

// API Routes
app.get('/api/tables', (req, res) => {
    const tables = loadJSON(config.TABLES_FILE);
    res.json(tables);
});

app.get('/api/drinks', (req, res) => {
    const drinks = loadJSON(config.DRINKS_FILE);
    res.json(drinks);
});

app.get('/api/analytics', (req, res) => {
    const analytics = loadJSON(config.ANALYTICS_FILE);
    res.json(analytics);
});

app.get('/api/sessions', (req, res) => {
    res.json({
        currentUsers: cleanupManager.sessions.currentUsers,
        maxUsers: cleanupManager.sessions.maxUsers,
        activeTables: cleanupManager.sessions.activeTables,
        messageCount: cleanupManager.sessions.messages.length
    });
});

app.get('/api/qrcodes', async (req, res) => {
    try {
        const tables = loadJSON(config.TABLES_FILE);
        const qrCodes = await qrGenerator.generateAllQRCodes(tables.tables);
        res.json(qrCodes);
    } catch (error) {
        res.status(500).json({ error: 'Erro ao gerar QR codes' });
    }
});

// Socket.IO Events
io.on('connection', (socket) => {
    console.log(`🔌 Novo cliente conectado: ${socket.id}`);

    // Usuário tenta entrar
    socket.on('join', (data) => {
        const { nickname, tableId } = data;

        // Verifica limite de usuários
        if (cleanupManager.sessions.currentUsers >= config.MAX_USERS) {
            socket.emit('joinError', {
                message: 'Bar lotado! Aguarde alguém sair.',
                current: cleanupManager.sessions.currentUsers,
                max: config.MAX_USERS
            });
            return;
        }

        // Adiciona usuário
        const user = {
            socketId: socket.id,
            nickname,
            tableId,
            joinedAt: Date.now(),
            lastActivity: Date.now()
        };

        cleanupManager.sessions.activeUsers.push(user);
        cleanupManager.sessions.currentUsers = cleanupManager.sessions.activeUsers.length;
        cleanupManager.updateActiveTables();
        cleanupManager.saveSessions();

        // Atualiza analytics
        updateAnalytics('userCount', { count: cleanupManager.sessions.currentUsers });

        // Confirma entrada
        socket.emit('joinSuccess', {
            user,
            activeTables: cleanupManager.sessions.activeTables,
            currentUsers: cleanupManager.sessions.currentUsers,
            maxUsers: config.MAX_USERS
        });

        // Notifica todos sobre atualização
        io.emit('userCountUpdate', {
            current: cleanupManager.sessions.currentUsers,
            max: config.MAX_USERS
        });

        io.emit('activeTablesUpdate', cleanupManager.sessions.activeTables);

        console.log(`✅ ${nickname} entrou na Mesa ${tableId} (${cleanupManager.sessions.currentUsers}/${config.MAX_USERS})`);
    });

    // Enviar mensagem
    socket.on('sendMessage', (data) => {
        const { fromTableId, toTableId, message, fromNickname } = data;

        const msg = {
            id: Date.now() + Math.random(),
            fromTableId,
            toTableId,
            fromNickname,
            message,
            sentAt: Date.now(),
            respondedAt: null,
            read: false
        };

        cleanupManager.sessions.messages.push(msg);
        cleanupManager.saveSessions();

        // Atualiza analytics
        updateAnalytics('message');

        // Atualiza atividade do usuário
        const user = cleanupManager.sessions.activeUsers.find(u => u.socketId === socket.id);
        if (user) {
            user.lastActivity = Date.now();
        }

        // Envia para a mesa destinatária
        const targetTable = cleanupManager.sessions.activeTables.find(t => t.tableId === toTableId);
        if (targetTable) {
            targetTable.users.forEach(u => {
                io.to(u.socketId).emit('newMessage', {
                    ...msg,
                    timeRemaining: cleanupManager.getTimeRemaining(msg)
                });
            });
        }

        // Confirma envio
        socket.emit('messageSent', {
            ...msg,
            timeRemaining: cleanupManager.getTimeRemaining(msg)
        });

        console.log(`💬 Mensagem: Mesa ${fromTableId} → Mesa ${toTableId}`);
    });

    // Responder mensagem
    socket.on('replyMessage', (data) => {
        const { messageId, reply, fromNickname } = data;

        const message = cleanupManager.sessions.messages.find(m => m.id === messageId);

        if (message) {
            message.respondedAt = Date.now();
            message.read = true;

            // Cria mensagem de resposta
            const replyMsg = {
                id: Date.now() + Math.random(),
                fromTableId: message.toTableId,
                toTableId: message.fromTableId,
                fromNickname,
                message: reply,
                sentAt: Date.now(),
                respondedAt: null,
                read: false,
                isReply: true,
                replyToId: messageId
            };

            cleanupManager.sessions.messages.push(replyMsg);
            cleanupManager.saveSessions();

            // Atualiza analytics
            updateAnalytics('message');

            // Atualiza atividade
            const user = cleanupManager.sessions.activeUsers.find(u => u.socketId === socket.id);
            if (user) {
                user.lastActivity = Date.now();
            }

            // Notifica remetente original
            const targetTable = cleanupManager.sessions.activeTables.find(t => t.tableId === message.fromTableId);
            if (targetTable) {
                targetTable.users.forEach(u => {
                    io.to(u.socketId).emit('newMessage', {
                        ...replyMsg,
                        timeRemaining: cleanupManager.getTimeRemaining(replyMsg)
                    });
                    io.to(u.socketId).emit('messageRead', {
                        messageId,
                        timeRemaining: cleanupManager.getTimeRemaining(message)
                    });
                });
            }

            socket.emit('replySent', {
                ...replyMsg,
                timeRemaining: cleanupManager.getTimeRemaining(replyMsg)
            });

            console.log(`↩️  Resposta: Mesa ${message.toTableId} → Mesa ${message.fromTableId}`);
        }
    });

    // Enviar drink
    socket.on('sendDrink', (data) => {
        const { fromTableId, toTableId, drinkId, fromNickname, message } = data;

        const drinks = loadJSON(config.DRINKS_FILE);
        const drink = drinks.drinks.find(d => d.id === drinkId);

        if (!drink) {
            socket.emit('drinkError', { message: 'Drink não encontrado' });
            return;
        }

        const drinkMsg = {
            id: Date.now() + Math.random(),
            fromTableId,
            toTableId,
            fromNickname,
            message: message || `Enviou um ${drink.name} ${drink.emoji}`,
            drink: {
                id: drink.id,
                name: drink.name,
                emoji: drink.emoji,
                price: drink.price
            },
            sentAt: Date.now(),
            respondedAt: null,
            read: false,
            isDrink: true
        };

        cleanupManager.sessions.messages.push(drinkMsg);
        cleanupManager.saveSessions();

        // Atualiza analytics
        updateAnalytics('drink', { price: drink.price });

        // Atualiza atividade
        const user = cleanupManager.sessions.activeUsers.find(u => u.socketId === socket.id);
        if (user) {
            user.lastActivity = Date.now();
        }

        // Notifica mesa destinatária
        const targetTable = cleanupManager.sessions.activeTables.find(t => t.tableId === toTableId);
        if (targetTable) {
            targetTable.users.forEach(u => {
                io.to(u.socketId).emit('drinkReceived', {
                    ...drinkMsg,
                    timeRemaining: cleanupManager.getTimeRemaining(drinkMsg)
                });
            });
        }

        socket.emit('drinkSent', {
            ...drinkMsg,
            timeRemaining: cleanupManager.getTimeRemaining(drinkMsg)
        });

        console.log(`🍹 Drink: Mesa ${fromTableId} → Mesa ${toTableId} (${drink.name} - R$ ${drink.price})`);
    });

    // Atualizar atividade
    socket.on('activity', () => {
        const user = cleanupManager.sessions.activeUsers.find(u => u.socketId === socket.id);
        if (user) {
            user.lastActivity = Date.now();
        }
    });

    // Desconexão
    socket.on('disconnect', () => {
        const userIndex = cleanupManager.sessions.activeUsers.findIndex(u => u.socketId === socket.id);

        if (userIndex !== -1) {
            const user = cleanupManager.sessions.activeUsers[userIndex];
            cleanupManager.sessions.activeUsers.splice(userIndex, 1);
            cleanupManager.sessions.currentUsers = cleanupManager.sessions.activeUsers.length;
            cleanupManager.updateActiveTables();
            cleanupManager.saveSessions();

            io.emit('userCountUpdate', {
                current: cleanupManager.sessions.currentUsers,
                max: config.MAX_USERS
            });

            io.emit('activeTablesUpdate', cleanupManager.sessions.activeTables);

            console.log(`👋 ${user.nickname} saiu (${cleanupManager.sessions.currentUsers}/${config.MAX_USERS})`);
        }
    });
});

// Limpeza automática
setInterval(() => {
    cleanupManager.runCleanup(io);
}, config.CLEANUP_INTERVAL);

// Backup automático
setInterval(() => {
    cleanupManager.saveSessions();
    console.log('💾 Backup automático realizado');
}, config.BACKUP_INTERVAL);

// Iniciar servidor
const PORT = config.PORT;
server.listen(PORT, () => {
    console.log('');
    console.log('🎉 ========================================');
    console.log('   CORREIO ELEGANTE - BAR CHAT SYSTEM');
    console.log('========================================== 🎉');
    console.log('');
    console.log(`🌐 Servidor rodando em: http://localhost:${PORT}`);
    console.log(`👥 Limite de usuários: ${config.MAX_USERS}`);
    console.log(`⏱️  Mensagens expiram: 5min (respondidas) / 30min (não respondidas)`);
    console.log(`🧹 Limpeza automática: a cada ${config.CLEANUP_INTERVAL / 1000}s`);
    console.log('');
    console.log('📱 Acesse /admin para o painel administrativo');
    console.log('🖨️  Acesse /qrcodes/print.html para imprimir QR codes');
    console.log('');
    console.log('✅ Sistema pronto para uso!');
    console.log('');
});

// Gerar QR codes na inicialização
(async () => {
    try {
        const tables = loadJSON(config.TABLES_FILE);
        await qrGenerator.generatePrintableHTML(tables.tables);
        console.log('✅ QR codes gerados com sucesso!');
    } catch (error) {
        console.error('❌ Erro ao gerar QR codes:', error);
    }
})();
