<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .ens-show { padding-bottom: 2.5rem; display: flex; flex-direction: column; gap: 1.25rem; }

    .ens-show .show-hero {
        background: linear-gradient(135deg, #0f4c5c 0%, #1d4ed8 50%, #0f766e 100%);
        border-radius: 24px;
        box-shadow: 0 24px 56px rgba(15, 76, 92, 0.28);
        color: #fff;
        padding: 2rem;
    }
    .ens-show .show-hero .title,
    .ens-show .show-hero .subtitle { color: #fff; }
    .ens-show .show-hero .title { line-height: 1.2; margin-bottom: .75rem !important; }
    .ens-show .show-hero .subtitle { line-height: 1.55; max-width: 64ch; margin-bottom: .8rem !important; }

    .ens-show .hero-badge {
        background: rgba(7, 20, 38, 0.42);
        border: 1px solid rgba(255, 255, 255, 0.52);
        color: #fff;
        font-weight: 700;
    }
    .ens-show .hero-btn-primary {
        background: #0f4c5c;
        border-color: #0f4c5c;
        color: #fff;
        font-weight: 700;
    }
    .ens-show .hero-btn-primary:hover { background: #0a3642; border-color: #0a3642; color: #fff; }
    .ens-show .hero-btn-secondary {
        background: rgba(255, 255, 255, .93);
        border-color: rgba(255, 255, 255, .96);
        color: #1d2f5e;
        font-weight: 700;
    }
    .ens-show .hero-btn-secondary:hover { background: #fff; border-color: #fff; color: #162248; }

    .ens-show .panel-card {
        border-radius: 20px;
        border: 1px solid rgba(15, 23, 42, 0.09);
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);
        overflow: hidden;
    }
    .ens-show .panel-card .card-header {
        background: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
        padding: .85rem 1.2rem;
    }
    .ens-show .panel-card .card-header-title { color: #1f2937; font-size: .92rem; }

    .ens-show .info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .75rem;
    }
    .ens-show .info-item {
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        background: #fff;
        padding: .8rem .9rem;
    }
    .ens-show .info-item .label {
        font-size: .72rem;
        text-transform: uppercase;
        letter-spacing: .06em;
        color: #6b7280;
        margin-bottom: .25rem;
        font-weight: 700;
    }
    .ens-show .info-item .value {
        font-size: .96rem;
        color: #1f2937;
        font-weight: 700;
        line-height: 1.35;
    }

    .ens-show .metric-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .55rem;
    }
    .ens-show .metric-box {
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        padding: .7rem .75rem;
        text-align: center;
        background: #fff;
    }
    .ens-show .metric-box .heading {
        font-size: .67rem;
        text-transform: uppercase;
        color: #6b7280;
        letter-spacing: .06em;
        font-weight: 700;
    }
    .ens-show .metric-box .value {
        font-size: 1.35rem;
        line-height: 1;
        margin-top: .35rem;
        font-weight: 800;
        color: #1f2937;
    }

    .ens-show .table thead th {
        font-size: .78rem;
        text-transform: uppercase;
        letter-spacing: .07em;
        color: #6b7280;
        background: #f9fafb;
        border-bottom: 2px solid #e5e7eb;
    }
    .ens-show .table tbody td { vertical-align: middle; }
    .ens-show .table tbody tr:hover { background: #f4f8ff; }

    .ens-show .tag-subject {
        background: #ede9fe;
        color: #5b21b6;
        border-radius: 8px;
        font-weight: 700;
    }
    .ens-show .tag-code {
        background: #e0f2fe;
        color: #075985;
        border-radius: 8px;
        font-weight: 700;
    }
    .ens-show .tag-class {
        background: #dbeafe;
        color: #1e3a8a;
        border-radius: 8px;
        font-weight: 700;
    }
    .ens-show .tag-series {
        background: #ffedd5;
        color: #9a3412;
        border-radius: 8px;
        font-weight: 700;
    }

    .ens-show .status-chip {
        border-radius: 999px;
        padding: .22rem .62rem;
        font-size: .73rem;
        font-weight: 800;
        border: 1px solid transparent;
        display: inline-flex;
        align-items: center;
        gap: .35rem;
    }
    .ens-show .status-chip.is-active {
        background: #dcfce7;
        border-color: #86efac;
        color: #166534;
    }
    .ens-show .status-chip.is-inactive {
        background: #fee2e2;
        border-color: #fecaca;
        color: #991b1b;
    }

    .ens-show .quick-btn {
        justify-content: flex-start;
        font-weight: 700;
        border-radius: 8px;
    }

    @media (max-width: 900px) {
        .ens-show .info-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 768px) {
        .ens-show .show-hero { padding: 1.4rem; }
        .ens-show .show-hero .title { font-size: 1.5rem !important; }
        .ens-show .show-hero .subtitle { max-width: none; font-size: .9rem !important; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$teacherName = trim(($teacher['first_name'] ?? '') . ' ' . ($teacher['last_name'] ?? ''));
$teacherSubjects = $teacher_subjects ?? [];
$teacherClasses = $teacher_classes ?? [];
$stats = $teacher_stats ?? [];

$hireDate = !empty($teacher['hire_date']) ? date('d/m/Y', strtotime($teacher['hire_date'])) : 'Non renseignee';
$statusActive = !empty($teacher['is_active']);
?>

<div class="ens-show">
    <section class="show-hero">
        <div class="columns is-vcentered">
            <div class="column is-8">
                <p class="tag is-medium mb-3 hero-badge">
                    <span class="icon"><i class="fas fa-user-tie"></i></span>&nbsp;Profil enseignant et coherence pedagogique
                </p>
                <h1 class="title is-3">Dossier professionnel enseignant</h1>
                <p class="subtitle is-6">
                    Visualisation complete du profil de
                    <strong><?= esc($teacherName) ?></strong>
                    pour le suivi academique, administratif et la coordination avec les modules Etudes et Scolarite.
                </p>
                <div class="tags">
                    <span class="tag is-medium hero-badge">
                        <span class="icon is-small"><i class="fas fa-id-badge"></i></span>&nbsp;ID #<?= (int) ($teacher['id'] ?? 0) ?>
                    </span>
                    <span class="tag is-medium hero-badge">
                        <span class="icon is-small"><i class="fas fa-user-circle"></i></span>&nbsp;<?= esc($teacher['username'] ?: 'Aucun compte associe') ?>
                    </span>
                </div>
            </div>
            <div class="column is-4 has-text-right-desktop">
                <div class="buttons is-right">
                    <a href="<?= base_url('admin/enseignants/edit/' . $teacher['id']) ?>" class="button hero-btn-primary">
                        <span class="icon"><i class="fas fa-pen"></i></span>
                        <span>Modifier profil</span>
                    </a>
                    <a href="<?= base_url('admin/enseignants/list') ?>" class="button hero-btn-secondary">
                        <span class="icon"><i class="fas fa-list"></i></span>
                        <span>Liste enseignants</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div class="columns is-variable is-4">
        <div class="column is-8">
            <div class="card panel-card mb-4">
                <div class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-link"><i class="fas fa-address-card"></i></span>
                        &nbsp;Informations personnelles
                    </p>
                </div>
                <div class="card-content">
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="label">Nom complet</div>
                            <div class="value"><?= esc($teacherName ?: 'Non renseigne') ?></div>
                        </div>
                        <div class="info-item">
                            <div class="label">Email</div>
                            <div class="value"><?= esc($teacher['email'] ?? 'Non renseigne') ?></div>
                        </div>
                        <div class="info-item">
                            <div class="label">Telephone</div>
                            <div class="value"><?= esc($teacher['phone'] ?: 'Non renseigne') ?></div>
                        </div>
                        <div class="info-item">
                            <div class="label">Date d'embauche</div>
                            <div class="value"><?= esc($hireDate) ?></div>
                        </div>
                        <div class="info-item">
                            <div class="label">Specialisation</div>
                            <div class="value"><?= esc($teacher['specialization'] ?: 'Non renseignee') ?></div>
                        </div>
                        <div class="info-item">
                            <div class="label">Qualification</div>
                            <div class="value"><?= esc($teacher['qualification'] ?: 'Non renseignee') ?></div>
                        </div>
                        <div class="info-item">
                            <div class="label">Statut</div>
                            <div class="value">
                                <span class="status-chip <?= $statusActive ? 'is-active' : 'is-inactive' ?>">
                                    <i class="fas <?= $statusActive ? 'fa-check-circle' : 'fa-times-circle' ?>"></i>
                                    <?= $statusActive ? 'Actif' : 'Inactif' ?>
                                </span>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="label">Compte utilisateur</div>
                            <div class="value"><?= esc($teacher['username'] ?: 'Aucun compte associe') ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card panel-card mb-4">
                <div class="card-header">
                    <p class="card-header-title">
                        <span class="icon" style="color:#7c3aed;"><i class="fas fa-book-open"></i></span>
                        &nbsp;Matieres enseignees
                    </p>
                    <div class="card-header-icon" style="padding-right:1rem;">
                        <a href="<?= base_url('admin/enseignants/subjects/' . $teacher['id']) ?>" class="button is-small is-light">
                            <span class="icon"><i class="fas fa-link"></i></span>
                            <span>Gerer</span>
                        </a>
                    </div>
                </div>
                <div class="card-content">
                    <?php if (!empty($teacherSubjects)): ?>
                        <div class="table-container">
                            <table class="table is-fullwidth is-hoverable">
                                <thead>
                                    <tr>
                                        <th>Matiere</th>
                                        <th>Code</th>
                                        <th>Classe</th>
                                        <th>Etat</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($teacherSubjects as $subject): ?>
                                        <tr>
                                            <td><span class="tag tag-subject"><?= esc($subject['subject_name']) ?></span></td>
                                            <td><span class="tag tag-code"><?= esc($subject['subject_code']) ?></span></td>
                                            <td><span class="tag tag-class"><?= esc($subject['class_name']) ?></span></td>
                                            <td><span class="tag is-info">Assigne</span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="has-text-centered" style="padding:1rem .2rem;">
                            <span class="icon is-large has-text-grey-light"><i class="fas fa-book fa-2x"></i></span>
                            <p class="has-text-grey" style="margin-top:.55rem;">Aucune matiere assignee.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card panel-card">
                <div class="card-header">
                    <p class="card-header-title">
                        <span class="icon" style="color:#2563eb;"><i class="fas fa-school"></i></span>
                        &nbsp;Classes sous responsabilite principale
                    </p>
                    <div class="card-header-icon" style="padding-right:1rem;">
                        <a href="<?= base_url('admin/enseignants/classes/' . $teacher['id']) ?>" class="button is-small is-light">
                            <span class="icon"><i class="fas fa-link"></i></span>
                            <span>Gerer</span>
                        </a>
                    </div>
                </div>
                <div class="card-content">
                    <?php if (!empty($teacherClasses)): ?>
                        <div class="table-container">
                            <table class="table is-fullwidth is-hoverable">
                                <thead>
                                    <tr>
                                        <th>Classe</th>
                                        <th>Niveau</th>
                                        <th>Serie</th>
                                        <th>Etat</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($teacherClasses as $class): ?>
                                        <tr>
                                            <td><span class="tag tag-class"><?= esc($class['name'] ?? 'N/A') ?></span></td>
                                            <td><span class="tag tag-subject"><?= esc($class['level_name'] ?? 'N/A') ?></span></td>
                                            <td><span class="tag tag-series"><?= esc($class['series_name'] ?? 'Generale') ?></span></td>
                                            <td><span class="tag is-success">Responsable principal</span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="has-text-centered" style="padding:1rem .2rem;">
                            <span class="icon is-large has-text-grey-light"><i class="fas fa-school fa-2x"></i></span>
                            <p class="has-text-grey" style="margin-top:.55rem;">Aucune classe assignee comme responsable principal.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="column is-4">
            <div class="card panel-card mb-4">
                <div class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-success"><i class="fas fa-chart-pie"></i></span>
                        &nbsp;Synthese activites
                    </p>
                </div>
                <div class="card-content" style="padding:1rem 1.15rem;">
                    <div class="metric-grid">
                        <div class="metric-box">
                            <div class="heading">Matieres</div>
                            <div class="value" style="color:#5b21b6;"><?= (int) ($stats['subjects_count'] ?? 0) ?></div>
                        </div>
                        <div class="metric-box">
                            <div class="heading">Classes</div>
                            <div class="value" style="color:#2563eb;"><?= (int) ($stats['classes_count'] ?? 0) ?></div>
                        </div>
                        <div class="metric-box">
                            <div class="heading">Eleves</div>
                            <div class="value" style="color:#047857;"><?= (int) ($stats['students_count'] ?? 0) ?></div>
                        </div>
                        <div class="metric-box">
                            <div class="heading">Principal</div>
                            <div class="value" style="color:#b45309;"><?= (int) ($stats['principal_classes_count'] ?? 0) ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card panel-card mb-4">
                <div class="card-header">
                    <p class="card-header-title">
                        <span class="icon" style="color:#b45309;"><i class="fas fa-scale-balanced"></i></span>
                        &nbsp;Repere institutionnel
                    </p>
                </div>
                <div class="card-content" style="padding:1rem 1.15rem;">
                    <ul style="margin:0; padding-left:1rem; color:#6b7280; font-size:.79rem; line-height:1.6;">
                        <li>Consolider la continuite pedagogique sur l'annee scolaire</li>
                        <li>Coordonner avec les conseils de classe et les familles</li>
                        <li>Garantir la tracabilite des affectations et responsabilites</li>
                        <li>Maintenir la coherence entre Enseignants, Etudes et Scolarite</li>
                    </ul>
                </div>
            </div>

            <div class="card panel-card">
                <div class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-info"><i class="fas fa-bolt"></i></span>
                        &nbsp;Acces rapides
                    </p>
                </div>
                <div class="card-content" style="padding:.9rem 1.1rem;">
                    <div class="buttons" style="flex-direction:column; gap:.45rem; align-items:stretch;">
                        <a href="<?= base_url('admin/enseignants/edit/' . $teacher['id']) ?>" class="button is-small is-light is-fullwidth quick-btn">
                            <span class="icon"><i class="fas fa-pen"></i></span>
                            <span>Modifier profil</span>
                        </a>
                        <a href="<?= base_url('admin/enseignants/subjects/' . $teacher['id']) ?>" class="button is-small is-light is-fullwidth quick-btn">
                            <span class="icon"><i class="fas fa-book"></i></span>
                            <span>Matieres enseignees</span>
                        </a>
                        <a href="<?= base_url('admin/enseignants/classes/' . $teacher['id']) ?>" class="button is-small is-light is-fullwidth quick-btn">
                            <span class="icon"><i class="fas fa-school"></i></span>
                            <span>Responsabilites de classe</span>
                        </a>
                        <a href="<?= base_url('admin/etudes/classes') ?>" class="button is-small is-light is-fullwidth quick-btn">
                            <span class="icon"><i class="fas fa-link"></i></span>
                            <span>Module Etudes / Classes</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
