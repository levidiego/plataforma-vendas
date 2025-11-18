<?php
/**
 * Classe helper para padronizar respostas da API
 */

class Response {

    /**
     * Retorna resposta de sucesso
     */
    public static function success($data = null, $message = "Operação realizada com sucesso", $code = 200) {
        http_response_code($code);
        echo json_encode([
            "success" => true,
            "message" => $message,
            "data" => $data
        ], JSON_UNESCAPED_UNICODE);
        exit();
    }

    /**
     * Retorna resposta de erro
     */
    public static function error($message = "Erro na operação", $code = 400, $errors = null) {
        http_response_code($code);
        $response = [
            "success" => false,
            "message" => $message
        ];

        if ($errors !== null) {
            $response["errors"] = $errors;
        }

        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        exit();
    }

    /**
     * Retorna resposta de não autorizado
     */
    public static function unauthorized($message = "Não autorizado") {
        self::error($message, 401);
    }

    /**
     * Retorna resposta de não encontrado
     */
    public static function notFound($message = "Recurso não encontrado") {
        self::error($message, 404);
    }

    /**
     * Retorna resposta de validação
     */
    public static function validationError($errors, $message = "Erros de validação") {
        self::error($message, 422, $errors);
    }
}
?>
