<?php
$content = '
<h2>Pedido Confirmado!</h2>

<p>Olá, ' . htmlspecialchars($nome) . '!</p>

<p>Seu pedido foi confirmado com sucesso. Abaixo estão os detalhes:</p>

<div class="info-box">
    <strong>Número do Pedido:</strong> #' . $pedido_id . '<br>
    <strong>Data:</strong> ' . date('d/m/Y H:i', strtotime($data_pedido ?? 'now')) . '<br>
    <strong>Status:</strong> ' . ucfirst($status ?? 'Confirmado') . '
</div>

<h3 style="font-size: 18px; margin: 30px 0 15px 0;">Itens do Pedido:</h3>

<table>
    <thead>
        <tr>
            <th>Item</th>
            <th>Quantidade</th>
            <th>Valor</th>
        </tr>
    </thead>
    <tbody>';

if (!empty($itens)) {
    foreach ($itens as $item) {
        $content .= '
        <tr>
            <td>' . htmlspecialchars($item['nome']) . '</td>
            <td>' . $item['quantidade'] . '</td>
            <td>R$ ' . number_format($item['valor'], 2, ',', '.') . '</td>
        </tr>';
    }
}

$content .= '
    </tbody>
</table>

<div class="info-box">
    <strong>Método de Pagamento:</strong> ' . ucfirst($metodo_pagamento ?? 'N/A') . '<br>
    <strong>Valor Total:</strong> <span style="font-size: 20px; color: #4CAF50;">R$ ' . number_format($valor_total ?? 0, 2, ',', '.') . '</span>
</div>

<p>Você pode acompanhar seu pedido clicando no botão abaixo:</p>

<a href="' . $url_pedido . '" class="button">Ver Detalhes do Pedido</a>

<div class="divider"></div>

<p style="color: #666;">Em caso de dúvidas, entre em contato conosco.</p>
';

include __DIR__ . '/base.php';
?>
