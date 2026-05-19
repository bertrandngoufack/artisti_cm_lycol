<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
/* ================================================================
   REPORT RESULT — Charte LyCol Indigo/Violet
================================================================ */
.rr-shell { display:flex; flex-direction:column; gap:1.4rem; margin-bottom:2.5rem; }

/* Header bar */
.rr-header { background:linear-gradient(135deg,#2d1b69 0%,#667eea 58%,#764ba2 100%); border-radius:16px; box-shadow:0 14px 36px rgba(45,27,105,.26); color:#fff; padding:1.6rem 2rem 1.45rem; position:relative; overflow:hidden; }
.rr-header::before { content:''; position:absolute; top:-60px; right:-50px; width:240px; height:240px; border-radius:50%; background:rgba(255,255,255,.06); }
.rr-header .rh-eyebrow { font-size:.65rem; font-weight:700; letter-spacing:.14em; text-transform:uppercase; opacity:.76; margin-bottom:.5rem; }
.rr-header .rh-title   { font-size:1.55rem; font-weight:800; color:#fff; margin:0 0 .3rem; }
.rr-header .rh-meta    { font-size:.8rem; color:rgba(255,255,255,.8); margin-bottom:1rem; }
.rr-header .btn-back   { background:rgba(255,255,255,.15); border:1px solid rgba(255,255,255,.27); color:#fff; border-radius:8px; font-size:.78rem; font-weight:700; }
.rr-header .btn-back:hover { background:rgba(255,255,255,.27); }
.rr-header .btn-csv    { background:#ffd166; border:none; color:#2d1b69; border-radius:8px; font-size:.78rem; font-weight:700; }
.rr-header .btn-csv:hover  { background:#ffbc2e; }

/* Filters badge row */
.filters-bar { background:#fff; border-radius:11px; box-shadow:0 2px 10px rgba(0,0,0,.05); padding:.75rem 1.1rem; display:flex; align-items:center; gap:.6rem; flex-wrap:wrap; border:1px solid rgba(0,0,0,.04); }
.filter-badge { display:inline-flex; align-items:center; gap:.35rem; font-size:.75rem; font-weight:700; border-radius:20px; padding:.2rem .6rem; }
.fb-year    { background:#e8e8ff; color:#5b6fd8; }
.fb-cycle   { background:#e9f7ef; color:#27ae60; }
.fb-class   { background:#eaf4fb; color:#2980b9; }
.fb-subject { background:#fef5e9; color:#e67e22; }
.fb-teacher { background:#fdf2f0; color:#c0392b; }
.filter-label { font-size:.76rem; color:#999; font-weight:600; }

/* Result panel */
.rr-panel { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; border:1px solid rgba(0,0,0,.04); }
.rr-panel-hdr { padding:.85rem 1.25rem; border-bottom:1px solid #f2f2f2; background:#fafafa; display:flex; align-items:center; justify-content:space-between; gap:.6rem; }
.rr-panel-left { display:flex; align-items:center; gap:.55rem; }
.rr-panel-badge { width:30px; height:30px; border-radius:8px; background:linear-gradient(135deg,#3a2a7a,#667eea); display:flex; align-items:center; justify-content:center; color:#fff; font-size:.75rem; flex-shrink:0; }
.rr-panel-title { font-weight:700; font-size:.87rem; color:#363636; }
.rr-panel-count { font-size:.72rem; background:#f0f0ff; color:#5b6fd8; border-radius:20px; padding:.15rem .55rem; font-weight:600; }

/* Table */
.rr-table { width:100%; border-collapse:collapse; font-size:.82rem; }
.rr-table thead th { background:#f8f8ff; color:#5b6fd8; font-weight:700; font-size:.68rem; text-transform:uppercase; letter-spacing:.07em; padding:.65rem .9rem; border-bottom:1px solid #ededf8; text-align:left; white-space:nowrap; }
.rr-table tbody td { padding:.7rem .9rem; border-bottom:1px solid #f8f8f8; color:#333; vertical-align:middle; }
.rr-table tbody tr:last-child td { border-bottom:none; }
.rr-table tbody tr:hover td { background:#fafaff; }
.name-cell { font-weight:700; color:#1a1a2e; }
.code-pill  { display:inline-block; background:#f0f0ff; color:#5b6fd8; border-radius:6px; padding:.1rem .45rem; font-size:.7rem; font-weight:700; margin-left:.3rem; }
.val-highlight { font-weight:700; color:#2d1b69; }
.badge-principal { background:#fffbee; color:#9a6300; border:1px solid #ffd980; border-radius:20px; font-size:.68rem; font-weight:700; padding:.1rem .45rem; }
.badge-suppl     { background:#f5f5f5; color:#888; border-radius:20px; font-size:.68rem; font-weight:600; padding:.1rem .45rem; }
.coeff-badge { display:inline-block; background:#eaf4fb; color:#2980b9; border-radius:20px; padding:.1rem .5rem; font-size:.7rem; font-weight:700; }
.day-pill { display:inline-block; background:#f0f0ff; color:#5b6fd8; border-radius:6px; padding:.12rem .5rem; font-size:.72rem; font-weight:700; }

/* Summary cards */
.summary-kpis { display:grid; grid-template-columns:repeat(4,1fr); gap:.9rem; margin-bottom:1rem; }
@media(max-width:900px){ .summary-kpis{grid-template-columns:repeat(2,1fr);} }
.skpi-card { background:linear-gradient(135deg,#f8f8ff,#f2f2ff); border-radius:12px; border:1px solid #e0e0f0; padding:1rem 1.1rem; text-align:center; }
.skpi-val  { font-size:1.65rem; font-weight:800; color:#2d1b69; line-height:1; }
.skpi-lbl  { font-size:.68rem; font-weight:600; color:#888; text-transform:uppercase; letter-spacing:.05em; margin-top:.2rem; }

/* Empty state */
.empty-state { text-align:center; padding:2.5rem 1rem; }
.empty-state .ei { font-size:2.5rem; color:#ddd; margin-bottom:.8rem; }
.empty-state .et { font-size:.9rem; font-weight:700; color:#aaa; margin-bottom:.35rem; }
.empty-state .es { font-size:.8rem; color:#bbb; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$days = [1=>'Lundi',2=>'Mardi',3=>'Mercredi',4=>'Jeudi',5=>'Vendredi',6=>'Samedi'];
?>
<div class="rr-shell">

    <?php if (!empty($etudes_year_fallback) && !empty($etudes_fallback_message)): ?>
    <article class="message is-warning is-light" style="border-radius:10px;">
        <div class="message-body">
            <strong>Contexte académique :</strong> <?= esc($etudes_fallback_message) ?>
        </div>
    </article>
    <?php endif; ?>

    <!-- HEADER -->
    <div class="rr-header">
        <div class="columns is-vcentered">
            <div class="column">
                <p class="rh-eyebrow"><i class="fas fa-file-alt mr-1"></i>Rapport Pédagogique — <?= esc($reportLabel ?? $reportType ?? 'Rapport') ?></p>
                <h1 class="rh-title"><?= esc($title) ?></h1>
                <p class="rh-meta">
                    Généré le <?= date('d/m/Y à H:i') ?>
                    &nbsp;·&nbsp; Année académique : <strong style="color:#ffd166;"><?= esc($academicYear ?? '—') ?></strong>
                </p>
                <div class="buttons mb-0">
                    <a href="<?= base_url('admin/etudes/reports?academic_year=' . urlencode((string) ($academicYear ?? ''))) ?>" class="button btn-back is-small">
                        <span class="icon is-small"><i class="fas fa-arrow-left"></i></span><span>Rapports</span>
                    </a>
                    <a href="<?= base_url('admin/etudes?academic_year=' . urlencode((string) ($academicYear ?? ''))) ?>" class="button btn-back is-small">
                        <span class="icon is-small"><i class="fas fa-home"></i></span><span>Module Études</span>
                    </a>
                </div>
            </div>
            <div class="column is-narrow">
                <!-- Export CSV (POST) -->
                <form method="post" action="<?= base_url('admin/etudes/reports/export/csv') ?>" style="display:inline;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="report_type"   value="<?= esc($reportType ?? 'summary') ?>">
                    <input type="hidden" name="academic_year" value="<?= esc($academicYear ?? '') ?>">
                    <input type="hidden" name="cycle_id"      value="<?= esc($cycleId ?? '') ?>">
                    <input type="hidden" name="class_id"      value="<?= esc($classId ?? '') ?>">
                    <input type="hidden" name="subject_id"    value="<?= esc($subjectId ?? '') ?>">
                    <input type="hidden" name="teacher_id"    value="<?= esc($teacherId ?? '') ?>">
                    <button type="submit" class="button btn-csv is-small">
                        <span class="icon is-small"><i class="fas fa-file-csv"></i></span><span>Export CSV</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- FILTRES APPLIQUÉS -->
    <?php if ($cycleId || $classId || $subjectId || $teacherId): ?>
    <div class="filters-bar">
        <span class="filter-label"><i class="fas fa-filter mr-1"></i>Filtres :</span>
        <span class="filter-badge fb-year"><i class="fas fa-calendar-alt"></i> <?= esc($academicYear) ?></span>
        <?php if (!empty($filters['cycle'])): ?>
        <span class="filter-badge fb-cycle"><i class="fas fa-layer-group"></i> <?= esc($filters['cycle']['name']) ?></span>
        <?php endif; ?>
        <?php if (!empty($filters['class'])): ?>
        <span class="filter-badge fb-class"><i class="fas fa-chalkboard"></i> <?= esc($filters['class']['name']) ?></span>
        <?php endif; ?>
        <?php if (!empty($filters['subject'])): ?>
        <span class="filter-badge fb-subject"><i class="fas fa-book-open"></i> <?= esc($filters['subject']['name']) ?></span>
        <?php endif; ?>
        <?php if (!empty($filters['teacher'])): ?>
        <span class="filter-badge fb-teacher"><i class="fas fa-chalkboard-teacher"></i> <?= esc($filters['teacher']['first_name'] . ' ' . $filters['teacher']['last_name']) ?></span>
        <?php endif; ?>
    </div>
    <?php else: ?>
    <div class="filters-bar">
        <span class="filter-label"><i class="fas fa-globe mr-1"></i>Périmètre :</span>
        <span class="filter-badge fb-year"><i class="fas fa-calendar-alt"></i> <?= esc($academicYear ?? '—') ?></span>
        <span class="filter-badge fb-cycle">Tous les cycles</span>
    </div>
    <?php endif; ?>

    <!-- ================================================================
         CONTENU DU RAPPORT
    ================================================================ -->

    <?php if ($reportType === 'summary' && is_array($reportData)): ?>
    <!-- SYNTHESE GENERALE -->
    <?php $summaryStats = $reportData['stats'] ?? []; ?>
    <div class="summary-kpis">
        <div class="skpi-card"><div class="skpi-val"><?= number_format($summaryStats['totalCycles'] ?? 0) ?></div><div class="skpi-lbl">Cycles</div></div>
        <div class="skpi-card"><div class="skpi-val"><?= number_format($summaryStats['totalClasses'] ?? 0) ?></div><div class="skpi-lbl">Classes</div></div>
        <div class="skpi-card"><div class="skpi-val"><?= number_format($summaryStats['totalSubjects'] ?? 0) ?></div><div class="skpi-lbl">Matières</div></div>
        <div class="skpi-card"><div class="skpi-val"><?= number_format($summaryStats['totalTeachers'] ?? 0) ?></div><div class="skpi-lbl">Enseignants</div></div>
    </div>

    <!-- Cycles summary table -->
    <div class="rr-panel">
        <div class="rr-panel-hdr">
            <div class="rr-panel-left">
                <div class="rr-panel-badge"><i class="fas fa-layer-group"></i></div>
                <span class="rr-panel-title">Synthèse par Cycle</span>
                <span class="rr-panel-count"><?= count($reportData['cycles'] ?? []) ?> cycles</span>
            </div>
        </div>
        <div>
            <?php if (!empty($reportData['cycles'])): ?>
            <table class="rr-table">
                <thead><tr>
                    <th>Cycle</th><th>Classes</th><th>Élèves</th><th>Enseignants</th>
                </tr></thead>
                <tbody>
                <?php foreach ($reportData['cycles'] as $row): ?>
                <tr>
                    <td><span class="name-cell"><?= esc($row['cycle']['name']) ?></span> <span class="code-pill"><?= esc($row['cycle']['code']) ?></span></td>
                    <td class="val-highlight"><?= (int)$row['classes_count'] ?></td>
                    <td><?= (int)$row['students_count'] ?></td>
                    <td><?= (int)$row['teachers_count'] ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state"><div class="ei"><i class="fas fa-layer-group"></i></div><div class="et">Aucun cycle</div></div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Assignations summary -->
    <?php if (!empty($reportData['assignments'])): ?>
    <div class="rr-panel">
        <div class="rr-panel-hdr">
            <div class="rr-panel-left">
                <div class="rr-panel-badge" style="background:linear-gradient(135deg,#5a1a80,#8e44ad);"><i class="fas fa-user-tie"></i></div>
                <span class="rr-panel-title">Assignations de l'Année</span>
                <span class="rr-panel-count"><?= count($reportData['assignments']) ?></span>
            </div>
        </div>
        <div>
            <table class="rr-table">
                <thead><tr>
                    <th>Enseignant</th><th>Classe</th><th>Matière</th><th>Statut</th><th>Année</th>
                </tr></thead>
                <tbody>
                <?php foreach (array_slice($reportData['assignments'], 0, 10) as $asgn): ?>
                <tr>
                    <td class="name-cell"><?= esc($asgn['first_name'] . ' ' . $asgn['last_name']) ?></td>
                    <td><?= esc($asgn['class_name']) ?></td>
                    <td><?= esc($asgn['subject_name']) ?></td>
                    <td>
                        <?php if ($asgn['is_principal']): ?>
                        <span class="badge-principal">Titulaire</span>
                        <?php else: ?>
                        <span class="badge-suppl">Suppléant</span>
                        <?php endif; ?>
                    </td>
                    <td><?= esc($asgn['academic_year']) ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <?php elseif ($reportType === 'cycles'): ?>
    <!-- RAPPORT CYCLES -->
    <div class="rr-panel">
        <div class="rr-panel-hdr">
            <div class="rr-panel-left">
                <div class="rr-panel-badge" style="background:linear-gradient(135deg,#0f4a35,#27ae60);"><i class="fas fa-layer-group"></i></div>
                <span class="rr-panel-title">Rapport par Cycle</span>
                <span class="rr-panel-count"><?= count($reportData ?? []) ?> cycles</span>
            </div>
        </div>
        <div>
            <?php if (!empty($reportData)): ?>
            <table class="rr-table">
                <thead><tr>
                    <th>Cycle</th><th>Code</th><th>Classes</th><th>Élèves</th><th>Enseignants</th>
                </tr></thead>
                <tbody>
                <?php foreach ($reportData as $row): ?>
                <tr>
                    <td class="name-cell"><?= esc($row['cycle']['name']) ?></td>
                    <td><span class="code-pill"><?= esc($row['cycle']['code']) ?></span></td>
                    <td class="val-highlight"><?= (int)$row['classes_count'] ?></td>
                    <td><?= (int)$row['students_count'] ?></td>
                    <td><?= (int)$row['teachers_count'] ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state"><div class="ei"><i class="fas fa-layer-group"></i></div><div class="et">Aucune donnée</div><div class="es">Vérifiez les filtres sélectionnés</div></div>
            <?php endif; ?>
        </div>
    </div>

    <?php elseif ($reportType === 'classes'): ?>
    <!-- RAPPORT CLASSES -->
    <div class="rr-panel">
        <div class="rr-panel-hdr">
            <div class="rr-panel-left">
                <div class="rr-panel-badge"><i class="fas fa-chalkboard"></i></div>
                <span class="rr-panel-title">Rapport par Classe</span>
                <span class="rr-panel-count"><?= count($reportData ?? []) ?> classes</span>
            </div>
        </div>
        <div>
            <?php if (!empty($reportData)): ?>
            <table class="rr-table">
                <thead><tr>
                    <th>Classe</th><th>Cycle</th><th>Capacité</th><th>Élèves</th><th>Enseignants</th><th>Matières</th><th>Séances EDT</th>
                </tr></thead>
                <tbody>
                <?php foreach ($reportData as $row): ?>
                <tr>
                    <td class="name-cell"><?= esc($row['class']['name']) ?> <span class="code-pill"><?= esc($row['class']['code'] ?? '') ?></span></td>
                    <td><?= esc($row['class']['cycle_name'] ?? 'N/A') ?></td>
                    <td><?= (int)($row['class']['capacity'] ?? 0) ?></td>
                    <td class="val-highlight"><?= (int)$row['students_count'] ?></td>
                    <td><?= (int)$row['teachers_count'] ?></td>
                    <td><?= (int)$row['subjects_count'] ?></td>
                    <td><?= (int)$row['timetable_hours'] ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state"><div class="ei"><i class="fas fa-chalkboard"></i></div><div class="et">Aucune classe</div><div class="es">Créez des classes pour ce cycle</div></div>
            <?php endif; ?>
        </div>
    </div>

    <?php elseif ($reportType === 'subjects'): ?>
    <!-- RAPPORT MATIÈRES -->
    <div class="rr-panel">
        <div class="rr-panel-hdr">
            <div class="rr-panel-left">
                <div class="rr-panel-badge" style="background:linear-gradient(135deg,#1a4a80,#2980b9);"><i class="fas fa-book-open"></i></div>
                <span class="rr-panel-title">Rapport par Matière</span>
                <span class="rr-panel-count"><?= count($reportData ?? []) ?> matières</span>
            </div>
        </div>
        <div>
            <?php if (!empty($reportData)): ?>
            <table class="rr-table">
                <thead><tr>
                    <th>Matière</th><th>Code</th><th>Coeff.</th><th>Classes couvertes</th><th>Enseignants</th><th>Assignations</th>
                </tr></thead>
                <tbody>
                <?php foreach ($reportData as $row): ?>
                <tr>
                    <td class="name-cell"><?= esc($row['subject']['name']) ?></td>
                    <td><span class="code-pill"><?= esc($row['subject']['code']) ?></span></td>
                    <td><span class="coeff-badge">×<?= number_format((float)($row['subject']['coefficient'] ?? 1), 1) ?></span></td>
                    <td class="val-highlight"><?= (int)$row['classes_count'] ?></td>
                    <td><?= (int)$row['teachers_count'] ?></td>
                    <td><?= (int)$row['assignments_count'] ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state"><div class="ei"><i class="fas fa-book-open"></i></div><div class="et">Aucune matière</div></div>
            <?php endif; ?>
        </div>
    </div>

    <?php elseif ($reportType === 'assignments'): ?>
    <!-- RAPPORT ASSIGNATIONS -->
    <div class="rr-panel">
        <div class="rr-panel-hdr">
            <div class="rr-panel-left">
                <div class="rr-panel-badge" style="background:linear-gradient(135deg,#5a1a80,#8e44ad);"><i class="fas fa-user-tie"></i></div>
                <span class="rr-panel-title">Rapport Assignations Enseignants</span>
                <span class="rr-panel-count"><?= count($reportData ?? []) ?> assignation(s)</span>
            </div>
        </div>
        <div>
            <?php if (!empty($reportData)): ?>
            <table class="rr-table">
                <thead><tr>
                    <th>Enseignant</th><th>Classe</th><th>Matière</th><th>Statut</th><th>Année Acad.</th>
                </tr></thead>
                <tbody>
                <?php foreach ($reportData as $asgn): ?>
                <tr>
                    <td class="name-cell"><?= esc($asgn['first_name'] . ' ' . $asgn['last_name']) ?></td>
                    <td><?= esc($asgn['class_name']) ?></td>
                    <td><?= esc($asgn['subject_name']) ?></td>
                    <td>
                        <?php if ($asgn['is_principal']): ?>
                        <span class="badge-principal"><i class="fas fa-star" style="font-size:.6rem;"></i> Titulaire</span>
                        <?php else: ?>
                        <span class="badge-suppl">Suppléant</span>
                        <?php endif; ?>
                    </td>
                    <td><?= esc($asgn['academic_year']) ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <div class="ei"><i class="fas fa-user-tie"></i></div>
                <div class="et">Aucune assignation trouvée</div>
                <div class="es">Modifiez les filtres ou créez des assignations</div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <?php elseif ($reportType === 'timetable'): ?>
    <!-- RAPPORT EMPLOI DU TEMPS -->
    <div class="rr-panel">
        <div class="rr-panel-hdr">
            <div class="rr-panel-left">
                <div class="rr-panel-badge" style="background:linear-gradient(135deg,#7b341e,#c0392b);"><i class="fas fa-calendar-alt"></i></div>
                <span class="rr-panel-title">Rapport Emploi du Temps</span>
                <span class="rr-panel-count"><?= count($reportData ?? []) ?> séance(s)</span>
            </div>
        </div>
        <div>
            <?php if (!empty($reportData)): ?>
            <table class="rr-table">
                <thead><tr>
                    <th>Jour</th><th>Heure</th><th>Classe</th><th>Matière</th><th>Enseignant</th><th>Salle</th>
                </tr></thead>
                <tbody>
                <?php foreach ($reportData as $tt): ?>
                <tr>
                    <td><span class="day-pill"><?= esc($days[$tt['day_of_week']] ?? '—') ?></span></td>
                    <td style="font-size:.8rem;color:#555;"><?= esc(substr($tt['start_time'], 0, 5)) ?> – <?= esc(substr($tt['end_time'], 0, 5)) ?></td>
                    <td class="name-cell"><?= esc($tt['class_name']) ?></td>
                    <td><?= esc($tt['subject_name']) ?></td>
                    <td><?= esc(trim(($tt['first_name'] ?? '') . ' ' . ($tt['last_name'] ?? ''))) ?: '<span style="color:#ccc;">—</span>' ?></td>
                    <td><?= esc($tt['room'] ?? '—') ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <div class="ei"><i class="fas fa-calendar-alt"></i></div>
                <div class="et">Aucune séance trouvée</div>
                <div class="es">Configurez des emplois du temps dans le module dédié</div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <?php else: ?>
    <!-- Type inconnu -->
    <div class="rr-panel">
        <div class="empty-state">
            <div class="ei"><i class="fas fa-question-circle"></i></div>
            <div class="et">Type de rapport non reconnu</div>
            <div class="es">Retournez à la page des rapports et sélectionnez un type valide</div>
        </div>
    </div>
    <?php endif; ?>

</div>
<?= $this->endSection() ?>
