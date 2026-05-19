<?php
$days = [1 => 'Lundi', 2 => 'Mardi', 3 => 'Mercredi', 4 => 'Jeudi', 5 => 'Vendredi', 6 => 'Samedi'];
$reportType = $reportType ?? 'summary';
$reportLabel = $reportLabel ?? ucfirst((string) $reportType);
$academicYear = $academicYear ?? '—';
$filters = $filters ?? [];
$reportData = $reportData ?? [];

$renderTeacherName = static function ($row): string {
    return trim((string) (($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? '')));
};
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Rapport Études') ?></title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            margin: 26px;
            color: #1f2937;
            font-size: 12px;
            line-height: 1.45;
        }
        .header {
            border: 1px solid #d8dcf4;
            border-radius: 12px;
            padding: 18px 20px;
            margin-bottom: 18px;
            background: linear-gradient(135deg, #f6f4ff 0%, #eef2ff 100%);
        }
        .eyebrow {
            font-size: 10px;
            font-weight: bold;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: #667eea;
            margin-bottom: 6px;
        }
        h1 {
            margin: 0 0 6px;
            font-size: 24px;
            color: #2d1b69;
        }
        .meta {
            margin: 0;
            color: #4b5563;
            font-size: 11px;
        }
        .filters {
            margin-top: 10px;
            color: #374151;
            font-size: 11px;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 999px;
            border: 1px solid #d6daf8;
            background: #eef2ff;
            color: #4338ca;
            font-size: 10px;
            font-weight: bold;
            margin: 4px 6px 0 0;
        }
        .kpis {
            width: 100%;
            margin-bottom: 18px;
            border-collapse: separate;
            border-spacing: 10px 0;
        }
        .kpi {
            width: 25%;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            text-align: center;
            padding: 12px 8px;
            background: #fafafa;
        }
        .kpi .value {
            display: block;
            font-size: 22px;
            font-weight: bold;
            color: #2d1b69;
        }
        .kpi .label {
            display: block;
            margin-top: 4px;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: #6b7280;
        }
        .panel-title {
            margin: 18px 0 8px;
            font-size: 14px;
            font-weight: bold;
            color: #111827;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        th {
            text-align: left;
            background: #f3f4f6;
            color: #374151;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .06em;
            padding: 8px 9px;
            border: 1px solid #e5e7eb;
        }
        td {
            padding: 8px 9px;
            border: 1px solid #e5e7eb;
            vertical-align: top;
        }
        .name {
            font-weight: bold;
            color: #111827;
        }
        .muted {
            color: #6b7280;
        }
        .chip {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 999px;
            background: #eef2ff;
            color: #4338ca;
            font-size: 10px;
            font-weight: bold;
        }
        .note {
            margin-top: 24px;
            font-size: 10px;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
            padding-top: 10px;
        }
        .empty {
            border: 1px dashed #d1d5db;
            border-radius: 10px;
            padding: 18px;
            color: #6b7280;
            text-align: center;
            margin-bottom: 14px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="eyebrow">LyCol · Module Etudes · Rapport imprimable</div>
        <h1><?= esc($reportLabel) ?></h1>
        <p class="meta">
            <?= esc($title ?? 'Rapport Études') ?>
            | Année académique : <strong><?= esc($academicYear) ?></strong>
            | Généré le <?= date('d/m/Y à H:i') ?>
        </p>
        <div class="filters">
            <span class="badge">Année <?= esc($academicYear) ?></span>
            <?php if (!empty($filters['cycle'])): ?>
                <span class="badge">Cycle <?= esc($filters['cycle']['name']) ?></span>
            <?php endif; ?>
            <?php if (!empty($filters['class'])): ?>
                <span class="badge">Classe <?= esc($filters['class']['name']) ?></span>
            <?php endif; ?>
            <?php if (!empty($filters['subject'])): ?>
                <span class="badge">Matière <?= esc($filters['subject']['name']) ?></span>
            <?php endif; ?>
            <?php if (!empty($filters['teacher'])): ?>
                <span class="badge">Enseignant <?= esc(($filters['teacher']['first_name'] ?? '') . ' ' . ($filters['teacher']['last_name'] ?? '')) ?></span>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($reportType === 'summary' && is_array($reportData)): ?>
        <?php $summaryStats = $reportData['stats'] ?? []; ?>
        <table class="kpis">
            <tr>
                <td class="kpi"><span class="value"><?= number_format((int) ($summaryStats['totalCycles'] ?? 0)) ?></span><span class="label">Cycles</span></td>
                <td class="kpi"><span class="value"><?= number_format((int) ($summaryStats['totalClasses'] ?? 0)) ?></span><span class="label">Classes</span></td>
                <td class="kpi"><span class="value"><?= number_format((int) ($summaryStats['totalSubjects'] ?? 0)) ?></span><span class="label">Matières</span></td>
                <td class="kpi"><span class="value"><?= number_format((int) ($summaryStats['totalTeachers'] ?? 0)) ?></span><span class="label">Enseignants</span></td>
            </tr>
        </table>

        <div class="panel-title">Synthèse par cycle</div>
        <?php if (!empty($reportData['cycles'])): ?>
            <table>
                <thead>
                    <tr><th>Cycle</th><th>Code</th><th>Classes</th><th>Élèves</th><th>Enseignants</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($reportData['cycles'] as $row): ?>
                        <tr>
                            <td class="name"><?= esc($row['cycle']['name'] ?? '') ?></td>
                            <td><span class="chip"><?= esc($row['cycle']['code'] ?? '') ?></span></td>
                            <td><?= (int) ($row['classes_count'] ?? 0) ?></td>
                            <td><?= (int) ($row['students_count'] ?? 0) ?></td>
                            <td><?= (int) ($row['teachers_count'] ?? 0) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty">Aucune donnée cycle disponible.</div>
        <?php endif; ?>

        <?php if (!empty($reportData['assignments'])): ?>
            <div class="panel-title">Assignations de l'année</div>
            <table>
                <thead>
                    <tr><th>Enseignant</th><th>Classe</th><th>Matière</th><th>Statut</th><th>Année</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($reportData['assignments'] as $asgn): ?>
                        <tr>
                            <td class="name"><?= esc($renderTeacherName($asgn)) ?></td>
                            <td><?= esc($asgn['class_name'] ?? '') ?></td>
                            <td><?= esc($asgn['subject_name'] ?? '') ?></td>
                            <td><?= !empty($asgn['is_principal']) ? 'Titulaire' : 'Suppléant' ?></td>
                            <td><?= esc($asgn['academic_year'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

    <?php elseif ($reportType === 'cycles'): ?>
        <div class="panel-title">Rapport par cycle</div>
        <?php if (!empty($reportData)): ?>
            <table>
                <thead>
                    <tr><th>Cycle</th><th>Code</th><th>Classes</th><th>Élèves</th><th>Enseignants</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($reportData as $row): ?>
                        <tr>
                            <td class="name"><?= esc($row['cycle']['name'] ?? '') ?></td>
                            <td><span class="chip"><?= esc($row['cycle']['code'] ?? '') ?></span></td>
                            <td><?= (int) ($row['classes_count'] ?? 0) ?></td>
                            <td><?= (int) ($row['students_count'] ?? 0) ?></td>
                            <td><?= (int) ($row['teachers_count'] ?? 0) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty">Aucune donnée disponible.</div>
        <?php endif; ?>

    <?php elseif ($reportType === 'classes'): ?>
        <div class="panel-title">Rapport par classe</div>
        <?php if (!empty($reportData)): ?>
            <table>
                <thead>
                    <tr><th>Classe</th><th>Cycle</th><th>Capacité</th><th>Élèves</th><th>Enseignants</th><th>Matières</th><th>Séances EDT</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($reportData as $row): ?>
                        <tr>
                            <td class="name"><?= esc($row['class']['name'] ?? '') ?></td>
                            <td><?= esc($row['class']['cycle_name'] ?? 'N/A') ?></td>
                            <td><?= (int) ($row['class']['capacity'] ?? 0) ?></td>
                            <td><?= (int) ($row['students_count'] ?? 0) ?></td>
                            <td><?= (int) ($row['teachers_count'] ?? 0) ?></td>
                            <td><?= (int) ($row['subjects_count'] ?? 0) ?></td>
                            <td><?= (int) ($row['timetable_hours'] ?? 0) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty">Aucune classe trouvée.</div>
        <?php endif; ?>

    <?php elseif ($reportType === 'subjects'): ?>
        <div class="panel-title">Rapport par matière</div>
        <?php if (!empty($reportData)): ?>
            <table>
                <thead>
                    <tr><th>Matière</th><th>Code</th><th>Coefficient</th><th>Classes couvertes</th><th>Enseignants</th><th>Assignations</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($reportData as $row): ?>
                        <tr>
                            <td class="name"><?= esc($row['subject']['name'] ?? '') ?></td>
                            <td><span class="chip"><?= esc($row['subject']['code'] ?? '') ?></span></td>
                            <td><?= number_format((float) ($row['subject']['coefficient'] ?? 1), 1) ?></td>
                            <td><?= (int) ($row['classes_count'] ?? 0) ?></td>
                            <td><?= (int) ($row['teachers_count'] ?? 0) ?></td>
                            <td><?= (int) ($row['assignments_count'] ?? 0) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty">Aucune matière trouvée.</div>
        <?php endif; ?>

    <?php elseif ($reportType === 'assignments'): ?>
        <div class="panel-title">Rapport des assignations</div>
        <?php if (!empty($reportData)): ?>
            <table>
                <thead>
                    <tr><th>Enseignant</th><th>Classe</th><th>Matière</th><th>Statut</th><th>Année</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($reportData as $asgn): ?>
                        <tr>
                            <td class="name"><?= esc($renderTeacherName($asgn)) ?></td>
                            <td><?= esc($asgn['class_name'] ?? '') ?></td>
                            <td><?= esc($asgn['subject_name'] ?? '') ?></td>
                            <td><?= !empty($asgn['is_principal']) ? 'Titulaire' : 'Suppléant' ?></td>
                            <td><?= esc($asgn['academic_year'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty">Aucune assignation trouvée.</div>
        <?php endif; ?>

    <?php elseif ($reportType === 'timetable'): ?>
        <div class="panel-title">Rapport emploi du temps</div>
        <?php if (!empty($reportData)): ?>
            <table>
                <thead>
                    <tr><th>Jour</th><th>Heure</th><th>Classe</th><th>Matière</th><th>Enseignant</th><th>Salle</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($reportData as $tt): ?>
                        <tr>
                            <td><?= esc($days[$tt['day_of_week']] ?? '—') ?></td>
                            <td><?= esc(substr((string) ($tt['start_time'] ?? ''), 0, 5)) ?> - <?= esc(substr((string) ($tt['end_time'] ?? ''), 0, 5)) ?></td>
                            <td class="name"><?= esc($tt['class_name'] ?? '') ?></td>
                            <td><?= esc($tt['subject_name'] ?? '') ?></td>
                            <td><?= esc($renderTeacherName($tt) ?: '—') ?></td>
                            <td><?= esc($tt['room'] ?? '—') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty">Aucune séance trouvée.</div>
        <?php endif; ?>

    <?php else: ?>
        <div class="empty">Type de rapport non reconnu.</div>
    <?php endif; ?>

    <div class="note">
        Document généré depuis LyCol pour impression ou export PDF. Les données sont issues de la base configurée dans `app/Config/Database.php` (connexion MariaDB active du projet).
    </div>
</body>
</html>