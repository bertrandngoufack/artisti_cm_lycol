<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
/* ═════════════════════════════════════════════════════════════
   EXAMENS / VOIR DÉTAIL — Charte LyCol
═════════════════════════════════════════════════════════════ */
.exam-view { padding-bottom: 2rem; }

/* ── HERO ── */
.exam-view .hero-card {
    background: linear-gradient(135deg, #1d3557 0%, #2a6f97 55%, #52b788 100%);
    color: #fff;
    border-radius: 24px;
    padding: 2rem 2.2rem;
    box-shadow: 0 24px 60px rgba(29,53,87,.22);
    margin-bottom: 1.4rem;
}
.exam-view .hero-card .title,
.exam-view .hero-card .subtitle { color: #fff; }
.exam-view .hero-eyebrow {
    background: rgba(255,255,255,.18);
    border: 1px solid rgba(255,255,255,.45);
    color: #fff;
    font-weight: 700;
}
.exam-view .btn-action {
    background: rgba(255,255,255,.22);
    border: 1.5px solid rgba(255,255,255,.55);
    color: #fff; font-weight: 700;
}
.exam-view .btn-action:hover { background: rgba(255,255,255,.36); color: #fff; }

/* ── PANELS ── */
.exam-view .panel-card {
    background: #fff;
    border-radius: 20px;
    border: 1px solid rgba(15,23,42,.08);
    box-shadow: 0 14px 34px rgba(15,23,42,.07);
    overflow: hidden;
    margin-bottom: 1.2rem;
}
.exam-view .panel-card .card-header { border-bottom: 1px solid #f1f5f9; background: #fafafa; }
.exam-view .panel-card .card-header-title { font-size: .92rem; font-weight: 700; color: #1d3557; }

/* ── KV GRID ── */
.exam-view .kv-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0,1fr));
    gap: .9rem;
}
@media (max-width:900px) { .exam-view .kv-grid { grid-template-columns: 1fr; } }
.exam-view .kv-card {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 1rem;
}
.exam-view .kv-card .k { font-size: .7rem; text-transform: uppercase; letter-spacing: .05em; color: #7b8794; font-weight: 700; }
.exam-view .kv-card .v { margin-top: .35rem; font-size: .95rem; font-weight: 700; color: #1d3557; }
.exam-view .kv-card .pill { display: inline-block; padding: .2rem .55rem; border-radius: 999px; font-size: .74rem; font-weight: 700; }
.exam-view .pill-scheduled { background: #e0e7ff; color: #3730a3; }
.exam-view .pill-progress { background: #fef3c7; color: #92400e; }
.exam-view .pill-completed { background: #dcfce7; color: #166534; }
.exam-view .pill-cancelled { background: #fee2e2; color: #991b1b; }

/* ── STATS KPI ── */
.exam-view .stat-kpi {
    background: #f9fafc;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    padding: 1.1rem;
    text-align: center;
}
.exam-view .stat-kpi .val { font-size: 1.5rem; font-weight: 800; color: #2a6f97; }
.exam-view .stat-kpi .lbl { font-size: .75rem; text-transform: uppercase; letter-spacing: .05em; color: #7b8794; margin-top: .3rem; }

/* ── TABLES ── */
.exam-view .clean-table { width: 100%; border-collapse: collapse; font-size: .85rem; }
.exam-view .clean-table th {
    padding: .72rem 1rem;
    font-size: .68rem;
    text-transform: uppercase;
    letter-spacing: .06em;
    color: #7b8794;
    border-bottom: 2px solid #edf2f7;
    text-align: left;
}
.exam-view .clean-table td { padding: .78rem 1rem; border-bottom: 1px solid #f0f3f6; }
.exam-view .clean-table tr:hover td { background: #f8fafd; }
.exam-view .pill { display: inline-block; padding: .2rem .55rem; border-radius: 999px; font-size: .73rem; font-weight: 700; }
.exam-view .pill-pass { background: #dcfce7; color: #166534; }
.exam-view .pill-fail { background: #fee2e2; color: #991b1b; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$exam = $exam ?? [];
$grades = $grades ?? [];
$stats = $stats ?? [];
$students = $students ?? [];

$statusPill = 'pill-scheduled';
if (($exam['status'] ?? '') === 'IN_PROGRESS') $statusPill = 'pill-progress';
elseif (($exam['status'] ?? '') === 'COMPLETED') $statusPill = 'pill-completed';
elseif (($exam['status'] ?? '') === 'CANCELLED') $statusPill = 'pill-cancelled';

$passMark = ((float)($exam['total_marks'] ?? 20)) / 2;
?>

<div class="exam-view">

    <!-- ══════════════════ HERO ══════════════════ -->
    <section class="hero-card">
        <div class="columns is-vcentered mb-0">
            <div class="column is-7">
                <p class="tag is-medium mb-3 hero-eyebrow">
                    <span class="icon"><i class="fas fa-eye"></i></span>&nbsp;
                    Consulter / Détails Examen
                </p>
                <h1 class="title is-3 is-spaced"><?= esc($exam['name'] ?? 'Examen') ?></h1>
                <p class="subtitle is-6" style="color:rgba(255,255,255,.88);">
                    Consultez les caractéristiques de l'évaluation, son état d'avancement, les notes enregistrées et les statistiques associées.
                </p>
            </div>
            <div class="column is-5 has-text-right-desktop">
                <div class="buttons is-right">
                    <a href="<?= base_url('admin/examens/exams/' . (int)($exam['id'] ?? 0) . '/edit') ?>" class="button btn-action">
                        <span class="icon"><i class="fas fa-edit"></i></span><span>Modifier</span>
                    </a>
                    <a href="<?= base_url('admin/examens/grades/enter/' . (int)($exam['id'] ?? 0)) ?>" class="button btn-action">
                        <span class="icon"><i class="fas fa-pencil-alt"></i></span><span>Saisir notes</span>
                    </a>
                    <a href="<?= base_url('admin/examens/exams') ?>" class="button btn-action">
                        <span class="icon"><i class="fas fa-arrow-left"></i></span><span>Retour</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ══════════════════ INFORMATIONS PRINCIPALES ══════════════════ -->
    <div class="panel-card">
        <header class="card-header">
            <p class="card-header-title">
                <span class="icon has-text-info"><i class="fas fa-info-circle"></i></span>
                <span>Paramètres de l'examen</span>
            </p>
        </header>
        <div class="card-content" style="padding: 1.2rem;">
            <div class="kv-grid">
                <div class="kv-card">
                    <div class="k">Classe</div>
                    <div class="v"><?= esc($exam['class_name'] ?? 'N/A') ?></div>
                </div>
                <div class="kv-card">
                    <div class="k">Type d'examen</div>
                    <div class="v"><?= esc($exam['exam_type_translated'] ?? $exam['exam_type'] ?? 'N/A') ?></div>
                </div>
                <div class="kv-card">
                    <div class="k">Date</div>
                    <div class="v"><?= $exam['exam_date'] ? date_format(date_create($exam['exam_date']), 'd/m/Y') : 'N/A' ?></div>
                </div>
                <div class="kv-card">
                    <div class="k">Barème total</div>
                    <div class="v"><?= number_format((float)($exam['total_marks'] ?? 0), 2) ?> points</div>
                </div>
                <div class="kv-card">
                    <div class="k">Coefficient</div>
                    <div class="v"><?= number_format((float)($exam['coefficient'] ?? 1), 2) ?></div>
                </div>
                <div class="kv-card">
                    <div class="k">Statut</div>
                    <div class="v"><span class="pill <?= $statusPill ?>"><?= esc($exam['status_translated'] ?? $exam['status'] ?? 'N/A') ?></span></div>
                </div>
            </div>
        </div>
    </div>

    <!-- ══════════════════ STATISTIQUES DES NOTES ══════════════════ -->
    <div class="columns is-variable is-5">
        <div class="column is-8">
            <div class="panel-card">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-warning"><i class="fas fa-chart-bar"></i></span>
                        <span>Statistiques des notes saisies</span>
                    </p>
                </header>
                <div class="card-content" style="padding: 1.2rem;">
                    <div style="display: grid; grid-template-columns: repeat(4, minmax(0,1fr)); gap: .9rem; margin-bottom: 1.2rem;">
                        <div class="stat-kpi">
                            <div class="val"><?= count($grades) ?></div>
                            <div class="lbl">Notes saisies</div>
                        </div>
                        <div class="stat-kpi">
                            <div class="val"><?= number_format((float)($stats['average'] ?? 0), 2) ?></div>
                            <div class="lbl">Moyenne</div>
                        </div>
                        <div class="stat-kpi">
                            <div class="val"><?= (int)($stats['passed'] ?? 0) ?></div>
                            <div class="lbl">Réussite (≥<?= number_format($passMark, 0) ?>)</div>
                        </div>
                        <div class="stat-kpi">
                            <div class="val"><?= count($grades) > 0 ? number_format((int)($stats['passed'] ?? 0) / count($grades) * 100, 1) : 0 ?>%</div>
                            <div class="lbl">Taux réussite</div>
                        </div>
                    </div>

                    <!-- Notes detail table -->
                    <div style="overflow-x: auto;">
                        <table class="clean-table">
                            <thead>
                                <tr>
                                    <th>Étudiant</th>
                                    <th>Note obtenue</th>
                                    <th>Pourcentage</th>
                                    <th>Résultat</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($grades)): ?>
                                    <?php foreach (array_slice($grades, 0, 15) as $grade): ?>
                                    <?php
                                        $pct = ((float)($grade['marks_obtained'] ?? 0) / ((float)($exam['total_marks'] ?? 20))) * 100;
                                        $passed = (float)($grade['marks_obtained'] ?? 0) >= $passMark;
                                    ?>
                                    <tr>
                                        <td><strong><?= esc($grade['student_name'] ?? 'N/A') ?></strong></td>
                                        <td><?= number_format((float)($grade['marks_obtained'] ?? 0), 2) ?></td>
                                        <td><?= number_format($pct, 1) ?>%</td>
                                        <td><span class="pill <?= $passed ? 'pill-pass' : 'pill-fail' ?>"><?= $passed ? 'Réussi' : 'Échoué' ?></span></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="4" class="has-text-centered has-text-grey" style="padding: 2rem;">Aucune note n'a été saisie pour cet examen.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── SIDEBAR (4) ── -->
        <div class="column is-4">
            <div class="panel-card">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-success"><i class="fas fa-info"></i></span>
                        <span>Synthèse</span>
                    </p>
                </header>
                <div class="card-content" style="padding: 1rem 1.2rem; font-size: .85rem;">
                    <div style="display: flex; justify-content: space-between; padding: .5rem 0; border-bottom: 1px solid #f1f5f9;">
                        <span style="color: #6b7280;">ID examen</span>
                        <strong>#<?= (int)($exam['id'] ?? 0) ?></strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: .5rem 0; border-bottom: 1px solid #f1f5f9;">
                        <span style="color: #6b7280;">Année</span>
                        <strong><?= esc($exam['academic_year'] ?? 'N/A') ?></strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: .5rem 0; border-bottom: 1px solid #f1f5f9;">
                        <span style="color: #6b7280;">Élèves de classe</span>
                        <strong><?= count($students) ?></strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: .5rem 0; border-bottom: 1px solid #f1f5f9;">
                        <span style="color: #6b7280;">Notes saisies</span>
                        <strong><?= count($grades) ?>/<?= count($students) ?></strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: .5rem 0;">
                        <span style="color: #6b7280;">Créé le</span>
                        <strong><?= $exam['created_at'] ? date_format(date_create($exam['created_at']), 'd/m/Y H:i') : 'N/A' ?></strong>
                    </div>
                </div>
            </div>

            <div class="panel-card">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-link"><i class="fas fa-link"></i></span>
                        <span>Actions rapides</span>
                    </p>
                </header>
                <div class="card-content" style="padding: 1rem;">
                    <div class="buttons" style="flex-direction: column; align-items: stretch; gap: .4rem;">
                        <a href="<?= base_url('admin/examens/grades/enter/' . (int)($exam['id'] ?? 0)) ?>" class="button is-small is-light is-fullwidth">
                            <span class="icon"><i class="fas fa-edit"></i></span>
                            <span>Saisir notes</span>
                        </a>
                        <a href="<?= base_url('admin/examens/exams/' . (int)($exam['id'] ?? 0) . '/edit') ?>" class="button is-small is-light is-fullwidth">
                            <span class="icon"><i class="fas fa-pencil"></i></span>
                            <span>Modifier</span>
                        </a>
                        <a href="<?= base_url('admin/examens/exams') ?>" class="button is-small is-light is-fullwidth">
                            <span class="icon"><i class="fas fa-list"></i></span>
                            <span>Retour liste</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div><!-- .exam-view -->

<?= $this->endSection() ?>
