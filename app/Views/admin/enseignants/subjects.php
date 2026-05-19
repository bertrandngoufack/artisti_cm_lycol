<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .ens-subjects { padding-bottom: 2.5rem; display: flex; flex-direction: column; gap: 1.25rem; }

    .ens-subjects .subjects-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 24px;
        box-shadow: 0 24px 56px rgba(102, 126, 234, 0.26);
        color: #fff;
        padding: 2rem;
    }
    .ens-subjects .subjects-hero .title,
    .ens-subjects .subjects-hero .subtitle { color: #fff; }
    .ens-subjects .subjects-hero .title { line-height: 1.2; margin-bottom: .75rem !important; }
    .ens-subjects .subjects-hero .subtitle { line-height: 1.55; max-width: 58ch; margin-bottom: .8rem !important; }

    .ens-subjects .hero-badge {
        background: rgba(10, 20, 40, 0.42);
        border: 1px solid rgba(255, 255, 255, 0.52);
        color: #fff;
        font-weight: 700;
    }
    .ens-subjects .hero-btn-primary {
        background: #0f4c5c;
        border-color: #0f4c5c;
        color: #fff;
        font-weight: 700;
    }
    .ens-subjects .hero-btn-primary:hover { background: #0a3642; border-color: #0a3642; color: #fff; }
    .ens-subjects .hero-btn-secondary {
        background: rgba(255, 255, 255, .92);
        border-color: rgba(255, 255, 255, .96);
        color: #2d1f4f;
        font-weight: 700;
    }
    .ens-subjects .hero-btn-secondary:hover { background: #fff; border-color: #fff; color: #21163b; }

    .ens-subjects .flash-ok,
    .ens-subjects .flash-ko { border-radius: 14px; }

    .ens-subjects .panel-card {
        border-radius: 20px;
        border: 1px solid rgba(15, 23, 42, 0.09);
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);
        overflow: hidden;
    }
    .ens-subjects .panel-card .card-header {
        background: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
        padding: .85rem 1.2rem;
    }
    .ens-subjects .panel-card .card-header-title { color: #1f2937; font-size: .92rem; }

    .ens-subjects .label { font-size: .82rem; font-weight: 700; color: #374151; }
    .ens-subjects .help-text { font-size: .76rem; color: #6b7280; margin-top: .25rem; }

    .ens-subjects .btn-assign {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-color: transparent;
        color: #fff;
        font-weight: 800;
        border-radius: 10px;
        height: 2.8rem;
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.32);
    }
    .ens-subjects .btn-assign:hover {
        color: #fff;
        box-shadow: 0 12px 28px rgba(102, 126, 234, 0.42);
    }

    .ens-subjects .metric-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .55rem;
    }
    .ens-subjects .metric-box {
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        padding: .65rem .7rem;
        text-align: center;
        background: #fff;
    }
    .ens-subjects .metric-box .heading {
        font-size: .67rem;
        text-transform: uppercase;
        color: #6b7280;
        letter-spacing: .06em;
        font-weight: 700;
    }
    .ens-subjects .metric-box .value {
        font-size: 1.35rem;
        line-height: 1;
        margin-top: .35rem;
        font-weight: 800;
        color: #1f2937;
    }

    .ens-subjects .table thead th {
        font-size: .78rem;
        text-transform: uppercase;
        letter-spacing: .07em;
        color: #6b7280;
        background: #f9fafb;
        border-bottom: 2px solid #e5e7eb;
    }
    .ens-subjects .table tbody td { vertical-align: middle; }
    .ens-subjects .table tbody tr:hover { background: #f8f7ff; }

    .ens-subjects .tag-subject {
        background: #ede9fe;
        color: #5b21b6;
        border-radius: 8px;
        font-weight: 700;
    }
    .ens-subjects .tag-code {
        background: #e0f2fe;
        color: #075985;
        border-radius: 8px;
        font-weight: 700;
    }
    .ens-subjects .tag-class {
        background: #dcfce7;
        color: #166534;
        border-radius: 8px;
        font-weight: 700;
    }

    .ens-subjects .btn-remove {
        background: #fee2e2;
        border-color: #fecaca;
        color: #991b1b;
        font-weight: 700;
    }
    .ens-subjects .btn-remove:hover { background: #fecaca; border-color: #fca5a5; color: #7f1d1d; }

    .ens-subjects .quick-btn {
        justify-content: flex-start;
        font-weight: 700;
        border-radius: 8px;
    }

    @media (max-width: 768px) {
        .ens-subjects .subjects-hero { padding: 1.4rem; }
        .ens-subjects .subjects-hero .title { font-size: 1.5rem !important; }
        .ens-subjects .subjects-hero .subtitle { max-width: none; font-size: .9rem !important; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$subjectsAssigned = $teacher_subjects ?? [];
$availableSubjects = $available_subjects ?? [];
$availableClasses = $classes ?? [];
$teacherName = trim(($teacher['first_name'] ?? '') . ' ' . ($teacher['last_name'] ?? ''));
$specialization = $teacher['specialization'] ?? '';
?>

<div class="ens-subjects">

    <section class="subjects-hero">
        <div class="columns is-vcentered">
            <div class="column is-8">
                <p class="tag is-medium mb-3 hero-badge">
                    <span class="icon"><i class="fas fa-book-open"></i></span>&nbsp;Gestion des matières enseignées
                </p>
                <h1 class="title is-3">Affectations disciplinaires</h1>
                <p class="subtitle is-6">
                    Administration des matières et classes pour
                    <strong><?= esc($teacherName) ?></strong>
                    dans le respect de la cohérence pédagogique, des besoins horaires et des référentiels éducatifs.
                </p>
                <div class="tags">
                    <span class="tag is-medium hero-badge">
                        <span class="icon is-small"><i class="fas fa-user"></i></span>&nbsp;ID #<?= (int) ($teacher['id'] ?? 0) ?>
                    </span>
                    <span class="tag is-medium hero-badge">
                        <span class="icon is-small"><i class="fas fa-graduation-cap"></i></span>&nbsp;<?= esc($specialization ?: 'Spécialisation non renseignée') ?>
                    </span>
                </div>
            </div>
            <div class="column is-4 has-text-right-desktop">
                <div class="buttons is-right">
                    <a href="<?= base_url('admin/enseignants/show/' . $teacher['id']) ?>" class="button hero-btn-primary">
                        <span class="icon"><i class="fas fa-user"></i></span>
                        <span>Profil enseignant</span>
                    </a>
                    <a href="<?= base_url('admin/enseignants/classes/' . $teacher['id']) ?>" class="button hero-btn-secondary">
                        <span class="icon"><i class="fas fa-school"></i></span>
                        <span>Classes responsables</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <?php if (session()->has('success')): ?>
        <div class="notification is-success flash-ok">
            <button class="delete js-delete-notif"></button>
            <span class="icon"><i class="fas fa-check-circle"></i></span>
            <?= esc(session('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->has('error')): ?>
        <div class="notification is-danger flash-ko">
            <button class="delete js-delete-notif"></button>
            <span class="icon"><i class="fas fa-exclamation-triangle"></i></span>
            <?= esc(session('error')) ?>
        </div>
    <?php endif; ?>

    <div class="columns is-variable is-4">
        <div class="column is-8">
            <div class="card panel-card mb-4">
                <div class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-link"><i class="fas fa-plus"></i></span>
                        &nbsp;Assigner une matière à une classe
                    </p>
                </div>
                <div class="card-content">
                    <form action="<?= base_url('admin/enseignants/assign-subject') ?>" method="post" id="assignSubjectForm">
                        <?= csrf_field() ?>
                        <input type="hidden" name="teacher_id" value="<?= (int) $teacher['id'] ?>">

                        <div class="columns is-multiline">
                            <div class="column is-5">
                                <div class="field">
                                    <label class="label">Classe concernée</label>
                                    <div class="control has-icons-left">
                                        <div class="select is-fullwidth">
                                            <select name="class_id" required>
                                                <option value="">Selectionner une classe</option>
                                                <?php foreach ($availableClasses as $class): ?>
                                                    <option value="<?= (int) $class['id'] ?>">
                                                        <?= esc($class['name']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <span class="icon is-left"><i class="fas fa-school"></i></span>
                                    </div>
                                </div>
                            </div>

                            <div class="column is-5">
                                <div class="field">
                                    <label class="label">Matière</label>
                                    <div class="control has-icons-left">
                                        <div class="select is-fullwidth">
                                            <select name="subject_id" required>
                                                <option value="">Selectionner une matière</option>
                                                <?php foreach ($availableSubjects as $subject): ?>
                                                    <option value="<?= (int) $subject['id'] ?>">
                                                        <?= esc($subject['name']) ?> (<?= esc($subject['code']) ?>)
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <span class="icon is-left"><i class="fas fa-book"></i></span>
                                    </div>
                                    <p class="help-text">Le système applique automatiquement la cohérence classe-matière-enseignant.</p>
                                </div>
                            </div>

                            <div class="column is-2">
                                <div class="field">
                                    <label class="label">&nbsp;</label>
                                    <div class="control">
                                        <button type="submit" class="button is-fullwidth btn-assign">
                                            <span class="icon"><i class="fas fa-link"></i></span>
                                            <span>Assigner</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card panel-card">
                <div class="card-header">
                    <p class="card-header-title">
                        <span class="icon" style="color:#7c3aed;"><i class="fas fa-list-check"></i></span>
                        &nbsp;Matières actuellement assignées
                    </p>
                </div>
                <div class="card-content">
                    <?php if (!empty($subjectsAssigned)): ?>
                        <div class="table-container">
                            <table class="table is-fullwidth is-hoverable">
                                <thead>
                                    <tr>
                                        <th>Matière</th>
                                        <th>Code</th>
                                        <th>Classe</th>
                                        <th class="has-text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($subjectsAssigned as $subject): ?>
                                        <tr>
                                            <td>
                                                <span class="tag tag-subject"><?= esc($subject['subject_name']) ?></span>
                                            </td>
                                            <td>
                                                <span class="tag tag-code"><?= esc($subject['subject_code']) ?></span>
                                            </td>
                                            <td>
                                                <span class="tag tag-class"><?= esc($subject['class_name']) ?></span>
                                            </td>
                                            <td class="has-text-right">
                                                <form action="<?= base_url('admin/enseignants/remove-subject') ?>" method="post" style="display:inline;">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="class_id" value="<?= (int) $subject['class_id'] ?>">
                                                    <input type="hidden" name="subject_id" value="<?= (int) $subject['subject_id'] ?>">
                                                    <button type="submit" class="button is-small btn-remove"
                                                            onclick="return confirm('Confirmer le retrait de cette matière pour cet enseignant ?')">
                                                        <span class="icon"><i class="fas fa-unlink"></i></span>
                                                        <span>Retirer</span>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="has-text-centered" style="padding:1rem .2rem;">
                            <span class="icon is-large has-text-grey-light"><i class="fas fa-book fa-2x"></i></span>
                            <p class="has-text-grey" style="margin-top:.55rem;">Aucune matière n'est encore assignée à cet enseignant.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="column is-4">
            <div class="card panel-card mb-4">
                <div class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-success"><i class="fas fa-chart-bar"></i></span>
                        &nbsp;Synthèse rapide
                    </p>
                </div>
                <div class="card-content" style="padding:1rem 1.15rem;">
                    <div class="metric-grid">
                        <div class="metric-box">
                            <div class="heading">Affectées</div>
                            <div class="value" style="color:#1d4ed8;"><?= count($subjectsAssigned) ?></div>
                        </div>
                        <div class="metric-box">
                            <div class="heading">Disponibles</div>
                            <div class="value" style="color:#065f46;"><?= count($availableSubjects) ?></div>
                        </div>
                        <div class="metric-box">
                            <div class="heading">Classes</div>
                            <div class="value" style="color:#7c3aed;"><?= count($availableClasses) ?></div>
                        </div>
                        <div class="metric-box">
                            <div class="heading">Statut</div>
                            <div class="value" style="color:<?= !empty($teacher['is_active']) ? '#047857' : '#b91c1c' ?>;">
                                <?= !empty($teacher['is_active']) ? 'Actif' : 'Inactif' ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card panel-card mb-4">
                <div class="card-header">
                    <p class="card-header-title">
                        <span class="icon" style="color:#b45309;"><i class="fas fa-scale-balanced"></i></span>
                        &nbsp;Repères pédagogiques
                    </p>
                </div>
                <div class="card-content" style="padding:1rem 1.15rem;">
                    <ul style="margin:0; padding-left:1rem; color:#6b7280; font-size:.79rem; line-height:1.6;">
                        <li>Aligner spécialisation et discipline assignée</li>
                        <li>Eviter la surcharge horaire multi-classes</li>
                        <li>Vérifier la cohérence avec l'emploi du temps</li>
                        <li>Conserver la traçabilité des affectations</li>
                    </ul>
                </div>
            </div>

            <div class="card panel-card">
                <div class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-info"><i class="fas fa-bolt"></i></span>
                        &nbsp;Accès rapides
                    </p>
                </div>
                <div class="card-content" style="padding:.9rem 1.1rem;">
                    <div class="buttons" style="flex-direction:column; gap:.45rem; align-items:stretch;">
                        <a href="<?= base_url('admin/enseignants/show/' . $teacher['id']) ?>" class="button is-small is-light is-fullwidth quick-btn">
                            <span class="icon"><i class="fas fa-user"></i></span>
                            <span>Profil enseignant</span>
                        </a>
                        <a href="<?= base_url('admin/enseignants/classes/' . $teacher['id']) ?>" class="button is-small is-light is-fullwidth quick-btn">
                            <span class="icon"><i class="fas fa-school"></i></span>
                            <span>Responsabilités de classe</span>
                        </a>
                        <a href="<?= base_url('admin/etudes/assignments') ?>" class="button is-small is-light is-fullwidth quick-btn">
                            <span class="icon"><i class="fas fa-link"></i></span>
                            <span>Assignations EDT</span>
                        </a>
                        <a href="<?= base_url('admin/enseignants/list') ?>" class="button is-small is-light is-fullwidth quick-btn">
                            <span class="icon"><i class="fas fa-list"></i></span>
                            <span>Liste enseignants</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.js-delete-notif').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const notif = btn.closest('.notification');
            if (notif) {
                notif.remove();
            }
        });
    });
});
</script>

<?= $this->endSection() ?>
