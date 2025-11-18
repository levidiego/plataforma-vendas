<?php
/**
 * API - Upload de Imagem
 * Requer autenticação de Admin
 */

require_once '../../config/config.php';
require_once '../../config/database.php';

// Verificar autenticação
$token = JWT::getBearerToken();
if (!$token) {
    Response::unauthorized();
}

$payload = JWT::decode($token);
if (!$payload) {
    Response::unauthorized();
}

// Verificar se é admin
if ($payload['tipo'] !== 'admin') {
    Response::unauthorized('Acesso permitido apenas para administradores');
}

try {
    // Verificar se arquivo foi enviado
    if (!isset($_FILES['imagem']) || $_FILES['imagem']['error'] !== UPLOAD_ERR_OK) {
        Response::error('Nenhuma imagem foi enviada ou houve erro no upload', 400);
    }

    $arquivo = $_FILES['imagem'];

    // Validar tipo de arquivo
    $tiposPermitidos = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $arquivo['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mimeType, $tiposPermitidos)) {
        Response::error('Tipo de arquivo não permitido. Use apenas JPEG, PNG, GIF ou WebP', 400);
    }

    // Validar tamanho do arquivo (máximo 5MB)
    $tamanhoMaximo = 5 * 1024 * 1024; // 5MB em bytes
    if ($arquivo['size'] > $tamanhoMaximo) {
        Response::error('Arquivo muito grande. Tamanho máximo: 5MB', 400);
    }

    // Obter extensão do arquivo
    $extensao = match($mimeType) {
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
        default => 'jpg'
    };

    // Gerar nome único para o arquivo
    $nomeArquivo = uniqid('img_', true) . '_' . time() . '.' . $extensao;

    // Definir diretório de upload
    $diretorioBase = dirname(dirname(dirname(__DIR__))) . '/frontend/uploads';
    $diretorioDestino = $diretorioBase . '/imagens';

    // Criar diretório se não existir
    if (!is_dir($diretorioDestino)) {
        if (!mkdir($diretorioDestino, 0755, true)) {
            Response::error('Erro ao criar diretório de upload', 500);
        }
    }

    // Caminho completo do arquivo
    $caminhoCompleto = $diretorioDestino . '/' . $nomeArquivo;

    // Mover arquivo para o diretório de destino
    if (!move_uploaded_file($arquivo['tmp_name'], $caminhoCompleto)) {
        Response::error('Erro ao salvar arquivo', 500);
    }

    // Redimensionar imagem se for muito grande (opcional)
    redimensionarImagem($caminhoCompleto, $mimeType);

    // URL da imagem (relativa) - deve corresponder ao caminho físico em /frontend/uploads/imagens/
    $urlImagem = '/frontend/uploads/imagens/' . $nomeArquivo;

    // Log do upload
    error_log("Upload realizado por admin ID {$payload['id']}: {$urlImagem}");

    Response::success([
        'message' => 'Imagem enviada com sucesso',
        'url' => $urlImagem,
        'nome_arquivo' => $nomeArquivo,
        'tamanho' => $arquivo['size'],
        'tipo' => $mimeType
    ], 'Imagem enviada com sucesso', 201);

} catch (Exception $e) {
    Response::error('Erro ao fazer upload: ' . $e->getMessage(), 500);
}

/**
 * Redimensionar imagem se exceder dimensões máximas
 */
function redimensionarImagem($caminho, $mimeType) {
    $maxWidth = 1200;
    $maxHeight = 1200;

    // Obter dimensões originais
    list($width, $height) = getimagesize($caminho);

    // Se imagem já está dentro dos limites, não redimensionar
    if ($width <= $maxWidth && $height <= $maxHeight) {
        return;
    }

    // Calcular novas dimensões mantendo proporção
    $ratio = min($maxWidth / $width, $maxHeight / $height);
    $newWidth = round($width * $ratio);
    $newHeight = round($height * $ratio);

    // Criar imagem de origem
    $source = match($mimeType) {
        'image/jpeg' => imagecreatefromjpeg($caminho),
        'image/png' => imagecreatefrompng($caminho),
        'image/gif' => imagecreatefromgif($caminho),
        'image/webp' => imagecreatefromwebp($caminho),
        default => null
    };

    if (!$source) {
        return; // Não conseguiu criar imagem, manter original
    }

    // Criar imagem de destino
    $destination = imagecreatetruecolor($newWidth, $newHeight);

    // Preservar transparência para PNG e GIF
    if ($mimeType === 'image/png' || $mimeType === 'image/gif') {
        imagealphablending($destination, false);
        imagesavealpha($destination, true);
        $transparent = imagecolorallocatealpha($destination, 0, 0, 0, 127);
        imagefilledrectangle($destination, 0, 0, $newWidth, $newHeight, $transparent);
    }

    // Redimensionar
    imagecopyresampled($destination, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

    // Salvar imagem redimensionada
    match($mimeType) {
        'image/jpeg' => imagejpeg($destination, $caminho, 85),
        'image/png' => imagepng($destination, $caminho, 8),
        'image/gif' => imagegif($destination, $caminho),
        'image/webp' => imagewebp($destination, $caminho, 85),
        default => null
    };

    // Liberar memória
    imagedestroy($source);
    imagedestroy($destination);
}
?>
