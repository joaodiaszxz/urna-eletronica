<?php
use App\Core\Support;
$pageTitle = 'Votação';
ob_start();
?>
<section class="panel">
    <p class="eyebrow">Eleição fictícia</p>
    <h1>Olá, <?= Support::e($user['name']) ?></h1>
    <p>Digite o número do candidato fictício e confira a escolha antes de confirmar.</p>
    <?php if ($error): ?><p class="alert alert-error" role="alert"><?= Support::e($error) ?></p><?php endif; ?>
    <?php if ($pending): ?>
        <div class="choice" aria-live="polite">
            <h2>Confira seu voto</h2>
            <?php if ($pending['type'] === 'VALIDO'): ?>
                <?php if (!empty($pending['foto'])): ?>
                    <img class="candidate-avatar" src="<?= Support::e($pending['foto']) ?>" alt="Avatar fictício de <?= Support::e($pending['name']) ?>">
                <?php endif; ?>
                <p><strong><?= Support::e((string) $pending['number']) ?> — <?= Support::e($pending['name']) ?></strong></p>
                <p><?= Support::e($pending['party']) ?> (<?= Support::e($pending['sigla']) ?>)</p>
            <?php else: ?>
                <p><strong>Voto <?= $pending['type'] === 'BRANCO' ? 'em branco' : 'nulo' ?></strong></p>
            <?php endif; ?>
            <form method="post" action="/?r=vote/confirm">
                <input type="hidden" name="csrf_token" value="<?= Support::e(Support::csrfToken()) ?>">
                <button class="button button-primary" type="submit">Confirmar voto</button>
            </form>
            <a class="button button-quiet" href="/?r=vote">Corrigir escolha</a>
        </div>
    <?php else: ?>
        <form method="post" action="/?r=vote/select" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?= Support::e(Support::csrfToken()) ?>">
            <label for="number">Número do candidato</label>
            <input id="number" name="number" inputmode="numeric" pattern="[0-9]+" maxlength="5" autocomplete="off" required>
            <button class="button button-primary" type="submit">Pesquisar candidato</button>
        </form>
        <div class="button-row">
            <form method="post" action="/?r=vote/blank">
                <input type="hidden" name="csrf_token" value="<?= Support::e(Support::csrfToken()) ?>">
                <button class="button button-secondary" type="submit">Voto em branco</button>
            </form>
            <form method="post" action="/?r=vote/null">
                <input type="hidden" name="csrf_token" value="<?= Support::e(Support::csrfToken()) ?>">
                <button class="button button-secondary" type="submit">Voto nulo</button>
            </form>
        </div>
    <?php endif; ?>
</section>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
