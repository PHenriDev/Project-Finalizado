<?php

// Configurações
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['pdf', 'doc', 'docx']);
define('COMPANY_EMAIL', 'brasluzrecife@gmail.com');
define('COMPANY_NAME', 'BrasLuz');

// Headers
header('Content-Type: application/json');

// Verificar se é uma requisição POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit;
}

// Criar diretório de uploads se não existir
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

try {
    // Validar dados do formulário
    $nome = sanitizeInput($_POST['nome'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $telefone = sanitizeInput($_POST['telefone'] ?? '');
    $profissao = sanitizeInput($_POST['profissao'] ?? '');
    $experiencia = sanitizeInput($_POST['experiencia'] ?? '');
    $areas = $_POST['area'] ?? [];
    $mensagem = sanitizeInput($_POST['mensagem'] ?? '');
    $termos = $_POST['termos'] ?? false;

    // Validações básicas
    if (empty($nome) || empty($email) || empty($telefone) || empty($profissao)) {
        throw new Exception('Campos obrigatórios não preenchidos');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Email inválido');
    }

    if (!$termos) {
        throw new Exception('Você deve aceitar os termos e condições');
    }

    if (empty($areas)) {
        throw new Exception('Selecione pelo menos uma área de interesse');
    }

    // Validar arquivo de currículo
    if (!isset($_FILES['curriculo']) || $_FILES['curriculo']['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Erro ao fazer upload do arquivo');
    }

    $file = $_FILES['curriculo'];
    
  
    if ($file['size'] > MAX_FILE_SIZE) {
        throw new Exception('Arquivo muito grande. Máximo: 5MB');
    }

  
    $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($fileExtension, ALLOWED_EXTENSIONS)) {
        throw new Exception('Tipo de arquivo não permitido. Aceitos: PDF, DOC, DOCX');
    }


    $mimeTypes = [
        'pdf' => 'application/pdf',
        'doc' => 'application/msword',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
    ];
    
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $fileMimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if ($fileMimeType !== $mimeTypes[$fileExtension]) {
        throw new Exception('Tipo de arquivo inválido');
    }

  
    $timestamp = time();
    $randomString = bin2hex(random_bytes(4));
    $newFileName = "curriculo_{$timestamp}_{$randomString}.{$fileExtension}";
    $filePath = UPLOAD_DIR . $newFileName;

    
    if (!move_uploaded_file($file['tmp_name'], $filePath)) {
        throw new Exception('Erro ao salvar o arquivo');
    }

    // Preparar dados para salvar em arquivo de log
    $candidatoData = [
        'timestamp' => date('Y-m-d H:i:s'),
        'nome' => $nome,
        'email' => $email,
        'telefone' => $telefone,
        'profissao' => $profissao,
        'experiencia' => $experiencia,
        'areas' => implode(', ', $areas),
        'mensagem' => $mensagem,
        'arquivo' => $newFileName,
        'ip' => $_SERVER['REMOTE_ADDR']
    ];

    // Salvar dados em arquivo CSV
    saveToCSV($candidatoData);

    
    sendConfirmationEmail($nome, $email, $candidatoData);

    
    sendNotificationEmail($candidatoData);

    // Resposta de sucesso
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Currículo enviado com sucesso! Entraremos em contato em breve.'
    ]);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

/**
 * Sanitizar entrada do usuário
 */
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Salvar dados em arquivo CSV
 */
function saveToCSV($data) {
    $csvFile = UPLOAD_DIR . 'candidatos.csv';
    
    
    if (!file_exists($csvFile)) {
        $header = array_keys($data);
        $fp = fopen($csvFile, 'w');
        fputcsv($fp, $header);
        fclose($fp);
    }
    
   
    $fp = fopen($csvFile, 'a');
    fputcsv($fp, $data);
    fclose($fp);
}

/**
 * Enviar email de confirmação para o candidato
 */
function sendConfirmationEmail($nome, $email, $data) {
    $subject = "Confirmação de Envio de Currículo - BrasLuz";
    
    $message = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; color: #333; }
            .container { max-width: 600px; margin: 0 auto; }
            .header { background: linear-gradient(90deg, #f4740c, #f4e094); padding: 20px; text-align: center; color: white; }
            .content { padding: 20px; background: #f9f9f9; }
            .footer { background: #0c0e34; color: white; padding: 20px; text-align: center; }
            .info-item { margin: 10px 0; }
            .label { font-weight: bold; color: #0c0e34; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>BrasLuz</h1>
                <p>Confirmação de Envio de Currículo</p>
            </div>
            <div class='content'>
                <p>Olá <strong>{$nome}</strong>,</p>
                <p>Obrigado por enviar seu currículo para a BrasLuz! Recebemos seu candidatura com sucesso.</p>
                
                <h3>Dados do Candidato:</h3>
                <div class='info-item'>
                    <span class='label'>Nome:</span> {$data['nome']}
                </div>
                <div class='info-item'>
                    <span class='label'>Email:</span> {$data['email']}
                </div>
                <div class='info-item'>
                    <span class='label'>Telefone:</span> {$data['telefone']}
                </div>
                <div class='info-item'>
                    <span class='label'>Profissão:</span> {$data['profissao']}
                </div>
                <div class='info-item'>
                    <span class='label'>Experiência:</span> {$data['experiencia']}
                </div>
                <div class='info-item'>
                    <span class='label'>Áreas de Interesse:</span> {$data['areas']}
                </div>
                
                <p>Nossa equipe analisará seu currículo e entrará em contato em breve caso haja oportunidades que se adequem ao seu perfil.</p>
                
                <p>Atenciosamente,<br><strong>Equipe BrasLuz</strong></p>
            </div>
            <div class='footer'>
                <p>© 2025 BrasLuz - Todos os direitos reservados</p>
                <p>Rua Jean Emile Favre, 776 - Recife, PE</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: " . COMPANY_EMAIL . "\r\n";
    
    mail($email, $subject, $message, $headers);
}

/**
 * Enviar notificação para a empresa
 */
function sendNotificationEmail($data) {
    $subject = "Novo Currículo Recebido - {$data['nome']}";
    
    $message = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; color: #333; }
            .container { max-width: 600px; margin: 0 auto; }
            .header { background: linear-gradient(90deg, #f4740c, #f4e094); padding: 20px; text-align: center; color: white; }
            .content { padding: 20px; background: #f9f9f9; }
            .footer { background: #0c0e34; color: white; padding: 20px; text-align: center; }
            .info-item { margin: 10px 0; padding: 10px; background: white; }
            .label { font-weight: bold; color: #0c0e34; }
            table { width: 100%; border-collapse: collapse; }
            td { padding: 8px; border-bottom: 1px solid #ddd; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>BrasLuz - Notificação de Novo Candidato</h1>
            </div>
            <div class='content'>
                <h2>Novo Currículo Recebido</h2>
                
                <table>
                    <tr>
                        <td><span class='label'>Nome:</span></td>
                        <td>{$data['nome']}</td>
                    </tr>
                    <tr>
                        <td><span class='label'>Email:</span></td>
                        <td><a href='mailto:{$data['email']}'>{$data['email']}</a></td>
                    </tr>
                    <tr>
                        <td><span class='label'>Telefone:</span></td>
                        <td>{$data['telefone']}</td>
                    </tr>
                    <tr>
                        <td><span class='label'>Profissão:</span></td>
                        <td>{$data['profissao']}</td>
                    </tr>
                    <tr>
                        <td><span class='label'>Experiência:</span></td>
                        <td>{$data['experiencia']}</td>
                    </tr>
                    <tr>
                        <td><span class='label'>Áreas de Interesse:</span></td>
                        <td>{$data['areas']}</td>
                    </tr>
                    <tr>
                        <td><span class='label'>Data/Hora:</span></td>
                        <td>{$data['timestamp']}</td>
                    </tr>
                    <tr>
                        <td><span class='label'>IP:</span></td>
                        <td>{$data['ip']}</td>
                    </tr>
                </table>
                
                <h3>Mensagem do Candidato:</h3>
                <p>{$data['mensagem']}</p>
                
                <p><strong>Arquivo:</strong> {$data['arquivo']}</p>
            </div>
            <div class='footer'>
                <p>© 2025 BrasLuz - Todos os direitos reservados</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: " . COMPANY_EMAIL . "\r\n";
    
    mail(COMPANY_EMAIL, $subject, $message, $headers);
}

