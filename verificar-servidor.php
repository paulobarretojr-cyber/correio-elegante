<?php
/**
 * CORREIO ELEGANTE - VERIFICADOR DE REQUISITOS DO SERVIDOR
 * 
 * Faça upload deste arquivo para seu servidor e acesse via navegador.
 * Ele vai mostrar se o servidor atende aos requisitos.
 */

// Configurações
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Função para verificar requisito
function checkRequirement($name, $current, $required, $type = 'version') {
    $status = false;
    $message = '';
    
    if ($type === 'version') {
        $status = version_compare($current, $required, '>=');
        $message = $status 
            ? "✅ $name: $current (requerido: $required+)" 
            : "❌ $name: $current (requerido: $required+)";
    } elseif ($type === 'boolean') {
        $status = $current;
        $message = $status 
            ? "✅ $name: Disponível" 
            : "❌ $name: Não disponível";
    } elseif ($type === 'exists') {
        $status = $current;
        $message = $status 
            ? "✅ $name: Encontrado" 
            : "❌ $name: Não encontrado";
    }
    
    return [
        'status' => $status,
        'message' => $message,
        'current' => $current,
        'required' => $required
    ];
}

// Executa verificações
$checks = [];

// 1. PHP Version
$phpVersion = phpversion();
$checks['php'] = checkRequirement('PHP', $phpVersion, '7.0', 'version');

// 2. Node.js (via shell_exec)
$nodeVersion = 'Não instalado';
$nodeInstalled = false;
if (function_exists('shell_exec')) {
    $nodeCheck = shell_exec('node --version 2>&1');
    if ($nodeCheck && strpos($nodeCheck, 'v') === 0) {
        $nodeVersion = trim($nodeCheck);
        $nodeInstalled = true;
    }
}
$checks['node'] = checkRequirement('Node.js', $nodeVersion, 'v14.0.0', 'exists');
$checks['node']['status'] = $nodeInstalled;

// 3. NPM
$npmVersion = 'Não instalado';
$npmInstalled = false;
if (function_exists('shell_exec')) {
    $npmCheck = shell_exec('npm --version 2>&1');
    if ($npmCheck && is_numeric(substr(trim($npmCheck), 0, 1))) {
        $npmVersion = trim($npmCheck);
        $npmInstalled = true;
    }
}
$checks['npm'] = checkRequirement('NPM', $npmVersion, '6.0.0', 'exists');
$checks['npm']['status'] = $npmInstalled;

// 4. Funções necessárias
$checks['shell_exec'] = checkRequirement('shell_exec()', function_exists('shell_exec'), true, 'boolean');
$checks['exec'] = checkRequirement('exec()', function_exists('exec'), true, 'boolean');

// 5. Extensões PHP (caso queira adicionar funcionalidades PHP)
$checks['json'] = checkRequirement('JSON Extension', extension_loaded('json'), true, 'boolean');
$checks['curl'] = checkRequirement('cURL Extension', extension_loaded('curl'), true, 'boolean');

// 6. Permissões de escrita
$testDir = __DIR__ . '/test_write';
$canWrite = @mkdir($testDir) && @rmdir($testDir);
$checks['write'] = checkRequirement('Permissão de Escrita', $canWrite, true, 'boolean');

// 7. Memória
$memoryLimit = ini_get('memory_limit');
$checks['memory'] = [
    'status' => true,
    'message' => "ℹ️ Limite de Memória PHP: $memoryLimit",
    'current' => $memoryLimit,
    'required' => '128M (recomendado para PHP)'
];

// 8. Porta 3000 (informativo)
$checks['port'] = [
    'status' => true,
    'message' => "ℹ️ Node.js usará porta 3000 (ou variável PORT do ambiente)",
    'current' => 'Configurável',
    'required' => '3000'
];

// Calcula status geral
$allPassed = true;
$criticalFailed = false;

foreach ($checks as $key => $check) {
    if (!$check['status']) {
        $allPassed = false;
        // Node.js e NPM são críticos
        if (in_array($key, ['node', 'npm'])) {
            $criticalFailed = true;
        }
    }
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificação de Requisitos - Correio Elegante</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            color: #333;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .header {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            text-align: center;
        }
        
        .header h1 {
            font-size: 2rem;
            color: #667eea;
            margin-bottom: 10px;
        }
        
        .header .emoji {
            font-size: 3rem;
            margin-bottom: 10px;
        }
        
        .status-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .status-overall {
            text-align: center;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            font-size: 1.2rem;
            font-weight: bold;
        }
        
        .status-overall.success {
            background: #d4edda;
            color: #155724;
            border: 2px solid #c3e6cb;
        }
        
        .status-overall.warning {
            background: #fff3cd;
            color: #856404;
            border: 2px solid #ffeaa7;
        }
        
        .status-overall.error {
            background: #f8d7da;
            color: #721c24;
            border: 2px solid #f5c6cb;
        }
        
        .requirement {
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 8px;
            border-left: 4px solid #ddd;
            background: #f8f9fa;
        }
        
        .requirement.pass {
            border-left-color: #28a745;
            background: #d4edda;
        }
        
        .requirement.fail {
            border-left-color: #dc3545;
            background: #f8d7da;
        }
        
        .requirement.info {
            border-left-color: #17a2b8;
            background: #d1ecf1;
        }
        
        .requirement-title {
            font-weight: bold;
            margin-bottom: 5px;
            font-size: 1.1rem;
        }
        
        .requirement-details {
            font-size: 0.9rem;
            color: #666;
            margin-top: 5px;
        }
        
        .section-title {
            font-size: 1.3rem;
            color: #667eea;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #667eea;
        }
        
        .info-box {
            background: #e7f3ff;
            border: 1px solid #b3d9ff;
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
        }
        
        .info-box h3 {
            color: #0066cc;
            margin-bottom: 10px;
        }
        
        .info-box ul {
            margin-left: 20px;
            line-height: 1.8;
        }
        
        .server-info {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
            font-size: 0.9rem;
        }
        
        .server-info table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .server-info td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
        
        .server-info td:first-child {
            font-weight: bold;
            width: 40%;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            margin-top: 15px;
            transition: all 0.3s;
        }
        
        .btn:hover {
            background: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        @media print {
            body {
                background: white;
            }
            .btn {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="emoji">💌</div>
            <h1>Correio Elegante</h1>
            <p>Verificação de Requisitos do Servidor</p>
        </div>
        
        <!-- Status Geral -->
        <div class="status-card">
            <?php if ($allPassed && !$criticalFailed): ?>
                <div class="status-overall success">
                    ✅ Servidor Compatível! Todos os requisitos foram atendidos.
                </div>
            <?php elseif (!$criticalFailed): ?>
                <div class="status-overall warning">
                    ⚠️ Servidor Parcialmente Compatível. Alguns requisitos opcionais não foram atendidos.
                </div>
            <?php else: ?>
                <div class="status-overall error">
                    ❌ Servidor Incompatível. Requisitos críticos não foram atendidos.
                </div>
            <?php endif; ?>
            
            <!-- Requisitos Críticos -->
            <h2 class="section-title">🔴 Requisitos Críticos (Obrigatórios)</h2>
            
            <div class="requirement <?= $checks['node']['status'] ? 'pass' : 'fail' ?>">
                <div class="requirement-title"><?= $checks['node']['message'] ?></div>
                <div class="requirement-details">
                    Versão atual: <?= $checks['node']['current'] ?> | Requerido: v14.0.0+
                </div>
            </div>
            
            <div class="requirement <?= $checks['npm']['status'] ? 'pass' : 'fail' ?>">
                <div class="requirement-title"><?= $checks['npm']['message'] ?></div>
                <div class="requirement-details">
                    Versão atual: <?= $checks['npm']['current'] ?> | Requerido: 6.0.0+
                </div>
            </div>
            
            <div class="requirement <?= $checks['write']['status'] ? 'pass' : 'fail' ?>">
                <div class="requirement-title"><?= $checks['write']['message'] ?></div>
                <div class="requirement-details">
                    O sistema precisa criar arquivos para armazenar dados (JSON)
                </div>
            </div>
            
            <!-- Requisitos Recomendados -->
            <h2 class="section-title" style="margin-top: 30px;">🟡 Requisitos Recomendados</h2>
            
            <div class="requirement <?= $checks['shell_exec']['status'] ? 'pass' : 'fail' ?>">
                <div class="requirement-title"><?= $checks['shell_exec']['message'] ?></div>
                <div class="requirement-details">
                    Necessário para executar comandos Node.js via PHP (se aplicável)
                </div>
            </div>
            
            <div class="requirement <?= $checks['exec']['status'] ? 'pass' : 'fail' ?>">
                <div class="requirement-title"><?= $checks['exec']['message'] ?></div>
                <div class="requirement-details">
                    Função alternativa para executar comandos
                </div>
            </div>
            
            <!-- Informações Adicionais -->
            <h2 class="section-title" style="margin-top: 30px;">ℹ️ Informações do Servidor</h2>
            
            <div class="requirement info">
                <div class="requirement-title"><?= $checks['memory']['message'] ?></div>
            </div>
            
            <div class="requirement info">
                <div class="requirement-title"><?= $checks['port']['message'] ?></div>
            </div>
            
            <div class="requirement <?= $checks['php']['status'] ? 'pass' : 'info' ?>">
                <div class="requirement-title"><?= $checks['php']['message'] ?></div>
                <div class="requirement-details">
                    PHP é opcional - usado apenas para este verificador
                </div>
            </div>
        </div>
        
        <!-- Informações do Servidor -->
        <div class="status-card">
            <h2 class="section-title">🖥️ Detalhes do Servidor</h2>
            <div class="server-info">
                <table>
                    <tr>
                        <td>Sistema Operacional:</td>
                        <td><?= PHP_OS ?></td>
                    </tr>
                    <tr>
                        <td>Servidor Web:</td>
                        <td><?= $_SERVER['SERVER_SOFTWARE'] ?? 'Desconhecido' ?></td>
                    </tr>
                    <tr>
                        <td>PHP Version:</td>
                        <td><?= phpversion() ?></td>
                    </tr>
                    <tr>
                        <td>Diretório Atual:</td>
                        <td><?= __DIR__ ?></td>
                    </tr>
                    <tr>
                        <td>Usuário do Servidor:</td>
                        <td><?= get_current_user() ?></td>
                    </tr>
                    <tr>
                        <td>Memória Disponível (PHP):</td>
                        <td><?= ini_get('memory_limit') ?></td>
                    </tr>
                </table>
            </div>
        </div>
        
        <!-- Próximos Passos -->
        <div class="status-card">
            <h2 class="section-title">📋 Próximos Passos</h2>
            
            <?php if ($criticalFailed): ?>
                <div class="info-box" style="background: #f8d7da; border-color: #f5c6cb;">
                    <h3 style="color: #721c24;">❌ Node.js Não Encontrado</h3>
                    <p><strong>Seu servidor NÃO suporta Node.js diretamente.</strong></p>
                    <p style="margin-top: 10px;">Você tem 2 opções:</p>
                    <ul>
                        <li><strong>Opção 1 (Recomendada):</strong> Use um serviço de hospedagem que suporte Node.js:
                            <ul>
                                <li>Render.com (GRÁTIS) - Veja DEPLOY-RAPIDO.md</li>
                                <li>Railway.app (GRÁTIS)</li>
                                <li>Heroku (Pago)</li>
                            </ul>
                        </li>
                        <li><strong>Opção 2:</strong> Contrate um VPS (DigitalOcean, Vultr) e instale Node.js manualmente</li>
                    </ul>
                </div>
            <?php elseif (!$allPassed): ?>
                <div class="info-box" style="background: #fff3cd; border-color: #ffeaa7;">
                    <h3 style="color: #856404;">⚠️ Alguns Requisitos Não Atendidos</h3>
                    <p>O sistema pode funcionar, mas algumas funcionalidades podem estar limitadas.</p>
                    <ul>
                        <li>Verifique os itens marcados com ❌</li>
                        <li>Entre em contato com seu provedor de hospedagem</li>
                        <li>Ou considere usar Render.com (grátis e já configurado)</li>
                    </ul>
                </div>
            <?php else: ?>
                <div class="info-box">
                    <h3>✅ Servidor Pronto!</h3>
                    <p><strong>Seu servidor atende a todos os requisitos.</strong></p>
                    <p style="margin-top: 10px;">Próximos passos:</p>
                    <ul>
                        <li>Faça upload dos arquivos do sistema</li>
                        <li>Execute: <code>npm install</code></li>
                        <li>Inicie o servidor: <code>npm start</code></li>
                        <li>Configure o domínio/URL</li>
                        <li>Imprima os QR codes</li>
                    </ul>
                </div>
            <?php endif; ?>
            
            <div style="margin-top: 20px; text-align: center;">
                <a href="?refresh=1" class="btn">🔄 Verificar Novamente</a>
                <button onclick="window.print()" class="btn" style="margin-left: 10px; background: #28a745;">🖨️ Imprimir Resultado</button>
            </div>
        </div>
        
        <!-- Rodapé -->
        <div class="status-card" style="text-align: center; color: #666;">
            <p><strong>Correio Elegante</strong> - Sistema de Chat para Bar</p>
            <p style="font-size: 0.9rem; margin-top: 10px;">
                Verificação realizada em: <?= date('d/m/Y H:i:s') ?>
            </p>
            <p style="font-size: 0.85rem; margin-top: 5px;">
                Tire um print desta tela e envie para análise
            </p>
        </div>
    </div>
</body>
</html>
