<?php
$content = '
<h2>Recuperação de Senha</h2>

<p>Olá, ' . htmlspecialchars($nome) . '!</p>

<p>Recebemos uma solicitação para redefinir a senha da sua conta. Se você não fez esta solicitação, pode ignorar este email com segurança.</p>

<div class="alert alert-info">
    <strong>Atenção:</strong> Este link expira em <strong>' . ($expira_em ?? '30 minutos') . '</strong>.
</div>

<p>Para criar uma nova senha, clique no botão abaixo:</p>

<a href="' . $url_reset . '" class="button">Redefinir Senha</a>

<div class="divider"></div>

<p style="font-size: 14px; color: #999;">Se o botão acima não funcionar, copie e cole o seguinte link no seu navegador:</p>
<p style="font-size: 12px; word-break: break-all; color: #666;">' . htmlspecialchars($url_reset) . '</p>

<div class="alert alert-warning" style="margin-top: 30px;">
    <strong>Dica de Segurança:</strong> Nunca compartilhe sua senha com ninguém. Nossa equipe nunca pedirá sua senha por email ou telefone.
</div>
';

include __DIR__ . '/base.php';
?>
