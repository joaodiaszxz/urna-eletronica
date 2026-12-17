<?php
use App\Core\Support;
$pageTitle = 'Administração fictícia';
ob_start();
?>
<section class="panel">
    <p class="eyebrow">Administração · dados exclusivamente fictícios</p>
    <h1>Painel administrativo</h1>
    <p>Cadastre e mantenha eleições, partidos e candidatos de demonstração. O banco também protege os vínculos e os números únicos.</p>
    <?php if ($error): ?><p class="alert alert-error" role="alert"><?= Support::e($error) ?></p><?php endif; ?>
    <?php if ($success): ?><p class="alert alert-success" role="status"><?= Support::e($success) ?></p><?php endif; ?>
    <a class="button button-secondary" href="/?r=results">Ver apuração</a>
</section>
<section class="panel">
    <h2>Eleições</h2>
    <form method="post" action="/?r=admin/action" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= Support::e(Support::csrfToken()) ?>">
        <input type="hidden" name="action" value="create-election">
        <label>Nome<input name="name" maxlength="140" required></label>
        <label>Descrição<input name="description" maxlength="2000" required></label>
        <button class="button button-primary" type="submit">Criar eleição</button>
    </form>
    <?php foreach ($elections as $election): ?>
        <form method="post" action="/?r=admin/action" class="record-form">
            <input type="hidden" name="csrf_token" value="<?= Support::e(Support::csrfToken()) ?>">
            <input type="hidden" name="action" value="update-election">
            <input type="hidden" name="id" value="<?= (int) $election['id'] ?>">
            <label>Eleição #<?= (int) $election['id'] ?><input name="name" value="<?= Support::e($election['nome']) ?>" maxlength="140" required></label>
            <label>Descrição<input name="description" value="<?= Support::e($election['descricao']) ?>" maxlength="2000" required></label>
            <label>Status<select name="status"><?php foreach (['RASCUNHO', 'EM_ANDAMENTO', 'ENCERRADA'] as $status): ?>
                <option value="<?= $status ?>" <?= $election['status'] === $status ? 'selected' : '' ?>><?= $status ?></option>
            <?php endforeach; ?></select></label>
            <button class="button button-secondary" type="submit">Atualizar</button>
        </form>
        <form method="post" action="/?r=admin/action" class="inline-form">
            <input type="hidden" name="csrf_token" value="<?= Support::e(Support::csrfToken()) ?>">
            <input type="hidden" name="action" value="delete-election">
            <input type="hidden" name="id" value="<?= (int) $election['id'] ?>">
            <button class="button button-danger" type="submit">Excluir eleição</button>
        </form>
    <?php endforeach; ?>
</section>
<section class="panel">
    <h2>Partidos fictícios</h2>
    <form method="post" action="/?r=admin/action" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= Support::e(Support::csrfToken()) ?>">
        <input type="hidden" name="action" value="create-party">
        <label>Nome<input name="name" maxlength="120" required></label>
        <label>Sigla<input name="acronym" maxlength="12" required></label>
        <label>Número<input name="number" type="number" min="1" required></label>
        <button class="button button-primary" type="submit">Criar partido</button>
    </form>
    <?php foreach ($parties as $party): ?>
        <form method="post" action="/?r=admin/action" class="record-form">
            <input type="hidden" name="csrf_token" value="<?= Support::e(Support::csrfToken()) ?>">
            <input type="hidden" name="action" value="update-party"><input type="hidden" name="id" value="<?= (int) $party['id'] ?>">
            <label>Nome<input name="name" value="<?= Support::e($party['nome']) ?>" maxlength="120" required></label>
            <label>Sigla<input name="acronym" value="<?= Support::e($party['sigla']) ?>" maxlength="12" required></label>
            <label>Número<input name="number" type="number" min="1" value="<?= (int) $party['numero'] ?>" required></label>
            <button class="button button-secondary" type="submit">Atualizar</button>
        </form>
        <form method="post" action="/?r=admin/action" class="inline-form">
            <input type="hidden" name="csrf_token" value="<?= Support::e(Support::csrfToken()) ?>">
            <input type="hidden" name="action" value="delete-party"><input type="hidden" name="id" value="<?= (int) $party['id'] ?>">
            <button class="button button-danger" type="submit">Excluir partido</button>
        </form>
    <?php endforeach; ?>
</section>
<section class="panel">
    <h2>Candidatos fictícios</h2>
    <form method="post" action="/?r=admin/action" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= Support::e(Support::csrfToken()) ?>">
        <input type="hidden" name="action" value="create-candidate">
        <label>Nome<input name="name" maxlength="120" required></label>
        <label>Número<input name="number" type="number" min="1" required></label>
        <label>Cargo<input name="cargo" maxlength="80" required></label>
        <label>Avatar fictício<select name="foto">
            <option value="">Sem avatar</option>
            <option value="/assets/avatars/ana.svg">Avatar azul</option>
            <option value="/assets/avatars/bruno.svg">Avatar verde</option>
        </select></label>
        <label>Partido<select name="party_id" required><?php foreach ($parties as $party): ?>
            <option value="<?= (int) $party['id'] ?>"><?= Support::e($party['sigla']) ?> — <?= Support::e($party['nome']) ?></option>
        <?php endforeach; ?></select></label>
        <label>Eleição<select name="election_id" required><?php foreach ($elections as $election): ?>
            <option value="<?= (int) $election['id'] ?>"><?= Support::e($election['nome']) ?></option>
        <?php endforeach; ?></select></label>
        <button class="button button-primary" type="submit">Criar candidato</button>
    </form>
    <?php foreach ($candidates as $candidate): ?>
        <form method="post" action="/?r=admin/action" class="record-form">
            <input type="hidden" name="csrf_token" value="<?= Support::e(Support::csrfToken()) ?>">
            <input type="hidden" name="action" value="update-candidate"><input type="hidden" name="id" value="<?= (int) $candidate['id'] ?>">
            <label>Nome<input name="name" value="<?= Support::e($candidate['nome']) ?>" maxlength="120" required></label>
            <label>Número<input name="number" type="number" min="1" value="<?= (int) $candidate['numero'] ?>" required></label>
            <label>Cargo<input name="cargo" value="<?= Support::e($candidate['cargo']) ?>" maxlength="80" required></label>
            <label>Avatar fictício<select name="foto">
                <option value="" <?= empty($candidate['foto']) ? 'selected' : '' ?>>Sem avatar</option>
                <option value="/assets/avatars/ana.svg" <?= $candidate['foto'] === '/assets/avatars/ana.svg' ? 'selected' : '' ?>>Avatar azul</option>
                <option value="/assets/avatars/bruno.svg" <?= $candidate['foto'] === '/assets/avatars/bruno.svg' ? 'selected' : '' ?>>Avatar verde</option>
            </select></label>
            <label>Partido<select name="party_id"><?php foreach ($parties as $party): ?>
                <option value="<?= (int) $party['id'] ?>" <?= (int) $candidate['partido_id'] === (int) $party['id'] ? 'selected' : '' ?>><?= Support::e($party['sigla']) ?></option>
            <?php endforeach; ?></select></label>
            <label>Eleição<select name="election_id"><?php foreach ($elections as $election): ?>
                <option value="<?= (int) $election['id'] ?>" <?= (int) $candidate['eleicao_id'] === (int) $election['id'] ? 'selected' : '' ?>><?= Support::e($election['nome']) ?></option>
            <?php endforeach; ?></select></label>
            <button class="button button-secondary" type="submit">Atualizar</button>
        </form>
        <form method="post" action="/?r=admin/action" class="inline-form">
            <input type="hidden" name="csrf_token" value="<?= Support::e(Support::csrfToken()) ?>">
            <input type="hidden" name="action" value="delete-candidate"><input type="hidden" name="id" value="<?= (int) $candidate['id'] ?>">
            <button class="button button-danger" type="submit">Excluir candidato</button>
        </form>
    <?php endforeach; ?>
</section>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
