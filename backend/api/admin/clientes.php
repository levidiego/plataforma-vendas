<?php
/**
 * API - Gerenciar Clientes (Admin)
 * GET - Listar todos ou buscar por ID
 * PUT - Atualizar dados do cliente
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

$method = $_SERVER['REQUEST_METHOD'];

try {
    // GET - Listar ou buscar cliente específico
    if ($method === 'GET') {
        // Verificar se está buscando cliente específico
        $clienteId = isset($_GET['id']) ? intval($_GET['id']) : 0;

        if ($clienteId > 0) {
            // Buscar cliente específico - sem cpf e endereco (campos podem não existir)
            $query = "SELECT id, nome, email, telefone, criado_em
                      FROM usuarios
                      WHERE id = :id AND tipo = 'consumidor'
                      LIMIT 1";

            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $clienteId, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() === 0) {
                Response::notFound("Cliente não encontrado");
            }

            $cliente = $stmt->fetch();
            Response::success(['cliente' => $cliente]);

        } else {
            // Listar todos os clientes
            $query = "SELECT id, nome, email, telefone, criado_em
                      FROM usuarios
                      WHERE tipo = 'consumidor'
                      ORDER BY criado_em DESC";

            $stmt = $db->query($query);
            $clientes = $stmt->fetchAll();

            Response::success(['clientes' => $clientes]);
        }
    }

    // PUT - Atualizar cliente
    elseif ($method === 'PUT') {
        $data = json_decode(file_get_contents("php://input"), true);

        // Validar ID
        if (!isset($data['id']) || intval($data['id']) === 0) {
            Response::badRequest("ID do cliente é obrigatório");
        }

        $clienteId = intval($data['id']);

        // Verificar se cliente existe
        $queryCheck = "SELECT id FROM usuarios WHERE id = :id AND tipo = 'consumidor' LIMIT 1";
        $stmtCheck = $db->prepare($queryCheck);
        $stmtCheck->bindParam(':id', $clienteId, PDO::PARAM_INT);
        $stmtCheck->execute();

        if ($stmtCheck->rowCount() === 0) {
            Response::notFound("Cliente não encontrado");
        }

        // Preparar campos para atualização
        $campos = [];
        $params = [':id' => $clienteId];

        if (isset($data['nome'])) {
            $campos[] = "nome = :nome";
            $params[':nome'] = trim($data['nome']);
        }

        if (isset($data['email'])) {
            // Verificar se email já existe em outro usuário
            $queryEmail = "SELECT id FROM usuarios WHERE email = :email AND id != :id LIMIT 1";
            $stmtEmail = $db->prepare($queryEmail);
            $stmtEmail->bindParam(':email', $data['email']);
            $stmtEmail->bindParam(':id', $clienteId, PDO::PARAM_INT);
            $stmtEmail->execute();

            if ($stmtEmail->rowCount() > 0) {
                Response::error("Este e-mail já está sendo usado por outro usuário", 400);
            }

            $campos[] = "email = :email";
            $params[':email'] = trim($data['email']);
        }

        if (isset($data['telefone'])) {
            $campos[] = "telefone = :telefone";
            $params[':telefone'] = trim($data['telefone']);
        }

        if (empty($campos)) {
            Response::badRequest("Nenhum campo para atualizar");
        }

        // Adicionar timestamp de atualização
        $campos[] = "atualizado_em = NOW()";

        // Executar atualização
        $query = "UPDATE usuarios SET " . implode(', ', $campos) . " WHERE id = :id";
        $stmt = $db->prepare($query);

        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }

        if ($stmt->execute()) {
            Response::success(['message' => 'Cliente atualizado com sucesso']);
        } else {
            Response::error("Erro ao atualizar cliente", 500);
        }
    }

    else {
        Response::error("Método não permitido", 405);
    }

} catch(PDOException $e) {
    Response::error("Erro ao processar requisição: " . $e->getMessage(), 500);
}
?>
