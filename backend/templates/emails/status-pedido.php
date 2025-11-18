<?php
$statusMessages = [
    'pendente' => [
        'title' => 'Pedido Pendente',
        'message' => 'Seu pedido está aguardando confirmação de pagamento.',
        'class' => 'alert-warning'
    ],
    'confirmado' => [
        'title' => 'Pedido Confirmado',
        'message' => 'Seu pedido foi confirmado e está sendo preparado!',
        'class' => 'alert-success'
    ],
    'em_preparacao' => [
        'title' => 'Pedido em Preparação',
        'message' => 'Estamos preparando seu pedido com todo cuidado.',
        'class' => 'alert-info'
    ],
    'enviado' => [
        'title' => 'Pedido Enviado',
        'message' => 'Seu pedido foi enviado e está a caminho!',
        'class' => 'alert-success'
    ],
    'entregue' => [
        'title' => 'Pedido Entregue',
        'message' => 'Seu pedido foi entregue com sucesso. Esperamos que goste!',
        'class' => 'alert-success'
    ],
    'cancelado' => [
        'title' => 'Pedido Cancelado',
        'message' => 'Seu pedido foi cancelado conforme solicitado.',
        'class' => 'alert-warning'
    ]
];

$statusInfo = $statusMessages[$status] ?? [
    'title' => 'Atualização de Pedido',
    'message' => 'O status do seu pedido foi atualizado.',
    'class' => 'alert-info'
];

$content = '
<h2>' . $statusInfo['title'] . '</h2>

<p>Olá, ' . htmlspecialchars($nome) . '!</p>

<div class="alert ' . $statusInfo['class'] . '">
    ' . $statusInfo['message'] . '
</div>

<div class="info-box">
    <strong>Número do Pedido:</strong> #' . $pedido_id . '<br>
    <strong>Novo Status:</strong> ' . ucfirst(str_replace('_', ' ', $status)) . '<br>
    <strong>Atualizado em:</strong> ' . date('d/m/Y H:i') . '
</div>';

if (!empty($observacao)) {
    $content .= '
<div style="margin: 20px 0; padding: 15px; background: #f9f9f9; border-radius: 4px;">
    <strong>Observação:</strong><br>
    <p style="margin-top: 10px; color: #666;">' . nl2br(htmlspecialchars($observacao)) . '</p>
</div>';
}

if (!empty($codigo_rastreio)) {
    $content .= '
<div style="margin: 20px 0; padding: 15px; background: #fff3cd; border-left: 4px solid #ffc107; border-radius: 4px;">
    <strong>Código de Rastreamento:</strong><br>
    <code style="font-size: 14px; color: #856404;">' . htmlspecialchars($codigo_rastreio) . '</code>
</div>';
}

$content .= '
<p>Você pode acompanhar todos os detalhes do seu pedido clicando no botão abaixo:</p>

<a href="' . $url_pedido . '" class="button">Ver Detalhes do Pedido</a>

<div class="divider"></div>

<p style="color: #666;">Agradecemos por sua compra e estamos sempre à disposição!</p>
';

include __DIR__ . '/base.php';
?>
