# 💌 Correio Elegante - Bar Chat System

Sistema de chat em tempo real baseado em QR codes para promover interação entre mesas de bar.

## 🎯 Características

- ✅ **Limite de 40 usuários simultâneos** com vagas rotativas
- ✅ **Mensagens efêmeras** que expiram automaticamente
- ✅ **Sem cadastro** - apenas escolha um apelido
- ✅ **Chat em tempo real** com Socket.IO
- ✅ **Envio de drinks** entre mesas
- ✅ **Contadores regressivos** visuais
- ✅ **Painel administrativo** com analytics
- ✅ **QR codes** para cada mesa
- ✅ **Design premium** com tema dark

## 📋 Requisitos

- Node.js 14+ 
- NPM ou Yarn

## 🚀 Instalação

### Local (Desenvolvimento)

```bash
# Instalar dependências
npm install

# Iniciar servidor
npm start
```

O servidor estará disponível em `http://localhost:3000`

### Online (Produção)

**Opção Recomendada: Render.com (GRÁTIS)**

Veja o guia completo em: **[DEPLOY-RAPIDO.md](DEPLOY-RAPIDO.md)**

Resumo:
1. Crie conta no Render.com
2. Conecte seu repositório GitHub
3. Configure variável `BASE_URL`
4. Deploy automático em 5 minutos!

Outras opções: Railway.app, Heroku, VPS (veja [DEPLOY.md](DEPLOY.md))

## 📱 Como Usar

### Para Clientes

1. Escaneie o QR code da sua mesa
2. Escolha um apelido
3. Veja as mesas ativas
4. Envie mensagens ou drinks para outras mesas
5. Mensagens expiram em 5 minutos após resposta

### Para Administradores

1. Acesse `/admin` para o painel administrativo
2. Veja estatísticas em tempo real
3. Monitore mesas ativas
4. Acesse `/admin/tables.html` para gerenciar QR codes
5. Imprima QR codes em `/qrcodes/print.html`

## 📂 Estrutura do Projeto

```
correio/
├── server.js              # Servidor principal
├── config.js              # Configurações
├── package.json           # Dependências
├── data/                  # Dados JSON
│   ├── sessions.json      # Sessões temporárias
│   ├── tables.json        # Configuração de mesas
│   ├── drinks.json        # Cardápio de drinks
│   └── analytics.json     # Métricas agregadas
├── public/                # Frontend público
│   ├── index.html         # Landing page
│   ├── chat.html          # Interface de chat
│   ├── css/
│   │   └── style.css      # Estilos principais
│   └── js/
│       └── app.js         # Lógica do cliente
├── admin/                 # Painel administrativo
│   ├── index.html         # Dashboard
│   ├── tables.html        # Gerenciar mesas
│   ├── css/
│   │   └── admin.css      # Estilos admin
│   └── js/
│       └── admin.js       # Lógica admin
└── utils/                 # Utilitários
    ├── cleanup.js         # Limpeza automática
    └── qr-generator.js    # Gerador de QR codes
```

## ⚙️ Configurações

Edite `config.js` para ajustar:

- `MAX_USERS`: Limite de usuários (padrão: 40)
- `MESSAGE_EXPIRY_AFTER_RESPONSE`: Tempo de expiração após resposta (5 min)
- `MESSAGE_EXPIRY_NO_RESPONSE`: Tempo de expiração sem resposta (30 min)
- `USER_INACTIVITY_TIMEOUT`: Timeout de inatividade (5 min)
- `CLEANUP_INTERVAL`: Intervalo de limpeza (30 seg)
- `PORT`: Porta do servidor (3000)

## 🍹 Cardápio de Drinks

Edite `data/drinks.json` para adicionar/remover drinks:

```json
{
  "id": 1,
  "name": "Cerveja",
  "price": 8.00,
  "emoji": "🍺",
  "category": "Cerveja"
}
```

## 🎨 Personalização

### Cores

Edite as variáveis CSS em `public/css/style.css`:

```css
:root {
  --primary: #6366f1;
  --secondary: #ec4899;
  --success: #10b981;
  /* ... */
}
```

### Mesas

Edite `data/tables.json` para adicionar/remover mesas:

```json
{
  "id": 1,
  "qrCode": "mesa-1-qr-abc123",
  "name": "Mesa 1"
}
```

## 📊 Analytics

O sistema armazena métricas agregadas em `data/analytics.json`:

- Mensagens enviadas (diário e total)
- Drinks enviados (diário e total)
- Receita gerada
- Pico de usuários simultâneos

**Importante**: Mensagens individuais NÃO são armazenadas permanentemente.

## 🔒 Privacidade

- ✅ Mensagens são efêmeras (auto-destruição)
- ✅ Sem armazenamento de dados pessoais
- ✅ Sessões anônimas
- ✅ LGPD compliant

## 🛠️ Desenvolvimento

```bash
# Modo desenvolvimento com auto-reload
npm install -g nodemon
npm run dev
```

## 📝 API Endpoints

- `GET /api/tables` - Lista de mesas
- `GET /api/drinks` - Cardápio de drinks
- `GET /api/analytics` - Métricas agregadas
- `GET /api/sessions` - Sessões ativas
- `GET /api/qrcodes` - QR codes gerados

## 🎯 Socket.IO Events

### Cliente → Servidor

- `join` - Entrar no sistema
- `sendMessage` - Enviar mensagem
- `replyMessage` - Responder mensagem
- `sendDrink` - Enviar drink
- `activity` - Atualizar atividade

### Servidor → Cliente

- `joinSuccess` - Confirmação de entrada
- `joinError` - Erro ao entrar (bar lotado)
- `userCountUpdate` - Atualização de contador
- `activeTablesUpdate` - Atualização de mesas ativas
- `newMessage` - Nova mensagem recebida
- `drinkReceived` - Drink recebido
- `messageSent` - Confirmação de envio
- `drinkSent` - Confirmação de drink enviado

## 🚀 Deploy

### Heroku

```bash
# Login
heroku login

# Criar app
heroku create correio-elegante

# Deploy
git push heroku main

# Abrir app
heroku open
```

### VPS (Ubuntu)

```bash
# Instalar Node.js
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt-get install -y nodejs

# Clonar projeto
git clone <seu-repo>
cd correio

# Instalar dependências
npm install

# Instalar PM2
sudo npm install -g pm2

# Iniciar aplicação
pm2 start server.js --name correio-elegante

# Configurar auto-start
pm2 startup
pm2 save
```

## 📄 Licença

MIT

## 👨‍💻 Autor

Sistema desenvolvido para promover interação e vendas em ambientes de bar.

## 🆘 Suporte

Para dúvidas ou problemas, abra uma issue no repositório.

---

**Divirta-se e boas vendas! 🍻**
