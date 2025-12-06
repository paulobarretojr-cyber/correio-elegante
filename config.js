module.exports = {
    // Limite de usuários simultâneos
    MAX_USERS: 40,

    // Tempo de expiração de mensagens (em milissegundos)
    MESSAGE_EXPIRY_AFTER_RESPONSE: 5 * 60 * 1000,  // 5 minutos após resposta
    MESSAGE_EXPIRY_NO_RESPONSE: 30 * 60 * 1000,    // 30 minutos sem resposta

    // Timeout de inatividade do usuário
    USER_INACTIVITY_TIMEOUT: 5 * 60 * 1000,        // 5 minutos

    // Intervalo de limpeza automática
    CLEANUP_INTERVAL: 30 * 1000,                    // 30 segundos

    // Porta do servidor
    PORT: process.env.PORT || 3000,

    // Configurações de backup
    BACKUP_INTERVAL: 60 * 1000,                     // Backup a cada 1 minuto

    // Paths dos arquivos de dados
    DATA_DIR: './data',
    SESSIONS_FILE: './data/sessions.json',
    TABLES_FILE: './data/tables.json',
    DRINKS_FILE: './data/drinks.json',
    ANALYTICS_FILE: './data/analytics.json'
};
