# 🚀 Guia Rápido de Instalação

## ⚠️ Pré-requisito: Node.js

O sistema precisa do Node.js instalado para funcionar.

### 📥 Como Instalar Node.js no Windows

1. **Acesse o site oficial:**
   - https://nodejs.org/

2. **Baixe a versão LTS (recomendada):**
   - Clique no botão verde "LTS" (Long Term Support)
   - O download começará automaticamente

3. **Execute o instalador:**
   - Abra o arquivo `.msi` baixado
   - Clique em "Next" em todas as etapas
   - Aceite os termos de uso
   - Mantenha as opções padrão
   - Clique em "Install"

4. **Reinicie o terminal:**
   - Feche e abra novamente o PowerShell/CMD

5. **Verifique a instalação:**
   ```bash
   node --version
   npm --version
   ```
   
   Deve mostrar algo como:
   ```
   v18.17.0
   9.6.7
   ```

---

## 🎯 Instalação do Sistema

### Passo 1: Abrir Terminal na Pasta

1. Abra o PowerShell
2. Navegue até a pasta do projeto:
   ```bash
   cd C:\Users\Notebook\Downloads\correio
   ```

### Passo 2: Instalar Dependências

```bash
npm install
```

Isso vai instalar:
- express
- socket.io
- cors
- node-cron
- qrcode

**Aguarde**: Pode levar 1-2 minutos

### Passo 3: Iniciar o Servidor

```bash
npm start
```

Você verá:
```
🎉 ========================================
   CORREIO ELEGANTE - BAR CHAT SYSTEM
========================================== 🎉

🌐 Servidor rodando em: http://localhost:3000
👥 Limite de usuários: 40
⏱️  Mensagens expiram: 5min (respondidas) / 30min (não respondidas)
🧹 Limpeza automática: a cada 30s

📱 Acesse /admin para o painel administrativo
🖨️  Acesse /qrcodes/print.html para imprimir QR codes

✅ Sistema pronto para uso!
```

---

## 🧪 Testando o Sistema

### Teste 1: Acessar a Landing Page

1. Abra o navegador
2. Acesse: `http://localhost:3000/?table=mesa-1-qr-abc123`
3. Digite um apelido
4. Clique em "Entrar no Chat"

### Teste 2: Múltiplas Mesas

1. Abra outra aba
2. Acesse: `http://localhost:3000/?table=mesa-2-qr-def456`
3. Digite outro apelido
4. Envie mensagens entre as mesas

### Teste 3: Enviar Drink

1. No chat, clique no botão 🍹
2. Escolha um drink
3. Veja a notificação na outra mesa

### Teste 4: Painel Admin

1. Acesse: `http://localhost:3000/admin`
2. Veja estatísticas em tempo real
3. Monitore mesas ativas

### Teste 5: QR Codes

1. Acesse: `http://localhost:3000/admin/tables.html`
2. Veja todos os QR codes
3. Clique em "Imprimir Todos"

---

## 📱 URLs Importantes

| Página | URL |
|--------|-----|
| Landing (Mesa 1) | `http://localhost:3000/?table=mesa-1-qr-abc123` |
| Landing (Mesa 2) | `http://localhost:3000/?table=mesa-2-qr-def456` |
| Admin Dashboard | `http://localhost:3000/admin` |
| Gerenciar Mesas | `http://localhost:3000/admin/tables.html` |
| Imprimir QR Codes | `http://localhost:3000/qrcodes/print.html` |

---

## 🔧 Comandos Úteis

### Parar o Servidor
Pressione `Ctrl + C` no terminal

### Reiniciar o Servidor
```bash
npm start
```

### Ver Logs
Os logs aparecem no terminal onde você executou `npm start`

### Limpar Dados
Para resetar o sistema, delete:
```bash
C:\Users\Notebook\Downloads\correio\data\sessions.json
C:\Users\Notebook\Downloads\correio\data\analytics.json
```

E recrie com conteúdo inicial (veja README.md)

---

## ❓ Problemas Comuns

### "npm não é reconhecido"
- **Solução**: Instale o Node.js (veja acima)

### "Porta 3000 já está em uso"
- **Solução**: Mude a porta em `config.js`:
  ```javascript
  PORT: 3001
  ```

### "Cannot find module"
- **Solução**: Execute `npm install` novamente

### Mensagens não aparecem
- **Solução**: Verifique se o servidor está rodando
- Abra o console do navegador (F12) para ver erros

### QR codes não carregam
- **Solução**: Aguarde o servidor gerar os QR codes (pode levar alguns segundos na primeira vez)

---

## 🎉 Pronto!

Se tudo funcionou, você verá:
- ✅ Contador de usuários funcionando
- ✅ Mensagens em tempo real
- ✅ Timers de expiração
- ✅ Envio de drinks
- ✅ Admin panel com gráficos

**Próximo passo**: Imprimir os QR codes e colar nas mesas do bar!

---

## 📞 Precisa de Ajuda?

1. Consulte o `README.md` completo
2. Veja o `walkthrough.md` para detalhes técnicos
3. Verifique os logs no terminal
4. Abra o console do navegador (F12)
