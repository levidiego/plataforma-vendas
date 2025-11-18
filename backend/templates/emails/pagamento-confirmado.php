<?php
$content = '
<h2>Pagamento Confirmado!</h2>

<div class="alert alert-success">
    <strong>Ótimas notícias!</strong> Seu pagamento foi aprovado com sucesso.
</div>

<p>Olá, ' . htmlspecialchars($nome) . '!</p>

<p>Confirmamos o recebimento do seu pagamento. Seu pedido já está sendo processado!</p>

<div class="info-box">
    <strong>Pedido:</strong> #' . $pedido_id . '<br>
    <strong>Valor Pago:</strong> <span style="font-size: 18px; color: #4CAF50;">R$ ' . number_format($valor_pago ?? 0, 2, ',', '.') . '</span><br>
    <strong>Método:</strong> ' . ucfirst($metodo_pagamento ?? 'N/A') . '<br>
    <strong>Data do Pagamento:</strong> ' . date('d/m/Y H:i', strtotime($data_pagamento ?? 'now')) . '
</div>';

if (!empty($transacao_id)) {
    $content .= '
<div style="margin: 20px 0; padding: 10px; background: #f9f9f9; border-radius: 4px;">
    <strong>ID da Transação:</strong><br>
    <code style="font-size: 12px; color: #666;">' . htmlspecialchars($transacao_id) . '</code>
</div>';
}

$content .= '
<h3 style="font-size: 18px; margin: 30px 0 15px 0;">Próximos Passos:</h3>

<ul style="padding-left: 20px; color: #666;">
    <li style="margin-bottom: 10px;">Seu pedido será processado em breve</li>
    <li style="margin-bottom: 10px;">Você receberá atualizações sobre o status</li>
    <li style="margin-bottom: 10px;">Acompanhe tudo pela sua conta</li>
</ul>

<a href="' . $url_pedido . '" class="button">Ver Detalhes do Pedido</a>

<div class="divider"></div>

<p>Obrigado por escolher nossa plataforma!</p>
';

include __DIR__ . '/base.php';
?>
