<?php
/**
 * API - Alterar Senha do Usuário
 * Permite que o usuário autenticado altere sua própria senha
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

// Obter dados do request
$data = json_decode(file_get_contents("php://input"), true);

// Validar campos obrigatórios
if (!isset($data['senha_atual']) || !isset($data['senha_nova'])) {
    Response::badRequest("Senha atual e nova senha são obrigatórias");
}

$senhaAtual = $data['senha_atual'];
$senhaNova = $data['senha_nova'];
$senhaConfirmacao = isset($data['senha_confirmacao']) ? $data['senha_confirmacao'] : null;

// Validar confirmação de senha
if ($senhaConfirmacao && $senhaNova !== $senhaConfirmacao) {
    Response::error("Nova senha e confirmação não coincidem", 400);
}

// Validar comprimento da nova senha
if (strlen($senhaNova) < 6) {
    Response::error("A nova senha deve ter no mínimo 6 caracteres", 400);
}

try {
    // Buscar senha atual do usuário
    $query = "SELECT id, senha FROM usuarios WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $usuarioId, PDO::PARAM_INT);
    $stmt->execute();

    $usuario = $stmt->fetch();

    if (!$usuario) {
        Response::notFound("Usuário não encontrado");
    }

    // Verificar senha atual
    if (!password_verify($senhaAtual, $usuario['senha'])) {
        Response::error("Senha atual incorreta", 401);
    }

    // Criptografar nova senha
    $senhaHash = password_hash($senhaNova, PASSWORD_DEFAULT);

    // Atualizar senha
    $queryUpdate = "UPDATE usuarios SET senha = :senha, atualizado_em = NOW() WHERE id = :id";
    $stmtUpdate = $db->prepare($queryUpdate);
    $stmtUpdate->bindParam(':senha', $senhaHash);
    $stmtUpdate->bindParam(':id', $usuarioId, PDO::PARAM_INT);

    if ($stmtUpdate->execute()) {
        Response::success([
            'message' => 'Senha alterada com sucesso'
        ]);
    } else {
        Response::error('Erro ao atualizar senha', 500);
    }

} catch(PDOException $e) {
    Response::error("Erro ao processar alteração de senha: " . $e->getMessage(), 500);
}
?>
