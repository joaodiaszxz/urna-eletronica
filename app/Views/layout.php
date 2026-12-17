<?php
use App\Core\Support;
$pageTitle = $pageTitle ?? 'Simulador didático';
$user = $_SESSION['user'] ?? null;
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#102a43">
    <title><?= Support::e($pageTitle) ?> | Simulador didático</title>
    <link rel="stylesheet" href="/assets/app.css">
</head>
<body>
<header class="site-header">
    <a class="brand" href="/?r=login">Urna didática</a>
    <span class="notice">Simulação educacional — dados fictícios</span>
    <?php if ($user): ?>
        <form method="post" action="/?r=logout">
            <input type="hidden" name="csrf_token" value="<?= Support::e(Support::csrfToken()) ?>">
            <button class="button button-quiet" type="submit">Sair</button>
        </form>
    <?php endif; ?>
</header>
<main class="container">
    <?php if ($message = Support::takeFlash('success')): ?>
        <p class="alert alert-success" role="status"><?= Support::e($message) ?></p>
    <?php endif; ?>
    <?= $content ?>
</main>
<footer class="site-footer">Projeto escolar fictício. Não use dados reais.</footer>
</body>
</html>
