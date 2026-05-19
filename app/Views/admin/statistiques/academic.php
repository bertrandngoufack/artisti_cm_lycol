<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .stat-acad { padding-bottom:2rem; }
    .stat-acad .hero-card { background:linear-gradient(135deg,#1d3557 0%,#2a6f97 55%,#52b788 100%); color:#fff; border-radius:24px; padding:2rem 2.2rem; box-shadow:0 24px 60px rgba(29,53,87,.22); margin-bottom:1.4rem; }
    .stat-acad .hero-card .title, .stat-acad .hero-card .subtitle { color:#fff; }
    .stat-acad .hero-eyebrow { background:rgba(255,255,255,.18); border:1px solid rgba(255,255,255,.45); color:#fff; font-weight:700; }
    .stat-acad .kpi-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:.9rem; margin-bottom:1.4rem; }
    @media (max-width:980px) { .stat-acad .kpi-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } }
    @media (max-width:560px) { .stat-acad .kpi-grid { grid-template-columns:1fr; } }
    .stat-acad .kpi-card { background:#fff; border:1px solid rgba(15,23,42,.08); border-radius:20px; padding:1.2rem 1rem; text-align:center; box-shadow:0 8px 24px rgba(29,53,87,.07); position:relative; overflow:hidden; }
    .stat-acad .kpi-card::before { content:''; position:absolute; top:0; left:0; right:0; height:3px; background:linear-gradient(90deg,#2a6f97,#52b788); }
    .stat-acad .kpi-card .kv { font-size:1.7rem; font-weight:800; color:#1d3557; }
    .stat-acad .kpi-card .kl { margin-top:.25rem; font-size:.71rem; letter-spacing:.07em; text-transform:uppercase; color:#7b8794; }
    .stat-acad .kpi-card .ki { font-size:1.2rem; margin-bottom:.3rem; color:#2a6f97; }
    .stat-acad .panel-card { background:#fff; border-radius:20px; border:1px solid rgba(15,23,42,.08); box-shadow:0 14px 34px rgba(15,23,42,.07); overflow:hidden; margin-bottom:1.2rem; }
    .stat-acad .panel-card .card-header { border-bottom:1px solid #f1f5f9; background:#fafafa; }
    .stat-acad .panel-card .card-header-title { font-size:.92rem; font-weight:700; color:#1d3557; }
    .stat-acad .clean-table { width:100%; border-collapse:collapse; font-size:.86rem; }
    .stat-acad .clean-table th { padding:.72rem 1rem; font-size:.68rem; text-transform:uppercase; letter-spacing:.06em; color:#7b8794; border-bottom:2px solid #edf2f7; text-align:left; }
    .stat-acad .clean-table td { padding:.78rem 1rem; border-bottom:1px solid #f0f3f6; }
    .stat-acad .clean-table tr:last-child td { border-bottom:none; }
    .stat-acad .type-pill { display:inline-block; padding:.2rem .55rem; border-radius:999px; font-size:.75rem; font-weight:700; background:#e0f2fe; color:#075985; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$classStats = $stats['classStats'] ?? [];
$subjectStats = $stats['subjectStats'] ?? ['total'=>0,'active'=>0,'items'=>[]];
$examStats = $stats['examStats'] ?? [];
$perfStats = $stats['performanceStats'] ?? [];
$totalClasses = count($classStats);
$totalSubjects = (int) ($subjectStats['total'] ?? count($subjectStats['items'] ?? []));
$totalExams = (int) ($examStats['total'] ?? count($examStats));
$examItems = is_array($examStats) ? (isset($examStats['items']) ? $examStats['items'] : (isset($examStats[0]) ? $examStats : [])) : [];
?>
<div class="stat-acad">
    <section class="hero-card">
        <div class="columns is-vcentered mb-0">
            <div class="column is-8">
                <p class="tag is-medium mb-3 hero-eyebrow">Statistiques / Academique</p>
                <h1 class="title is-3 is-spaced">Statistiques academiques</h1>
                <p class="subtitle is-6 mb-0" style="color:rgba(255,255,255,.88);">Structure des classes, couverture par matieres et suivi des examens selon le programme officiel camerounais.</p>
            </div>
            <div class="column is-4 has-text-right-desktop">
                <div class="buttons is-right">
                    <a href="<?= base_url('admin/statistiques') ?>" class="button is-light">Retour</a>
                    <a href="<?= base_url('admin/statistiques/export/academic') ?>" class="button is-light"><span class="icon"><i class="fas fa-download"></i></span><span>Export CSV</span></a>
                </div>
            </div>
        </div>
    </section>

    <div class="kpi-grid">
        <article class="kpi-card">
            <div class="ki"><i class="fas fa-chalkboard"></i></div>
            <div class="kv"><?= number_format($totalClasses) ?></div>
            <div class="kl">Classes</div>
        </article>
        <article class="kpi-card">
            <div class="ki"><i class="fas fa-book-open"></i></div>
            <div class="kv"><?= number_format($totalSubjects) ?></div>
            <div class="kl">Matieres</div>
        </article>
        <article class="kpi-card">
            <div class="ki"><i class="fas fa-pen-alt"></i></div>
            <div class="kv"><?= number_format($totalExams) ?></div>
            <div class="kl">Examens</div>
        </article>
        <article class="kpi-card">
            <div class="ki"><i class="fas fa-users"></i></div>
            <div class="kv"><?= number_format(array_sum(array_column($classStats, 'total_students'))) ?></div>
            <div class="kl">Total eleves</div>
        </article>
    </div>

    <div class="columns is-variable is-5">
        <div class="column is-8">
            <div class="panel-card">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-info"><i class="fas fa-chalkboard"></i></span>
                        <span>Classes et effectifs</span>
                    </p>
                </header>
                <div style="overflow-x:auto;">
                    <table class="clean-table">
                        <thead>
                            <tr><th>Classe</th><th>Niveau</th><th>Eleves</th><th>Enseignant principal</th></tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($classStats)): ?>
                                <?php foreach (array_slice($classStats, 0, 20) as $cls): ?>
                                <tr>
                                    <td><strong><?= esc($cls['name'] ?? $cls['class_name'] ?? 'N/A') ?></strong></td>
                                    <td><span class="type-pill"><?= esc($cls['level'] ?? $cls['class_level'] ?? 'N/A') ?></span></td>
                                    <td><?= (int) ($cls['total_students'] ?? $cls['student_count'] ?? 0) ?></td>
                                    <td><?= esc($cls['teacher_name'] ?? $cls['main_teacher'] ?? 'N/A') ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="has-text-centered has-text-grey" style="padding:1.5rem;">Aucune donnee disponible.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php if (!empty($examItems)): ?>
            <div class="panel-card">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-primary"><i class="fas fa-pen-alt"></i></span>
                        <span>Examens recents</span>
                    </p>
                </header>
                <div style="overflow-x:auto;">
                    <table class="clean-table">
                        <thead>
                            <tr><th>Examen</th><th>Type</th><th>Classe</th><th>Date</th><th>Statut</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($examItems, 0, 10) as $ex): ?>
                            <tr>
                                <td><?= esc($ex['name'] ?? 'N/A') ?></td>
                                <td><span class="type-pill"><?= esc($ex['exam_type'] ?? 'N/A') ?></span></td>
                                <td><?= esc($ex['class_name'] ?? 'N/A') ?></td>
                                <td><?= !empty($ex['exam_date']) ? date('d/m/Y', strtotime($ex['exam_date'])) : 'N/A' ?></td>
                                <td><span class="tag is-light"><?= esc($ex['status'] ?? 'N/A') ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <div class="column is-4">
            <div class="panel-card mb-4">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-warning"><i class="fas fa-graduation-cap"></i></span>
                        <span>Matieres actives</span>
                    </p>
                </header>
                <div class="card-content p-0">
                    <?php foreach (array_slice($subjectStats['items'] ?? [], 0, 12) as $subj): ?>
                        <div style="padding:.6rem 1rem;border-bottom:1px solid #f0f3f6;font-size:.84rem;display:flex;justify-content:space-between;">
                            <span><?= esc($subj['name'] ?? 'N/A') ?></span>
                            <?php if (!empty($subj['coefficient'])): ?>
                                <span style="font-weight:700;color:#2a6f97;">coeff <?= esc($subj['coefficient']) ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                    <?php if (empty($subjectStats['items'])): ?>
                        <div style="padding:1rem;color:#7b8794;font-size:.82rem;text-align:center;">Aucune matiere.</div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="panel-card">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-link"><i class="fas fa-bolt"></i></span>
                        <span>Liens croisés</span>
                    </p>
                </header>
                <div class="card-content">
                    <div class="buttons" style="flex-direction:column;align-items:stretch;gap:.4rem;">
                        <a href="<?= base_url('admin/examens') ?>" class="button is-small is-light is-fullwidth">Gestion Examens</a>
                        <a href="<?= base_url('admin/etudes/classes') ?>" class="button is-small is-light is-fullwidth">Classes Etudes</a>
                        <a href="<?= base_url('admin/statistiques/grades') ?>" class="button is-small is-light is-fullwidth">Stats Notes</a>
                        <a href="<?= base_url('admin/statistiques') ?>" class="button is-small is-light is-fullwidth">Tableau de bord</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
