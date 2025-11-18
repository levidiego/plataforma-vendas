<?php
$content = '
<h2>Bem-vindo(a), ' . htmlspecialchars($nome) . '!</h2>

<p>Ficamos muito felizes em ter você conosco! Sua conta foi criada com sucesso e você já pode aproveitar todos os nossos produtos e serviços.</p>

<div class="info-box">
    <strong>Email:</strong> ' . htmlspecialchars($email) . '<br>
    <strong>Data de cadastro:</strong> ' . date('d/m/Y H:i') . '
</div>

<p>Para começar, acesse sua conta clicando no botão abaixo:</p>

<a href="' . $url_login . '" class="button">Acessar Minha Conta</a>

<div class="divider"></div>

<h3 style="font-size: 16px; margin-bottom: 15px;">O que você pode fazer:</h3>

<ul style="padding-left: 20px; color: #666;">
    <li style="margin-bottom: 10px;">Navegar pelos nossos produtos e serviços</li>
    <li style="margin-bottom: 10px;">Fazer pedidos de forma rápida e segura</li>
    <li style="margin-bottom: 10px;">Acompanhar seus pedidos em tempo real</li>
    <li style="margin-bottom: 10px;">Gerenciar suas informações pessoais</li>
</ul>

<p style="margin-top: 20px;">Se tiver alguma dúvida, nossa equipe está à disposição para ajudar!</p>
';

include __DIR__ . '/base.php';
?>
