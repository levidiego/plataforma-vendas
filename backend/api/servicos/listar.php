<?php
/**
 * API - Listar Serviços
 */

require_once '../../config/config.php';
require_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Parâmetros de busca e filtro
$busca = isset($_GET['busca']) ? $_GET['busca'] : '';
$tipoCobranca = isset($_GET['tipo']) ? $_GET['tipo'] : '';
$destaque = isset($_GET['destaque']) ? filter_var($_GET['destaque'], FILTER_VALIDATE_BOOLEAN) : null;
$banner = isset($_GET['banner']) ? filter_var($_GET['banner'], FILTER_VALIDATE_BOOLEAN) : null;
$precoMin = isset($_GET['preco_min']) ? floatval($_GET['preco_min']) : 0;
$precoMax = isset($_GET['preco_max']) ? floatval($_GET['preco_max']) : 999999;
$pagina = isset($_GET['pagina']) ? intval($_GET['pagina']) : 1;
$limite = isset($_GET['limite']) ? intval($_GET['limite']) : ITEMS_PER_PAGE;
$offset = ($pagina - 1) * $limite;

try {
    $where = ["ativo = 1"];
    $params = [];

    if (!empty($busca)) {
        $where[] = "(nome LIKE :busca OR descricao LIKE :busca)";
        $params[':busca'] = "%{$busca}%";
    }

    if (!empty($tipoCobranca) && in_array($tipoCobranca, ['unico', 'mensal'])) {
        $where[] = "tipo_cobranca = :tipo_cobranca";
        $params[':tipo_cobranca'] = $tipoCobranca;
    }

    if ($destaque !== null) {
        $where[] = "destaque = :destaque";
        $params[':destaque'] = $destaque ? 1 : 0;
    }

    if ($banner !== null) {
        $where[] = "banner = :banner";
        $params[':banner'] = $banner ? 1 : 0;
    }

    // Filtro de faixa de preço
    $where[] = "valor BETWEEN :preco_min AND :preco_max";
    $params[':preco_min'] = $precoMin;
    $params[':preco_max'] = $precoMax;

    $whereClause = implode(' AND ', $where);

    // Conta total de registros
    $queryCount = "SELECT COUNT(*) as total FROM servicos WHERE {$whereClause}";
    $stmtCount = $db->prepare($queryCount);
    foreach ($params as $key => $value) {
        $stmtCount->bindValue($key, $value);
    }
    $stmtCount->execute();
    $total = $stmtCount->fetch()['total'];

    // Busca serviços
    $query = "SELECT id, nome, descricao, valor, tipo_cobranca, imagem, destaque FROM servicos
              WHERE {$whereClause}
              ORDER BY destaque DESC, criado_em DESC
              LIMIT :limite OFFSET :offset";

    $stmt = $db->prepare($query);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    $servicos = $stmt->fetchAll();

    // Normalizar URLs das imagens
    foreach ($servicos as &$servico) {
        if (!empty($servico['imagem'])) {
            if (!str_starts_with($servico['imagem'], '/') && !str_starts_with($servico['imagem'], 'http')) {
                $servico['imagem'] = '/frontend/uploads/imagens/' . $servico['imagem'];
            }
            // Corrigir URLs antigas que usavam /uploads/ em vez de /frontend/uploads/
            elseif (str_starts_with($servico['imagem'], '/uploads/imagens/')) {
                $servico['imagem'] = str_replace('/uploads/imagens/', '/frontend/uploads/imagens/', $servico['imagem']);
            }
        }
    }

    Response::success([
        'servicos' => $servicos,
        'paginacao' => [
            'pagina_atual' => $pagina,
            'total_paginas' => ceil($total / $limite),
            'total_itens' => $total,
            'itens_por_pagina' => $limite
        ]
    ]);

} catch(PDOException $e) {
    Response::error("Erro ao buscar serviços", 500);
}
?>
