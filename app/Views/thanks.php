<?php
$pageTitle = 'Voto registrado';
ob_start();
?>
<section class="panel panel-narrow" role="status">
    <p class="eyebrow">Simulação concluída</p>
    <h1>Voto computado</h1>
    <p>O registro fictício foi salvo. Este eleitor não pode votar novamente nesta eleição.</p>
    <a class="button button-primary" href="/?r=login">Voltar ao início</a>
</section>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
