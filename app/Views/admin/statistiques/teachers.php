<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .stat-teachers { padding-bottom:2rem; }
    .stat-teachers .hero-card {
        background: linear-gradient(135deg, #1d3557 0%, #2a6f97 55%, #52b788 100%);
        color: #fff; border-radius: 24px; padding: 2rem 2.2rem;
        box-shadow: 0 24px 60px rgba(29,53,87,.22); margin-bottom: 1.4rem;
    }
    .stat-teachers .hero-card .title, .stat-teachers .hero-card .subtitle { color: #fff; }
    .stat-teachers .hero-eyebrow { background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.45); color: #fff; font-weight: 700; }
    .stat-teachers .kpi-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:.9rem; margin-bottom:1.4rem; }
    @media (max-width:700px) { .stat-teachers .kpi-grid { grid-template-columns:1fr; } }
    .stat-teachers .kpi-card { background:#fff; border:1px solid rgba(15,23,42,.08); border-radius:20px; padding:1.2rem 1rem; text-align:center; box-shadow:0 8px 24px rgba(29,53,87,.07); position:relative; overflow:hidden; }
    .stat-teachers .kpi-card::before { content:''; position:absolute; top:0; left:0; right:0; height:3px; background:linear-gradient(90deg,#2a6f97,#52b788); }
    .stat-teachers .kpi-card .kv { font-size:1.7rem; font-weight:800; color:#1d3557; }
    .stat-teachers .kpi-card .kl { margin-top:.25rem; font-size:.71rem; letter-spacing:.07em; text-transform:uppercase; color:#7b8794; }
    .stat-teachers .kpi-card .ki { font-size:1.2rem; margin-bottom:.3rem; color:#2a6f97; }
    .stat-teachers .panel-card { background:#fff; border-radius:20px; border:1px solid rgba(15,23,42,.08); box-shadow:0 14px 34px rgba(15,23,42,.07); overflow:hidden; margin-bottom:1.2rem; }
    .stat-teachers .panel-card .card-header { border-bottom:1px solid #f1f5f9; background:#fafafa; }
    .stat-teachers .panel-card .card-header-title { font-size:.92rem; font-weight:700; color:#1d3557; }
    .stat-teachers .clean-table { width:100%; border-collapse:collapse; font-size:.86rem; }
    .stat-teachers .clean-table th { padding:.72rem 1rem; font-size:.68rem; text-transform:uppercase; letter-spacing:.06em; color:#7b8794; border-bottom:2px solid #edf2f7; text-align:left; }
    .stat-teachers .clean-table td { padding:.78rem 1rem; border-bottom:1px solid #f0f3f6; }
    .stat-teachers .clean-table tr:last-child td { border-bottom:none; }
    .stat-teachers .spec-pill { display:inline-block; padding:.2rem .55rem; border-radius:999px; font-size:.75rem; font-weight:700; background:#e0f2fe; color:#075985; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$totalTeachers = (int) ($stats['totalTeachers'] ?? 0);
$bySpec = $stats['bySpecialization'] ?? [];
$assignments = $stats['assignments'] ?? [];
$specCount = is_array($bySpec) ? count($bySpec) : 0;
?>
<div class="stat-teachers">
    <section class="hero-card">
        <div class="columns is-vcentered mb-0">
            <div class="column is-8">
                <p class="tag is-medium mb-3 hero-eyebrow">Statistiques / Enseignants</p>
                <h1 class="title is-3 is-spaced">Analyse du corps enseignant</h1>
                <p class="subtitle is-6 mb-0" style="color:rgba(255,255,255,.88);">Effectifs, repartition par specialite et couverture pedagogique conforme au referentiel de l'enseignement camerounais.</p>
            </div>
            <div class="column is-4 has-text-right-desktop">
                <div class="buttons is-right">
                    <a href="<?= base_url('admin/statistiques') ?>" class="button is-light">Retour</a>
                    <a href="<?= base_url('admin/enseignants') ?>" class="button is-light">Voir enseignants</a>
                </div>
            </div>
        </div>
    </section>

    <div class="kpi-grid">
        <article class="kpi-card">
            <div class="ki"><i class="fas fa-chalkboard-teacher"></i></div>
            <div class="kv"><?= number_format($totalTeachers) ?></div>
            <div class="kl">Enseignants actifs</div>
        </article>
        <article class="kpi-card">
            <div class="ki"><i class="fas fa-tag"></i></div>
            <div class="kv"><?= number_format($specCount) ?></div>
            <div class="kl">Specialites representees</div>
        </article>
        <article class="kpi-card">
            <div class="ki"><i class="fas fa-tasks"></i></div>
            <div class="kv"><?= number_format(count($assignments)) ?></div>
            <div class="kl">Affectations classes</div>
        </article>
    </div>

    <div class="columns is-variable is-5">
        <div class="column is-8">
            <div class="panel-card">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-info"><i class="fas fa-list"></i></span>
                        <span>Enseignants par specialite</span>
                    </p>
                </header>
                <div style="overflow-x:auto;">
                    <table class="clean-table">
                        <thead>
                            <tr><th>Nom</th><th>Specialite</th><th>Qualification</th><th>Statut</th></tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($bySpec)): ?>
                                <?php foreach (array_slice($bySpec, 0, 20) as $t): ?>
                                <tr>
                                    <td><strong><?= esc(($t['first_name'] ?? '') . ' ' . ($t['last_name'] ?? '')) ?></strong></td>
                                    <td><span class="spec-pill"><?= esc($t['specialization'] ?? 'N/A') ?></span></td>
                                    <td><?= esc($t['qualification'] ?? 'N/A') ?></td>
                                    <td>
                                        <?php if (!empty($t['is_active'])): ?>
                                            <span class="tag is-success is-light">Actif</span>
                                        <?php else: ?>
                                            <span class="tag is-danger is-light">Inactif</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="has-text-centered has-text-grey" style="padding:1.5rem;">Aucune donnee disponible.</td></tr>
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
                        <span class="icon has-text-warning"><i class="fas fa-info-circle"></i></span>
                        <span>Cadre legal camerounais</span>
                    </p>
                </header>
                <div class="card-content" style="font-size:.82rem;color:#6b7280;line-height:1.7;">
                    <ul style="margin:0;padding-left:1rem;">
                        <li>Loi N°98/004 du 14/04/1998 sur l'education au Cameroun</li>
                        <li>Enseignants devant etre agrees par le MINEDUB/MINESEC</li>
                        <li>Qualification minimale: CAPIEMP ou BEPC+CAP pour le primaire</li>
                        <li>BAC+3 minimum pour le secondaire</li>
                    </ul>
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
                        <a href="<?= base_url('admin/enseignants') ?>" class="button is-small is-light is-fullwidth">Gestion enseignants</a>
                        <a href="<?= base_url('admin/enseignants/classes') ?>" class="button is-small is-light is-fullwidth">Affectations classes</a>
                        <a href="<?= base_url('admin/statistiques/academic') ?>" class="button is-small is-light is-fullwidth">Stats academiques</a>
                        <a href="<?= base_url('admin/statistiques') ?>" class="button is-small is-light is-fullwidth">Tableau de bord</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
