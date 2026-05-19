<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .stat-dash { padding-bottom:2rem; }

    /* HERO */
    .stat-dash .hero-card {
        background: linear-gradient(135deg, #1d3557 0%, #2a6f97 55%, #52b788 100%);
        color: #fff;
        border-radius: 24px;
        padding: 2rem 2.2rem;
        box-shadow: 0 24px 60px rgba(29, 53, 87, 0.22);
        margin-bottom: 1.4rem;
    }
    .stat-dash .hero-card .title,
    .stat-dash .hero-card .subtitle { color: #fff; }
    .stat-dash .hero-eyebrow {
        background: rgba(255,255,255,.18);
        border: 1px solid rgba(255,255,255,.45);
        color: #fff;
        font-weight: 700;
    }
    .stat-dash .hero-stat {
        background: rgba(255,255,255,.14);
        border: 1px solid rgba(255,255,255,.28);
        border-radius: 12px;
        padding: .55rem 1rem;
        text-align: center;
    }
    .stat-dash .hero-stat .hs-val { font-size: 1.35rem; font-weight: 800; }
    .stat-dash .hero-stat .hs-lbl { font-size: .68rem; text-transform: uppercase; letter-spacing: .06em; opacity: .82; }

    /* KPI GRID */
    .stat-dash .kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0,1fr));
        gap: .9rem;
        margin-bottom: 1.4rem;
    }
    @media (max-width:980px) { .stat-dash .kpi-grid { grid-template-columns: repeat(2,minmax(0,1fr)); } }
    @media (max-width:560px) { .stat-dash .kpi-grid { grid-template-columns: 1fr; } }
    .stat-dash .kpi-card {
        background: #fff;
        border: 1px solid rgba(15,23,42,.08);
        border-radius: 20px;
        padding: 1.2rem 1rem;
        text-align: center;
        box-shadow: 0 8px 24px rgba(29,53,87,.07);
        position: relative;
        overflow: hidden;
    }
    .stat-dash .kpi-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: linear-gradient(90deg, #2a6f97, #52b788);
    }
    .stat-dash .kpi-card .kv { font-size: 1.7rem; font-weight: 800; color: #1d3557; }
    .stat-dash .kpi-card .kl { margin-top: .25rem; font-size: .71rem; letter-spacing: .07em; text-transform: uppercase; color: #7b8794; }
    .stat-dash .kpi-card .ki { font-size: 1.2rem; margin-bottom: .3rem; color: #2a6f97; }

    /* PANEL CARDS */
    .stat-dash .panel-card {
        background: #fff;
        border-radius: 20px;
        border: 1px solid rgba(15,23,42,.08);
        box-shadow: 0 14px 34px rgba(15,23,42,.07);
        overflow: hidden;
        margin-bottom: 1.2rem;
    }
    .stat-dash .panel-card .card-header {
        border-bottom: 1px solid #f1f5f9;
        background: #fafafa;
    }
    .stat-dash .panel-card .card-header-title {
        font-size: .92rem;
        font-weight: 700;
        color: #1d3557;
    }

    /* NAV SUBMODULE GRID */
    .stat-dash .submod-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0,1fr));
        gap: .85rem;
    }
    @media (max-width:980px) { .stat-dash .submod-grid { grid-template-columns: repeat(2,minmax(0,1fr)); } }
    @media (max-width:560px) { .stat-dash .submod-grid { grid-template-columns: 1fr; } }
    .stat-dash .submod-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: .4rem;
        border-radius: 16px;
        padding: 1.1rem .8rem;
        border: 1.5px solid rgba(42,111,151,.18);
        background: #f4f8fc;
        color: #1d3557;
        font-weight: 700;
        font-size: .82rem;
        text-decoration: none;
        transition: background .15s, box-shadow .15s, transform .12s;
    }
    .stat-dash .submod-btn:hover {
        background: linear-gradient(135deg, #1d3557 0%, #2a6f97 100%);
        color: #fff;
        box-shadow: 0 8px 24px rgba(29,53,87,.2);
        transform: translateY(-2px);
        border-color: transparent;
    }
    .stat-dash .submod-btn i { font-size: 1.4rem; }

    /* PERFORMANCE TABLE */
    .stat-dash .clean-table { width:100%; border-collapse:collapse; font-size:.86rem; }
    .stat-dash .clean-table th { padding:.72rem 1rem; font-size:.68rem; text-transform:uppercase; letter-spacing:.06em; color:#7b8794; border-bottom:2px solid #edf2f7; text-align:left; }
    .stat-dash .clean-table td { padding:.78rem 1rem; border-bottom:1px solid #f0f3f6; }
    .stat-dash .clean-table tr:last-child td { border-bottom:none; }
    .stat-dash .rate-pill {
        display: inline-block;
        padding: .2rem .55rem;
        border-radius: 999px;
        font-size: .75rem;
        font-weight: 700;
    }
    .stat-dash .rate-good { background:#dcfce7; color:#166534; }
    .stat-dash .rate-med { background:#fef9c3; color:#92400e; }
    .stat-dash .rate-low { background:#fee2e2; color:#991b1b; }

    /* SYNTHESIS ROW */
    .stat-dash .synth-row {
        display: grid;
        grid-template-columns: repeat(3, minmax(0,1fr));
        gap: .9rem;
        margin-bottom: 1.2rem;
    }
    @media (max-width:700px) { .stat-dash .synth-row { grid-template-columns: 1fr; } }
    .stat-dash .synth-item {
        background: #fff;
        border-radius: 16px;
        border: 1px solid rgba(15,23,42,.08);
        box-shadow: 0 6px 18px rgba(29,53,87,.06);
        padding: 1.1rem 1.2rem;
    }
    .stat-dash .synth-item .s-icon { font-size:1.6rem; margin-bottom:.4rem; }
    .stat-dash .synth-item .s-val { font-size:1.3rem; font-weight:800; color:#1d3557; }
    .stat-dash .synth-item .s-lbl { font-size:.72rem; text-transform:uppercase; letter-spacing:.06em; color:#7b8794; margin-top:.15rem; }

    .stat-dash .btn-export {
        background: rgba(255,255,255,.22);
        border: 1.5px solid rgba(255,255,255,.55);
        color: #fff;
        font-weight: 700;
    }
    .stat-dash .btn-export:hover { background: rgba(255,255,255,.36); color: #fff; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$totalStudents = (int) ($stats['totalStudents'] ?? 0);
$totalClasses  = (int) ($stats['totalClasses'] ?? 0);
$totalTeachers = (int) ($stats['totalTeachers'] ?? 0);
$totalSubjects = (int) ($stats['totalSubjects'] ?? 0);
$totalExams    = (int) ($stats['totalExams'] ?? 0);
$successRate   = (float) ($stats['successRate'] ?? 0);
$totalPayments = (float) ($stats['totalPayments'] ?? 0);
$totalAbsences = (int) ($stats['totalAbsences'] ?? 0);
$perfClasses   = $stats['performanceByClass'] ?? [];
$recentPay     = $stats['recentActivity']['recentPayments'] ?? [];
$recentAbs     = $stats['recentActivity']['recentAbsences'] ?? [];
$recentGrades  = $stats['recentActivity']['recentGrades'] ?? [];
$byGender      = $stats['byGender'] ?? [];
$boys          = (int) ($byGender['M'] ?? 0);
$girls         = (int) ($byGender['F'] ?? 0);
?>
<div class="stat-dash">
    <!-- HERO -->
    <section class="hero-card mb-0">
        <div class="columns is-vcentered mb-0">
            <div class="column is-7">
                <p class="tag is-medium mb-3 hero-eyebrow">Statistiques / Tableau de bord</p>
                <h1 class="title is-3 is-spaced">Pilotage Statistique</h1>
                <p class="subtitle is-6 mb-0" style="color:rgba(255,255,255,.88);">Vision consolidee des performances scolaires, financieres et de presence pour la gouvernance de l'etablissement scolaire camerounais.</p>
            </div>
            <div class="column is-5">
                <div class="columns is-multiline is-mobile">
                    <div class="column is-6">
                        <div class="hero-stat">
                            <div class="hs-val"><?= number_format($totalStudents) ?></div>
                            <div class="hs-lbl">Eleves actifs</div>
                        </div>
                    </div>
                    <div class="column is-6">
                        <div class="hero-stat">
                            <div class="hs-val"><?= number_format($successRate, 1) ?>%</div>
                            <div class="hs-lbl">Taux reussite</div>
                        </div>
                    </div>
                    <div class="column is-6">
                        <div class="hero-stat">
                            <div class="hs-val"><?= number_format($totalTeachers) ?></div>
                            <div class="hs-lbl">Enseignants</div>
                        </div>
                    </div>
                    <div class="column is-6">
                        <div class="hero-stat">
                            <div class="hs-val"><?= number_format($totalPayments/1000000, 1) ?>M</div>
                            <div class="hs-lbl">Recettes FCFA</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="buttons mt-4 mb-0">
            <a href="<?= base_url('admin/statistiques/export/students') ?>" class="button btn-export">
                <span class="icon"><i class="fas fa-file-csv"></i></span>
                <span>Export CSV Eleves</span>
            </a>
            <a href="<?= base_url('admin/statistiques/reports') ?>" class="button btn-export">
                <span class="icon"><i class="fas fa-chart-bar"></i></span>
                <span>Rapports</span>
            </a>
        </div>
    </section>

    <!-- KPI GRID -->
    <div class="kpi-grid">
        <article class="kpi-card">
            <div class="ki"><i class="fas fa-user-graduate"></i></div>
            <div class="kv"><?= number_format($totalStudents) ?></div>
            <div class="kl">Eleves inscrits</div>
        </article>
        <article class="kpi-card">
            <div class="ki"><i class="fas fa-chalkboard"></i></div>
            <div class="kv"><?= number_format($totalClasses) ?></div>
            <div class="kl">Classes actives</div>
        </article>
        <article class="kpi-card">
            <div class="ki"><i class="fas fa-chalkboard-teacher"></i></div>
            <div class="kv"><?= number_format($totalTeachers) ?></div>
            <div class="kl">Enseignants</div>
        </article>
        <article class="kpi-card">
            <div class="ki"><i class="fas fa-book-open"></i></div>
            <div class="kv"><?= number_format($totalSubjects) ?></div>
            <div class="kl">Matieres actives</div>
        </article>
        <article class="kpi-card">
            <div class="ki"><i class="fas fa-pen-alt"></i></div>
            <div class="kv"><?= number_format($totalExams) ?></div>
            <div class="kl">Examens</div>
        </article>
        <article class="kpi-card">
            <div class="ki"><i class="fas fa-trophy"></i></div>
            <div class="kv"><?= number_format($successRate, 1) ?>%</div>
            <div class="kl">Taux de reussite</div>
        </article>
        <article class="kpi-card">
            <div class="ki"><i class="fas fa-wallet"></i></div>
            <div class="kv"><?= number_format($totalPayments, 0, ',', ' ') ?></div>
            <div class="kl">FCFA encaisses</div>
        </article>
        <article class="kpi-card">
            <div class="ki"><i class="fas fa-user-slash"></i></div>
            <div class="kv"><?= number_format($totalAbsences) ?></div>
            <div class="kl">Absences cumulees</div>
        </article>
    </div>

    <!-- SYNTHESIS ROW -->
    <div class="synth-row">
        <div class="synth-item">
            <div class="s-icon has-text-info"><i class="fas fa-venus-mars"></i></div>
            <div class="s-val"><?= number_format($boys) ?> G / <?= number_format($girls) ?> F</div>
            <div class="s-lbl">Repartition Garcons / Filles</div>
        </div>
        <div class="synth-item">
            <div class="s-icon has-text-success"><i class="fas fa-check-circle"></i></div>
            <div class="s-val"><?= number_format($successRate, 1) ?>%</div>
            <div class="s-lbl">Taux de reussite global</div>
        </div>
        <div class="synth-item">
            <div class="s-icon has-text-warning"><i class="fas fa-clock"></i></div>
            <div class="s-val"><?= date('d/m/Y H:i') ?></div>
            <div class="s-lbl">Derniere mise a jour</div>
        </div>
    </div>

    <div class="columns is-variable is-5">
        <div class="column is-8">
            <!-- PERFORMANCE CLASSES -->
            <div class="panel-card">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-info"><i class="fas fa-chart-bar"></i></span>
                        <span>Performance par classe</span>
                    </p>
                </header>
                <div style="overflow-x:auto;">
                    <table class="clean-table">
                        <thead>
                            <tr>
                                <th>Classe</th>
                                <th>Niveau</th>
                                <th>Moy. (/20)</th>
                                <th>Recus</th>
                                <th>Total</th>
                                <th>Taux</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($perfClasses)): ?>
                                <?php foreach ($perfClasses as $cls): ?>
                                    <?php
                                    $pr = (float) ($cls['pass_rate'] ?? 0);
                                    $rateClass = $pr >= 70 ? 'rate-good' : ($pr >= 50 ? 'rate-med' : 'rate-low');
                                    ?>
                                    <tr>
                                        <td><strong><?= esc($cls['class_name'] ?? '') ?></strong></td>
                                        <td><?= esc($cls['class_level'] ?? '') ?></td>
                                        <td><?= number_format((float) ($cls['average_score'] ?? 0), 1) ?></td>
                                        <td><?= (int) ($cls['passed'] ?? 0) ?></td>
                                        <td><?= (int) ($cls['total'] ?? 0) ?></td>
                                        <td><span class="rate-pill <?= $rateClass ?>"><?= number_format($pr, 1) ?>%</span></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="has-text-centered has-text-grey" style="padding:1.5rem;">Aucune donnee disponible.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- RECENT GRADES -->
            <?php if (!empty($recentGrades)): ?>
            <div class="panel-card">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-primary"><i class="fas fa-graduation-cap"></i></span>
                        <span>Notes recentes</span>
                    </p>
                </header>
                <div style="overflow-x:auto;">
                    <table class="clean-table">
                        <thead>
                            <tr><th>Eleve</th><th>Matiere</th><th>Note</th><th>Examen</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentGrades as $g): ?>
                                <tr>
                                    <td><?= esc(($g['first_name'] ?? '') . ' ' . ($g['last_name'] ?? '')) ?></td>
                                    <td><?= esc($g['subject_name'] ?? 'N/A') ?></td>
                                    <td><strong><?= number_format((float) ($g['marks_obtained'] ?? 0), 1) ?>/20</strong></td>
                                    <td><?= esc($g['exam_name'] ?? 'N/A') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <div class="column is-4">
            <!-- SUBMODULES NAVIGATION -->
            <div class="panel-card mb-4">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-link"><i class="fas fa-sitemap"></i></span>
                        <span>Sous-modules</span>
                    </p>
                </header>
                <div class="card-content" style="padding:1rem;">
                    <div class="submod-grid">
                        <a href="<?= base_url('admin/statistiques/students') ?>" class="submod-btn">
                            <i class="fas fa-user-graduate"></i>
                            <span>Eleves</span>
                        </a>
                        <a href="<?= base_url('admin/statistiques/grades') ?>" class="submod-btn">
                            <i class="fas fa-pen-alt"></i>
                            <span>Notes</span>
                        </a>
                        <a href="<?= base_url('admin/statistiques/academic') ?>" class="submod-btn">
                            <i class="fas fa-book-open"></i>
                            <span>Academique</span>
                        </a>
                        <a href="<?= base_url('admin/statistiques/financial') ?>" class="submod-btn">
                            <i class="fas fa-wallet"></i>
                            <span>Financier</span>
                        </a>
                        <a href="<?= base_url('admin/statistiques/attendance') ?>" class="submod-btn">
                            <i class="fas fa-calendar-check"></i>
                            <span>Presence</span>
                        </a>
                        <a href="<?= base_url('admin/statistiques/teachers') ?>" class="submod-btn">
                            <i class="fas fa-chalkboard-teacher"></i>
                            <span>Enseignants</span>
                        </a>
                        <a href="<?= base_url('admin/statistiques/absences') ?>" class="submod-btn">
                            <i class="fas fa-user-slash"></i>
                            <span>Absences</span>
                        </a>
                        <a href="<?= base_url('admin/statistiques/reports') ?>" class="submod-btn">
                            <i class="fas fa-chart-bar"></i>
                            <span>Rapports</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- QUICK STATS SIDEBAR -->
            <div class="panel-card mb-4">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-success"><i class="fas fa-money-bill-wave"></i></span>
                        <span>Paiements recents</span>
                    </p>
                </header>
                <div class="card-content p-0">
                    <?php if (!empty($recentPay)): ?>
                        <?php foreach ($recentPay as $rp): ?>
                            <div style="display:flex;justify-content:space-between;align-items:center;padding:.65rem 1rem;border-bottom:1px solid #f0f3f6;">
                                <div style="font-size:.82rem;">
                                    <div style="font-weight:600;"><?= esc(($rp['first_name'] ?? '') . ' ' . ($rp['last_name'] ?? '')) ?></div>
                                    <div style="color:#7b8794;font-size:.72rem;"><?= esc($rp['fee_type_name'] ?? 'N/A') ?></div>
                                </div>
                                <div style="font-size:.82rem;font-weight:700;color:#1d4e70;"><?= number_format((float) ($rp['amount_paid'] ?? 0), 0, ',', ' ') ?> FCFA</div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="padding:1rem;color:#7b8794;font-size:.82rem;text-align:center;">Aucun paiement recent.</div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- LINKS -->
            <div class="panel-card">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-info"><i class="fas fa-bolt"></i></span>
                        <span>Liens croisés</span>
                    </p>
                </header>
                <div class="card-content">
                    <div class="buttons" style="flex-direction:column;align-items:stretch;gap:.4rem;">
                        <a href="<?= base_url('admin/economat/payments') ?>" class="button is-small is-light is-fullwidth">Economat - Paiements</a>
                        <a href="<?= base_url('admin/enseignants') ?>" class="button is-small is-light is-fullwidth">Enseignants</a>
                        <a href="<?= base_url('admin/scolarite') ?>" class="button is-small is-light is-fullwidth">Scolarite</a>
                        <a href="<?= base_url('admin/examens') ?>" class="button is-small is-light is-fullwidth">Examens</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>


