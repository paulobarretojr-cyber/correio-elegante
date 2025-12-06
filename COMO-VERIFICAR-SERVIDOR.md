# 🔍 Como Verificar se Seu Servidor Suporta o Sistema

## 📋 Instruções

### Passo 1: Fazer Upload do Arquivo

1. Localize o arquivo: **`verificar-servidor.php`**
2. Faça upload para seu servidor via:
   - FTP (FileZilla, WinSCP)
   - Painel de controle (cPanel, Plesk)
   - Gerenciador de arquivos do host

3. Coloque na **raiz do domínio** ou em uma pasta qualquer

### Passo 2: Acessar via Navegador

Acesse no navegador:
```
http://seu-dominio.com/verificar-servidor.php
```

Ou se colocou em uma pasta:
```
http://seu-dominio.com/pasta/verificar-servidor.php
```

### Passo 3: Analisar o Resultado

O sistema vai mostrar:

#### ✅ **Servidor Compatível**
- Fundo verde
- Todos os requisitos OK
- Pode instalar o sistema!

#### ⚠️ **Parcialmente Compatível**
- Fundo amarelo
- Alguns requisitos faltando
- Pode funcionar com limitações

#### ❌ **Incompatível**
- Fundo vermelho
- Node.js não encontrado
- Precisa usar outro servidor

### Passo 4: Tirar Print e Enviar

1. Tire um **print da tela completa** (tecla Print Screen)
2. Cole no Paint ou ferramenta similar
3. Salve a imagem
4. Me envie para análise

---

## 🔍 O Que o Verificador Checa

### Requisitos Críticos (Obrigatórios)

- ✅ **Node.js** versão 14.0.0 ou superior
- ✅ **NPM** versão 6.0.0 ou superior
- ✅ **Permissão de escrita** (criar arquivos)

### Requisitos Recomendados

- ✅ Função `shell_exec()` habilitada
- ✅ Função `exec()` habilitada
- ✅ Extensões PHP (JSON, cURL)

### Informações Adicionais

- Sistema operacional
- Versão do servidor web
- Memória disponível
- Diretório de instalação

---

## 📊 Interpretando os Resultados

### Cenário 1: Tudo Verde ✅

```
✅ Servidor Compatível!
✅ Node.js: v18.17.0
✅ NPM: 9.6.7
✅ Permissão de Escrita: Disponível
```

**Ação:** Pode instalar o sistema normalmente!

### Cenário 2: Node.js Não Encontrado ❌

```
❌ Servidor Incompatível
❌ Node.js: Não instalado
❌ NPM: Não instalado
```

**Ação:** Seu servidor atual não suporta Node.js

**Soluções:**
1. **Recomendado:** Use Render.com (grátis, já tem Node.js)
2. Contrate VPS e instale Node.js
3. Peça ao seu provedor para instalar Node.js

### Cenário 3: Parcial ⚠️

```
✅ Node.js: v16.0.0
✅ NPM: 8.1.0
⚠️ shell_exec(): Desabilitado
```

**Ação:** Funciona, mas com limitações

**O que fazer:**
- Sistema vai funcionar normalmente
- Algumas funções administrativas podem não funcionar
- Considere habilitar `shell_exec()` com seu provedor

---

## 🤔 Perguntas Frequentes

### "Meu servidor não tem Node.js, e agora?"

**Resposta:** Use Render.com (grátis)!

- Não precisa de servidor próprio
- Node.js já instalado
- Deploy em 5 minutos
- Veja: `DEPLOY-RAPIDO.md`

### "Tenho cPanel, como instalar Node.js?"

**Resposta:** Depende do provedor

1. Alguns cPanels têm "Node.js Selector"
2. Outros não permitem Node.js
3. Verifique com seu provedor
4. Ou use Render.com (mais fácil)

### "O arquivo não abre, dá erro 404"

**Possíveis causas:**
1. Arquivo não foi enviado corretamente
2. Caminho errado na URL
3. Servidor não processa PHP

**Solução:**
- Verifique se o arquivo está no servidor
- Confirme a URL
- Teste com arquivo simples: `<?php echo "OK"; ?>`

### "Dá erro de permissão"

**Solução:**
1. Verifique permissões do arquivo (644)
2. Verifique permissões da pasta (755)
3. Use FTP para ajustar permissões

---

## 💡 Dicas

### Para Provedores Compartilhados

A maioria dos servidores compartilhados (Hostgator, GoDaddy, etc.) **NÃO suporta Node.js**.

**Recomendação:** Use Render.com (grátis e específico para Node.js)

### Para VPS

Se você tem VPS (DigitalOcean, Vultr, AWS):
- Provavelmente precisa instalar Node.js manualmente
- Veja: `DEPLOY.md` seção VPS
- Ou use Render.com (mais fácil)

### Para Servidores Dedicados

Você tem controle total:
- Instale Node.js via SSH
- Configure como quiser
- Veja: `DEPLOY.md` seção VPS

---

## 📞 Próximos Passos

### Se o Servidor for Compatível ✅

1. Continue com a instalação
2. Siga: `INSTALACAO.md` ou `DEPLOY.md`
3. Configure o sistema
4. Imprima QR codes

### Se o Servidor NÃO for Compatível ❌

1. **Opção 1 (Recomendada):** Use Render.com
   - Siga: `DEPLOY-RAPIDO.md`
   - Grátis e fácil
   - 5 minutos para colocar no ar

2. **Opção 2:** Contrate VPS
   - DigitalOcean: $5/mês
   - Vultr: $2.50/mês
   - Instale Node.js manualmente

3. **Opção 3:** Peça ao provedor
   - Entre em contato com suporte
   - Peça para instalar Node.js
   - Pode ter custo adicional

---

## 📸 Exemplo de Print

Tire um print mostrando:
- ✅ Status geral (verde/amarelo/vermelho)
- ✅ Todos os requisitos listados
- ✅ Informações do servidor
- ✅ Data/hora da verificação

**Exemplo de como deve ficar:**

![Exemplo de Verificação de Servidor](C:/Users/Notebook/.gemini/antigravity/brain/eb312206-efb2-4cf3-84ca-6b95e490ee9b/server_check_example_1765042534086.png)

**Envie para mim analisar!**

---

## 🔒 Segurança

**Importante:** Após verificar, **DELETE** o arquivo `verificar-servidor.php` do servidor!

Ele contém informações sensíveis sobre seu servidor.

```bash
# Via FTP: Delete o arquivo
# Via SSH:
rm verificar-servidor.php
```

---

**Pronto para verificar? Faça upload e me envie o print! 📸**
