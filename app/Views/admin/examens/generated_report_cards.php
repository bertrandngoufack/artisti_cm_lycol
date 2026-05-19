<?php
$this->extend('admin/layout');
helper('school');

$colors = school_colors();
$primary = $colors['primary'] ?? school_color('primary');
$secondary = $colors['secondary'] ?? school_color('secondary');
$accent = $colors['accent'] ?? school_color('accent');
$background = $colors['background'] ?? '#f8f9fa';
$textColor = $colors['text'] ?? '#333333';
$borderColor = $colors['border'] ?? '#e0e0e0';

$schoolName = school_name();
$schoolData = school_info();
$logoMain = school_logo('main');
$logoStamp = school_logo('stamp');
$logoFallback = school_info('logo');
$mainLogo = $logoMain ?: ($logoFallback ?: '');

$academicYear = (string) ($academic_year ?? $current_academic_year ?? date('Y') . '-' . (date('Y') + 1));
$periodLabel = (string) ($period ?: 'Période non spécifiée');
$className = (string) ($class['name'] ?? (!empty($class_id) ? 'Classe #' . $class_id : 'Classe non spécifiée'));

$examTotal = (float) ($exam['total_marks'] ?? 20);
$passMark = (float) ($pass_mark ?? school_pass_mark());
if ($passMark < 10.0) {
    $passMark = 10.0;
}

$legalFramework = school_legal_reference('framework');
$legalMinesec = school_legal_reference('minesec');
$legalMinedub = school_legal_reference('minedub');
$legalRegulation = school_legal_reference('regulation');

$totalStudents = count($students ?? []);
$studentsWithGrades = 0;
$classAverageAccumulator = 0.0;
$studentStats = [];

foreach (($students ?? []) as $student) {
    $studentGrades = array_values(array_filter($grades ?? [], static function ($grade) use ($student) {
        return (int) ($grade['student_id'] ?? 0) === (int) $student['id'];
    }));

    $totalPoints = 0.0;
    $totalCoefficient = 0.0;

    foreach ($studentGrades as $grade) {
        $coef = (float) ($grade['subject_coefficient'] ?? $grade['coefficient'] ?? 1);
        $mark = (float) ($grade['marks_obtained'] ?? 0);
        $totalPoints += $mark * $coef;
        $totalCoefficient += $coef;
    }

    $avg = $totalCoefficient > 0 ? round($totalPoints / $totalCoefficient, 2) : 0.0;
    if (!empty($studentGrades)) {
        $studentsWithGrades++;
        $classAverageAccumulator += $avg;
    }

    $studentStats[(int) $student['id']] = [
        'grades' => $studentGrades,
        'average' => $avg,
        'subjects_count' => count($studentGrades),
        'status_ok' => $avg >= $passMark,
    ];
}

$classAverage = $studentsWithGrades > 0 ? round($classAverageAccumulator / $studentsWithGrades, 2) : 0;
$classPassCount = count(array_filter($studentStats, static function ($entry) {
    return !empty($entry['grades']) && ($entry['status_ok'] ?? false);
}));
$classPassRate = $studentsWithGrades > 0 ? round(($classPassCount / $studentsWithGrades) * 100, 1) : 0;
?>

<?= $this->section('styles') ?>
<style>
    .rcard-shell {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
        margin-bottom: 2rem;
    }

    .rcard-main-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 280px;
        gap: 1rem;
        align-items: start;
    }

    @media (max-width: 1080px) {
        .rcard-main-grid {
            grid-template-columns: 1fr;
        }
    }

    .rcard-hero {
        background: linear-gradient(135deg, <?= esc($primary) ?> 0%, <?= esc($secondary) ?> 55%, <?= esc($accent) ?> 100%);
        border-radius: 18px;
        box-shadow: 0 18px 42px rgba(29, 53, 87, 0.27);
        color: #fff;
        padding: 1.9rem 2rem 1.6rem;
        position: relative;
        overflow: hidden;
    }

    .rcard-hero::before {
        content: '';
        position: absolute;
        top: -75px;
        right: -50px;
        width: 275px;
        height: 275px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.06);
    }

    .rcard-hero::after {
        content: '';
        position: absolute;
        bottom: -80px;
        left: -42px;
        width: 230px;
        height: 230px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.05);
    }

    .rcard-hero-head {
        position: relative;
        z-index: 1;
        display: flex;
        gap: .9rem;
        align-items: center;
    }

    .rcard-logo-wrap {
        width: 64px;
        height: 64px;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, .28);
        background: rgba(255, 255, 255, .12);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex: 0 0 64px;
    }

    .rcard-logo-wrap img {
        max-width: 54px;
        max-height: 54px;
        object-fit: contain;
    }

    .rcard-eyebrow {
        font-size: .68rem;
        font-weight: 700;
        letter-spacing: .12em;
        text-transform: uppercase;
        opacity: .84;
        margin-bottom: .42rem;
    }

    .rcard-title {
        margin: 0 0 .45rem;
        color: #fff;
        font-size: 1.72rem;
        line-height: 1.24;
        font-weight: 800;
    }

    .rcard-subtitle {
        margin: 0;
        color: rgba(255, 255, 255, .9);
        font-size: .88rem;
        line-height: 1.58;
        max-width: 52rem;
    }

    .rcard-pill-row {
        position: relative;
        z-index: 1;
        margin-top: .9rem;
    }

    .rcard-pill {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        padding: .28rem .68rem;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, .3);
        background: rgba(255, 255, 255, .14);
        font-size: .72rem;
        font-weight: 700;
        margin-right: .4rem;
        margin-top: .45rem;
    }

    .rcard-kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: .75rem;
    }

    @media (max-width: 980px) {
        .rcard-kpi-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 650px) {
        .rcard-kpi-grid {
            grid-template-columns: 1fr;
        }
    }

    .rcard-kpi {
        border: 1px solid <?= esc($borderColor) ?>;
        background: #fff;
        border-radius: 10px;
        padding: .82rem .9rem;
        text-align: center;
    }

    .rcard-kpi-value {
        font-size: 1.5rem;
        line-height: 1;
        color: <?= esc($primary) ?>;
        font-weight: 800;
    }

    .rcard-kpi-label {
        margin-top: .35rem;
        font-size: .71rem;
        color: #7f8d9f;
        text-transform: uppercase;
        letter-spacing: .05em;
    }

    .rcard-card {
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 2px 14px rgba(0, 0, 0, .06);
        overflow: hidden;
        border: 1px solid rgba(224, 224, 224, .4);
    }

    .rcard-head {
        padding: .92rem 1.2rem;
        border-bottom: 1px solid #eef2f5;
        background: linear-gradient(to right, rgba(29, 53, 87, .06), rgba(82, 183, 136, .06));
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: .75rem;
        flex-wrap: wrap;
    }

    .rcard-title-sm {
        font-size: .93rem;
        font-weight: 700;
        color: #314256;
        display: flex;
        align-items: center;
        gap: .5rem;
    }

    .rcard-chip {
        width: 28px;
        height: 28px;
        border-radius: 7px;
        background: linear-gradient(135deg, <?= esc($primary) ?>, <?= esc($secondary) ?>);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: .75rem;
    }

    .rcard-body {
        padding: 1.15rem 1.2rem;
        background: <?= esc($background) ?>;
    }

    .pro-table-wrap {
        overflow-x: auto;
    }

    .pro-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 980px;
        background: #fff;
    }

    .pro-table thead th {
        padding: .72rem .86rem;
        font-size: .69rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .07em;
        color: #8892a0;
        border-bottom: 2px solid #eef2f6;
        white-space: nowrap;
    }

    .pro-table tbody td {
        padding: .8rem .86rem;
        font-size: .87rem;
        border-bottom: 1px solid #f1f4f7;
        vertical-align: middle;
        color: <?= esc($textColor) ?>;
    }

    .pro-table tbody tr:hover td {
        background: #f2fbff;
    }

    .rcard-score {
        font-weight: 700;
        color: <?= esc($primary) ?>;
    }

    .status-tag {
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        padding: .22rem .6rem;
        border-radius: 18px;
        font-size: .72rem;
        font-weight: 700;
    }

    .status-tag.success {
        background: #e8f9ef;
        color: #1c7b49;
        border: 1px solid #bae8cd;
    }

    .status-tag.warning {
        background: #ffeceb;
        color: #a73221;
        border: 1px solid #f3b8b1;
    }

    .status-tag.info {
        background: #eef5ff;
        color: #2f5f8f;
        border: 1px solid #cfe1f5;
    }

    .rcard-detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .8rem;
    }

    @media (max-width: 950px) {
        .rcard-detail-grid {
            grid-template-columns: 1fr;
        }
    }

    .rcard-detail-card {
        border: 1px solid #edf1f5;
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
    }

    .rcard-detail-head {
        padding: .75rem .9rem;
        background: #f8fbff;
        border-bottom: 1px solid #edf2f7;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: .6rem;
        flex-wrap: wrap;
    }

    .rcard-detail-name {
        font-size: .88rem;
        font-weight: 700;
        color: #213449;
    }

    .rcard-detail-meta {
        font-size: .74rem;
        color: #7f8d9f;
    }

    .rcard-detail-body {
        padding: .75rem .9rem;
    }

    .rcard-mini-table {
        width: 100%;
        border-collapse: collapse;
    }

    .rcard-mini-table th {
        font-size: .67rem;
        text-transform: uppercase;
        letter-spacing: .05em;
        color: #8b95a3;
        text-align: left;
        border-bottom: 1px solid #edf2f7;
        padding: .45rem .35rem;
    }

    .rcard-mini-table td {
        font-size: .82rem;
        color: #33485f;
        border-bottom: 1px solid #f3f6f9;
        padding: .45rem .35rem;
    }

    .btn-primary {
        background: linear-gradient(135deg, <?= esc($primary) ?>, <?= esc($secondary) ?>);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-weight: 700;
    }

    .btn-secondary {
        background: <?= esc($accent) ?>;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-weight: 700;
    }

    .rcard-sidebar {
        position: sticky;
        top: 1rem;
    }

    .rcard-legal-list {
        margin: 0;
        padding-left: 1rem;
    }

    .rcard-legal-list li {
        margin-bottom: .55rem;
        font-size: .78rem;
        color: #536576;
    }

    .rcard-divider {
        height: 1px;
        background: #edf2f7;
        margin: .8rem 0;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="rcard-shell"
     data-school="<?= esc($schoolName) ?>"
     data-academic-year="<?= esc($academicYear) ?>"
     data-period="<?= esc($periodLabel) ?>"
     data-module="report-cards">

    <nav class="breadcrumb" aria-label="breadcrumbs">
        <ul>
            <li><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
            <li><a href="<?= base_url('admin/examens') ?>">Examens</a></li>
            <li><a href="<?= base_url('admin/examens/report-cards') ?>">Bulletins</a></li>
            <li class="is-active"><a href="#" aria-current="page">Génération</a></li>
        </ul>
    </nav>

    <section class="rcard-hero">
        <div class="rcard-hero-head">
            <?php if (!empty($mainLogo)): ?>
                <div class="rcard-logo-wrap">
                    <img src="<?= esc($mainLogo) ?>" alt="Logo établissement">
                </div>
            <?php endif; ?>
            <div>
                <p class="rcard-eyebrow"><i class="fas fa-file-alt" style="margin-right:6px;"></i>Restitution académique</p>
                <h1 class="rcard-title">Bulletins Générés</h1>
                <p class="rcard-subtitle">Synthèse par élève, détail par matière et actions d'export cohérentes pour le suivi pédagogique, les conseils de classe et l'archivage administratif de <?= esc($schoolName) ?>.</p>
            </div>
        </div>
        <div class="rcard-pill-row">
            <span class="rcard-pill"><i class="fas fa-school"></i><?= esc($className) ?></span>
            <span class="rcard-pill"><i class="fas fa-calendar-alt"></i><?= esc($academicYear) ?></span>
            <span class="rcard-pill"><i class="fas fa-layer-group"></i><?= esc($periodLabel) ?></span>
            <span class="rcard-pill"><i class="fas fa-check-double"></i>Seuil: <?= number_format($passMark, 2) ?>/<?= number_format($examTotal, 2) ?></span>
            <?php if (!empty($exam)): ?>
                <span class="rcard-pill"><i class="fas fa-file-signature"></i><?= esc($exam['name']) ?> (<?= esc((string) $exam['total_marks']) ?> pts)</span>
            <?php endif; ?>
        </div>
    </section>

    <div class="rcard-main-grid">
        <div>
            <div class="rcard-kpi-grid">
                <div class="rcard-kpi">
                    <div class="rcard-kpi-value"><?= number_format($totalStudents) ?></div>
                    <div class="rcard-kpi-label">Élèves actifs</div>
                </div>
                <div class="rcard-kpi">
                    <div class="rcard-kpi-value"><?= number_format($studentsWithGrades) ?></div>
                    <div class="rcard-kpi-label">Élèves notés</div>
                </div>
                <div class="rcard-kpi">
                    <div class="rcard-kpi-value"><?= number_format($classAverage, 2) ?>/<?= number_format($examTotal, 2) ?></div>
                    <div class="rcard-kpi-label">Moyenne classe</div>
                </div>
                <div class="rcard-kpi">
                    <div class="rcard-kpi-value"><?= number_format($classPassRate, 1) ?>%</div>
                    <div class="rcard-kpi-label">Taux de réussite</div>
                </div>
            </div>

            <?php if (!empty($students)): ?>
                <div class="rcard-card" style="margin-top: 1rem;">
                    <div class="rcard-head">
                        <div class="rcard-title-sm"><span class="rcard-chip"><i class="fas fa-list"></i></span>Synthèse des Bulletins</div>
                        <div class="buttons are-small mb-0">
                            <a href="<?= base_url('admin/examens/report-cards') ?>" class="button btn-secondary">Retour paramètres</a>
                        </div>
                    </div>
                    <div class="rcard-body">
                        <div class="pro-table-wrap">
                            <table class="pro-table">
                                <thead>
                                    <tr>
                                        <th>Élève</th>
                                        <th>Matières notées</th>
                                        <th>Moyenne pondérée</th>
                                        <th>Rang</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($students as $student): ?>
                                        <?php $entry = $studentStats[(int) $student['id']] ?? ['grades' => [], 'average' => 0, 'subjects_count' => 0, 'status_ok' => false]; ?>
                                        <?php $rank = (int) ($reportCardRanks[(int) $student['id']] ?? 0); ?>
                                        <tr>
                                            <td>
                                                <div class="has-text-weight-semibold"><?= esc(trim(($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? ''))) ?></div>
                                                <div class="is-size-7 has-text-grey"><?= esc($student['matricule'] ?? 'N/A') ?></div>
                                            </td>
                                            <td><?= (int) ($entry['subjects_count'] ?? 0) ?></td>
                                            <td><span class="rcard-score"><?= number_format((float) ($entry['average'] ?? 0), 2) ?>/<?= number_format($examTotal, 2) ?></span></td>
                                            <td><span class="tag is-info is-light"><?= $rank > 0 ? $rank : 'N/A' ?></span></td>
                                            <td>
                                                <?php if (!empty($entry['grades']) && !empty($entry['status_ok'])): ?>
                                                    <span class="status-tag success">Réussi</span>
                                                <?php elseif (!empty($entry['grades'])): ?>
                                                    <span class="status-tag warning">Échoué</span>
                                                <?php else: ?>
                                                    <span class="status-tag info">Sans note</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="buttons are-small mb-0">
                                                    <form method="post" action="<?= base_url('admin/examens/report-cards/pdf') ?>"
                                                          data-school="<?= esc($schoolName) ?>"
                                                          data-academic-year="<?= esc($academicYear) ?>"
                                                          data-period="<?= esc($periodLabel) ?>"
                                                          data-student-id="<?= (int) $student['id'] ?>">
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="student_id" value="<?= (int) $student['id'] ?>">
                                                        <input type="hidden" name="class_id" value="<?= (int) ($class_id ?? 0) ?>">
                                                        <input type="hidden" name="exam_id" value="<?= esc((string) ($exam_id ?? '')) ?>">
                                                        <input type="hidden" name="period" value="<?= esc((string) ($period ?? '')) ?>">
                                                        <button type="submit" class="button btn-primary"><span class="icon is-small"><i class="fas fa-file-pdf"></i></span><span>PDF</span></button>
                                                    </form>
                                                    <form method="post" action="<?= base_url('admin/examens/report-cards/excel') ?>"
                                                          data-school="<?= esc($schoolName) ?>"
                                                          data-academic-year="<?= esc($academicYear) ?>"
                                                          data-student-id="<?= (int) $student['id'] ?>">
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="student_id" value="<?= (int) $student['id'] ?>">
                                                        <input type="hidden" name="exam_id" value="<?= esc((string) ($exam_id ?? '')) ?>">
                                                        <button type="submit" class="button btn-secondary"><span class="icon is-small"><i class="fas fa-file-excel"></i></span></button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="rcard-card" style="margin-top: 1rem;">
                    <div class="rcard-head">
                        <div class="rcard-title-sm"><span class="rcard-chip"><i class="fas fa-book-open"></i></span>Détail par Matière</div>
                    </div>
                    <div class="rcard-body">
                        <div class="rcard-detail-grid">
                            <?php foreach ($students as $student): ?>
                                <?php $entry = $studentStats[(int) $student['id']] ?? ['grades' => [], 'average' => 0, 'subjects_count' => 0, 'status_ok' => false]; ?>
                                <article class="rcard-detail-card">
                                    <div class="rcard-detail-head">
                                        <div>
                                            <div class="rcard-detail-name"><?= esc(trim(($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? ''))) ?></div>
                                            <div class="rcard-detail-meta">Matricule: <?= esc($student['matricule'] ?? 'N/A') ?> · <?= (int) ($entry['subjects_count'] ?? 0) ?> matière(s)</div>
                                        </div>
                                        <div><span class="rcard-score"><?= number_format((float) ($entry['average'] ?? 0), 2) ?>/<?= number_format($examTotal, 2) ?></span></div>
                                    </div>
                                    <div class="rcard-detail-body">
                                        <?php if (!empty($entry['grades'])): ?>
                                            <table class="rcard-mini-table">
                                                <thead>
                                                    <tr>
                                                        <th>Matière</th>
                                                        <th>Note</th>
                                                        <th>Coeff.</th>
                                                        <th>Points</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($entry['grades'] as $grade): ?>
                                                        <?php $coef = (float) ($grade['subject_coefficient'] ?? $grade['coefficient'] ?? 1); ?>
                                                        <tr>
                                                            <td><?= esc($grade['subject_name'] ?? ('Matière #' . ($grade['subject_id'] ?? ''))) ?></td>
                                                            <td><?= number_format((float) ($grade['marks_obtained'] ?? 0), 2) ?>/<?= number_format($examTotal, 2) ?></td>
                                                            <td><?= number_format($coef, 2) ?></td>
                                                            <td><?= number_format(((float) ($grade['marks_obtained'] ?? 0)) * $coef, 2) ?></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        <?php else: ?>
                                            <p class="has-text-grey is-size-7 mb-0">Aucune note disponible pour cet élève.</p>
                                        <?php endif; ?>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="rcard-card" style="margin-top: 1rem;">
                    <div class="rcard-head"><div class="rcard-title-sm"><span class="rcard-chip"><i class="fas fa-download"></i></span>Actions en Lot</div></div>
                    <div class="rcard-body">
                        <div class="buttons">
                            <form method="post" action="<?= base_url('admin/examens/report-cards/download-all-pdf') ?>"
                                  data-school="<?= esc($schoolName) ?>"
                                  data-academic-year="<?= esc($academicYear) ?>"
                                  data-period="<?= esc($periodLabel) ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="class_id" value="<?= (int) ($class_id ?? 0) ?>">
                                <input type="hidden" name="exam_id" value="<?= esc((string) ($exam_id ?? '')) ?>">
                                <input type="hidden" name="period" value="<?= esc((string) ($period ?? '')) ?>">
                                <button type="submit" class="button btn-primary"><span class="icon"><i class="fas fa-file-pdf"></i></span><span>Télécharger tous les PDF</span></button>
                            </form>
                            <form method="post" action="<?= base_url('admin/examens/report-cards/export-all-excel') ?>"
                                  data-school="<?= esc($schoolName) ?>"
                                  data-academic-year="<?= esc($academicYear) ?>"
                                  data-period="<?= esc($periodLabel) ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="class_id" value="<?= (int) ($class_id ?? 0) ?>">
                                <input type="hidden" name="period" value="<?= esc((string) ($period ?? '')) ?>">
                                <input type="hidden" name="academic_year" value="<?= esc($academicYear) ?>">
                                <button type="submit" class="button btn-secondary"><span class="icon"><i class="fas fa-file-excel"></i></span><span>Exporter Excel</span></button>
                            </form>
                            <form method="post" action="<?= base_url('admin/examens/report-cards/print-all') ?>"
                                  data-school="<?= esc($schoolName) ?>"
                                  data-academic-year="<?= esc($academicYear) ?>"
                                  data-period="<?= esc($periodLabel) ?>">
                                <?= csrf_field() ?>
                                <button type="submit" class="button is-warning"><span class="icon"><i class="fas fa-print"></i></span><span>Préparer impression</span></button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="rcard-card" style="margin-top: 1rem;">
                    <div class="rcard-body has-text-centered">
                        <p class="has-text-grey">Aucun élève actif trouvé pour cette classe.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <aside class="rcard-sidebar">
            <div class="rcard-card">
                <div class="rcard-head">
                    <div class="rcard-title-sm"><span class="rcard-chip"><i class="fas fa-balance-scale"></i></span>Références légales</div>
                </div>
                <div class="rcard-body" style="background:#fff;">
                    <ul class="rcard-legal-list">
                        <li><strong>MINESEC:</strong> <?= esc($legalMinesec ?: 'Ministère de l\'Éducation Nationale (MINESEC)') ?></li>
                        <li><strong>MINEDUB:</strong> <?= esc($legalMinedub ?: 'Ministère de l\'Éducation de Base (MINEDUB)') ?></li>
                        <li><strong>Cadre:</strong> <?= esc($legalFramework ?: 'Loi N°98/004 du 14 avril 1998') ?></li>
                        <li><strong>Réglementation:</strong> <?= esc($legalRegulation ?: 'Arrêté d\'organisation pédagogique des cycles d\'enseignement') ?></li>
                    </ul>
                    <div class="rcard-divider"></div>
                    <p class="is-size-7 has-text-grey mb-2"><strong>Conformité bulletin:</strong> seuil réglementaire <?= number_format($passMark, 2) ?>/20.</p>
                    <p class="is-size-7 has-text-grey mb-0">Établissement: <?= esc($schoolData['name'] ?? $schoolName) ?></p>
                    <?php if (!empty($logoStamp)): ?>
                        <div style="margin-top:.8rem;">
                            <img src="<?= esc($logoStamp) ?>" alt="Tampon établissement" style="max-width:82px;max-height:82px;object-fit:contain;">
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </aside>
    </div>
</div>
<?= $this->endSection() ?>
