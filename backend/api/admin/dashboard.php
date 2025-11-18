<?php
/**
 * API - Dashboard Administrativo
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
if (!$payload || $payload['tipo'] !== 'admin') {
    Response::unauthorized("Acesso negado");
}

try {
    // Saldo total (soma de todos os pagamentos aprovados)
    $querySaldo = "SELECT COALESCE(SUM(valor), 0) as saldo FROM pagamentos WHERE status = 'aprovado'";
    $saldoTotal = $db->query($querySaldo)->fetch()['saldo'];

    // Vendas do mês atual
    $queryVendasMes = "SELECT COALESCE(SUM(valor), 0) as vendas FROM pagamentos
                       WHERE status = 'aprovado' AND MONTH(criado_em) = MONTH(CURRENT_DATE())
                       AND YEAR(criado_em) = YEAR(CURRENT_DATE())";
    $vendasMes = $db->query($queryVendasMes)->fetch()['vendas'];

    // Total de clientes
    $queryClientes = "SELECT COUNT(*) as total FROM usuarios WHERE tipo = 'consumidor'";
    $totalClientes = $db->query($queryClientes)->fetch()['total'];

    // Pedidos pendentes
    $queryPendentes = "SELECT COUNT(*) as total FROM pedidos WHERE status = 'pendente'";
    $pedidosPendentes = $db->query($queryPendentes)->fetch()['total'];

    // Projeção de lucro (últimos 12 meses)
    // Primeiro, buscar dados agrupados por mês e ano
    $queryProjecao = "SELECT
                        DATE_FORMAT(criado_em, '%Y-%m') as mes_ano,
                        MONTH(criado_em) as mes_numero,
                        YEAR(criado_em) as ano,
                        COALESCE(SUM(valor), 0) as lucro
                      FROM pagamentos
                      WHERE status = 'aprovado' AND criado_em >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
                      GROUP BY DATE_FORMAT(criado_em, '%Y-%m')
                      ORDER BY DATE_FORMAT(criado_em, '%Y-%m')";
    $stmtProjecao = $db->query($queryProjecao);
    $dadosProjecao = $stmtProjecao->fetchAll();

    // Criar array com todos os 12 meses (inicializados com 0)
    $projecaoLucro = array_fill(0, 12, 0);
    $mesAtual = intval(date('n')); // 1-12

    // Mapear os dados obtidos para os meses correspondentes
    foreach ($dadosProjecao as $dado) {
        $mesData = intval($dado['mes_numero']); // 1-12
        $anoData = intval($dado['ano']);
        $anoAtual = intval(date('Y'));

        // Calcular a posição no array (0-11)
        // Se for do ano atual, usar o mês direto
        // Se for do ano anterior, calcular a diferença
        if ($anoData == $anoAtual) {
            $posicao = $mesData - 1; // 0-11
        } else {
            // Ano anterior
            $posicao = ($mesData - $mesAtual - 1 + 12) % 12;
        }

        if ($posicao >= 0 && $posicao < 12) {
            $projecaoLucro[$posicao] = floatval($dado['lucro']);
        }
    }

    Response::success([
        'saldo_total' => floatval($saldoTotal),
        'vendas_mes' => floatval($vendasMes),
        'total_clientes' => intval($totalClientes),
        'pedidos_pendentes' => intval($pedidosPendentes),
        'projecao_lucro' => $projecaoLucro
    ]);

} catch(PDOException $e) {
    Response::error("Erro ao buscar dados do dashboard", 500);
}
?>
