<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .st-shell{display:flex;flex-direction:column;gap:1.2rem;margin-bottom:2rem}
    .st-hero{background:linear-gradient(135deg,#1f6f5c 0%,#2a9d8f 58%,#55c3b6 100%);border-radius:18px;box-shadow:0 18px 42px rgba(31,111,92,.26);color:#fff;padding:1.9rem 2.1rem 1.6rem;position:relative;overflow:hidden}
    .st-hero::before{content:'';position:absolute;top:-70px;right:-55px;width:280px;height:280px;border-radius:50%;background:rgba(255,255,255,.06)}
    .st-hero::after{content:'';position:absolute;bottom:-70px;left:-35px;width:220px;height:220px;border-radius:50%;background:rgba(255,255,255,.04)}
    .st-hero .eyebrow{font-size:.68rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;opacity:.78;margin-bottom:.5rem}
    .st-hero .htitle{font-size:1.72rem;font-weight:800;line-height:1.25;margin:0 0 .45rem;color:#fff}
    .st-hero .hsubtitle{font-size:.87rem;line-height:1.6;margin:0;color:rgba(255,255,255,.88);max-width:50rem}

    .st-card{background:#fff;border-radius:14px;box-shadow:0 2px 14px rgba(0,0,0,.06);overflow:hidden}
    .st-card-hdr{padding:.9rem 1.2rem;border-bottom:1px solid #f1f1f1;background:#f5fffc;display:flex;justify-content:space-between;align-items:center}
    .st-card-title{font-size:.92rem;font-weight:700;color:#363636;display:flex;gap:.5rem;align-items:center}
    .st-card-title .b{width:28px;height:28px;border-radius:7px;background:linear-gradient(135deg,#1f6f5c,#2a9d8f);display:flex;align-items:center;justify-content:center;color:#fff;font-size:.75rem}
    .st-card-body{padding:1.15rem}

    .kpi-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:.9rem}
    @media(max-width:980px){.kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr));}}
    @media(max-width:620px){.kpi-grid{grid-template-columns:1fr;}}
    .kpi{border:1px solid #e8f2ef;background:linear-gradient(180deg,#ffffff 0%,#f7fffc 100%);border-radius:12px;padding:.9rem .95rem}
    .kpi .k{font-size:.68rem;text-transform:uppercase;letter-spacing:.08em;color:#7b7b7b;font-weight:700}
    .kpi .v{font-size:1.26rem;font-weight:800;color:#1f6f5c;line-height:1.1;margin-top:.35rem}

    .chart-box{position:relative;min-height:300px}
    .chart-box.is-small{min-height:250px}

    .pro-table{width:100%;border-collapse:collapse}
    .pro-table thead th{padding:.7rem .9rem;font-size:.69rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#888;border-bottom:2px solid #f1f1f1;white-space:nowrap}
    .pro-table tbody td{padding:.82rem .9rem;font-size:.87rem;border-bottom:1px solid #f4f4f4;vertical-align:middle}
    .pro-table tbody tr:hover td{background:#f0fffb}
    .pro-table tbody tr:last-child td{border-bottom:none}

    .label{font-size:.74rem;text-transform:uppercase;letter-spacing:.04em;color:#6d6d6d}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$selectedAcademicYear = $selected_academic_year ?? ($stats['academicYear'] ?? ($current_academic_year ?? ''));
$topClasses = $stats['topClasses'] ?? [];
$topStudents = $stats['topStudents'] ?? [];
$bestClass = $stats['bestClass'] ?? null;
?>

<div class="st-shell">
    <nav class="breadcrumb" aria-label="breadcrumbs">
        <ul>
            <li><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
            <li><a href="<?= base_url('admin/examens') ?>">Examens</a></li>
            <li class="is-active"><a href="#" aria-current="page">Statistiques</a></li>
        </ul>
    </nav>

    <section class="st-hero">
        <div class="columns is-vcentered is-variable is-5">
            <div class="column is-8">
                <p class="eyebrow"><i class="fas fa-chart-line" style="margin-right:6px;"></i>Pilotage Académique</p>
                <h1 class="htitle">Statistiques des Examens</h1>
                <p class="hsubtitle">Vue analytique consolidée des performances par matière, classe et genre, avec interprétation orientée suivi pédagogique.</p>
            </div>
            <div class="column is-4 has-text-right-desktop">
                <span class="tag is-light" style="border-radius:20px;font-weight:700;">Année <?= esc($selectedAcademicYear) ?></span>
            </div>
        </div>
    </section>

    <div class="st-card">
        <div class="st-card-hdr"><div class="st-card-title"><span class="b"><i class="fas fa-filter"></i></span>Filtres et Exports</div></div>
        <div class="st-card-body">
            <form method="get" action="<?= base_url('admin/examens/statistics') ?>">
                <div class="columns is-variable is-4 is-vcentered">
                    <div class="column is-4">
                        <label class="label">Année académique</label>
                        <div class="select is-fullwidth">
                            <select name="academic_year">
                                <?php foreach (($available_academic_years ?? []) as $year): ?>
                                    <option value="<?= esc($year) ?>" <?= $year === $selectedAcademicYear ? 'selected' : '' ?>><?= esc($year) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="column is-8">
                        <div class="buttons" style="margin-top:1.35rem;">
                            <button type="submit" class="button is-primary">Actualiser</button>
                            <a href="<?= base_url('admin/examens/statistics?academic_year=' . urlencode($current_academic_year ?? $selectedAcademicYear)) ?>" class="button is-light">Année courante</a>
                            <a href="<?= base_url('admin/examens/statistics/export?format=pdf&academic_year=' . urlencode($selectedAcademicYear)) ?>" class="button is-danger is-light">PDF</a>
                            <a href="<?= base_url('admin/examens/statistics/export?format=excel&academic_year=' . urlencode($selectedAcademicYear)) ?>" class="button is-success is-light">Excel</a>
                            <a href="<?= base_url('admin/examens/statistics/export?format=csv&academic_year=' . urlencode($selectedAcademicYear)) ?>" class="button is-info is-light">CSV</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="kpi-grid">
        <div class="kpi"><div class="k">Moyenne Générale</div><div class="v"><?= number_format((float) ($stats['averageScores']['overall'] ?? 0), 2) ?>/20</div></div>
        <div class="kpi"><div class="k">Taux de Réussite</div><div class="v"><?= number_format((float) ($stats['passRates']['overall'] ?? 0), 1) ?>%</div></div>
        <div class="kpi"><div class="k">Examens Planifiés</div><div class="v"><?= number_format((int) ($stats['totalExams'] ?? 0), 0, ',', ' ') ?></div></div>
        <div class="kpi"><div class="k">Examens Terminés</div><div class="v"><?= number_format((int) ($stats['completedExams'] ?? 0), 0, ',', ' ') ?></div></div>
    </div>

    <div class="columns is-variable is-4">
        <div class="column is-8">
            <div class="st-card">
                <div class="st-card-hdr"><div class="st-card-title"><span class="b"><i class="fas fa-wave-square"></i></span>Tendance des Performances</div></div>
                <div class="st-card-body"><div class="chart-box"><canvas id="trendChart"></canvas></div></div>
            </div>
        </div>
        <div class="column is-4">
            <div class="st-card">
                <div class="st-card-hdr"><div class="st-card-title"><span class="b"><i class="fas fa-bullseye"></i></span>Lecture Rapide</div></div>
                <div class="st-card-body content" style="font-size:.92rem;">
                    <?php if ($bestClass): ?>
                        <p><strong>Meilleure classe :</strong> <?= esc($bestClass['class_name']) ?></p>
                        <p><strong>Moyenne :</strong> <?= number_format((float) $bestClass['average_score'], 2) ?>/20</p>
                        <p><strong>Réussite :</strong> <?= number_format((float) $bestClass['pass_rate'], 1) ?>%</p>
                    <?php else: ?>
                        <p>Aucune classe dominante sur cette période.</p>
                    <?php endif; ?>
                    <p><strong>Orientation :</strong> <?= (float) ($stats['passRates']['overall'] ?? 0) >= 50 ? 'Maintenir les classes en difficulté sous surveillance ciblée.' : 'Renforcer immédiatement le suivi des classes et matières faibles.' ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="columns is-variable is-4">
        <div class="column is-4">
            <div class="st-card">
                <div class="st-card-hdr"><div class="st-card-title"><span class="b"><i class="fas fa-school"></i></span>Réussite par Classe</div></div>
                <div class="st-card-body"><div class="chart-box is-small"><canvas id="classPassChart"></canvas></div></div>
            </div>
        </div>
        <div class="column is-4">
            <div class="st-card">
                <div class="st-card-hdr"><div class="st-card-title"><span class="b"><i class="fas fa-venus-mars"></i></span>Performance par Genre</div></div>
                <div class="st-card-body"><div class="chart-box is-small"><canvas id="genderChart"></canvas></div></div>
            </div>
        </div>
        <div class="column is-4">
            <div class="st-card">
                <div class="st-card-hdr"><div class="st-card-title"><span class="b"><i class="fas fa-book"></i></span>Moyenne par Matière</div></div>
                <div class="st-card-body"><div class="chart-box is-small"><canvas id="subjectChart"></canvas></div></div>
            </div>
        </div>
    </div>

    <div class="columns is-variable is-4">
        <div class="column is-6">
            <div class="st-card">
                <div class="st-card-hdr"><div class="st-card-title"><span class="b"><i class="fas fa-trophy"></i></span>Top Classes</div></div>
                <div style="overflow-x:auto;">
                    <table class="pro-table">
                        <thead><tr><th>Rang</th><th>Classe</th><th>Moyenne</th><th>Réussite</th></tr></thead>
                        <tbody>
                            <?php if (!empty($topClasses)): ?>
                                <?php foreach ($topClasses as $index => $class): ?>
                                    <tr>
                                        <td><span class="tag is-link is-light"><?= $index + 1 ?></span></td>
                                        <td><strong><?= esc($class['class_name']) ?></strong></td>
                                        <td><?= number_format((float) $class['average_score'], 2) ?>/20</td>
                                        <td><?= number_format((float) $class['pass_rate'], 1) ?>%</td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="has-text-centered has-text-grey">Aucune donnée disponible.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="column is-6">
            <div class="st-card">
                <div class="st-card-hdr"><div class="st-card-title"><span class="b"><i class="fas fa-user-graduate"></i></span>Top Élèves</div></div>
                <div style="overflow-x:auto;">
                    <table class="pro-table">
                        <thead><tr><th>Rang</th><th>Élève</th><th>Classe</th><th>Moyenne</th></tr></thead>
                        <tbody>
                            <?php if (!empty($topStudents)): ?>
                                <?php foreach ($topStudents as $index => $student): ?>
                                    <tr>
                                        <td><span class="tag is-primary is-light"><?= $index + 1 ?></span></td>
                                        <td><?= esc(trim(($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? ''))) ?></td>
                                        <td><?= esc($student['class_name'] ?? 'N/A') ?></td>
                                        <td><?= number_format((float) $student['average_score'], 2) ?>/20</td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="has-text-centered has-text-grey">Aucune donnée disponible.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const palette = ['#1f6f5c', '#2a9d8f', '#55c3b6', '#f4a261', '#e76f51', '#6d597a', '#3a86ff', '#264653'];

    const trendCtx = document.getElementById('trendChart');
    if (trendCtx) {
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: <?= json_encode($chartData['performanceTrendChart']['labels'] ?? [], JSON_UNESCAPED_UNICODE) ?>,
                datasets: [{
                    label: 'Moyenne (/20)',
                    data: <?= json_encode($chartData['performanceTrendChart']['averages'] ?? []) ?>,
                    borderColor: '#1f6f5c',
                    backgroundColor: 'rgba(31,111,92,.14)',
                    fill: true,
                    tension: .35
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: true } },
                scales: { y: { beginAtZero: true, max: 20 } }
            }
        });
    }

    const classCtx = document.getElementById('classPassChart');
    if (classCtx) {
        new Chart(classCtx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($chartData['passRatesChart']['labels'] ?? [], JSON_UNESCAPED_UNICODE) ?>,
                datasets: [{
                    label: 'Réussite %',
                    data: <?= json_encode($chartData['passRatesChart']['data'] ?? []) ?>,
                    backgroundColor: palette.slice(0, 6),
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, max: 100 } }
            }
        });
    }

    const genderCtx = document.getElementById('genderChart');
    if (genderCtx) {
        new Chart(genderCtx, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode($chartData['genderChart']['labels'] ?? [], JSON_UNESCAPED_UNICODE) ?>,
                datasets: [{
                    data: <?= json_encode($chartData['genderChart']['data'] ?? []) ?>,
                    backgroundColor: ['#1f6f5c', '#e76f51', '#81c3d7'],
                    borderColor: '#fff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    }

    const subjectCtx = document.getElementById('subjectChart');
    if (subjectCtx) {
        new Chart(subjectCtx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($chartData['averageScoresChart']['labels'] ?? [], JSON_UNESCAPED_UNICODE) ?>,
                datasets: [{
                    label: 'Moyenne (/20)',
                    data: <?= json_encode($chartData['averageScoresChart']['data'] ?? []) ?>,
                    backgroundColor: palette,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, max: 20 } }
            }
        });
    }
});
</script>

<?= $this->endSection() ?>
