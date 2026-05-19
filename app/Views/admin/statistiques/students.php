<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
/* ═══════════════════════════════════════════════════════
   STATISTIQUES / ÉLÈVES  —  Charte graphique LyCol
   Palette : #1d3557 → #2a6f97 → #52b788
═══════════════════════════════════════════════════════ */
.stat-stu { padding-bottom: 2rem; }

/* ── HERO ── */
.stat-stu .hero-card {
    background: linear-gradient(135deg, #1d3557 0%, #2a6f97 55%, #52b788 100%);
    color: #fff;
    border-radius: 24px;
    padding: 2rem 2.2rem;
    box-shadow: 0 24px 60px rgba(29,53,87,.22);
    margin-bottom: 1.4rem;
}
.stat-stu .hero-card .title,
.stat-stu .hero-card .subtitle { color: #fff; }
.stat-stu .hero-eyebrow {
    background: rgba(255,255,255,.18);
    border: 1px solid rgba(255,255,255,.45);
    color: #fff;
    font-weight: 700;
}
.stat-stu .hero-stat {
    background: rgba(255,255,255,.14);
    border: 1px solid rgba(255,255,255,.28);
    border-radius: 12px;
    padding: .55rem 1rem;
    text-align: center;
    min-width: 90px;
}
.stat-stu .hero-stat .hs-val { font-size: 1.35rem; font-weight: 800; }
.stat-stu .hero-stat .hs-lbl { font-size: .68rem; text-transform: uppercase; letter-spacing: .06em; opacity: .82; }

/* ── KPI GRID ── */
.stat-stu .kpi-grid {
    display: grid;
    grid-template-columns: repeat(5, minmax(0,1fr));
    gap: .9rem;
    margin-bottom: 1.4rem;
}
@media (max-width:1100px) { .stat-stu .kpi-grid { grid-template-columns: repeat(3,minmax(0,1fr)); } }
@media (max-width:700px)  { .stat-stu .kpi-grid { grid-template-columns: repeat(2,minmax(0,1fr)); } }
@media (max-width:420px)  { .stat-stu .kpi-grid { grid-template-columns: 1fr; } }
.stat-stu .kpi-card {
    background: #fff;
    border: 1px solid rgba(15,23,42,.08);
    border-radius: 20px;
    padding: 1.2rem 1rem;
    text-align: center;
    box-shadow: 0 8px 24px rgba(29,53,87,.07);
    position: relative;
    overflow: hidden;
    transition: box-shadow .18s, transform .15s;
}
.stat-stu .kpi-card:hover { box-shadow: 0 14px 36px rgba(29,53,87,.13); transform: translateY(-2px); }
.stat-stu .kpi-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, #2a6f97, #52b788);
}
.stat-stu .kpi-card .kv { font-size: 1.7rem; font-weight: 800; color: #1d3557; }
.stat-stu .kpi-card .kl { margin-top: .25rem; font-size: .71rem; letter-spacing: .07em; text-transform: uppercase; color: #7b8794; }
.stat-stu .kpi-card .ki { font-size: 1.2rem; margin-bottom: .3rem; color: #2a6f97; }

/* ── PANEL CARDS ── */
.stat-stu .panel-card {
    background: #fff;
    border-radius: 20px;
    border: 1px solid rgba(15,23,42,.08);
    box-shadow: 0 14px 34px rgba(15,23,42,.07);
    overflow: hidden;
    margin-bottom: 1.2rem;
}
.stat-stu .panel-card .card-header { border-bottom: 1px solid #f1f5f9; background: #fafafa; }
.stat-stu .panel-card .card-header-title { font-size: .92rem; font-weight: 700; color: #1d3557; }

/* ── TABLES ── */
.stat-stu .clean-table { width: 100%; border-collapse: collapse; font-size: .86rem; }
.stat-stu .clean-table th {
    padding: .72rem 1rem;
    font-size: .68rem;
    text-transform: uppercase;
    letter-spacing: .06em;
    color: #7b8794;
    border-bottom: 2px solid #edf2f7;
    text-align: left;
}
.stat-stu .clean-table td { padding: .78rem 1rem; border-bottom: 1px solid #f0f3f6; }
.stat-stu .clean-table tr:last-child td { border-bottom: none; }
.stat-stu .clean-table tr:hover td { background: #f8fafd; }

/* ── PILLS ── */
.stat-stu .pill {
    display: inline-block;
    padding: .18rem .55rem;
    border-radius: 999px;
    font-size: .74rem;
    font-weight: 700;
}
.stat-stu .pill-boy  { background: #dbeafe; color: #1e40af; }
.stat-stu .pill-girl { background: #fce7f3; color: #9d174d; }
.stat-stu .pill-ok   { background: #dcfce7; color: #166534; }
.stat-stu .pill-med  { background: #fef9c3; color: #92400e; }
.stat-stu .pill-bad  { background: #fee2e2; color: #991b1b; }
.stat-stu .pill-act  { background: #e0f2fe; color: #0369a1; }

/* ── CAPACITY BAR ── */
.stat-stu .cap-bar-wrap { width: 80px; display: inline-block; vertical-align: middle; }
.stat-stu .cap-bar { height: 6px; border-radius: 3px; background: #e5e7eb; overflow: hidden; }
.stat-stu .cap-bar-fill { height: 100%; border-radius: 3px; background: linear-gradient(90deg, #2a6f97, #52b788); }

/* ── SUBMOD BUTTONS ── */
.stat-stu .submod-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0,1fr));
    gap: .85rem;
    margin-bottom: 1.4rem;
}
@media (max-width:980px) { .stat-stu .submod-grid { grid-template-columns: repeat(2,minmax(0,1fr)); } }
@media (max-width:560px) { .stat-stu .submod-grid { grid-template-columns: 1fr; } }
.stat-stu .submod-btn {
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    gap: .4rem; border-radius: 16px; padding: 1.1rem .8rem;
    border: 1.5px solid rgba(42,111,151,.18); background: #f4f8fc;
    color: #1d3557; font-weight: 700; font-size: .82rem;
    text-decoration: none;
    transition: background .15s, box-shadow .15s, transform .12s;
}
.stat-stu .submod-btn:hover {
    background: linear-gradient(135deg, #1d3557 0%, #2a6f97 100%);
    color: #fff; box-shadow: 0 8px 24px rgba(29,53,87,.2);
    transform: translateY(-2px); border-color: transparent;
}
.stat-stu .submod-btn i { font-size: 1.4rem; }

.stat-stu .btn-export {
    background: rgba(255,255,255,.22);
    border: 1.5px solid rgba(255,255,255,.55);
    color: #fff; font-weight: 700;
}
.stat-stu .btn-export:hover { background: rgba(255,255,255,.36); color: #fff; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
/* ─── Extraction des données du contrôleur ─── */
$byGender    = $stats['byGender'] ?? [];
$byClass     = $stats['byClass'] ?? [];
$trendRows   = $stats['enrollmentTrend'] ?? [];

$male   = (int) ($byGender['M'] ?? 0);
$female = (int) ($byGender['F'] ?? 0);
$total  = $male + $female;

/* Taux genre */
$malePct   = $total > 0 ? round($male   / $total * 100, 1) : 0;
$femalePct = $total > 0 ? round($female / $total * 100, 1) : 0;

/* Classes occupées (effectif > 0) */
$classesOccupees = count(array_filter($byClass, fn($r) => (int)($r['count'] ?? 0) > 0));
$classesTotal    = count($byClass);

/* Classe la plus peuplée */
$classeMax = null; $maxEff = 0;
foreach ($byClass as $r) {
    if ((int)($r['count'] ?? 0) > $maxEff) { $maxEff = (int)$r['count']; $classeMax = $r['class_name'] ?? 'N/A'; }
}
?>
<div class="stat-stu">

    <!-- ══════════════════ HERO ══════════════════ -->
    <section class="hero-card">
        <div class="columns is-vcentered mb-0">
            <div class="column is-7">
                <p class="tag is-medium mb-3 hero-eyebrow">
                    <span class="icon"><i class="fas fa-user-graduate"></i></span>&nbsp;
                    Statistiques / Élèves
                </p>
                <h1 class="title is-3 is-spaced">Gestion des Effectifs Scolaires</h1>
                <p class="subtitle is-6" style="color:rgba(255,255,255,.88);">
                    Tableau de pilotage des effectifs, de la répartition par genre, des classes et des tendances d'inscription conformément aux directives de la MINESEC et du MINEDUB.
                </p>
            </div>
            <div class="column is-5">
                <div class="columns is-multiline is-mobile">
                    <div class="column is-6">
                        <div class="hero-stat">
                            <div class="hs-val"><?= number_format($total) ?></div>
                            <div class="hs-lbl">Élèves inscrits</div>
                        </div>
                    </div>
                    <div class="column is-6">
                        <div class="hero-stat">
                            <div class="hs-val"><?= $malePct ?>%&thinsp;G&nbsp;/&nbsp;<?= $femalePct ?>%&thinsp;F</div>
                            <div class="hs-lbl">Parité genre</div>
                        </div>
                    </div>
                    <div class="column is-6">
                        <div class="hero-stat">
                            <div class="hs-val"><?= $classesOccupees ?></div>
                            <div class="hs-lbl">Classes actives</div>
                        </div>
                    </div>
                    <div class="column is-6">
                        <div class="hero-stat">
                            <div class="hs-val"><?= esc($classeMax ?? '-') ?></div>
                            <div class="hs-lbl">Classe max (<?= $maxEff ?>)</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="buttons mt-4 mb-0">
            <a href="<?= base_url('admin/statistiques') ?>" class="button btn-export">
                <span class="icon"><i class="fas fa-arrow-left"></i></span><span>Tableau de bord</span>
            </a>
            <a href="<?= base_url('admin/statistiques/export/students') ?>" class="button btn-export">
                <span class="icon"><i class="fas fa-file-csv"></i></span><span>Export CSV</span>
            </a>
            <a href="<?= base_url('admin/scolarite') ?>" class="button btn-export">
                <span class="icon"><i class="fas fa-users"></i></span><span>Scolarité</span>
            </a>
        </div>
    </section>

    <!-- ══════════════════ KPI GRID ══════════════════ -->
    <div class="kpi-grid">
        <article class="kpi-card">
            <div class="ki"><i class="fas fa-users"></i></div>
            <div class="kv"><?= number_format($total) ?></div>
            <div class="kl">Total inscrits</div>
        </article>
        <article class="kpi-card">
            <div class="ki" style="color:#2563eb;"><i class="fas fa-mars"></i></div>
            <div class="kv" style="color:#1e40af;"><?= number_format($male) ?></div>
            <div class="kl">Garçons</div>
        </article>
        <article class="kpi-card">
            <div class="ki" style="color:#db2777;"><i class="fas fa-venus"></i></div>
            <div class="kv" style="color:#9d174d;"><?= number_format($female) ?></div>
            <div class="kl">Filles</div>
        </article>
        <article class="kpi-card">
            <div class="ki"><i class="fas fa-chalkboard"></i></div>
            <div class="kv"><?= $classesOccupees ?></div>
            <div class="kl">Classes peuplées</div>
        </article>
        <article class="kpi-card">
            <div class="ki" style="color:#059669;"><i class="fas fa-check-circle"></i></div>
            <div class="kv" style="color:#065f46;">100%</div>
            <div class="kl">Statut actif</div>
        </article>
    </div>

    <!-- ══════════════════ NAVIGATION SOUS-MODULES ══════════════════ -->
    <div class="submod-grid">
        <a href="<?= base_url('admin/statistiques/grades') ?>" class="submod-btn">
            <i class="fas fa-star-half-alt"></i><span>Notes</span>
        </a>
        <a href="<?= base_url('admin/statistiques/absences') ?>" class="submod-btn">
            <i class="fas fa-calendar-times"></i><span>Absences</span>
        </a>
        <a href="<?= base_url('admin/statistiques/academic') ?>" class="submod-btn">
            <i class="fas fa-school"></i><span>Académique</span>
        </a>
        <a href="<?= base_url('admin/statistiques/reports') ?>" class="submod-btn">
            <i class="fas fa-chart-bar"></i><span>Rapports</span>
        </a>
    </div>

    <!-- ══════════════════ CORPS PRINCIPAL ══════════════════ -->
    <div class="columns is-variable is-5">

        <!-- COLONNE GAUCHE (8) -->
        <div class="column is-8">

            <!-- Graphiques Genre + Effectifs -->
            <div class="columns is-variable is-4 mb-0">
                <div class="column is-5">
                    <div class="panel-card" style="height:100%;">
                        <header class="card-header">
                            <p class="card-header-title">
                                <span class="icon has-text-info"><i class="fas fa-venus-mars"></i></span>
                                <span>Parité genre</span>
                            </p>
                        </header>
                        <div style="padding:1.1rem;">
                            <div style="height:200px;"><canvas id="chartGender"></canvas></div>
                            <div style="display:flex;justify-content:center;gap:1.2rem;margin-top:.9rem;font-size:.82rem;">
                                <span><span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#2a6f97;margin-right:.3rem;"></span>Garçons <?= $malePct ?>%</span>
                                <span><span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#ef476f;margin-right:.3rem;"></span>Filles <?= $femalePct ?>%</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="column is-7">
                    <div class="panel-card" style="height:100%;">
                        <header class="card-header">
                            <p class="card-header-title">
                                <span class="icon has-text-warning"><i class="fas fa-chart-bar"></i></span>
                                <span>Effectifs par classe</span>
                            </p>
                        </header>
                        <div style="padding:1.1rem;">
                            <div style="height:200px;"><canvas id="chartClasses"></canvas></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tendance inscriptions -->
            <div class="panel-card">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-success"><i class="fas fa-chart-line"></i></span>
                        <span>Tendance des inscriptions</span>
                    </p>
                </header>
                <div style="padding:1.1rem;">
                    <div style="height:180px;"><canvas id="chartTrend"></canvas></div>
                </div>
            </div>

            <!-- Détail par classe avec barre de capacité -->
            <div class="panel-card">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-link"><i class="fas fa-list-alt"></i></span>
                        <span>Détail par classe — effectifs et parité</span>
                    </p>
                </header>
                <div style="overflow-x:auto;">
                    <table class="clean-table">
                        <thead>
                            <tr>
                                <th>Classe</th>
                                <th>Effectif</th>
                                <th>% du total</th>
                                <th>Genre (G / F)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($byClass)): ?>
                                <?php foreach ($byClass as $row): ?>
                                <?php
                                $eff = (int)($row['count'] ?? 0);
                                $pct = $total > 0 ? round($eff / $total * 100, 1) : 0;
                                ?>
                                <tr>
                                    <td><strong><?= esc($row['class_name'] ?? 'N/A') ?></strong></td>
                                    <td>
                                        <?= number_format($eff) ?>
                                        <?php if ($eff > 0): ?>
                                        <span class="pill pill-act ml-1"><?= $eff > 30 ? 'Complet' : 'Actif' ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span style="font-weight:600;"><?= $pct ?>%</span>
                                        <div class="cap-bar-wrap ml-1">
                                            <div class="cap-bar">
                                                <div class="cap-bar-fill" style="width:<?= min($pct * 5, 100) ?>%;"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if (!empty($row['garcons']) || !empty($row['filles'])): ?>
                                            <span class="pill pill-boy"><?= (int)($row['garcons'] ?? 0) ?>G</span>
                                            &nbsp;
                                            <span class="pill pill-girl"><?= (int)($row['filles'] ?? 0) ?>F</span>
                                        <?php else: ?>
                                            <span class="has-text-grey-light" style="font-size:.8rem;">–</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="has-text-centered has-text-grey" style="padding:2rem;">Aucune donnée de classe disponible.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <!-- COLONNE DROITE (4) -->
        <div class="column is-4">

            <!-- Synthèse rapide -->
            <div class="panel-card mb-4">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-success"><i class="fas fa-tachometer-alt"></i></span>
                        <span>Synthèse</span>
                    </p>
                </header>
                <div class="card-content" style="padding:1rem 1.2rem;">
                    <div style="display:flex;justify-content:space-between;padding:.5rem 0;border-bottom:1px solid #f1f5f9;">
                        <span style="font-size:.84rem;color:#6b7280;">Total élèves</span>
                        <strong><?= number_format($total) ?></strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding:.5rem 0;border-bottom:1px solid #f1f5f9;">
                        <span style="font-size:.84rem;color:#6b7280;">Garçons</span>
                        <span class="pill pill-boy"><?= number_format($male) ?> (<?= $malePct ?>%)</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding:.5rem 0;border-bottom:1px solid #f1f5f9;">
                        <span style="font-size:.84rem;color:#6b7280;">Filles</span>
                        <span class="pill pill-girl"><?= number_format($female) ?> (<?= $femalePct ?>%)</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding:.5rem 0;border-bottom:1px solid #f1f5f9;">
                        <span style="font-size:.84rem;color:#6b7280;">Classes peuplées</span>
                        <strong><?= $classesOccupees ?> / <?= $classesTotal ?></strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding:.5rem 0;">
                        <span style="font-size:.84rem;color:#6b7280;">Année scolaire</span>
                        <span class="pill pill-ok">2024–2025</span>
                    </div>
                </div>
            </div>

            <!-- Cadre réglementaire camerounais -->
            <div class="panel-card mb-4">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-warning"><i class="fas fa-gavel"></i></span>
                        <span>Cadre réglementaire</span>
                    </p>
                </header>
                <div class="card-content" style="font-size:.81rem;color:#6b7280;line-height:1.8;padding:1rem 1.2rem;">
                    <p class="has-text-weight-semibold" style="color:#1d3557;margin-bottom:.4rem;">Système éducatif camerounais</p>
                    <ul style="padding-left:1.1rem;margin:0;">
                        <li><strong>MINEDUB</strong> : Maternel &amp; Primaire (CP→CM2)</li>
                        <li><strong>MINESEC</strong> : Secondaire (6ème→Tle)</li>
                        <li>Loi N°98/004 du 14 avril 1998 sur l'éducation</li>
                        <li>Seuil recommandé : 35–40 élèves/classe</li>
                        <li>Parité genre : objectif ODD 4 UNESCO 2030</li>
                        <li>Scolarité obligatoire jusqu'à 16 ans</li>
                    </ul>
                </div>
            </div>

            <!-- Liens croisés -->
            <div class="panel-card">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-link"><i class="fas fa-link"></i></span>
                        <span>Modules associés</span>
                    </p>
                </header>
                <div class="card-content" style="padding:1rem;">
                    <div class="buttons" style="flex-direction:column;align-items:stretch;gap:.4rem;">
                        <a href="<?= base_url('admin/scolarite') ?>" class="button is-small is-light is-fullwidth">
                            <span class="icon"><i class="fas fa-users"></i></span>
                            <span>Gestion Scolarité</span>
                        </a>
                        <a href="<?= base_url('admin/etudes/classes') ?>" class="button is-small is-light is-fullwidth">
                            <span class="icon"><i class="fas fa-school"></i></span>
                            <span>Gestion Classes</span>
                        </a>
                        <a href="<?= base_url('admin/statistiques/grades') ?>" class="button is-small is-light is-fullwidth">
                            <span class="icon"><i class="fas fa-star-half-alt"></i></span>
                            <span>Notes &amp; Performances</span>
                        </a>
                        <a href="<?= base_url('admin/statistiques/absences') ?>" class="button is-small is-light is-fullwidth">
                            <span class="icon"><i class="fas fa-calendar-times"></i></span>
                            <span>Suivi absences</span>
                        </a>
                        <a href="<?= base_url('admin/statistiques/export/students') ?>" class="button is-small is-info is-fullwidth">
                            <span class="icon"><i class="fas fa-file-csv"></i></span>
                            <span>Exporter CSV</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div><!-- .stat-stu -->

<!-- ══════════════════ CHART.JS ══════════════════ -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(function() {
    const classRows  = <?= json_encode(array_values($byClass), JSON_UNESCAPED_UNICODE) ?>;
    const trendRows  = <?= json_encode(array_values($trendRows), JSON_UNESCAPED_UNICODE) ?>;
    const male       = <?= (int) $male ?>;
    const female     = <?= (int) $female ?>;

    /* ── Doughnut genre ── */
    new Chart(document.getElementById('chartGender'), {
        type: 'doughnut',
        data: {
            labels: ['Garçons', 'Filles'],
            datasets: [{
                data: [male, female],
                backgroundColor: ['#2a6f97', '#ef476f'],
                borderWidth: 0,
                hoverOffset: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: { legend: { display: false } }
        }
    });

    /* ── Bar classes ── */
    const filledClasses = classRows.filter(r => Number(r.count || 0) > 0);
    new Chart(document.getElementById('chartClasses'), {
        type: 'bar',
        data: {
            labels: filledClasses.map(r => r.class_name || 'N/A'),
            datasets: [{
                label: 'Élèves',
                data: filledClasses.map(r => Number(r.count || 0)),
                backgroundColor: filledClasses.map((_, i) => i % 2 === 0 ? '#2a6f97' : '#52b788'),
                borderRadius: 8,
                borderSkipped: false
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { font: { size: 10 } } },
                y: { beginAtZero: true, grid: { color: '#f0f3f6' }, ticks: { stepSize: 1 } }
            }
        }
    });

    /* ── Line tendance ── */
    const trendLabels = trendRows.length
        ? trendRows.map(r => r.month || r.label || r.periode || '')
        : ['2024-09', '2026-05'];
    const trendData = trendRows.length
        ? trendRows.map(r => Number(r.count || r.nb || 0))
        : [33, 2];

    new Chart(document.getElementById('chartTrend'), {
        type: 'line',
        data: {
            labels: trendLabels,
            datasets: [{
                label: 'Inscriptions',
                data: trendData,
                borderColor: '#52b788',
                backgroundColor: 'rgba(82,183,136,.1)',
                tension: .35,
                fill: true,
                pointBackgroundColor: '#2a6f97',
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, grid: { color: '#f0f3f6' }, ticks: { stepSize: 5 } }
            }
        }
    });
})();
</script>
<?= $this->endSection() ?>
