<?php helper('school'); ?>
<?php
$colors = school_colors();
$primary = $colors['primary'] ?? school_color('primary');
$secondary = $colors['secondary'] ?? school_color('secondary');
$accent = $colors['accent'] ?? school_color('accent');
$background = $colors['background'] ?? '#f8f9fa';
$textColor = $colors['text'] ?? '#333333';
$borderColor = $colors['border'] ?? '#e0e0e0';

$schoolName = school_name();
$schoolInfo = school_info();
$mainLogo = school_logo_local('main');
$stampLogo = school_logo_local('stamp');
$principalSignature = school_logo_local('principal');
$censorSignature = school_logo_local('censor');
$principalName = school_staff_name('principal');
$censorName = school_staff_name('censor');

$reportSettings = school_report_settings();
$bulletinTitle = (string) ($reportSettings['title'] ?? 'BULLETIN DE NOTES');
$bulletinFooter = (string) ($reportSettings['footer'] ?? 'Confidentiel - Document à conserver');

$legalFramework = school_legal_reference('framework');
$legalMinesec = school_legal_reference('minesec');
$legalMinedub = school_legal_reference('minedub');

$academicYear = (string) ($academic_year ?? $current_academic_year ?? date('Y') . '-' . (date('Y') + 1));
$periodLabel = (string) ($period ?: 'Période non spécifiée');
$className = (string) ($class['name'] ?? 'Classe non spécifiée');
$examName = (string) ($exam['name'] ?? 'Évaluation générale');
$examTotal = (float) ($exam['total_marks'] ?? 20);
$passMark = max((float) school_pass_mark(), 10.0);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulletins de Notes - <?= esc($schoolName) ?></title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            margin: 0;
            padding: 0;
            color: <?= esc($textColor) ?>;
            background: #ffffff;
            font-size: 11px;
        }
        .report-page {
            width: 100%;
            max-width: 780px;
            margin: 0 auto;
            padding: 14px;
            border: 1px solid <?= esc($borderColor) ?>;
            background: #fff;
            box-sizing: border-box;
        }
        .page-break {
            page-break-before: always;
        }
        .header {
            border: 1px solid <?= esc($borderColor) ?>;
            background: linear-gradient(135deg, <?= esc($primary) ?> 0%, <?= esc($secondary) ?> 55%, <?= esc($accent) ?> 100%);
            color: #fff;
            padding: 10px;
            margin-bottom: 12px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        .header-table td {
            vertical-align: top;
        }
        .logo-cell {
            width: 80px;
            text-align: center;
        }
        .logo-cell img {
            max-width: 64px;
            max-height: 64px;
            object-fit: contain;
            background: rgba(255,255,255,0.15);
            padding: 4px;
            border-radius: 6px;
        }
        .school-title {
            font-size: 18px;
            font-weight: 700;
            margin: 0 0 4px;
        }
        .doc-title {
            font-size: 13px;
            font-weight: 700;
            margin: 0 0 4px;
        }
        .header-meta {
            font-size: 10px;
            opacity: .95;
        }
        .student-box {
            border: 1px solid <?= esc($borderColor) ?>;
            background: <?= esc($background) ?>;
            padding: 8px;
            margin-bottom: 10px;
        }
        .student-name {
            font-size: 13px;
            font-weight: 700;
            color: <?= esc($primary) ?>;
            margin-bottom: 2px;
        }
        .student-meta {
            font-size: 10px;
            color: #5f6f82;
        }
        .pro-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .pro-table th {
            background: <?= esc($primary) ?>;
            color: #fff;
            border: 1px solid <?= esc($borderColor) ?>;
            padding: 6px;
            font-size: 10px;
            text-align: left;
        }
        .pro-table td {
            border: 1px solid <?= esc($borderColor) ?>;
            padding: 6px;
            font-size: 10px;
        }
        .total-row {
            background: #eef7f4;
            font-weight: 700;
        }
        .status-tag {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 10px;
            font-size: 9px;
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
        .signatures {
            width: 100%;
            border-collapse: collapse;
            margin-top: 14px;
        }
        .signatures td {
            width: 50%;
            vertical-align: top;
            text-align: center;
            padding: 6px;
        }
        .sig-title {
            font-size: 10px;
            font-weight: 700;
            color: <?= esc($primary) ?>;
            margin-bottom: 26px;
        }
        .sig-line {
            border-top: 1px solid #9aa8b6;
            padding-top: 4px;
            font-size: 9px;
            color: #5f6f82;
        }
        .sig-image {
            max-width: 90px;
            max-height: 34px;
            object-fit: contain;
            margin-bottom: 6px;
        }
        .footer {
            margin-top: 10px;
            border-top: 1px solid <?= esc($borderColor) ?>;
            padding-top: 8px;
            font-size: 9px;
            color: #5f6f82;
        }
        .legal {
            margin-top: 4px;
            line-height: 1.5;
        }
        .text-right {
            text-align: right;
        }
    </style>
</head>
<body data-school="<?= esc($schoolName) ?>" data-academic-year="<?= esc($academicYear) ?>" data-period="<?= esc($periodLabel) ?>" data-document="pdf-report-cards">
    <?php foreach (($students ?? []) as $index => $student): ?>
        <?php
        $studentGrades = array_values(array_filter($grades ?? [], static function ($grade) use ($student) {
            return (int) ($grade['student_id'] ?? 0) === (int) ($student['id'] ?? 0);
        }));

        $totalPoints = 0.0;
        $totalCoefficient = 0.0;

        foreach ($studentGrades as $grade) {
            $coef = (float) ($grade['subject_coefficient'] ?? $grade['coefficient'] ?? 1);
            $mark = (float) ($grade['marks_obtained'] ?? 0);
            $totalPoints += $mark * $coef;
            $totalCoefficient += $coef;
        }

        $average = $totalCoefficient > 0 ? round($totalPoints / $totalCoefficient, 2) : 0.0;
        $isPassed = $average >= $passMark;
        $rank = (int) ($reportCardRanks[(int) ($student['id'] ?? 0)] ?? 0);

        $appreciation = 'Insuffisant';
        if ($average >= 16) {
            $appreciation = 'Excellent';
        } elseif ($average >= 14) {
            $appreciation = 'Très Bien';
        } elseif ($average >= 12) {
            $appreciation = 'Bien';
        } elseif ($average >= $passMark) {
            $appreciation = 'Assez Bien';
        } elseif ($average >= 8) {
            $appreciation = 'Passable';
        }
        ?>

        <div class="report-page <?= $index > 0 ? 'page-break' : '' ?>" data-student-id="<?= (int) ($student['id'] ?? 0) ?>" data-class="<?= esc($className) ?>">
            <div class="header" style="border-color: <?= esc($accent) ?>;">
                <table class="header-table" role="presentation">
                    <tr>
                        <td class="logo-cell">
                            <?php if (!empty($mainLogo)): ?>
                                <img src="<?= esc($mainLogo) ?>" alt="Logo principal">
                            <?php endif; ?>
                        </td>
                        <td>
                            <p class="school-title"><?= esc($schoolName) ?></p>
                            <p class="doc-title"><?= esc($bulletinTitle) ?> - <?= esc($examName) ?></p>
                            <p class="header-meta">
                                Classe: <?= esc($className) ?> | Période: <?= esc($periodLabel) ?> | Année académique: <?= esc($academicYear) ?>
                            </p>
                        </td>
                        <td class="logo-cell text-right">
                            <?php if (!empty($stampLogo)): ?>
                                <img src="<?= esc($stampLogo) ?>" alt="Tampon établissement">
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="student-box">
                <div class="student-name"><?= esc(trim(($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? ''))) ?></div>
                <div class="student-meta">
                    Matricule: <?= esc($student['matricule'] ?? 'N/A') ?> |
                    Date de naissance: <?= !empty($student['date_of_birth']) ? esc(date('d/m/Y', strtotime((string) $student['date_of_birth']))) : 'N/A' ?> |
                    Rang: <?= $rank > 0 ? $rank : 'N/A' ?> |
                    Seuil de réussite: <?= number_format($passMark, 2) ?>/20
                </div>
            </div>

            <table class="pro-table">
                <thead>
                    <tr>
                        <th style="width:34%;">Matière</th>
                        <th style="width:15%;">Note</th>
                        <th style="width:12%;">Coefficient</th>
                        <th style="width:15%;">Points</th>
                        <th style="width:14%;">Appréciation</th>
                        <th style="width:10%;">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($studentGrades)): ?>
                        <?php foreach ($studentGrades as $grade): ?>
                            <?php
                            $mark = (float) ($grade['marks_obtained'] ?? 0);
                            $coef = (float) ($grade['subject_coefficient'] ?? $grade['coefficient'] ?? 1);
                            $weighted = $mark * $coef;
                            $gradeStatus = $mark >= $passMark ? 'success' : 'warning';

                            $gradeMention = 'Insuffisant';
                            if ($mark >= 16) {
                                $gradeMention = 'Excellent';
                            } elseif ($mark >= 14) {
                                $gradeMention = 'Très Bien';
                            } elseif ($mark >= 12) {
                                $gradeMention = 'Bien';
                            } elseif ($mark >= $passMark) {
                                $gradeMention = 'Assez Bien';
                            } elseif ($mark >= 8) {
                                $gradeMention = 'Passable';
                            }
                            ?>
                            <tr>
                                <td><?= esc($grade['subject_name'] ?? ('Matière #' . ($grade['subject_id'] ?? ''))) ?></td>
                                <td><strong><?= number_format($mark, 2) ?>/<?= number_format($examTotal, 2) ?></strong></td>
                                <td><?= number_format($coef, 2) ?></td>
                                <td><?= number_format($weighted, 2) ?></td>
                                <td><?= esc($gradeMention) ?></td>
                                <td>
                                    <span class="status-tag <?= $gradeStatus ?>">
                                        <?= $gradeStatus === 'success' ? 'Admis' : 'À renforcer' ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align:center;color:#6f7f90;">Aucune note disponible pour cet élève.</td>
                        </tr>
                    <?php endif; ?>

                    <tr class="total-row">
                        <td><strong>MOYENNE GÉNÉRALE</strong></td>
                        <td><strong><?= number_format($average, 2) ?>/<?= number_format($examTotal, 2) ?></strong></td>
                        <td><strong><?= number_format($totalCoefficient, 2) ?></strong></td>
                        <td><strong><?= number_format($totalPoints, 2) ?></strong></td>
                        <td><strong><?= esc($appreciation) ?></strong></td>
                        <td>
                            <span class="status-tag <?= $isPassed ? 'success' : 'warning' ?>">
                                <?= $isPassed ? 'RÉUSSI' : 'ÉCHOUÉ' ?>
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div style="border:1px solid <?= esc($borderColor) ?>;padding:8px;margin-top:8px;min-height:48px;">
                <strong style="color:<?= esc($primary) ?>;">Observations du conseil de classe:</strong>
            </div>

            <table class="signatures" role="presentation">
                <tr>
                    <td>
                        <div class="sig-title">Le Censeur</div>
                        <?php if (!empty($censorSignature)): ?>
                            <img class="sig-image" src="<?= esc($censorSignature) ?>" alt="Signature censeur">
                        <?php endif; ?>
                        <div class="sig-line"><?= esc($censorName) ?></div>
                    </td>
                    <td>
                        <div class="sig-title">Le Chef d'établissement</div>
                        <?php if (!empty($principalSignature)): ?>
                            <img class="sig-image" src="<?= esc($principalSignature) ?>" alt="Signature chef établissement">
                        <?php endif; ?>
                        <div class="sig-line"><?= esc($principalName) ?></div>
                    </td>
                </tr>
            </table>

            <div class="footer">
                <div class="legal">
                    <strong>Références légales:</strong><br>
                    <?= esc($legalFramework ?: 'Loi N°98/004 du 14 avril 1998 d\'orientation de l\'éducation au Cameroun') ?><br>
                    <?= esc($legalMinesec ?: 'Ministère de l\'Éducation Nationale (MINESEC)') ?> -
                    <?= esc($legalMinedub ?: 'Ministère de l\'Éducation de Base (MINEDUB)') ?><br>
                    Seuil réglementaire de réussite: <?= number_format($passMark, 2) ?>/20
                </div>
                <div style="margin-top:4px;"><?= esc($bulletinFooter) ?></div>
                <div style="margin-top:5px;">Document généré le <?= esc(date('d/m/Y à H:i')) ?> - <?= esc($schoolInfo['name'] ?? $schoolName) ?></div>
            </div>
        </div>
    <?php endforeach; ?>
</body>
</html>


