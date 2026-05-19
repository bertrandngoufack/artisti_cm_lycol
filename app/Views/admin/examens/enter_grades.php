<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
/* ═════════════════════════════════════════════════════════════
   EXAMENS / SAISIE NOTES — Charte LyCol Premium
   Palette : #1d3557 → #2a6f97 → #52b788
═════════════════════════════════════════════════════════════ */
.grades-enter { padding-bottom: 2rem; }

/* ── HERO SECTION ── */
.grades-enter .hero-card {
    background: linear-gradient(135deg, #1d3557 0%, #2a6f97 55%, #52b788 100%);
    color: #fff;
    border-radius: 24px;
    padding: 2rem 2.2rem;
    box-shadow: 0 24px 60px rgba(29,53,87,.22);
    margin-bottom: 1.4rem;
    position: relative;
    overflow: hidden;
}
.grades-enter .hero-card::before {
    content: '';
    position: absolute;
    top: -60px;
    right: -40px;
    width: 200px;
    height: 200px;
    border-radius: 50%;
    background: rgba(255,255,255,.08);
}
.grades-enter .hero-card::after {
    content: '';
    position: absolute;
    bottom: -70px;
    left: -30px;
    width: 180px;
    height: 180px;
    border-radius: 50%;
    background: rgba(255,255,255,.06);
}
.grades-enter .hero-card .title,
.grades-enter .hero-card .subtitle { color: #fff; }
.grades-enter .hero-eyebrow {
    background: rgba(255,255,255,.18);
    border: 1px solid rgba(255,255,255,.45);
    color: #fff;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: .4rem;
    padding: .4rem .8rem;
    border-radius: 20px;
    font-size: .7rem;
    text-transform: uppercase;
    letter-spacing: .08em;
}
.grades-enter .hero-stat {
    background: rgba(255,255,255,.14);
    border: 1px solid rgba(255,255,255,.28);
    border-radius: 12px;
    padding: .5rem .9rem;
    font-size: .75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .06em;
}

/* ── INFO PILLS GRID ── */
.grades-enter .info-pills {
    display: grid;
    grid-template-columns: repeat(4, minmax(0,1fr));
    gap: .8rem;
    margin-top: 1rem;
}
@media (max-width:1100px) { .grades-enter .info-pills { grid-template-columns: repeat(2,minmax(0,1fr)); } }
@media (max-width:700px)  { .grades-enter .info-pills { grid-template-columns: 1fr; } }
.grades-enter .info-pill {
    background: rgba(255,255,255,.12);
    border: 1px solid rgba(255,255,255,.25);
    border-radius: 12px;
    padding: .7rem .9rem;
    font-size: .75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .06em;
}
.grades-enter .info-pill .val { font-size: .95rem; margin-top: .3rem; }

/* ── PANEL CARDS ── */
.grades-enter .panel-card {
    background: #fff;
    border-radius: 20px;
    border: 1px solid rgba(15,23,42,.08);
    box-shadow: 0 14px 34px rgba(15,23,42,.07);
    overflow: hidden;
    margin-bottom: 1.2rem;
}
.grades-enter .panel-card .card-header { 
    border-bottom: 1px solid #f1f5f9; 
    background: #fafafa; 
    padding: 1rem 1.2rem;
    display: flex;
    align-items: center;
    gap: .6rem;
}
.grades-enter .panel-card .card-header-title { 
    font-size: .92rem; 
    font-weight: 700; 
    color: #1d3557; 
    display: flex;
    align-items: center;
    gap: .5rem;
    margin: 0;
}
.grades-enter .panel-card .card-header-icon {
    width: 28px;
    height: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    background: linear-gradient(135deg, #2a6f97, #52b788);
    color: #fff;
    font-size: .75rem;
}
.grades-enter .card-content { padding: 1.2rem; }

/* ── FILTER SECTION ── */
.grades-enter .filter-group {
    display: grid;
    grid-template-columns: repeat(2, minmax(0,1fr));
    gap: .8rem;
    margin-bottom: 1rem;
}
@media (max-width:760px) { .grades-enter .filter-group { grid-template-columns: 1fr; } }
.grades-enter .field { margin-bottom: .8rem; }
.grades-enter .label { font-size: .74rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #7b8794; }
.grades-enter .help { font-size: .75rem; color: #7b8794; margin-top: .25rem; }

/* ── TABLES ── */
.grades-enter .table-wrap { 
    overflow-x: auto;
    margin: -1.2rem;
    padding: 0 1.2rem;
}
.grades-enter .clean-table { 
    width: 100%; 
    border-collapse: collapse; 
    font-size: .86rem; 
}
.grades-enter .clean-table th {
    padding: .72rem 1rem;
    font-size: .68rem;
    text-transform: uppercase;
    letter-spacing: .06em;
    color: #7b8794;
    border-bottom: 2px solid #edf2f7;
    text-align: left;
    background: #f8fafc;
    font-weight: 700;
}
.grades-enter .clean-table td { 
    padding: .78rem 1rem; 
    border-bottom: 1px solid #f0f3f6; 
    vertical-align: middle;
}
.grades-enter .clean-table tr:last-child td { border-bottom: none; }
.grades-enter .clean-table tr:hover td { background: #f8fafd; }

/* ── INPUT FIELDS ── */
.grades-enter .input,
.grades-enter .select select,
.grades-enter .textarea {
    border-radius: 8px;
    border: 1px solid #d1dce6;
    font-size: .85rem;
}
.grades-enter .input:focus,
.grades-enter .select select:focus,
.grades-enter .textarea:focus {
    border-color: #2a6f97;
    box-shadow: 0 0 0 3px rgba(42,111,151,.1);
}
.grades-enter .input.is-danger {
    border-color: #dc2626;
    background-color: #fee2e2;
}

/* ── KPI GRID ── */
.grades-enter .kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0,1fr));
    gap: .9rem;
}
@media (max-width:1100px) { .grades-enter .kpi-grid { grid-template-columns: repeat(2,minmax(0,1fr)); } }
@media (max-width:700px)  { .grades-enter .kpi-grid { grid-template-columns: 1fr; } }
.grades-enter .kpi-card {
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
.grades-enter .kpi-card:hover { 
    box-shadow: 0 14px 36px rgba(29,53,87,.13); 
    transform: translateY(-2px); 
}
.grades-enter .kpi-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, #2a6f97, #52b788);
}
.grades-enter .kpi-card .kv { 
    font-size: 1.7rem; 
    font-weight: 800; 
    color: #1d3557; 
}
.grades-enter .kpi-card .kl { 
    margin-top: .25rem; 
    font-size: .71rem; 
    letter-spacing: .07em; 
    text-transform: uppercase; 
    color: #7b8794; 
}
.grades-enter .kpi-card .ki { 
    font-size: 1.2rem; 
    margin-bottom: .3rem; 
    color: #2a6f97; 
}

/* ── STATUS PILLS ── */
.grades-enter .pill {
    display: inline-block;
    padding: .3rem .7rem;
    border-radius: 18px;
    font-size: .73rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .05em;
}
.grades-enter .pill-pass { 
    background: #dcfce7; 
    color: #166534;
    border: 1px solid #86efac;
}
.grades-enter .pill-fail { 
    background: #fee2e2; 
    color: #991b1b;
    border: 1px solid #fca5a5;
}

/* ── BUTTON STYLES ── */
.grades-enter .button {
    border-radius: 8px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .05em;
    font-size: .75rem;
    border: none;
}
.grades-enter .btn-submit {
    background: linear-gradient(135deg, #1d3557, #2a6f97);
    color: #fff;
}
.grades-enter .btn-submit:hover {
    background: linear-gradient(135deg, #152a41, #234b6f);
}
.grades-enter .btn-cancel {
    background: #f1f5f9;
    color: #475569;
}
.grades-enter .btn-cancel:hover {
    background: #e2e8f0;
}

/* ── ACTION BAR ── */
.grades-enter .action-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: .75rem;
    flex-wrap: wrap;
    margin-top: 1.2rem;
    padding-top: 1rem;
    border-top: 1px solid #f0f3f6;
}

/* ── SIDEBAR ACADEMIC ── */
.grades-enter .sidebar-academic {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border: 1px solid rgba(15,23,42,.08);
    border-radius: 20px;
    padding: 1.2rem;
    margin-left: 1.4rem;
    font-size: .85rem;
    line-height: 1.6;
}
.grades-enter .sidebar-academic .title { 
    font-size: .92rem; 
    font-weight: 700; 
    color: #1d3557;
    margin-bottom: .8rem;
    display: flex;
    align-items: center;
    gap: .5rem;
}
.grades-enter .sidebar-academic .divider {
    height: 1px;
    background: #e2e8f0;
    margin: .8rem 0;
}
.grades-enter .sidebar-academic .item {
    display: flex;
    gap: .6rem;
    margin-bottom: .7rem;
}
.grades-enter .sidebar-academic .item-icon {
    flex-shrink: 0;
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #e0e7ff;
    color: #3730a3;
    font-size: .6rem;
}
.grades-enter .sidebar-academic .item-text {
    color: #475569;
    margin: 0;
}
.grades-enter .sidebar-academic .item-text strong {
    color: #1d3557;
}

/* ── ERROR/SUCCESS MESSAGES ── */
.grades-enter .alert-message {
    border-radius: 12px;
    border-left: 4px solid;
    padding: 1rem;
    margin-bottom: 1rem;
    font-size: .85rem;
}
.grades-enter .alert-danger {
    background: #fee2e2;
    border-left-color: #dc2626;
    color: #7f1d1d;
}
.grades-enter .alert-warning {
    background: #fef3c7;
    border-left-color: #d97706;
    color: #78350f;
}
.grades-enter .alert-success {
    background: #dcfce7;
    border-left-color: #16a34a;
    color: #15803d;
}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$exam = $exam ?? [];
$students = $students ?? [];
$grades = $grades ?? [];
$subjects = $subjects ?? [];
$selectedSubjectId = $selectedSubjectId ?? 0;
$passMark = ((float)($exam['total_marks'] ?? 20)) / 2;
?>

<div class="grades-enter">

    <!-- ══════════════════ NAVIGATION ══════════════════ -->
    <nav class="breadcrumb mb-4">
        <ul>
            <li><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
            <li><a href="<?= base_url('admin/examens') ?>">Examens</a></li>
            <li><a href="<?= base_url('admin/examens/grades') ?>">Gestion Notes</a></li>
            <li class="is-active"><a href="#" aria-current="page">Saisie Notes</a></li>
        </ul>
    </nav>

    <!-- ══════════════════ HERO ══════════════════ -->
    <section class="hero-card">
        <div class="columns is-vcentered mb-0">
            <div class="column is-8">
                <p class="hero-eyebrow">
                    <span class="icon"><i class="fas fa-pen-alt"></i></span>
                    Saisie et suivi
                </p>
                <h1 class="title is-3 is-spaced"><?= esc($exam['name'] ?? 'Examen') ?></h1>
                <p class="subtitle is-6" style="color:rgba(255,255,255,.88);">
                    Saisissez les notes par matière avec validation automatique du barème et suivi des indicateurs académiques en temps réel.
                </p>
                <div class="info-pills">
                    <div class="info-pill">
                        <span class="icon" style="color:rgba(255,255,255,.6);"><i class="fas fa-university"></i></span>
                        <div class="val"><?= esc($exam['class_name'] ?? 'N/A') ?></div>
                    </div>
                    <div class="info-pill">
                        <span class="icon" style="color:rgba(255,255,255,.6);"><i class="fas fa-file-signature"></i></span>
                        <div class="val"><?= esc($exam['exam_type'] ?? 'N/A') ?></div>
                    </div>
                    <div class="info-pill">
                        <span class="icon" style="color:rgba(255,255,255,.6);"><i class="fas fa-ruler"></i></span>
                        <div class="val">Barème: <?= number_format((float)($exam['total_marks'] ?? 20), 2) ?> pts</div>
                    </div>
                    <div class="info-pill">
                        <span class="icon" style="color:rgba(255,255,255,.6);"><i class="fas fa-calendar-alt"></i></span>
                        <div class="val"><?= date_format(date_create($exam['exam_date'] ?? 'now'), 'd/m/Y') ?></div>
                    </div>
                </div>
            </div>
            <div class="column is-4 has-text-right-desktop">
                <a href="<?= base_url('admin/examens/grades') ?>" class="button btn-cancel" style="width: 100%;">
                    <span class="icon"><i class="fas fa-arrow-left"></i></span>
                    <span>Retour liste</span>
                </a>
            </div>
        </div>
    </section>

    <!-- ══════════════════ ALERTS ══════════════════ -->
    <?php if (session('success')): ?>
    <div class="alert-message alert-success">
        <strong>✓ Succès!</strong> <?= esc(session('success')) ?>
    </div>
    <?php endif; ?>

    <?php if (session('warning')): ?>
    <div class="alert-message alert-warning">
        <strong>⚠ Attention!</strong> <?= esc(session('warning')) ?>
    </div>
    <?php endif; ?>

    <?php if (session('errors') && is_array(session('errors'))): ?>
    <div class="alert-message alert-danger">
        <strong>✕ Erreurs détectées:</strong>
        <ul style="margin: .5rem 0 0 1.4rem; padding: 0;">
            <?php foreach (session('errors') as $error): ?>
            <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <!-- ══════════════════ FORM SECTION ══════════════════ -->
    <div class="columns is-variable is-5">
        <div class="column is-9">

            <!-- ── FILTER PANEL ── -->
            <div class="panel-card">
                <div class="card-header">
                    <div class="card-header-icon"><i class="fas fa-filter"></i></div>
                    <h3 class="card-header-title">Paramètres de saisie</h3>
                </div>
                <div class="card-content">
                    <div class="filter-group">
                        <div>
                            <label class="label">Matière évaluée</label>
                            <div class="control">
                                <div class="select is-fullwidth">
                                    <select id="subject-filter" name="subject_filter">
                                        <option value="0">-- Toutes matières --</option>
                                        <?php foreach ($subjects as $subject): ?>
                                        <option value="<?= $subject['id'] ?>" <?= (int)$selectedSubjectId === (int)$subject['id'] ? 'selected' : '' ?>>
                                            <?= esc($subject['name']) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <p class="help">Sélectionnez une matière pour filtrer la liste des élèves</p>
                        </div>
                        <div>
                            <label class="label">Règle métier</label>
                            <p class="help" style="margin-top: .5rem;">
                                ✓ Notes saisies: suivi en temps réel<br/>
                                ✓ Cellules vides: ignorées (saisie progressive)<br/>
                                ✓ Seuil réussite: ≥ <?= number_format($passMark, 2) ?>/<?= number_format((float)($exam['total_marks'] ?? 20), 2) ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ── GRADES TABLE ── -->
            <div class="panel-card">
                <div class="card-header">
                    <div class="card-header-icon"><i class="fas fa-table"></i></div>
                    <h3 class="card-header-title">Saisie des notes</h3>
                </div>
                <div class="card-content">
                    <form action="<?= base_url('admin/examens/grades/store') ?>" method="post" id="gradesForm">
                        <?= csrf_field() ?>
                        <input type="hidden" name="exam_id" value="<?= (int)($exam['id'] ?? 0) ?>">
                        <input type="hidden" name="subject_id" id="selected-subject-id" value="<?= (int)$selectedSubjectId ?>">

                        <div class="table-wrap">
                            <table class="clean-table">
                                <thead>
                                    <tr>
                                        <th>Matricule</th>
                                        <th>Nom Complet</th>
                                        <th>Note (/<?= esc($exam['total_marks']) ?>)</th>
                                        <th>Pourcentage</th>
                                        <th>Statut</th>
                                        <th>Commentaires</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($students)): ?>
                                        <?php foreach ($students as $student): ?>
                                            <?php 
                                            $existingGrade = null;
                                            foreach ($grades as $grade) {
                                                if ($grade['student_id'] == $student['id']) {
                                                    $existingGrade = $grade;
                                                    break;
                                                }
                                            }
                                            ?>
                                            <tr>
                                                <td><?= esc($student['matricule'] ?? 'N/A') ?></td>
                                                <td><?= esc($student['last_name'] ?? 'N/A') ?> <?= esc($student['first_name'] ?? '') ?></td>
                                                <td>
                                                    <input 
                                                        class="input grade-input <?= session('errors.grades.' . $student['id'] . '.marks') ? 'is-danger' : '' ?>" 
                                                        type="number" 
                                                        name="grades[<?= $student['id'] ?>][marks]" 
                                                        value="<?= old('grades.' . $student['id'] . '.marks', $existingGrade['marks_obtained'] ?? '') ?>" 
                                                        min="0" 
                                                        max="<?= esc($exam['total_marks']) ?>" 
                                                        step="0.25"
                                                        data-student="<?= $student['id'] ?>"
                                                        data-max="<?= esc($exam['total_marks']) ?>"
                                                        placeholder="0.00"
                                                        style="width: 80px;">
                                                </td>
                                                <td>
                                                    <span class="percentage-display" id="percentage-<?= $student['id'] ?>">
                                                        <?php if ($existingGrade): ?>
                                                            <?= number_format(((float)$existingGrade['marks_obtained'] / (float)$exam['total_marks']) * 100, 1) ?>%
                                                        <?php endif; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="status-display" id="status-<?= $student['id'] ?>">
                                                        <?php if ($existingGrade): ?>
                                                            <?php if ((float)$existingGrade['marks_obtained'] >= (float)$passMark): ?>
                                                                <span class="pill pill-pass">Réussi</span>
                                                            <?php else: ?>
                                                                <span class="pill pill-fail">Échoué</span>
                                                            <?php endif; ?>
                                                        <?php endif; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <textarea 
                                                        class="textarea" 
                                                        name="grades[<?= $student['id'] ?>][remarks]" 
                                                        rows="2" 
                                                        placeholder="Remarques optionnelles"
                                                        style="font-size: .85rem;"><?= old('grades.' . $student['id'] . '.remarks', $existingGrade['remarks'] ?? '') ?></textarea>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="has-text-centered has-text-grey">
                                                Aucun élève trouvé pour cette classe
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="action-bar">
                            <p class="help mb-0">
                                <i class="fas fa-info-circle"></i>
                                Vous pouvez saisir partiellement et enregistrer. Les cellules vides sont ignorées.
                            </p>
                            <div class="buttons mb-0">
                                <button type="submit" class="button btn-submit">
                                    <span class="icon"><i class="fas fa-save"></i></span>
                                    <span>Enregistrer</span>
                                </button>
                                <a href="<?= base_url('admin/examens/grades') ?>" class="button btn-cancel">
                                    <span class="icon"><i class="fas fa-times"></i></span>
                                    <span>Annuler</span>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- ── STATISTICS ── -->
            <div class="panel-card">
                <div class="card-header">
                    <div class="card-header-icon"><i class="fas fa-chart-bar"></i></div>
                    <h3 class="card-header-title">Statistiques en temps réel</h3>
                </div>
                <div class="card-content">
                    <div class="kpi-grid">
                        <div class="kpi-card">
                            <div class="ki"><i class="fas fa-users"></i></div>
                            <div class="kv" id="total-students">0</div>
                            <div class="kl">Élèves</div>
                        </div>
                        <div class="kpi-card">
                            <div class="ki"><i class="fas fa-pen-fancy"></i></div>
                            <div class="kv" id="grades-entered">0</div>
                            <div class="kl">Notes saisies</div>
                        </div>
                        <div class="kpi-card">
                            <div class="ki"><i class="fas fa-chart-line"></i></div>
                            <div class="kv" id="average-score">0.00</div>
                            <div class="kl">Moyenne</div>
                        </div>
                        <div class="kpi-card">
                            <div class="ki"><i class="fas fa-check-circle"></i></div>
                            <div class="kv" id="pass-rate">0%</div>
                            <div class="kl">Taux réussite</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- ══════════════════ SIDEBAR ACADÉMIQUE ══════════════════ -->
        <div class="column is-3">
            <div class="sidebar-academic">
                <div class="title">
                    <span class="icon"><i class="fas fa-book-open"></i></span>
                    Contexte académique
                </div>

                <div class="divider"></div>

                <div class="item">
                    <div class="item-icon"><i class="fas fa-check"></i></div>
                    <div class="item-text">
                        <strong>Seuil réussite:</strong><br/>
                        ≥ <?= number_format($passMark, 2) ?> / <?= number_format((float)($exam['total_marks'] ?? 20), 2) ?> (50%)
                    </div>
                </div>

                <div class="item">
                    <div class="item-icon"><i class="fas fa-sync"></i></div>
                    <div class="item-text">
                        <strong>Redoublement:</strong><br/>
                        Moyenne &lt; 8/20 possible
                    </div>
                </div>

                <div class="item">
                    <div class="item-icon"><i class="fas fa-calculator"></i></div>
                    <div class="item-text">
                        <strong>Calcul:</strong><br/>
                        Moyenne pondérée par coefficient
                    </div>
                </div>

                <div class="divider"></div>

                <div class="title" style="margin-top: 1rem;">
                    <span class="icon"><i class="fas fa-balance-scale"></i></span>
                    Conformité légale
                </div>

                <div class="item">
                    <div class="item-icon">M</div>
                    <div class="item-text">
                        <strong>MINESEC:</strong><br/>
                        6ème → Terminale (niveaux 9-15)<br/>
                        Système pondéré, trimestres
                    </div>
                </div>

                <div class="item">
                    <div class="item-icon">m</div>
                    <div class="item-text">
                        <strong>MINEDUB:</strong><br/>
                        CP → CM2 (niveaux 1-8)<br/>
                        Contrôle continu, évaluation formative
                    </div>
                </div>

                <div class="item">
                    <div class="item-icon"><i class="fas fa-file-pdf"></i></div>
                    <div class="item-text">
                        <strong>Loi N°98/004:</strong><br/>
                        14 avril 1998 — Éducation Cameroun
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const gradeInputs = document.querySelectorAll('.grade-input');
    const maxMarks = <?= esc($exam['total_marks']) ?>;
    const passMark = <?= json_encode((float)$passMark) ?>;
    const subjectFilter = document.getElementById('subject-filter');
    const selectedSubjectInput = document.getElementById('selected-subject-id');

    // Subject filter handler
    if (subjectFilter && selectedSubjectInput) {
        subjectFilter.addEventListener('change', function() {
            const url = new URL(window.location.href);
            url.searchParams.set('subject_id', this.value);
            window.location.href = url.toString();
        });
        selectedSubjectInput.value = subjectFilter.value;
    }
    
    // Grade input handler
    gradeInputs.forEach(input => {
        input.addEventListener('input', function() {
            const studentId = this.dataset.student;
            let value = parseFloat(this.value) || 0;
            const max = parseFloat(this.dataset.max);
            
            // Strict validation (0 to max)
            if (value < 0) {
                this.value = 0;
                value = 0;
            } else if (value > max) {
                this.value = max;
                value = max;
            }
            
            // Update percentage
            const percentage = max > 0 ? (value / max) * 100 : 0;
            const percentageDisplay = document.getElementById(`percentage-${studentId}`);
            percentageDisplay.textContent = percentage.toFixed(1) + '%';
            
            // Update status
            const statusDisplay = document.getElementById(`status-${studentId}`);
            if (value >= passMark) {
                statusDisplay.innerHTML = '<span class="pill pill-pass">Réussi</span>';
            } else if (value > 0) {
                statusDisplay.innerHTML = '<span class="pill pill-fail">Échoué</span>';
            } else {
                statusDisplay.innerHTML = '';
            }
            
            updateStatistics();
        });
    });
    
    function updateStatistics() {
        const rawValues = Array.from(gradeInputs).map(input => input.value.trim());
        const enteredGrades = rawValues.filter(value => value !== '').map(value => parseFloat(value));
        const validGrades = enteredGrades.filter(grade => !isNaN(grade));
        
        const totalStudents = gradeInputs.length;
        const gradesEntered = validGrades.length;
        const averageScore = validGrades.length > 0 ? validGrades.reduce((a, b) => a + b, 0) / validGrades.length : 0;
        const passedCount = validGrades.filter(grade => grade >= passMark).length;
        const passRate = validGrades.length > 0 ? (passedCount / validGrades.length) * 100 : 0;
        
        document.getElementById('total-students').textContent = totalStudents;
        document.getElementById('grades-entered').textContent = gradesEntered;
        document.getElementById('average-score').textContent = averageScore.toFixed(2);
        document.getElementById('pass-rate').textContent = passRate.toFixed(1) + '%';
    }
    
    // Form validation
    document.getElementById('gradesForm').addEventListener('submit', function(e) {
        let isValid = true;
        
        gradeInputs.forEach(input => {
            if (input.value.trim() === '') {
                input.classList.remove('is-danger');
                return;
            }

            const value = parseFloat(input.value);
            const max = parseFloat(input.dataset.max);
            
            if (isNaN(value) || value < 0 || value > max) {
                input.classList.add('is-danger');
                isValid = false;
            } else {
                input.classList.remove('is-danger');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('Veuillez corriger les notes invalides. Les notes doivent être entre 0 et ' + maxMarks);
        }
    });
    
    // Initialize statistics
    updateStatistics();
});
</script>

<?= $this->endSection() ?>
