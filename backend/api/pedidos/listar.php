<?php
/**
 * API - Listar Pedidos do Usuário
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
    Response::unauthorized("Token inválido");
}

$usuarioId = $payload['id'];
$usuarioTipo = $payload['tipo'] ?? 'consumidor';
$isAdmin = isset($_GET['admin']) && $_GET['admin'] === 'true' && $usuarioTipo === 'admin';

$pagina = isset($_GET['pagina']) ? intval($_GET['pagina']) : 1;
$limite = ITEMS_PER_PAGE;
$offset = ($pagina - 1) * $limite;

try {
    if ($isAdmin) {
        // Admin: busca todos os pedidos com informações do cliente
        $queryCount = "SELECT COUNT(*) as total FROM pedidos";
        $stmtCount = $db->prepare($queryCount);
        $stmtCount->execute();
        $total = $stmtCount->fetch()['total'];

        $query = "SELECT p.*, pr.nome as produto_nome,
                         u.nome as cliente_nome, u.email as cliente_email
                  FROM pedidos p
                  LEFT JOIN produtos pr ON p.produto_id = pr.id
                  LEFT JOIN usuarios u ON p.usuario_id = u.id
                  ORDER BY p.criado_em DESC
                  LIMIT :limite OFFSET :offset";

        $stmt = $db->prepare($query);
        $stmt->bindParam(':limite', $limite, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
    } else {
        // Cliente: busca apenas seus pedidos
        $queryCount = "SELECT COUNT(*) as total FROM pedidos WHERE usuario_id = :usuario_id";
        $stmtCount = $db->prepare($queryCount);
        $stmtCount->bindParam(':usuario_id', $usuarioId, PDO::PARAM_INT);
        $stmtCount->execute();
        $total = $stmtCount->fetch()['total'];

        $query = "SELECT p.*, pr.nome as produto_nome
                  FROM pedidos p
                  LEFT JOIN produtos pr ON p.produto_id = pr.id
                  WHERE p.usuario_id = :usuario_id
                  ORDER BY p.criado_em DESC
                  LIMIT :limite OFFSET :offset";

        $stmt = $db->prepare($query);
        $stmt->bindParam(':usuario_id', $usuarioId, PDO::PARAM_INT);
        $stmt->bindParam(':limite', $limite, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
    }

    $pedidos = $stmt->fetchAll();

    Response::success([
        'pedidos' => $pedidos,
        'paginacao' => [
            'pagina_atual' => $pagina,
            'total_paginas' => ceil($total / $limite),
            'total_itens' => $total,
            'itens_por_pagina' => $limite
        ]
    ]);

} catch(PDOException $e) {
    Response::error("Erro ao buscar pedidos: " . $e->getMessage(), 500);
}
?>
