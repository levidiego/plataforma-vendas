<?php
/**
 * API - Listar Produtos Virtuais Comprados pelo Usuário
 * Retorna todos os produtos virtuais que o usuário comprou e pode baixar
 */

require_once '../../config/config.php';
require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Verificar autenticação
$token = JWT::getBearerToken();
if (!$token) {
    Response::unauthorized();
}

$payload = JWT::decode($token);
if (!$payload) {
    Response::unauthorized();
}

try {
    $usuarioId = $payload['id'];

    // Buscar produtos virtuais comprados pelo usuário com pagamento aprovado
    $query = "SELECT DISTINCT
                  prod.id,
                  prod.nome,
                  prod.descricao,
                  prod.preco,
                  prod.imagem,
                  prod.arquivo,
                  prod.arquivo_nome_original,
                  prod.arquivo_tamanho,
                  ped.criado_em as data_compra,
                  ped.id as pedido_id,
                  pag.status as status_pagamento
              FROM produtos prod
              JOIN pedidos ped ON prod.id = ped.produto_id
              JOIN pagamentos pag ON ped.id = pag.pedido_id
              WHERE ped.usuario_id = :usuario_id
              AND prod.`virtual` = 1
              AND prod.ativo = 1
              AND pag.status IN ('approved', 'aprovado')
              AND prod.arquivo IS NOT NULL
              ORDER BY ped.criado_em DESC";

    $stmt = $db->prepare($query);
    $stmt->bindParam(':usuario_id', $usuarioId, PDO::PARAM_INT);
    $stmt->execute();

    $downloads = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Formatar tamanhos de arquivo
    foreach ($downloads as &$download) {
        if ($download['arquivo_tamanho']) {
            $download['arquivo_tamanho_formatado'] = formatFileSize($download['arquivo_tamanho']);
        } else {
            $download['arquivo_tamanho_formatado'] = 'Desconhecido';
        }
    }

    Response::success([
        'downloads' => $downloads,
        'total' => count($downloads)
    ]);

} catch(Exception $e) {
    Response::error('Erro ao buscar downloads: ' . $e->getMessage(), 500);
}

/**
 * Formata tamanho de arquivo em bytes para formato legível
 */
function formatFileSize($bytes) {
    if ($bytes >= 1073741824) {
        return number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    } else {
        return $bytes . ' bytes';
    }
}
?>
