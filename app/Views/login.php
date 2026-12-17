<?php
use App\Core\Support;
$pageTitle = 'Identificação';
$error = Support::takeFlash('error');
ob_start();
?>
<section class="panel panel-narrow">
    <p class="eyebrow">Projeto escolar · demonstração</p>
    <h1>Identificação</h1>
    <p>Entre usando uma credencial fictícia disponibilizada para a demonstração.</p>
    <?php if ($error): ?><p class="alert alert-error" role="alert"><?= Support::e($error) ?></p><?php endif; ?>
    <form method="post" action="/?r=login" class="form-stack">
        <input type="hidden" name="csrf_token" value="<?= Support::e(Support::csrfToken()) ?>">
        <label for="identifier">Identificador fictício ou e-mail administrativo</label>
        <input id="identifier" name="identifier" autocomplete="username" maxlength="190" required>
        <label for="password">Senha de demonstração</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
        <button class="button button-primary" type="submit">Continuar</button>
    </form>
    <p class="hint">Eleitores de exemplo: ELEITOR001 e ELEITOR002. Senha local do seed: password. ELEITOR003 está bloqueado. Administração: admin@exemplo.invalid / password.</p>
</section>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
