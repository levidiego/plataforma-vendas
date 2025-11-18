<?php
/**
 * API - Gerenciamento de Configurações do Sistema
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
    $method = $_SERVER['REQUEST_METHOD'];

    if ($method === 'GET') {
        // Buscar todas as configurações
        $query = "SELECT chave, valor, descricao FROM configuracoes ORDER BY chave";
        $stmt = $db->prepare($query);
        $stmt->execute();

        $configuracoes = $stmt->fetchAll(PDO::FETCH_ASSOC);

        Response::success([
            'configuracoes' => $configuracoes
        ]);

    } elseif ($method === 'PUT' || $method === 'POST') {
        // Atualizar configurações
        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['configuracoes']) || !is_array($data['configuracoes'])) {
            Response::error('Dados inválidos', 400);
        }

        $db->beginTransaction();

        try {
            foreach ($data['configuracoes'] as $config) {
                if (!isset($config['chave']) || !isset($config['valor'])) {
                    continue;
                }

                $query = "UPDATE configuracoes SET valor = :valor WHERE chave = :chave";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':valor', $config['valor']);
                $stmt->bindParam(':chave', $config['chave']);
                $stmt->execute();
            }

            $db->commit();

            Response::success(
                ['message' => 'Configurações atualizadas com sucesso'],
                'Configurações atualizadas com sucesso'
            );

        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }
    }

} catch (Exception $e) {
    Response::error('Erro ao processar configurações: ' . $e->getMessage(), 500);
}
?>
