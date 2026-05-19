<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .stat-grades { padding-bottom:2rem; }
    .stat-grades .hero-card {
        background: linear-gradient(135deg, #1d3557 0%, #2a6f97 55%, #52b788 100%);
        color: #fff; border-radius: 24px; padding: 2rem 2.2rem;
        box-shadow: 0 24px 60px rgba(29,53,87,.22); margin-bottom: 1.4rem;
    }
    .stat-grades .hero-card .title, .stat-grades .hero-card .subtitle { color: #fff; }
    .stat-grades .hero-eyebrow { background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.45); color: #fff; font-weight: 700; }
    .stat-grades .kpi-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:.9rem; margin-bottom:1.4rem; }
    @media (max-width:980px) { .stat-grades .kpi-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } }
    @media (max-width:560px) { .stat-grades .kpi-grid { grid-template-columns:1fr; } }
    .stat-grades .kpi-card { background:#fff; border:1px solid rgba(15,23,42,.08); border-radius:20px; padding:1.2rem 1rem; text-align:center; box-shadow:0 8px 24px rgba(29,53,87,.07); position:relative; overflow:hidden; }
    .stat-grades .kpi-card::before { content:''; position:absolute; top:0; left:0; right:0; height:3px; background:linear-gradient(90deg,#2a6f97,#52b788); }
    .stat-grades .kpi-card .kv { font-size:1.7rem; font-weight:800; color:#1d3557; }
    .stat-grades .kpi-card .kl { margin-top:.25rem; font-size:.71rem; letter-spacing:.07em; text-transform:uppercase; color:#7b8794; }
    .stat-grades .kpi-card .ki { font-size:1.2rem; margin-bottom:.3rem; color:#2a6f97; }
    .stat-grades .panel-card { background:#fff; border-radius:20px; border:1px solid rgba(15,23,42,.08); box-shadow:0 14px 34px rgba(15,23,42,.07); overflow:hidden; margin-bottom:1.2rem; }
    .stat-grades .panel-card .card-header { border-bottom:1px solid #f1f5f9; background:#fafafa; }
    .stat-grades .panel-card .card-header-title { font-size:.92rem; font-weight:700; color:#1d3557; }
    .stat-grades .clean-table { width:100%; border-collapse:collapse; font-size:.86rem; }
    .stat-grades .clean-table th { padding:.72rem 1rem; font-size:.68rem; text-transform:uppercase; letter-spacing:.06em; color:#7b8794; border-bottom:2px solid #edf2f7; text-align:left; }
    .stat-grades .clean-table td { padding:.78rem 1rem; border-bottom:1px solid #f0f3f6; }
    .stat-grades .clean-table tr:last-child td { border-bottom:none; }
    .stat-grades .grade-pill { display:inline-block; padding:.2rem .55rem; border-radius:999px; font-size:.75rem; font-weight:700; }
    .stat-grades .grade-good { background:#dcfce7; color:#166534; }
    .stat-grades .grade-med  { background:#fef9c3; color:#92400e; }
    .stat-grades .grade-low  { background:#fee2e2; color:#991b1b; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php
$avgScores   = $stats['averageScores'] ?? [];
$passRates   = $stats['passRates'] ?? [];
$topStudents = $stats['topStudents'] ?? [];
$totalNotes  = (int) ($avgScores['total'] ?? 0);
$avgGlobal   = (float) ($avgScores['average'] ?? 0);
$totalPass   = (int) ($passRates['passing'] ?? 0);
$totalFail   = (int) ($passRates['failing'] ?? 0);
$passRate    = $totalNotes > 0 ? round(($totalPass / max($totalNotes, 1)) * 100, 1) : 0;
$topList     = $topStudents['students'] ?? (is_array($topStudents) && isset($topStudents[0]) ? $topStudents : []);
?>
<div class="stat-grades">
    <section class="hero-card">
        <div class="columns is-vcentered mb-0">
            <div class="column is-8">
                <p class="tag is-medium mb-3 hero-eyebrow">Statistiques / Notes</p>
                <h1 class="title is-3 is-spaced">Analyse des notes</h1>
                <p class="subtitle is-6 mb-0" style="color:rgba(255,255,255,.88);">Performances academiques, taux de reussite et distribution des notes pour le pilotage pedagogique.</p>
            </div>
            <div class="column is-4 has-text-right-desktop">
                <div class="buttons is-right">
                    <a href="<?= base_url('admin/statistiques') ?>" class="button is-light">Retour</a>
                    <a href="<?= base_url('admin/statistiques/export/grades') ?>" class="button is-light">
                        <span class="icon"><i class="fas fa-download"></i></span><span>Exporter CSV</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div class="kpi-grid">
        <article class="kpi-card">
            <div class="ki"><i class="fas fa-list-ol"></i></div>
            <div class="kv"><?= number_format($totalNotes) ?></div>
            <div class="kl">Notes enregistrees</div>
        </article>
        <article class="kpi-card">
            <div class="ki"><i class="fas fa-chart-line"></i></div>
            <div class="kv"><?= number_format($avgGlobal, 1) ?>/20</div>
            <div class="kl">Moyenne globale</div>
        </article>
        <article class="kpi-card">
            <div class="ki"><i class="fas fa-check-circle"></i></div>
            <div class="kv"><?= number_format($totalPass) ?></div>
            <div class="kl">Eleves admis (>=10)</div>
        </article>
        <article class="kpi-card">
            <div class="ki"><i class="fas fa-trophy"></i></div>
            <div class="kv"><?= number_format($passRate, 1) ?>%</div>
            <div class="kl">Taux de reussite</div>
        </article>
    </div>

    <div class="columns is-variable is-5">
        <div class="column is-8">
            <div class="panel-card">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-info"><i class="fas fa-chart-pie"></i></span>
                        <span>Repartition reussite / echec</span>
                    </p>
                </header>
                <div style="padding:1.2rem;display:grid;grid-template-columns:1fr 1fr;gap:1rem;align-items:center;">
                    <div style="max-height:220px;"><canvas id="passRateChart"></canvas></div>
                    <div style="display:flex;flex-direction:column;gap:.5rem;">
                        <div class="grade-pill grade-good" style="font-size:.92rem;padding:.45rem .85rem;">Admis: <?= number_format($totalPass) ?> (<?= number_format($passRate,1) ?>%)</div>
                        <div class="grade-pill grade-low" style="font-size:.92rem;padding:.45rem .85rem;">Echec: <?= number_format($totalFail) ?> (<?= number_format(100-$passRate,1) ?>%)</div>
                        <div style="margin-top:.5rem;font-size:.78rem;color:#7b8794;">Seuil de reussite: 10/20 (systeme educatif camerounais)</div>
                    </div>
                </div>
            </div>

            <div class="panel-card">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-primary"><i class="fas fa-medal"></i></span>
                        <span>Meilleurs eleves</span>
                    </p>
                </header>
                <div style="overflow-x:auto;">
                    <table class="clean-table">
                        <thead>
                            <tr><th>#</th><th>Eleve</th><th>Classe</th><th>Moyenne</th><th>Performance</th></tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($topList)): ?>
                                <?php foreach ($topList as $i => $s): ?>
                                <?php
                                $avg = (float) ($s['average'] ?? $s['avg_marks'] ?? $s['marks_obtained'] ?? 0);
                                $pClass = $avg >= 15 ? 'grade-good' : ($avg >= 10 ? 'grade-med' : 'grade-low');
                                ?>
                                <tr>
                                    <td><strong><?= $i+1 ?></strong></td>
                                    <td><?= esc(($s['first_name'] ?? '') . ' ' . ($s['last_name'] ?? ($s['student_name'] ?? 'N/A'))) ?></td>
                                    <td><?= esc($s['class_name'] ?? 'N/A') ?></td>
                                    <td><strong><?= number_format($avg, 1) ?>/20</strong></td>
                                    <td><span class="grade-pill <?= $pClass ?>"><?= $avg >= 15 ? 'Excellent' : ($avg >= 10 ? 'Bien' : 'A consolider') ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="has-text-centered has-text-grey" style="padding:1.5rem;">Aucune donnee disponible.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="column is-4">
            <div class="panel-card mb-4">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-link"><i class="fas fa-bolt"></i></span>
                        <span>Actions rapides</span>
                    </p>
                </header>
                <div class="card-content">
                    <div class="buttons" style="flex-direction:column;align-items:stretch;gap:.4rem;">
                        <a href="<?= base_url('admin/statistiques/academic') ?>" class="button is-small is-light is-fullwidth">Stats Academiques</a>
                        <a href="<?= base_url('admin/examens') ?>" class="button is-small is-light is-fullwidth">Gestion Examens</a>
                        <a href="<?= base_url('admin/statistiques/export/grades') ?>" class="button is-small is-light is-fullwidth">Exporter CSV notes</a>
                        <a href="<?= base_url('admin/statistiques') ?>" class="button is-small is-light is-fullwidth">Tableau de bord stats</a>
                    </div>
                </div>
            </div>

            <div class="panel-card">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-warning"><i class="fas fa-info-circle"></i></span>
                        <span>Referentiel camerounais</span>
                    </p>
                </header>
                <div class="card-content" style="font-size:.82rem;color:#6b7280;line-height:1.7;">
                    <ul style="margin:0;padding-left:1rem;">
                        <li>Seuil de reussite: <strong>10/20</strong></li>
                        <li>Mention TB: &ge; 16/20</li>
                        <li>Mention B: 14 - 15.99</li>
                        <li>Mention AB: 12 - 13.99</li>
                        <li>Mention P: 10 - 11.99</li>
                        <li>Redoublement: &lt; 10/20</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
new Chart(document.getElementById('passRateChart'), {
    type: 'doughnut',
    data: {
        labels: ['Admis', 'Echec'],
        datasets: [{ data: [<?= $totalPass ?>, <?= $totalFail ?>], backgroundColor: ['#22c55e', '#ef4444'], borderWidth: 0 }]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
});
</script>
<?= $this->endSection() ?>
