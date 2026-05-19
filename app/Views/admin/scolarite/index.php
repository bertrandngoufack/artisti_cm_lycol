<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .scolarite-dashboard {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
        margin-top: 0.5rem;
        margin-bottom: 2rem;
    }

    .scolarite-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 18px;
        box-shadow: 0 18px 40px rgba(102, 126, 234, 0.24);
        color: #fff;
        overflow: hidden;
        padding: 2rem;
        position: relative;
    }

    .scolarite-hero::after {
        content: '';
        position: absolute;
        right: -4rem;
        bottom: -5rem;
        width: 16rem;
        height: 16rem;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.24) 0%, rgba(255, 255, 255, 0) 72%);
        pointer-events: none;
    }

    .scolarite-hero .title,
    .scolarite-hero .subtitle,
    .scolarite-hero .tag,
    .scolarite-hero .button,
    .scolarite-hero .label {
        color: inherit;
    }

    .scolarite-hero .title {
        line-height: 1.25;
        margin-bottom: 0.9rem !important;
    }

    .scolarite-hero .subtitle {
        line-height: 1.55;
        max-width: 52rem;
        opacity: 0.95;
    }

    .scolarite-hero .select select {
        background: rgba(255, 255, 255, 0.18);
        border-color: rgba(255, 255, 255, 0.28);
        color: #fff;
    }

    .scolarite-hero .select::after {
        border-color: #fff;
    }

    .scolarite-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 0.65rem;
        justify-content: flex-end;
    }

    .scolarite-meta .tag {
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.22);
        min-height: 2.2rem;
        padding-inline: 0.9rem;
    }

    .scolarite-hero .button {
        background: rgba(255, 255, 255, 0.18);
        border: 1px solid rgba(255, 255, 255, 0.22);
    }

    .scolarite-hero .button:hover {
        background: rgba(255, 255, 255, 0.28);
        border-color: rgba(255, 255, 255, 0.38);
    }

    .scolarite-hero .button.is-warning {
        background: #ffcf66;
        border-color: #ffcf66;
        color: #2f2f4f;
    }

    .scolarite-stat-card,
    .scolarite-panel,
    .scolarite-action-card {
        border-radius: 16px;
        border: 1px solid rgba(102, 126, 234, 0.12);
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.08);
        background: linear-gradient(180deg, #ffffff 0%, #fafaff 100%);
        overflow: hidden;
        height: 100%;
    }

    .scolarite-stat-card .card-content,
    .scolarite-panel .card-content,
    .scolarite-action-card .card-content {
        padding: 1.15rem 1.2rem;
    }

    .scolarite-stat-kicker {
        color: #6b7280;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .scolarite-stat-value {
        color: #2f2f4f;
        font-size: 1.9rem;
        font-weight: 800;
        line-height: 1.1;
        margin-top: 0.4rem;
    }

    .scolarite-stat-note {
        color: #6b7280;
        font-size: 0.86rem;
        margin-top: 0.35rem;
    }

    .scolarite-stat-icon {
        align-items: center;
        border-radius: 14px;
        display: inline-flex;
        height: 3rem;
        justify-content: center;
        width: 3rem;
    }

    .scolarite-stat-icon.is-students { background: rgba(32, 156, 238, 0.14); color: #208cee; }
    .scolarite-stat-icon.is-absences { background: rgba(255, 193, 7, 0.18); color: #b97700; }
    .scolarite-stat-icon.is-discipline { background: rgba(255, 56, 96, 0.14); color: #d7264b; }
    .scolarite-stat-icon.is-attendance { background: rgba(72, 199, 142, 0.16); color: #2f9a6b; }

    .scolarite-panel .card-header {
        background: rgba(102, 126, 234, 0.03);
        border-bottom: 1px solid rgba(102, 126, 234, 0.12);
        box-shadow: none;
    }

    .scolarite-panel .card-header-title {
        color: #2f2f4f;
        font-size: 0.98rem;
    }

    .scolarite-action-card .card-content {
        display: flex;
        flex-direction: column;
        gap: 0.9rem;
        height: 100%;
    }

    .scolarite-action-card p {
        color: #6b7280;
        line-height: 1.5;
    }

    .scolarite-action-card .button,
    .scolarite-list-table .button {
        margin-top: auto;
    }

    .scolarite-compact-table th {
        color: #4b5563;
        font-size: 0.72rem;
        letter-spacing: 0.05em;
        text-transform: uppercase;
    }

    .scolarite-compact-table td {
        vertical-align: middle;
    }

    .scolarite-list-table td {
        vertical-align: middle;
    }

    .scolarite-badge-row {
        display: flex;
        flex-wrap: wrap;
        gap: 0.65rem;
    }

    .scolarite-info-band {
        background: linear-gradient(180deg, #ffffff 0%, #f8faff 100%);
        border: 1px solid rgba(102, 126, 234, 0.12);
        border-radius: 16px;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
        padding: 1rem 1.2rem;
    }

    .scolarite-alert-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.9rem;
    }

    .scolarite-alert {
        border-radius: 14px;
        border: 1px solid transparent;
        padding: 0.9rem 1rem;
        display: flex;
        align-items: flex-start;
        gap: 0.7rem;
    }

    .scolarite-alert i {
        margin-top: 0.15rem;
    }

    .scolarite-alert p {
        margin: 0;
        font-size: 0.82rem;
        line-height: 1.55;
    }

    .scolarite-alert.is-danger {
        background: #fff5f7;
        border-color: #f9c2cc;
        color: #b4233d;
    }

    .scolarite-alert.is-warning {
        background: #fffaf0;
        border-color: #ffdba6;
        color: #9a6300;
    }

    .scolarite-alert.is-info {
        background: #f4f8ff;
        border-color: #c9d9ff;
        color: #2f4fb6;
    }

    @media screen and (max-width: 1023px) {
        .scolarite-meta {
            justify-content: flex-start;
            margin-top: 1rem;
        }

        .scolarite-alert-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="scolarite-dashboard">
    <section class="scolarite-hero">
        <div class="columns is-vcentered is-variable is-5">
            <div class="column is-8-desktop">
                <p class="is-size-7 has-text-weight-semibold is-uppercase mb-3">Pilotage vie scolaire centralise</p>
                <h1 class="title is-3">Module Scolarite</h1>
                <p class="subtitle is-6 mb-0">
                    Suivi lisible des eleves, des absences, de la discipline et des alertes parents pour un pilotage educatif rigoureux et operationnel.
                </p>
                <div class="buttons mt-5 mb-0">
                    <a href="<?= base_url('admin/scolarite/students') ?>" class="button is-light is-small">
                        <span class="icon"><i class="fas fa-users"></i></span>
                        <span>Voir les eleves</span>
                    </a>
                    <a href="<?= base_url('admin/scolarite/reports') ?>" class="button is-warning is-small">
                        <span class="icon"><i class="fas fa-chart-line"></i></span>
                        <span>Rapports scolarite</span>
                    </a>
                </div>
            </div>
            <div class="column is-4-desktop">
                <div class="field mb-4">
                    <label class="label mb-2">Annee academique</label>
                    <div class="control">
                        <div class="select is-fullwidth">
                            <select id="academic-year-selector" onchange="changeAcademicYear()">
                                <?php foreach ($available_academic_years as $year): ?>
                                    <option value="<?= esc($year) ?>" <?= $year === $current_academic_year ? 'selected' : '' ?>><?= esc($year) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="scolarite-meta">
                    <span class="tag is-medium">
                        <span class="icon"><i class="fas fa-calendar-alt"></i></span>
                        <span><?= esc($current_academic_year) ?></span>
                    </span>
                    <span class="tag is-medium">
                        <span class="icon"><i class="fas fa-layer-group"></i></span>
                        <span><?= count($available_academic_years ?? []) ?> annees dynamiques</span>
                    </span>
                    <span class="tag is-medium">
                        <span class="icon"><i class="fas fa-clock"></i></span>
                        <span><?= date('d/m/Y H:i') ?></span>
                    </span>
                </div>
            </div>
        </div>
    </section>

    <div class="scolarite-info-band">
        <strong>Annee academique <?= esc($current_academic_year) ?></strong>
        : du <?= date('d/m/Y', strtotime($academic_year_dates['start_date'])) ?> au <?= date('d/m/Y', strtotime($academic_year_dates['end_date'])) ?>
    </div>

    <?php
    $attendanceRate = (float) ($stats['attendance_rate'] ?? 0);
    $unjustified = (int) ($stats['unjustified_absences'] ?? 0);
    $criticalIncidents = (int) ($stats['critical_incidents'] ?? 0);
    ?>
    <div class="scolarite-alert-grid">
        <div class="scolarite-alert <?= $criticalIncidents > 0 ? 'is-danger' : 'is-info' ?>">
            <i class="fas fa-shield-alt"></i>
            <p>
                <strong>Discipline:</strong>
                <?= $criticalIncidents > 0
                    ? $criticalIncidents . ' incident(s) critique(s) detecte(s), action immediate recommandee.'
                    : 'Aucun incident critique enregistre sur cette periode.' ?>
            </p>
        </div>
        <div class="scolarite-alert <?= $unjustified > 0 ? 'is-warning' : 'is-info' ?>">
            <i class="fas fa-calendar-times"></i>
            <p>
                <strong>Assiduite:</strong>
                <?= $unjustified > 0
                    ? $unjustified . ' absence(s) non justifiee(s) a regulariser avec les familles.'
                    : 'Toutes les absences sont justifiees ou en cours de traitement.' ?>
            </p>
        </div>
        <div class="scolarite-alert <?= $attendanceRate < 85 ? 'is-danger' : ($attendanceRate < 92 ? 'is-warning' : 'is-info') ?>">
            <i class="fas fa-chart-line"></i>
            <p>
                <strong>Taux de presence:</strong>
                <?= number_format($attendanceRate, 1) ?>%.
                <?= $attendanceRate < 85 ? 'Niveau critique: renforcer le suivi pedagogique.' : ($attendanceRate < 92 ? 'Niveau moyen: vigilance recommandee.' : 'Niveau satisfaisant.') ?>
            </p>
        </div>
    </div>

    <div class="columns is-multiline">
        <div class="column is-3-desktop is-6-tablet">
            <div class="card scolarite-stat-card">
                <div class="card-content">
                    <span class="scolarite-stat-icon is-students"><i class="fas fa-user-graduate fa-lg"></i></span>
                    <p class="scolarite-stat-kicker mt-4">Eleves</p>
                    <p class="scolarite-stat-value"><?= number_format($stats['total_students'] ?? 0) ?></p>
                    <p class="scolarite-stat-note"><?= number_format($stats['active_students'] ?? 0) ?> actifs sur l'annee selectionnee.</p>
                </div>
            </div>
        </div>
        <div class="column is-3-desktop is-6-tablet">
            <div class="card scolarite-stat-card">
                <div class="card-content">
                    <span class="scolarite-stat-icon is-absences"><i class="fas fa-calendar-times fa-lg"></i></span>
                    <p class="scolarite-stat-kicker mt-4">Absences du jour</p>
                    <p class="scolarite-stat-value"><?= number_format($stats['today_absences'] ?? 0) ?></p>
                    <p class="scolarite-stat-note"><?= number_format($stats['total_absences'] ?? 0) ?> absences cumulees.</p>
                </div>
            </div>
        </div>
        <div class="column is-3-desktop is-6-tablet">
            <div class="card scolarite-stat-card">
                <div class="card-content">
                    <span class="scolarite-stat-icon is-discipline"><i class="fas fa-shield-alt fa-lg"></i></span>
                    <p class="scolarite-stat-kicker mt-4">Incidents du jour</p>
                    <p class="scolarite-stat-value"><?= number_format($stats['today_incidents'] ?? 0) ?></p>
                    <p class="scolarite-stat-note"><?= number_format($stats['total_incidents'] ?? 0) ?> incidents disciplines.</p>
                </div>
            </div>
        </div>
        <div class="column is-3-desktop is-6-tablet">
            <div class="card scolarite-stat-card">
                <div class="card-content">
                    <span class="scolarite-stat-icon is-attendance"><i class="fas fa-chart-pie fa-lg"></i></span>
                    <p class="scolarite-stat-kicker mt-4">Taux de presence</p>
                    <p class="scolarite-stat-value"><?= number_format($stats['attendance_rate'] ?? 0, 1) ?>%</p>
                    <p class="scolarite-stat-note">Lecture academique sur l'annee courante.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="columns is-variable is-5">
        <div class="column is-8-desktop">
            <div class="columns is-multiline">
                <div class="column is-6">
                    <div class="card scolarite-action-card">
                        <div class="card-content">
                            <p class="title is-5 mb-2">Gestion des eleves</p>
                            <p>Suivez les inscriptions, les affectations en classe, les statuts et les profils des eleves dans une interface lisible.</p>
                            <div class="scolarite-badge-row">
                                <span class="tag is-light"><?= number_format($stats['active_students'] ?? 0) ?> actifs</span>
                                <span class="tag is-light"><?= number_format($stats['new_this_month'] ?? 0) ?> nouveaux ce mois</span>
                            </div>
                            <a href="<?= base_url('admin/scolarite/students') ?>" class="button is-link is-light is-small">
                                <span class="icon"><i class="fas fa-arrow-right"></i></span>
                                <span>Ouvrir les eleves</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="column is-6">
                    <div class="card scolarite-action-card">
                        <div class="card-content">
                            <p class="title is-5 mb-2">Absences</p>
                            <p>Controlez les absences justifiees, les absences sensibles et les motifs pour agir rapidement sur la presence.</p>
                            <div class="scolarite-badge-row">
                                <span class="tag is-light"><?= number_format($stats['justified_absences'] ?? 0) ?> justifiees</span>
                                <span class="tag is-light"><?= number_format($stats['unjustified_absences'] ?? 0) ?> non justifiees</span>
                            </div>
                            <a href="<?= base_url('admin/scolarite/absences') ?>" class="button is-link is-light is-small">
                                <span class="icon"><i class="fas fa-arrow-right"></i></span>
                                <span>Ouvrir les absences</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="column is-6">
                    <div class="card scolarite-action-card">
                        <div class="card-content">
                            <p class="title is-5 mb-2">Discipline</p>
                            <p>Cadrez les incidents, les sanctions et les notifications aux parents avec une lecture claire du niveau de gravite.</p>
                            <div class="scolarite-badge-row">
                                <span class="tag is-light"><?= number_format($stats['major_incidents'] ?? 0) ?> majeurs</span>
                                <span class="tag is-light"><?= number_format($stats['critical_incidents'] ?? 0) ?> critiques</span>
                            </div>
                            <a href="<?= base_url('admin/scolarite/discipline') ?>" class="button is-link is-light is-small">
                                <span class="icon"><i class="fas fa-arrow-right"></i></span>
                                <span>Ouvrir la discipline</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="column is-6">
                    <div class="card scolarite-action-card">
                        <div class="card-content">
                            <p class="title is-5 mb-2">Notifications et rapports</p>
                            <p>Diffusez les alertes disciplinaires et consolidez les rapports de suivi sur une base academique dynamique.</p>
                            <div class="buttons mb-0 mt-auto">
                                <a href="<?= base_url('admin/scolarite/discipline/notifications') ?>" class="button is-link is-light is-small">
                                    <span class="icon"><i class="fas fa-bell"></i></span>
                                    <span>Notifications</span>
                                </a>
                                <a href="<?= base_url('admin/scolarite/reports') ?>" class="button is-link is-light is-small">
                                    <span class="icon"><i class="fas fa-file-alt"></i></span>
                                    <span>Rapports</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="column is-4-desktop">
            <div class="card scolarite-panel">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon mr-2"><i class="fas fa-user-plus"></i></span>
                        Derniers eleves inscrits
                    </p>
                </header>
                <div class="card-content">
                    <?php if (!empty($recentStudents)): ?>
                        <div class="table-container">
                            <table class="table is-fullwidth scolarite-compact-table scolarite-list-table">
                                <tbody>
                                    <?php foreach ($recentStudents as $student): ?>
                                        <tr>
                                            <td>
                                                <strong><?= esc($student->matricule) ?></strong>
                                                <br>
                                                <span class="is-size-7 has-text-grey"><?= esc($student->first_name . ' ' . $student->last_name) ?></span>
                                            </td>
                                            <td>
                                                <span class="tag is-light"><?= esc($student->class_name ?? 'N/A') ?></span>
                                            </td>
                                            <td class="has-text-right">
                                                <a href="<?= base_url('admin/scolarite/students/' . $student->id . '/view') ?>" class="button is-small is-link is-light">
                                                    <span class="icon"><i class="fas fa-eye"></i></span>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="has-text-grey is-size-7">Aucun eleve recent sur cette annee academique.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card scolarite-panel mt-5">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon mr-2"><i class="fas fa-calendar-day"></i></span>
                        Dernieres absences
                    </p>
                </header>
                <div class="card-content">
                    <?php if (!empty($recentAbsences)): ?>
                        <div class="table-container">
                            <table class="table is-fullwidth scolarite-compact-table scolarite-list-table">
                                <tbody>
                                    <?php foreach ($recentAbsences as $absence): ?>
                                        <tr>
                                            <td>
                                                <strong><?= esc($absence->first_name . ' ' . $absence->last_name) ?></strong>
                                                <br>
                                                <span class="is-size-7 has-text-grey"><?= date('d/m/Y', strtotime($absence->date)) ?></span>
                                            </td>
                                            <td>
                                                <span class="tag <?= $absence->justified ? 'is-success' : 'is-danger' ?>"><?= $absence->justified ? 'Justifiee' : 'Non justifiee' ?></span>
                                            </td>
                                            <td class="has-text-right">
                                                <a href="<?= base_url('admin/scolarite/absences/' . $absence->id . '/view') ?>" class="button is-small is-link is-light">
                                                    <span class="icon"><i class="fas fa-eye"></i></span>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="has-text-grey is-size-7">Aucune absence recente sur cette annee academique.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card scolarite-panel mt-5">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon mr-2"><i class="fas fa-exclamation-circle"></i></span>
                        Incidents recents
                    </p>
                </header>
                <div class="card-content">
                    <?php if (!empty($recentIncidents)): ?>
                        <div class="table-container">
                            <table class="table is-fullwidth scolarite-compact-table scolarite-list-table">
                                <tbody>
                                    <?php foreach ($recentIncidents as $incident): ?>
                                        <tr>
                                            <td>
                                                <strong><?= esc($incident->first_name . ' ' . $incident->last_name) ?></strong>
                                                <br>
                                                <span class="is-size-7 has-text-grey"><?= date('d/m/Y', strtotime($incident->incident_date)) ?></span>
                                            </td>
                                            <td>
                                                <?php $typeClass = $incident->incident_type === 'CRITICAL' ? 'is-dark' : ($incident->incident_type === 'MAJOR' ? 'is-danger' : 'is-warning'); ?>
                                                <span class="tag <?= $typeClass ?>"><?= esc($incident->incident_type) ?></span>
                                            </td>
                                            <td class="has-text-right">
                                                <a href="<?= base_url('admin/scolarite/discipline/' . $incident->id . '/view') ?>" class="button is-small is-link is-light">
                                                    <span class="icon"><i class="fas fa-eye"></i></span>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="has-text-grey is-size-7">Aucun incident recent sur cette annee academique.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function changeAcademicYear() {
    const academicYear = document.getElementById('academic-year-selector').value;
    const currentUrl = new URL(window.location);
    currentUrl.searchParams.set('academic_year', academicYear);
    window.location.href = currentUrl.toString();
}
</script>
<?= $this->endSection() ?>
