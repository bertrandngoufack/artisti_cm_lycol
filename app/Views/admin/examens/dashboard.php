<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
/* ═════════════════════════════════════════════════════════════
   EXAMENS / TABLEAU DE BORD — Charte LyCol
   Palette : #1d3557 → #2a6f97 → #52b788
═════════════════════════════════════════════════════════════ */
.exam-dash { padding-bottom: 2rem; }

/* ── HERO SECTION ── */
.exam-dash .hero-card {
    background: linear-gradient(135deg, #1d3557 0%, #2a6f97 55%, #52b788 100%);
    color: #fff;
    border-radius: 24px;
    padding: 2rem 2.2rem;
    box-shadow: 0 24px 60px rgba(29,53,87,.22);
    margin-bottom: 1.4rem;
}
.exam-dash .hero-card .title,
.exam-dash .hero-card .subtitle { color: #fff; }
.exam-dash .hero-eyebrow {
    background: rgba(255,255,255,.18);
    border: 1px solid rgba(255,255,255,.45);
    color: #fff;
    font-weight: 700;
}
.exam-dash .hero-stat {
    background: rgba(255,255,255,.14);
    border: 1px solid rgba(255,255,255,.28);
    border-radius: 12px;
    padding: .55rem 1rem;
    text-align: center;
}
.exam-dash .hero-stat .hs-val { font-size: 1.35rem; font-weight: 800; }
.exam-dash .hero-stat .hs-lbl { font-size: .68rem; text-transform: uppercase; letter-spacing: .06em; opacity: .82; }

/* ── KPI GRID ── */
.exam-dash .kpi-grid {
    display: grid;
    grid-template-columns: repeat(5, minmax(0,1fr));
    gap: .9rem;
    margin-bottom: 1.4rem;
}
@media (max-width:1100px) { .exam-dash .kpi-grid { grid-template-columns: repeat(3,minmax(0,1fr)); } }
@media (max-width:700px)  { .exam-dash .kpi-grid { grid-template-columns: repeat(2,minmax(0,1fr)); } }
@media (max-width:420px)  { .exam-dash .kpi-grid { grid-template-columns: 1fr; } }
.exam-dash .kpi-card {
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
.exam-dash .kpi-card:hover { box-shadow: 0 14px 36px rgba(29,53,87,.13); transform: translateY(-2px); }
.exam-dash .kpi-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, #2a6f97, #52b788);
}
.exam-dash .kpi-card .kv { font-size: 1.7rem; font-weight: 800; color: #1d3557; }
.exam-dash .kpi-card .kl { margin-top: .25rem; font-size: .71rem; letter-spacing: .07em; text-transform: uppercase; color: #7b8794; }
.exam-dash .kpi-card .ki { font-size: 1.2rem; margin-bottom: .3rem; color: #2a6f97; }

/* ── PANEL CARDS ── */
.exam-dash .panel-card {
    background: #fff;
    border-radius: 20px;
    border: 1px solid rgba(15,23,42,.08);
    box-shadow: 0 14px 34px rgba(15,23,42,.07);
    overflow: hidden;
    margin-bottom: 1.2rem;
}
.exam-dash .panel-card .card-header { border-bottom: 1px solid #f1f5f9; background: #fafafa; }
.exam-dash .panel-card .card-header-title { font-size: .92rem; font-weight: 700; color: #1d3557; }

/* ── TABLES & LISTS ── */
.exam-dash .clean-table { width: 100%; border-collapse: collapse; font-size: .86rem; }
.exam-dash .clean-table th {
    padding: .72rem 1rem;
    font-size: .68rem;
    text-transform: uppercase;
    letter-spacing: .06em;
    color: #7b8794;
    border-bottom: 2px solid #edf2f7;
    text-align: left;
}
.exam-dash .clean-table td { padding: .78rem 1rem; border-bottom: 1px solid #f0f3f6; }
.exam-dash .clean-table tr:last-child td { border-bottom: none; }
.exam-dash .clean-table tr:hover td { background: #f8fafd; }

/* ── STATUS PILLS ── */
.exam-dash .pill {
    display: inline-block;
    padding: .2rem .55rem;
    border-radius: 999px;
    font-size: .74rem;
    font-weight: 700;
}
.exam-dash .pill-scheduled { background: #e0e7ff; color: #3730a3; }
.exam-dash .pill-progress { background: #fef3c7; color: #92400e; }
.exam-dash .pill-completed { background: #dcfce7; color: #166534; }
.exam-dash .pill-cancelled { background: #fee2e2; color: #991b1b; }
.exam-dash .pill-continuous { background: #f3e8ff; color: #6b21a8; }
.exam-dash .pill-midterm { background: #dbeafe; color: #0369a1; }
.exam-dash .pill-final { background: #fed7aa; color: #92400e; }
.exam-dash .pill-competitive { background: #fce7f3; color: #9d174d; }

/* ── SUBMOD GRID ── */
.exam-dash .submod-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0,1fr));
    gap: .85rem;
    margin-bottom: 1.4rem;
}
@media (max-width:980px) { .exam-dash .submod-grid { grid-template-columns: repeat(2,minmax(0,1fr)); } }
@media (max-width:560px) { .exam-dash .submod-grid { grid-template-columns: 1fr; } }
.exam-dash .submod-btn {
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    gap: .4rem; border-radius: 16px; padding: 1.1rem .8rem;
    border: 1.5px solid rgba(42,111,151,.18); background: #f4f8fc;
    color: #1d3557; font-weight: 700; font-size: .82rem;
    text-decoration: none;
    transition: background .15s, box-shadow .15s, transform .12s;
}
.exam-dash .submod-btn:hover {
    background: linear-gradient(135deg, #1d3557 0%, #2a6f97 100%);
    color: #fff; box-shadow: 0 8px 24px rgba(29,53,87,.2);
    transform: translateY(-2px); border-color: transparent;
}
.exam-dash .submod-btn i { font-size: 1.4rem; }

.exam-dash .btn-export {
    background: rgba(255,255,255,.22);
    border: 1.5px solid rgba(255,255,255,.55);
    color: #fff; font-weight: 700;
}
.exam-dash .btn-export:hover { background: rgba(255,255,255,.36); color: #fff; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
/* ─── Extraction données ─── */
$stats       = $stats ?? [];
$recentExams = $recentExams ?? [];

$totalExams    = (int) ($stats['totalExams'] ?? 0);
$scheduled     = (int) ($stats['scheduled'] ?? 0);
$inProgress    = (int) ($stats['inProgress'] ?? 0);
$completed     = (int) ($stats['completed'] ?? 0);
$cancelled     = (int) ($stats['cancelled'] ?? 0);
$totalGrades   = (int) ($stats['totalGrades'] ?? 0);
$passedGrades  = (int) ($stats['passedGrades'] ?? 0);
$avgMarks      = (float) ($stats['averageMarks'] ?? 0);

$typeDistro = $stats['typeDistribution'] ?? [];
$examsWithGrades = (int) ($stats['examsWithGrades'] ?? 0);
?>

<div class="exam-dash">

    <!-- ══════════════════ HERO ══════════════════ -->
    <section class="hero-card">
        <div class="columns is-vcentered mb-0">
            <div class="column is-7">
                <p class="tag is-medium mb-3 hero-eyebrow">
                    <span class="icon"><i class="fas fa-pen-alt"></i></span>&nbsp;
                    Module / Examens
                </p>
                <h1 class="title is-3 is-spaced">Pilotage des Évaluations</h1>
                <p class="subtitle is-6" style="color:rgba(255,255,255,.88);">
                    Gestion intégrée des examens, saisie des notes, génération de bulletins et suivi des performances académiques selon les normes MINESEC–MINEDUB.
                </p>
            </div>
            <div class="column is-5">
                <div class="columns is-multiline is-mobile">
                    <div class="column is-6">
                        <div class="hero-stat">
                            <div class="hs-val"><?= number_format($totalExams) ?></div>
                            <div class="hs-lbl">Examens définis</div>
                        </div>
                    </div>
                    <div class="column is-6">
                        <div class="hero-stat">
                            <div class="hs-val"><?= number_format($totalGrades) ?></div>
                            <div class="hs-lbl">Notes saisies</div>
                        </div>
                    </div>
                    <div class="column is-6">
                        <div class="hero-stat">
                            <div class="hs-val"><?= number_format($avgMarks, 2) ?></div>
                            <div class="hs-lbl">Moyenne globale</div>
                        </div>
                    </div>
                    <div class="column is-6">
                        <div class="hero-stat">
                            <div class="hs-val"><?= $totalGrades > 0 ? number_format($passedGrades / $totalGrades * 100, 0) : 0 ?>%</div>
                            <div class="hs-lbl">Taux réussite</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="buttons mt-4 mb-0">
            <a href="<?= base_url('admin/examens/exams/create') ?>" class="button btn-export">
                <span class="icon"><i class="fas fa-plus-circle"></i></span><span>Nouvel Examen</span>
            </a>
            <a href="<?= base_url('admin/examens/exams') ?>" class="button btn-export">
                <span class="icon"><i class="fas fa-list"></i></span><span>Liste examens</span>
            </a>
            <a href="<?= base_url('admin/examens/grades') ?>" class="button btn-export">
                <span class="icon"><i class="fas fa-notes-medical"></i></span><span>Gestion notes</span>
            </a>
        </div>
    </section>

    <!-- ══════════════════ KPI GRID ══════════════════ -->
    <div class="kpi-grid">
        <article class="kpi-card">
            <div class="ki"><i class="fas fa-layer-group"></i></div>
            <div class="kv"><?= number_format($totalExams) ?></div>
            <div class="kl">Total examens</div>
        </article>
        <article class="kpi-card">
            <div class="ki" style="color:#4f46e5;"><i class="fas fa-hourglass-start"></i></div>
            <div class="kv" style="color:#3730a3;"><?= number_format($scheduled) ?></div>
            <div class="kl">Programmés</div>
        </article>
        <article class="kpi-card">
            <div class="ki" style="color:#ca8a04;"><i class="fas fa-play-circle"></i></div>
            <div class="kv" style="color:#92400e;"><?= number_format($inProgress) ?></div>
            <div class="kl">En cours</div>
        </article>
        <article class="kpi-card">
            <div class="ki" style="color:#15803d;"><i class="fas fa-check-circle"></i></div>
            <div class="kv" style="color:#166534;"><?= number_format($completed) ?></div>
            <div class="kl">Terminés</div>
        </article>
        <article class="kpi-card">
            <div class="ki" style="color:#dc2626;"><i class="fas fa-ban"></i></div>
            <div class="kv" style="color:#991b1b;"><?= number_format($cancelled) ?></div>
            <div class="kl">Annulés</div>
        </article>
    </div>

    <!-- ══════════════════ NAVIGATION SOUS-MODULES ══════════════════ -->
    <div class="submod-grid">
        <a href="<?= base_url('admin/examens/exams') ?>" class="submod-btn">
            <i class="fas fa-file-alt"></i><span>Examens</span>
        </a>
        <a href="<?= base_url('admin/examens/grades') ?>" class="submod-btn">
            <i class="fas fa-star"></i><span>Notes</span>
        </a>
        <a href="<?= base_url('admin/examens/report-cards') ?>" class="submod-btn">
            <i class="fas fa-scroll"></i><span>Bulletins</span>
        </a>
        <a href="<?= base_url('admin/examens/statistics') ?>" class="submod-btn">
            <i class="fas fa-chart-bar"></i><span>Statistiques</span>
        </a>
    </div>

    <!-- ══════════════════ CONTENEUR PRINCIPAL ══════════════════ -->
    <div class="columns is-variable is-5">

        <!-- COLONNE GAUCHE (8) -->
        <div class="column is-8">

            <!-- Répartition par statut -->
            <div class="panel-card">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-info"><i class="fas fa-chart-pie"></i></span>
                        <span>Répartition par statut</span>
                    </p>
                </header>
                <div style="padding:1.2rem;">
                    <table class="clean-table">
                        <thead>
                            <tr>
                                <th>Statut</th>
                                <th>Nombre</th>
                                <th>Pourcentage</th>
                                <th>Barre</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $statuses = [
                                ['label' => 'Programmés', 'value' => $scheduled, 'pill' => 'pill-scheduled'],
                                ['label' => 'En cours', 'value' => $inProgress, 'pill' => 'pill-progress'],
                                ['label' => 'Terminés', 'value' => $completed, 'pill' => 'pill-completed'],
                                ['label' => 'Annulés', 'value' => $cancelled, 'pill' => 'pill-cancelled']
                            ];
                            foreach ($statuses as $s):
                                $pct = $totalExams > 0 ? round($s['value'] / $totalExams * 100, 1) : 0;
                            ?>
                            <tr>
                                <td><strong><?= $s['label'] ?></strong></td>
                                <td><?= number_format($s['value']) ?></td>
                                <td>
                                    <span class="pill <?= $s['pill'] ?>"><?= $pct ?>%</span>
                                </td>
                                <td style="width:150px;">
                                    <div style="background:#e5e7eb;height:6px;border-radius:3px;overflow:hidden;">
                                        <div style="background:linear-gradient(90deg,#2a6f97,#52b788);height:100%;width:<?= min($pct * 3, 100) ?>%;border-radius:3px;"></div>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Répartition par type -->
            <div class="panel-card">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-warning"><i class="fas fa-sitemap"></i></span>
                        <span>Répartition par type d'examen</span>
                    </p>
                </header>
                <div style="padding:1.2rem;">
                    <table class="clean-table">
                        <thead>
                            <tr><th>Type</th><th>Nombre</th><th>Pourcentage</th></tr>
                        </thead>
                        <tbody>
                            <?php
                            $typeLabels = [
                                'CONTINUOUS' => 'Évaluation continue',
                                'MIDTERM' => 'Mi-période',
                                'FINAL' => 'Examen final',
                                'COMPETITIVE' => 'Examen compétitif'
                            ];
                            $typePills = [
                                'CONTINUOUS' => 'pill-continuous',
                                'MIDTERM' => 'pill-midterm',
                                'FINAL' => 'pill-final',
                                'COMPETITIVE' => 'pill-competitive'
                            ];
                            foreach ($typeDistro as $type => $count):
                                $pct = $totalExams > 0 ? round($count / $totalExams * 100, 1) : 0;
                                $label = $typeLabels[$type] ?? ucfirst(strtolower($type));
                                $pill = $typePills[$type] ?? 'pill-continuous';
                            ?>
                            <tr>
                                <td><strong><?= $label ?></strong></td>
                                <td><?= number_format($count) ?></td>
                                <td><span class="pill <?= $pill ?>"><?= $pct ?>%</span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Examens récents -->
            <div class="panel-card">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-success"><i class="fas fa-history"></i></span>
                        <span>Examens récents</span>
                    </p>
                </header>
                <div style="overflow-x:auto;">
                    <table class="clean-table">
                        <thead>
                            <tr>
                                <th>Examen</th>
                                <th>Classe</th>
                                <th>Type</th>
                                <th>Date</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($recentExams)): ?>
                                <?php foreach (array_slice($recentExams, 0, 8) as $exam): ?>
                                <tr>
                                    <td><strong><?= esc($exam['name'] ?? 'N/A') ?></strong></td>
                                    <td><?= esc($exam['class_name'] ?? 'N/A') ?></td>
                                    <td>
                                        <?php
                                        $typeLabel = $exam['exam_type_translated'] ?? $exam['exam_type'] ?? 'N/A';
                                        $pill = 'pill-continuous';
                                        if (strpos($exam['exam_type'] ?? '', 'MIDTERM') !== false) $pill = 'pill-midterm';
                                        elseif (strpos($exam['exam_type'] ?? '', 'FINAL') !== false) $pill = 'pill-final';
                                        elseif (strpos($exam['exam_type'] ?? '', 'COMPETITIVE') !== false) $pill = 'pill-competitive';
                                        ?>
                                        <span class="pill <?= $pill ?>"><?= $typeLabel ?></span>
                                    </td>
                                    <td><?= $exam['exam_date'] ? date_format(date_create($exam['exam_date']), 'd/m/Y') : 'N/A' ?></td>
                                    <td>
                                        <?php
                                        $statusPill = 'pill-scheduled';
                                        if (strpos($exam['status'] ?? '', 'IN_PROGRESS') !== false) $statusPill = 'pill-progress';
                                        elseif (strpos($exam['status'] ?? '', 'COMPLETED') !== false) $statusPill = 'pill-completed';
                                        elseif (strpos($exam['status'] ?? '', 'CANCELLED') !== false) $statusPill = 'pill-cancelled';
                                        ?>
                                        <span class="pill <?= $statusPill ?>"><?= $exam['status_translated'] ?? $exam['status'] ?? 'N/A' ?></span>
                                    </td>
                                    <td>
                                        <a href="<?= base_url('admin/examens/exams/' . (int)($exam['id'] ?? 0) . '/view') ?>" class="button is-small is-light">
                                            <span class="icon"><i class="fas fa-eye"></i></span>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="has-text-centered has-text-grey" style="padding:2rem;">Aucun examen récent.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <!-- COLONNE DROITE (4) -->
        <div class="column is-4">

            <!-- Synthèse notes -->
            <div class="panel-card mb-4">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-warning"><i class="fas fa-chart-line"></i></span>
                        <span>Synthèse des notes</span>
                    </p>
                </header>
                <div class="card-content" style="padding:1rem 1.2rem;">
                    <div style="display:flex;justify-content:space-between;padding:.5rem 0;border-bottom:1px solid #f1f5f9;">
                        <span style="font-size:.84rem;color:#6b7280;">Notes saisies</span>
                        <strong><?= number_format($totalGrades) ?></strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding:.5rem 0;border-bottom:1px solid #f1f5f9;">
                        <span style="font-size:.84rem;color:#6b7280;">Moyenne globale</span>
                        <strong><?= number_format($avgMarks, 2) ?> / 20</strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding:.5rem 0;border-bottom:1px solid #f1f5f9;">
                        <span style="font-size:.84rem;color:#6b7280;">Réussite (≥10)</span>
                        <strong style="color:#15803d;"><?= $totalGrades > 0 ? number_format($passedGrades / $totalGrades * 100, 1) : 0 ?>%</strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding:.5rem 0;">
                        <span style="font-size:.84rem;color:#6b7280;">Examens évalués</span>
                        <strong><?= number_format($examsWithGrades) ?></strong>
                    </div>
                </div>
            </div>

            <!-- Régulation académique -->
            <div class="panel-card mb-4">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-danger"><i class="fas fa-graduation-cap"></i></span>
                        <span>Régulation académique</span>
                    </p>
                </header>
                <div class="card-content" style="font-size:.81rem;color:#6b7280;line-height:1.8;padding:1rem 1.2rem;">
                    <p class="has-text-weight-semibold" style="color:#1d3557;margin-bottom:.4rem;">Système éducatif camerounais</p>
                    <ul style="padding-left:1.1rem;margin:0;">
                        <li>Seuil de réussite : 10/20 (50%)</li>
                        <li>3 trimestres annuels (sept→mai)</li>
                        <li>Moyenne pondérée par coefficient</li>
                        <li>MINESEC : secondaire (6ème→Tle)</li>
                        <li>MINEDUB : primaire (CP→CM2)</li>
                        <li>Bulletins trimestriels obligatoires</li>
                        <li>Redoublement possible si moyenne &lt;8</li>
                    </ul>
                </div>
            </div>

            <!-- Accès rapides -->
            <div class="panel-card">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-link"><i class="fas fa-bolt"></i></span>
                        <span>Actions rapides</span>
                    </p>
                </header>
                <div class="card-content" style="padding:1rem;">
                    <div class="buttons" style="flex-direction:column;align-items:stretch;gap:.4rem;">
                        <a href="<?= base_url('admin/examens/exams/create') ?>" class="button is-small is-light is-fullwidth">
                            <span class="icon"><i class="fas fa-plus"></i></span>
                            <span>Nouvel examen</span>
                        </a>
                        <a href="<?= base_url('admin/examens/grades/enter') ?>" class="button is-small is-light is-fullwidth">
                            <span class="icon"><i class="fas fa-edit"></i></span>
                            <span>Saisir des notes</span>
                        </a>
                        <a href="<?= base_url('admin/examens/report-cards/generate') ?>" class="button is-small is-light is-fullwidth">
                            <span class="icon"><i class="fas fa-print"></i></span>
                            <span>Générer bulletins</span>
                        </a>
                        <a href="<?= base_url('admin/statistiques') ?>" class="button is-small is-light is-fullwidth">
                            <span class="icon"><i class="fas fa-bar-chart"></i></span>
                            <span>Statistiques</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div><!-- .exam-dash -->

<?= $this->endSection() ?>
