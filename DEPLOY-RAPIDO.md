# 🚀 Deploy Rápido - Render.com (5 minutos)

## Por que Render.com?

- ✅ **100% GRÁTIS**
- ✅ **HTTPS automático**
- ✅ **Suporta WebSocket** (Socket.IO)
- ✅ **Deploy em 5 minutos**
- ✅ **Sem cartão de crédito**

---

## 📋 Passo a Passo

### 1. Criar Conta no Render

1. Acesse: **https://render.com**
2. Clique em **"Get Started"**
3. Cadastre-se com:
   - GitHub (recomendado)
   - GitLab
   - ou Email

### 2. Preparar o Código

**Opção A - Usar GitHub (Recomendado)**

1. Crie uma conta no GitHub: https://github.com
2. Crie um novo repositório:
   - Nome: `correio-elegante`
   - Público ou Privado
3. Faça upload dos arquivos:
   - Arraste a pasta `correio` para o GitHub
   - Ou use GitHub Desktop
   - Ou use Git:
     ```bash
     cd C:\Users\Notebook\Downloads\correio
     git init
     git add .
     git commit -m "Deploy inicial"
     git branch -M main
     git remote add origin https://github.com/SEU-USUARIO/correio-elegante.git
     git push -u origin main
     ```

**Opção B - Upload Direto (Mais Simples)**

1. Compacte a pasta `correio` em um arquivo `.zip`
2. No Render, você poderá fazer upload direto

### 3. Criar Web Service no Render

1. No dashboard do Render, clique em **"New +"**
2. Selecione **"Web Service"**
3. Conecte seu repositório GitHub ou faça upload
4. Configure:

   ```
   Name: correio-elegante
   Environment: Node
   Build Command: npm install
   Start Command: npm start
   ```

5. **IMPORTANTE - Adicionar Variável de Ambiente:**
   
   Clique em **"Advanced"** → **"Add Environment Variable"**
   
   ```
   Key: BASE_URL
   Value: https://correio-elegante.onrender.com
   ```
   
   ⚠️ **Atenção:** Use o nome que você escolheu para o serviço!

6. Clique em **"Create Web Service"**

### 4. Aguardar Deploy

- O Render vai:
  1. Instalar Node.js
  2. Executar `npm install`
  3. Iniciar o servidor
  4. Gerar URL pública

- **Tempo:** 2-3 minutos
- **Status:** Acompanhe na tela

### 5. Testar!

Quando o deploy terminar:

1. Clique na URL gerada (ex: `https://correio-elegante.onrender.com`)
2. Você verá a landing page
3. Teste com QR code: `https://correio-elegante.onrender.com/?table=mesa-1-qr-abc123`

---

## 🎯 Configurações Importantes

### Atualizar BASE_URL

Depois do primeiro deploy, você precisa atualizar a variável de ambiente:

1. No dashboard do Render
2. Clique no seu serviço
3. Vá em **"Environment"**
4. Edite `BASE_URL` para a URL real:
   ```
   https://correio-elegante.onrender.com
   ```
5. Clique em **"Save Changes"**
6. O serviço vai reiniciar automaticamente

### Regenerar QR Codes

Após atualizar a URL:

1. Acesse: `https://correio-elegante.onrender.com/admin/tables.html`
2. Os QR codes agora terão a URL correta
3. Clique em **"Imprimir Todos"**
4. Imprima e cole nas mesas

---

## 📱 URLs do Seu Sistema

Substitua `correio-elegante` pelo nome que você escolheu:

| Página | URL |
|--------|-----|
| **Landing Page** | `https://correio-elegante.onrender.com/?table=mesa-1-qr-abc123` |
| **Admin Dashboard** | `https://correio-elegante.onrender.com/admin` |
| **Gerenciar Mesas** | `https://correio-elegante.onrender.com/admin/tables.html` |
| **Imprimir QR Codes** | `https://correio-elegante.onrender.com/qrcodes/print.html` |

---

## 🔄 Atualizações Futuras

### Deploy Automático (com GitHub)

1. Faça alterações no código
2. Commit e push para GitHub:
   ```bash
   git add .
   git commit -m "Atualização"
   git push
   ```
3. Render detecta e faz deploy automático!

### Deploy Manual

1. Acesse o dashboard do Render
2. Clique em **"Manual Deploy"**
3. Escolha **"Deploy latest commit"**

---

## 🌐 Domínio Personalizado (Opcional)

Se você tem um domínio próprio (ex: `meubarchat.com`):

1. No Render, vá em **"Settings"**
2. Clique em **"Custom Domain"**
3. Adicione seu domínio
4. Configure DNS:
   - **CNAME:** `correio-elegante.onrender.com`
   - Ou **A Record:** (IP fornecido pelo Render)

---

## 📊 Monitoramento

### Ver Logs

1. No dashboard do Render
2. Clique no seu serviço
3. Vá em **"Logs"**
4. Veja logs em tempo real

### Métricas

1. Vá em **"Metrics"**
2. Veja:
   - CPU usage
   - Memory usage
   - Request count

---

## ⚠️ Limitações do Plano Grátis

- ✅ **750 horas/mês** (suficiente para 24/7)
- ✅ **512 MB RAM** (suficiente para 40 usuários)
- ⚠️ **Servidor hiberna após 15min sem uso**
  - Primeiro acesso pode demorar 30-60 segundos
  - Depois fica rápido
- ✅ **Bandwidth ilimitado**

### Como Evitar Hibernação

**Opção 1 - Upgrade para Paid ($7/mês):**
- Servidor sempre ativo
- Mais RAM e CPU

**Opção 2 - Ping Automático (Grátis):**
Use um serviço como **UptimeRobot**:
1. Acesse: https://uptimerobot.com
2. Adicione seu site
3. Ping a cada 5 minutos
4. Mantém servidor ativo

---

## 🐛 Troubleshooting

### "Build failed"

**Causa:** Erro no `npm install`

**Solução:**
- Verifique `package.json`
- Veja logs do build
- Certifique-se que todos os arquivos foram enviados

### "Application failed to respond"

**Causa:** Servidor não iniciou

**Solução:**
- Verifique logs
- Confirme que `Start Command` é `npm start`
- Verifique se porta está correta (usa `process.env.PORT`)

### QR codes não funcionam

**Causa:** BASE_URL incorreta

**Solução:**
- Atualize variável de ambiente `BASE_URL`
- Acesse `/admin/tables.html` para regenerar QR codes

### WebSocket não conecta

**Causa:** CORS ou configuração Socket.IO

**Solução:**
- Render suporta WebSocket nativamente
- Verifique se Socket.IO está instalado
- Veja logs do navegador (F12)

---

## ✅ Checklist Final

Antes de usar em produção:

- [ ] Deploy concluído com sucesso
- [ ] BASE_URL atualizada
- [ ] Landing page abre
- [ ] QR codes gerados com URL correta
- [ ] Chat em tempo real funciona
- [ ] Envio de drinks funciona
- [ ] Admin panel acessível
- [ ] HTTPS ativo (cadeado verde)
- [ ] Testado com múltiplos usuários
- [ ] QR codes impressos

---

## 🎉 Pronto!

Seu sistema está no ar e acessível de qualquer lugar!

**Próximos passos:**
1. Imprima os QR codes
2. Cole nas mesas do bar
3. Divulgue para os clientes
4. Monitore pelo painel admin
5. Acompanhe as vendas!

---

## 💡 Dicas Extras

### Teste Antes de Imprimir

1. Abra a URL no celular
2. Teste o QR code com app de câmera
3. Verifique que tudo funciona
4. Só depois imprima

### Backup dos Dados

Os dados ficam em `data/analytics.json`:
1. Acesse via SFTP (se disponível)
2. Ou faça backup manual periodicamente
3. Render mantém dados entre deploys

### Suporte

- **Render Docs:** https://render.com/docs
- **Render Status:** https://status.render.com
- **Community:** https://community.render.com

---

**Boa sorte com seu bar! 🍻**
