# 🚀 Deploy no Render.com - Passo a Passo Completo

## ✅ Ótima Escolha!

Render.com é a melhor opção:
- ✅ 100% GRÁTIS
- ✅ Node.js já instalado
- ✅ HTTPS automático
- ✅ Deploy em 5 minutos

---

## 📋 Passo a Passo Detalhado

### PASSO 1: Criar Conta no Render

1. Acesse: **https://render.com**
2. Clique em **"Get Started for Free"**
3. Escolha uma opção de cadastro:
   - **GitHub** (RECOMENDADO - mais fácil para deploy)
   - GitLab
   - Email

4. Complete o cadastro
5. Confirme o email (se necessário)

---

### PASSO 2: Preparar os Arquivos

Você tem **2 opções**:

#### OPÇÃO A - Via GitHub (Recomendado - Deploy Automático)

**2.1. Criar conta no GitHub:**
- Acesse: https://github.com
- Clique em "Sign up"
- Crie sua conta

**2.2. Criar repositório:**
1. Faça login no GitHub
2. Clique no **"+"** no canto superior direito
3. Escolha **"New repository"**
4. Configure:
   - **Repository name:** `correio-elegante`
   - **Public** ou **Private** (tanto faz)
   - **NÃO** marque "Add a README"
5. Clique em **"Create repository"**

**2.3. Fazer upload dos arquivos:**

**Método 1 - Via Interface Web (Mais Fácil):**
1. Na página do repositório, clique em **"uploading an existing file"**
2. Arraste TODOS os arquivos da pasta `correio`:
   ```
   - server.js
   - config.js
   - package.json
   - render.yaml
   - Procfile
   - .gitignore
   - README.md
   - pasta admin/
   - pasta data/
   - pasta public/
   - pasta utils/
   ```
3. Escreva uma mensagem: "Deploy inicial"
4. Clique em **"Commit changes"**

**Método 2 - Via GitHub Desktop (Alternativa):**
1. Baixe GitHub Desktop: https://desktop.github.com
2. Instale e faça login
3. Clone seu repositório
4. Copie os arquivos para a pasta
5. Commit e Push

#### OPÇÃO B - Upload Direto no Render (Mais Simples, Sem GitHub)

1. Compacte a pasta `correio` em um arquivo `.zip`
2. Você fará upload direto no Render (próximo passo)

---

### PASSO 3: Criar Web Service no Render

**3.1. No dashboard do Render:**
1. Clique em **"New +"** (botão azul no canto superior direito)
2. Selecione **"Web Service"**

**3.2. Conectar o código:**

**Se usou GitHub (Opção A):**
1. Clique em **"Connect a repository"**
2. Autorize o Render a acessar seu GitHub
3. Selecione o repositório `correio-elegante`
4. Clique em **"Connect"**

**Se vai fazer upload direto (Opção B):**
1. Clique em **"Public Git repository"**
2. Ou procure opção de upload direto
3. Faça upload do arquivo .zip

**3.3. Configurar o serviço:**

Preencha os campos:

```
Name: correio-elegante
(ou qualquer nome que você quiser - será parte da URL)

Region: Oregon (US West)
(ou qualquer região próxima)

Branch: main
(ou master, dependendo do que aparecer)

Root Directory: (deixe em branco)

Environment: Node

Build Command: npm install

Start Command: npm start

Instance Type: Free
```

**3.4. Adicionar Variável de Ambiente (IMPORTANTE!):**

1. Role a página até **"Environment Variables"**
2. Clique em **"Add Environment Variable"**
3. Adicione:
   ```
   Key: BASE_URL
   Value: https://correio-elegante.onrender.com
   ```
   
   ⚠️ **ATENÇÃO:** Substitua `correio-elegante` pelo nome que você escolheu no campo "Name"!

4. Clique em **"Add"**

**3.5. Criar o serviço:**

1. Role até o final da página
2. Clique no botão azul **"Create Web Service"**

---

### PASSO 4: Aguardar o Deploy

**O que vai acontecer:**

1. Render vai criar o ambiente
2. Instalar Node.js
3. Executar `npm install` (instalar dependências)
4. Executar `npm start` (iniciar servidor)
5. Gerar URL pública

**Tempo estimado:** 2-5 minutos

**Acompanhe o progresso:**
- Você verá logs em tempo real
- Mensagens como:
  ```
  ==> Downloading cache...
  ==> Installing dependencies...
  ==> Building...
  ==> Starting server...
  ```

**Quando terminar:**
- Status mudará para **"Live"** (bolinha verde)
- URL aparecerá no topo da página

---

### PASSO 5: Testar o Sistema

**5.1. Acessar a URL:**

Clique na URL gerada (exemplo):
```
https://correio-elegante.onrender.com
```

**5.2. Testar com QR code:**

Adicione `?table=mesa-1-qr-abc123` na URL:
```
https://correio-elegante.onrender.com/?table=mesa-1-qr-abc123
```

**5.3. O que você deve ver:**
- Página de entrada com contador de usuários
- Campo para digitar apelido
- Botão "Entrar no Chat"

**5.4. Testar o chat:**
1. Digite um apelido
2. Clique em "Entrar no Chat"
3. Abra outra aba com mesa diferente:
   ```
   https://correio-elegante.onrender.com/?table=mesa-2-qr-def456
   ```
4. Envie mensagens entre as mesas

---

### PASSO 6: Acessar Painel Admin

**URL do Admin:**
```
https://correio-elegante.onrender.com/admin
```

**O que você verá:**
- Estatísticas em tempo real
- Gráficos de atividade
- Mesas ativas
- Contador de usuários

---

### PASSO 7: Gerar e Imprimir QR Codes

**7.1. Acessar gerenciador de mesas:**
```
https://correio-elegante.onrender.com/admin/tables.html
```

**7.2. Imprimir QR codes:**
1. Clique em **"Imprimir Todos"**
2. Ou acesse diretamente:
   ```
   https://correio-elegante.onrender.com/qrcodes/print.html
   ```
3. Imprima a página
4. Recorte os QR codes
5. Cole nas mesas do bar

---

## 🎯 URLs Importantes

Substitua `correio-elegante` pelo nome que você escolheu:

| Função | URL |
|--------|-----|
| **Landing Page** | `https://correio-elegante.onrender.com/?table=mesa-X-qr-xxx` |
| **Admin Dashboard** | `https://correio-elegante.onrender.com/admin` |
| **Gerenciar Mesas** | `https://correio-elegante.onrender.com/admin/tables.html` |
| **Imprimir QR Codes** | `https://correio-elegante.onrender.com/qrcodes/print.html` |

---

## ⚙️ Configurações Adicionais (Opcional)

### Domínio Personalizado

Se você tem um domínio próprio (ex: `meubarchat.com`):

1. No Render, vá em **"Settings"**
2. Role até **"Custom Domains"**
3. Clique em **"Add Custom Domain"**
4. Digite seu domínio
5. Configure DNS conforme instruções do Render

### Atualizar BASE_URL (Se Mudar o Nome)

Se você mudar o nome do serviço depois:

1. Vá em **"Environment"** (menu lateral)
2. Edite a variável `BASE_URL`
3. Coloque a nova URL
4. Clique em **"Save Changes"**
5. O serviço reiniciará automaticamente

---

## 🔄 Atualizações Futuras

### Se Usou GitHub:

**Deploy Automático!**
1. Faça alterações nos arquivos
2. Commit no GitHub
3. Render detecta e faz deploy automaticamente!

### Se Fez Upload Direto:

**Deploy Manual:**
1. Vá em **"Manual Deploy"** (menu lateral)
2. Clique em **"Deploy latest commit"**
3. Ou faça novo upload dos arquivos

---

## 📊 Monitoramento

### Ver Logs em Tempo Real

1. No dashboard do Render
2. Clique no seu serviço
3. Vá em **"Logs"** (menu lateral)
4. Veja tudo que está acontecendo

### Métricas

1. Vá em **"Metrics"**
2. Veja:
   - CPU usage
   - Memory usage
   - Bandwidth

---

## ⚠️ Importante - Plano Grátis

### Limitações:

- ✅ **750 horas/mês** (suficiente para 24/7)
- ✅ **512 MB RAM** (suficiente para 40 usuários)
- ⚠️ **Servidor hiberna após 15min sem uso**
  - Primeiro acesso pode demorar 30-60 segundos
  - Depois fica rápido normalmente

### Como Evitar Hibernação:

**Opção 1 - Upgrade ($7/mês):**
- Servidor sempre ativo
- Mais recursos

**Opção 2 - Ping Automático (Grátis):**
1. Use UptimeRobot: https://uptimerobot.com
2. Cadastre-se (grátis)
3. Adicione seu site
4. Configure ping a cada 5 minutos
5. Mantém servidor sempre ativo

---

## 🐛 Problemas Comuns

### "Build failed"

**Causa:** Erro ao instalar dependências

**Solução:**
1. Verifique se TODOS os arquivos foram enviados
2. Especialmente: `package.json`, `server.js`, `config.js`
3. Veja os logs para identificar o erro
4. Tente fazer deploy novamente

### "Application failed to respond"

**Causa:** Servidor não iniciou

**Solução:**
1. Verifique os logs
2. Confirme que `Start Command` é `npm start`
3. Verifique se `server.js` está correto

### QR codes com URL errada

**Causa:** BASE_URL não foi configurada

**Solução:**
1. Vá em "Environment"
2. Adicione/edite `BASE_URL`
3. Use a URL completa do Render
4. Salve e aguarde reiniciar

### Site muito lento no primeiro acesso

**Causa:** Servidor estava hibernando (normal no plano grátis)

**Solução:**
- Aguarde 30-60 segundos
- Depois fica rápido
- Use UptimeRobot para evitar (veja acima)

---

## ✅ Checklist Final

Antes de usar em produção:

- [ ] Deploy concluído (status "Live")
- [ ] Landing page abre
- [ ] Variável BASE_URL configurada
- [ ] QR codes gerados com URL correta
- [ ] Chat funciona entre mesas
- [ ] Envio de drinks funciona
- [ ] Admin panel acessível
- [ ] Timers de expiração funcionam
- [ ] Testado com múltiplos usuários
- [ ] QR codes impressos e colados nas mesas

---

## 🎉 Pronto!

Seu sistema está no ar e acessível de qualquer lugar do mundo!

**Próximos passos:**
1. ✅ Imprima os QR codes
2. ✅ Cole nas mesas do bar
3. ✅ Divulgue para os clientes
4. ✅ Monitore pelo admin panel
5. ✅ Acompanhe as vendas de drinks!

---

## 💬 Precisa de Ajuda?

Se tiver algum problema durante o deploy:

1. **Tire um print** da tela de erro
2. **Copie os logs** (se houver)
3. **Me envie** para eu te ajudar

**Boa sorte! 🍻**
