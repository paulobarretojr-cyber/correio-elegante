# 🌐 Guia de Deploy - Servidor Online

## ✅ Sim, Funciona Perfeitamente Online!

O sistema foi desenvolvido para funcionar em qualquer servidor com Node.js. Aqui estão as melhores opções:

---

## 🚀 Opções de Hospedagem

### 1️⃣ **Render.com** (RECOMENDADO - GRÁTIS)

**Por que escolher:**
- ✅ Totalmente GRÁTIS
- ✅ Deploy automático
- ✅ HTTPS incluído
- ✅ Fácil de usar
- ✅ Suporta WebSocket (Socket.IO)

**Passo a passo:**

1. **Criar conta:**
   - Acesse: https://render.com
   - Clique em "Get Started"
   - Use GitHub, GitLab ou email

2. **Preparar o projeto:**
   
   Adicione este arquivo `render.yaml` na raiz do projeto:
   ```yaml
   services:
     - type: web
       name: correio-elegante
       env: node
       buildCommand: npm install
       startCommand: npm start
       envVars:
         - key: NODE_ENV
           value: production
   ```

3. **Fazer upload do código:**
   
   **Opção A - Via GitHub (recomendado):**
   - Crie um repositório no GitHub
   - Faça upload dos arquivos
   - No Render, conecte seu GitHub
   - Selecione o repositório
   
   **Opção B - Via Render Dashboard:**
   - No Render, clique em "New +"
   - Escolha "Web Service"
   - Conecte seu repositório Git ou faça upload

4. **Configurar:**
   - Name: `correio-elegante`
   - Environment: `Node`
   - Build Command: `npm install`
   - Start Command: `npm start`
   - Instance Type: `Free`

5. **Deploy:**
   - Clique em "Create Web Service"
   - Aguarde 2-3 minutos
   - Seu app estará em: `https://correio-elegante.onrender.com`

---

### 2️⃣ **Railway.app** (GRÁTIS com limite)

**Por que escolher:**
- ✅ Deploy super rápido
- ✅ $5 grátis por mês
- ✅ Interface moderna
- ✅ Suporta WebSocket

**Passo a passo:**

1. Acesse: https://railway.app
2. Clique em "Start a New Project"
3. Escolha "Deploy from GitHub repo"
4. Selecione seu repositório
5. Railway detecta automaticamente Node.js
6. Deploy automático!

**URL final:** `https://seu-projeto.up.railway.app`

---

### 3️⃣ **Heroku** (Pago após Nov/2022)

**Nota:** Heroku removeu o plano gratuito, mas ainda é uma boa opção se você tiver budget.

**Passo a passo:**

1. Instale Heroku CLI:
   ```bash
   # Windows
   # Baixe em: https://devcenter.heroku.com/articles/heroku-cli
   ```

2. Login:
   ```bash
   heroku login
   ```

3. Criar app:
   ```bash
   cd C:\Users\Notebook\Downloads\correio
   heroku create correio-elegante
   ```

4. Deploy:
   ```bash
   git init
   git add .
   git commit -m "Deploy inicial"
   git push heroku main
   ```

5. Abrir:
   ```bash
   heroku open
   ```

---

### 4️⃣ **VPS (DigitalOcean, Vultr, etc.)**

**Para quem quer controle total:**

**Passo a passo (Ubuntu):**

1. **Conectar via SSH:**
   ```bash
   ssh root@seu-ip
   ```

2. **Instalar Node.js:**
   ```bash
   curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
   sudo apt-get install -y nodejs
   ```

3. **Fazer upload do projeto:**
   ```bash
   # Use FileZilla, SCP ou Git
   git clone seu-repositorio
   cd correio
   ```

4. **Instalar dependências:**
   ```bash
   npm install
   ```

5. **Instalar PM2 (gerenciador de processos):**
   ```bash
   sudo npm install -g pm2
   ```

6. **Iniciar aplicação:**
   ```bash
   pm2 start server.js --name correio-elegante
   pm2 startup
   pm2 save
   ```

7. **Configurar Nginx (opcional, para domínio):**
   ```bash
   sudo apt install nginx
   ```
   
   Crie arquivo `/etc/nginx/sites-available/correio`:
   ```nginx
   server {
       listen 80;
       server_name seu-dominio.com;

       location / {
           proxy_pass http://localhost:3000;
           proxy_http_version 1.1;
           proxy_set_header Upgrade $http_upgrade;
           proxy_set_header Connection 'upgrade';
           proxy_set_header Host $host;
           proxy_cache_bypass $http_upgrade;
       }
   }
   ```
   
   Ativar:
   ```bash
   sudo ln -s /etc/nginx/sites-available/correio /etc/nginx/sites-enabled/
   sudo nginx -t
   sudo systemctl restart nginx
   ```

---

## ⚙️ Configurações para Produção

### 1. Atualizar URL dos QR Codes

Edite `server.js` (linha ~30):

```javascript
// Antes (desenvolvimento)
const qrGenerator = new QRGenerator('http://localhost:3000');

// Depois (produção)
const qrGenerator = new QRGenerator('https://seu-dominio.com');
```

Ou use variável de ambiente:

```javascript
const baseUrl = process.env.BASE_URL || 'http://localhost:3000';
const qrGenerator = new QRGenerator(baseUrl);
```

### 2. Configurar Porta Dinâmica

O `config.js` já está configurado:

```javascript
PORT: process.env.PORT || 3000
```

Isso permite que o servidor use a porta fornecida pelo host.

### 3. Variáveis de Ambiente

Crie arquivo `.env` (não commitar no Git):

```env
PORT=3000
BASE_URL=https://seu-dominio.com
NODE_ENV=production
MAX_USERS=40
```

Instale dotenv:
```bash
npm install dotenv
```

No início do `server.js`:
```javascript
require('dotenv').config();
```

---

## 🔒 Segurança em Produção

### 1. Adicionar Helmet (segurança HTTP)

```bash
npm install helmet
```

No `server.js`:
```javascript
const helmet = require('helmet');
app.use(helmet());
```

### 2. Configurar CORS

Edite `server.js`:
```javascript
const io = socketIO(server, {
  cors: {
    origin: "https://seu-dominio.com", // Específico em produção
    methods: ["GET", "POST"]
  }
});
```

### 3. Rate Limiting

```bash
npm install express-rate-limit
```

```javascript
const rateLimit = require('express-rate-limit');

const limiter = rateLimit({
  windowMs: 15 * 60 * 1000, // 15 minutos
  max: 100 // limite de requisições
});

app.use(limiter);
```

---

## 📊 Monitoramento

### Logs em Produção

**Render/Railway:**
- Acesse o dashboard
- Clique em "Logs"
- Veja em tempo real

**VPS com PM2:**
```bash
pm2 logs correio-elegante
pm2 monit
```

### Analytics

O sistema já salva métricas em `data/analytics.json`:
- Acesse `/admin` para ver dashboard
- Dados persistem entre reinicializações

---

## 🌐 Domínio Personalizado

### Render.com

1. No dashboard do Render
2. Clique em "Settings"
3. "Custom Domain"
4. Adicione seu domínio
5. Configure DNS (CNAME ou A record)

### Cloudflare (HTTPS grátis)

1. Adicione seu site no Cloudflare
2. Configure nameservers
3. Ative SSL/TLS
4. Aponte para seu servidor

---

## 📱 Testando em Produção

### Checklist Pós-Deploy

- [ ] Servidor está rodando
- [ ] Landing page abre (`/`)
- [ ] QR codes funcionam
- [ ] Chat em tempo real funciona
- [ ] Envio de drinks funciona
- [ ] Admin panel acessível (`/admin`)
- [ ] Timers de expiração funcionam
- [ ] Limite de 40 usuários funciona
- [ ] HTTPS está ativo
- [ ] WebSocket conecta (Socket.IO)

### Como Testar WebSocket

Abra console do navegador (F12):
```javascript
// Deve mostrar "connected"
socket.on('connect', () => console.log('WebSocket OK!'));
```

---

## 🔧 Troubleshooting

### "WebSocket connection failed"

**Causa:** Servidor não suporta WebSocket

**Solução:**
- Use Render, Railway ou Heroku (suportam)
- Se VPS, configure Nginx corretamente
- Verifique firewall (porta 3000 aberta)

### "Cannot GET /"

**Causa:** Servidor não iniciou

**Solução:**
- Verifique logs
- Confirme que `npm install` rodou
- Verifique `package.json` e `server.js`

### QR codes com URL errada

**Causa:** BASE_URL não atualizada

**Solução:**
- Atualize URL no código ou variável de ambiente
- Regenere QR codes acessando `/admin/tables.html`

### Mensagens não expiram

**Causa:** Cleanup não está rodando

**Solução:**
- Verifique logs do servidor
- Confirme que `setInterval` está ativo
- Reinicie o servidor

---

## 💰 Custos Estimados

| Opção | Custo | Limite |
|-------|-------|--------|
| **Render.com** | GRÁTIS | 750h/mês (suficiente) |
| **Railway.app** | GRÁTIS | $5 crédito/mês |
| **Heroku** | $7/mês | Básico |
| **DigitalOcean** | $5/mês | VPS básico |
| **Vultr** | $2.50/mês | VPS mínimo |

**Recomendação:** Comece com **Render.com** (grátis e confiável)

---

## 🎯 Próximos Passos

1. **Escolha uma plataforma** (recomendo Render.com)
2. **Crie conta** na plataforma escolhida
3. **Atualize BASE_URL** no código
4. **Faça deploy** seguindo o guia acima
5. **Teste tudo** com o checklist
6. **Imprima QR codes** com a URL de produção
7. **Cole nas mesas** do bar
8. **Divulgue** para os clientes!

---

## 📞 Suporte Específico por Plataforma

### Render.com
- Docs: https://render.com/docs
- Suporte: https://render.com/support

### Railway.app
- Docs: https://docs.railway.app
- Discord: https://discord.gg/railway

### DigitalOcean
- Tutoriais: https://www.digitalocean.com/community/tutorials
- Suporte: Ticket system

---

## ✅ Checklist Final

Antes de colocar no ar:

- [ ] Node.js instalado no servidor
- [ ] Dependências instaladas (`npm install`)
- [ ] BASE_URL atualizada
- [ ] Porta configurada (variável de ambiente)
- [ ] CORS configurado para produção
- [ ] HTTPS ativo
- [ ] QR codes gerados com URL correta
- [ ] Testado com múltiplos usuários
- [ ] Admin panel protegido (opcional)
- [ ] Backup dos dados configurado

---

**Pronto para colocar no ar! 🚀**

Qualquer dúvida durante o deploy, me avise!
