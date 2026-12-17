<?php
use App\Core\Support;
$pageTitle = 'Apuração demonstrativa';
ob_start();
?>
<section class="panel">
    <p class="eyebrow">Área administrativa · dados fictícios</p>
    <h1>Apuração demonstrativa</h1>
    <?php if (!$result): ?>
        <p>Nenhuma eleição cadastrada.</p>
    <?php else:
        $total = (int) $result['total_votos'];
        $valid = (int) $result['validos'];
    ?>
        <h2><?= Support::e($result['nome']) ?></h2>
        <p>Status: <?= Support::e($result['status']) ?> · Total de votos: <?= $total ?></p>
        <div class="result-grid">
            <p>Válidos <strong><?= $valid ?></strong></p>
            <p>Brancos <strong><?= (int) $result['brancos'] ?></strong></p>
            <p>Nulos <strong><?= (int) $result['nulos'] ?></strong></p>
        </div>
        <h2>Votos por candidato</h2>
        <div class="table-wrap"><table>
            <thead><tr><th>Número</th><th>Candidato fictício</th><th>Partido</th><th>Votos</th><th>% dos válidos</th></tr></thead>
            <tbody>
            <?php foreach ($result['candidatos'] as $candidate):
                $votes = (int) $candidate['votos'];
                $percentage = $valid > 0 ? number_format($votes * 100 / $valid, 1, ',', '.') : '0,0';
            ?>
                <tr>
                    <td><?= (int) $candidate['numero'] ?></td>
                    <td><?= Support::e($candidate['nome']) ?></td>
                    <td><?= Support::e($candidate['sigla']) ?></td>
                    <td><?= $votes ?></td>
                    <td><?= $percentage ?>%</td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    <?php endif; ?>
</section>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
