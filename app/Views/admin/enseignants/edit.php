<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .ens-edit { padding-bottom: 2.5rem; display: flex; flex-direction: column; gap: 1.25rem; }

    .ens-edit .edit-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 24px;
        box-shadow: 0 24px 56px rgba(102, 126, 234, 0.26);
        color: #fff;
        padding: 2rem;
    }
    .ens-edit .edit-hero .title,
    .ens-edit .edit-hero .subtitle { color: #fff; }
    .ens-edit .edit-hero .title { line-height: 1.2; margin-bottom: .75rem !important; }
    .ens-edit .edit-hero .subtitle { line-height: 1.55; max-width: 58ch; margin-bottom: .7rem !important; }

    .ens-edit .hero-badge {
        background: rgba(10, 20, 40, 0.42);
        border: 1px solid rgba(255, 255, 255, 0.52);
        color: #fff;
        font-weight: 700;
    }
    .ens-edit .hero-btn-primary {
        background: #0f4c5c;
        border-color: #0f4c5c;
        color: #fff;
        font-weight: 700;
    }
    .ens-edit .hero-btn-primary:hover { background: #0a3642; border-color: #0a3642; color: #fff; }
    .ens-edit .hero-btn-secondary {
        background: rgba(255, 255, 255, .92);
        border-color: rgba(255, 255, 255, .96);
        color: #2d1f4f;
        font-weight: 700;
    }
    .ens-edit .hero-btn-secondary:hover { background: #fff; border-color: #fff; color: #21163b; }

    .ens-edit .form-card {
        border-radius: 20px;
        border: 1px solid rgba(15, 23, 42, 0.09);
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);
    }
    .ens-edit .form-card .card-header {
        border-radius: 20px 20px 0 0;
        background: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
        padding: .9rem 1.3rem;
    }
    .ens-edit .form-card .card-header-title { color: #1f2937; font-size: .95rem; }
    .ens-edit .section-divider {
        font-size: .72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .09em;
        color: #7c3aed;
        border-bottom: 2px solid #ede9fe;
        padding-bottom: .4rem;
        margin: 1.4rem 0 1rem;
    }
    .ens-edit .label { font-size: .82rem; font-weight: 700; color: #374151; }
    .ens-edit .help-text { font-size: .76rem; color: #6b7280; margin-top: .25rem; }
    .ens-edit .required-star { color: #dc2626; }
    .ens-edit .flash-error,
    .ens-edit .flash-success { border-radius: 14px; }

    .ens-edit .status-chip {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        font-size: .78rem;
        font-weight: 700;
        border-radius: 999px;
        padding: .2rem .65rem;
    }
    .ens-edit .status-chip.is-active { background: #d1fae5; color: #065f46; }
    .ens-edit .status-chip.is-inactive { background: #fee2e2; color: #991b1b; }

    .ens-edit .btn-submit {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-color: transparent;
        color: #fff;
        font-weight: 800;
        font-size: 1rem;
        height: 3rem;
        border-radius: 10px;
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.35);
        transition: box-shadow .18s, transform .12s;
    }
    .ens-edit .btn-submit:hover {
        box-shadow: 0 14px 30px rgba(102, 126, 234, 0.45);
        transform: translateY(-1px);
        color: #fff;
    }
    .ens-edit .btn-cancel {
        background: #f3f4f6;
        border-color: #d1d5db;
        color: #374151;
        font-weight: 700;
        height: 3rem;
        border-radius: 10px;
    }
    .ens-edit .btn-cancel:hover { background: #e5e7eb; border-color: #9ca3af; color: #1f2937; }

    .ens-edit .sidebar-card {
        border-radius: 18px;
        border: 1px solid rgba(15, 23, 42, 0.08);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.05);
    }
    .ens-edit .sidebar-card .card-header {
        border-radius: 18px 18px 0 0;
        background: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
        padding: .8rem 1.1rem;
    }
    .ens-edit .sidebar-card .card-header-title { font-size: .88rem; color: #1f2937; }

    .ens-edit .metric-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .55rem;
    }
    .ens-edit .metric-box {
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        padding: .65rem .7rem;
        text-align: center;
        background: #fff;
    }
    .ens-edit .metric-box .heading {
        font-size: .67rem;
        text-transform: uppercase;
        color: #6b7280;
        letter-spacing: .06em;
        font-weight: 700;
    }
    .ens-edit .metric-box .value {
        font-size: 1.35rem;
        line-height: 1;
        margin-top: .35rem;
        font-weight: 800;
        color: #1f2937;
    }

    .ens-edit .quick-btn {
        justify-content: flex-start;
        font-weight: 700;
        border-radius: 8px;
    }

    @media (max-width: 768px) {
        .ens-edit .edit-hero { padding: 1.4rem; }
        .ens-edit .edit-hero .title { font-size: 1.5rem !important; }
        .ens-edit .edit-hero .subtitle { max-width: none; font-size: .9rem !important; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
$teacherStats = $teacher_stats ?? [
    'subjects_count' => 0,
    'classes_count' => 0,
    'students_count' => 0,
    'principal_classes_count' => 0,
];

$isActive = old('is_active', (string) ($teacher['is_active'] ?? '1'));
$isActive = (string) $isActive === '1';
?>

<div class="ens-edit">

    <section class="edit-hero">
        <div class="columns is-vcentered">
            <div class="column is-8">
                <p class="tag is-medium mb-3 hero-badge">
                    <span class="icon"><i class="fas fa-user-edit"></i></span>&nbsp;Mise à jour du profil enseignant
                </p>
                <h1 class="title is-3">Modifier le Profil Enseignant</h1>
                <p class="subtitle is-6">
                    Mettre à jour les informations professionnelles et administratives de
                    <strong><?= esc(($teacher['first_name'] ?? '') . ' ' . ($teacher['last_name'] ?? '')) ?></strong>
                    en cohérence avec les exigences de suivi académique MINESEC.
                </p>
                <div class="tags">
                    <span class="tag is-medium hero-badge">
                        <span class="icon is-small"><i class="fas fa-id-badge"></i></span>&nbsp;ID #<?= (int) ($teacher['id'] ?? 0) ?>
                    </span>
                    <span class="tag is-medium hero-badge">
                        <span class="icon is-small"><i class="fas fa-envelope"></i></span>&nbsp;<?= esc($teacher['email'] ?? 'N/A') ?>
                    </span>
                </div>
            </div>
            <div class="column is-4 has-text-right-desktop">
                <div class="buttons is-right">
                    <a href="<?= base_url('admin/enseignants/show/' . $teacher['id']) ?>" class="button hero-btn-primary">
                        <span class="icon"><i class="fas fa-eye"></i></span>
                        <span>Voir le profil</span>
                    </a>
                    <a href="<?= base_url('admin/enseignants/list') ?>" class="button hero-btn-secondary">
                        <span class="icon"><i class="fas fa-list"></i></span>
                        <span>Liste enseignants</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="notification is-success flash-success">
            <button class="delete js-delete-notif"></button>
            <span class="icon"><i class="fas fa-check-circle"></i></span>
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="notification is-danger flash-error">
            <button class="delete js-delete-notif"></button>
            <span class="icon"><i class="fas fa-exclamation-triangle"></i></span>
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty(session('errors'))): ?>
        <div class="notification is-danger flash-error">
            <button class="delete js-delete-notif"></button>
            <ul>
                <?php foreach (session('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="columns is-variable is-4">
        <div class="column is-8">
            <div class="card form-card">
                <div class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-link"><i class="fas fa-id-card"></i></span>
                        &nbsp;Mise à jour des informations de l'enseignant
                    </p>
                </div>
                <div class="card-content">
                    <form action="<?= base_url('admin/enseignants/update/' . $teacher['id']) ?>" method="POST" id="editTeacherForm" novalidate>
                        <?= csrf_field() ?>

                        <p class="section-divider">
                            <span class="icon is-small"><i class="fas fa-user"></i></span>&nbsp;Identité
                        </p>
                        <div class="columns">
                            <div class="column is-6">
                                <div class="field">
                                    <label class="label">Prénom <span class="required-star">*</span></label>
                                    <div class="control has-icons-left">
                                        <input class="input <?= session('errors.first_name') ? 'is-danger' : '' ?>"
                                               type="text"
                                               name="first_name"
                                               value="<?= esc(old('first_name', $teacher['first_name'])) ?>"
                                               maxlength="100"
                                               required>
                                        <span class="icon is-left"><i class="fas fa-user"></i></span>
                                    </div>
                                    <?php if (session('errors.first_name')): ?>
                                        <p class="help is-danger"><?= esc(session('errors.first_name')) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="column is-6">
                                <div class="field">
                                    <label class="label">Nom de famille <span class="required-star">*</span></label>
                                    <div class="control has-icons-left">
                                        <input class="input <?= session('errors.last_name') ? 'is-danger' : '' ?>"
                                               type="text"
                                               name="last_name"
                                               value="<?= esc(old('last_name', $teacher['last_name'])) ?>"
                                               maxlength="100"
                                               required>
                                        <span class="icon is-left"><i class="fas fa-user"></i></span>
                                    </div>
                                    <?php if (session('errors.last_name')): ?>
                                        <p class="help is-danger"><?= esc(session('errors.last_name')) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <p class="section-divider">
                            <span class="icon is-small"><i class="fas fa-address-book"></i></span>&nbsp;Contact
                        </p>
                        <div class="columns">
                            <div class="column is-6">
                                <div class="field">
                                    <label class="label">Adresse email <span class="required-star">*</span></label>
                                    <div class="control has-icons-left">
                                        <input class="input <?= session('errors.email') ? 'is-danger' : '' ?>"
                                               type="email"
                                               name="email"
                                               value="<?= esc(old('email', $teacher['email'])) ?>"
                                               required>
                                        <span class="icon is-left"><i class="fas fa-envelope"></i></span>
                                    </div>
                                    <p class="help-text">Doit rester unique dans la base.</p>
                                    <?php if (session('errors.email')): ?>
                                        <p class="help is-danger"><?= esc(session('errors.email')) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="column is-6">
                                <div class="field">
                                    <label class="label">Téléphone</label>
                                    <div class="control has-icons-left">
                                        <input class="input <?= session('errors.phone') ? 'is-danger' : '' ?>"
                                               type="tel"
                                               name="phone"
                                               value="<?= esc(old('phone', $teacher['phone'])) ?>"
                                               maxlength="20"
                                               placeholder="+237 6XX XXX XXX">
                                        <span class="icon is-left"><i class="fas fa-phone"></i></span>
                                    </div>
                                    <?php if (session('errors.phone')): ?>
                                        <p class="help is-danger"><?= esc(session('errors.phone')) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <p class="section-divider">
                            <span class="icon is-small"><i class="fas fa-graduation-cap"></i></span>&nbsp;Profil pédagogique
                        </p>
                        <div class="columns">
                            <div class="column is-6">
                                <div class="field">
                                    <label class="label">Spécialisation disciplinaire</label>
                                    <div class="control has-icons-left">
                                        <div class="select is-fullwidth <?= session('errors.specialization') ? 'is-danger' : '' ?>">
                                            <select name="specialization">
                                                <option value="">— Sélectionner —</option>
                                                <?php foreach ($specializations as $spec): ?>
                                                    <option value="<?= esc($spec) ?>" <?= old('specialization', $teacher['specialization']) === $spec ? 'selected' : '' ?>>
                                                        <?= esc($spec) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <span class="icon is-left"><i class="fas fa-book-open"></i></span>
                                    </div>
                                    <?php if (session('errors.specialization')): ?>
                                        <p class="help is-danger"><?= esc(session('errors.specialization')) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="column is-6">
                                <div class="field">
                                    <label class="label">Qualification académique</label>
                                    <div class="control has-icons-left">
                                        <div class="select is-fullwidth <?= session('errors.qualification') ? 'is-danger' : '' ?>">
                                            <select name="qualification">
                                                <option value="">— Sélectionner —</option>
                                                <?php foreach ($qualifications as $qual): ?>
                                                    <option value="<?= esc($qual) ?>" <?= old('qualification', $teacher['qualification']) === $qual ? 'selected' : '' ?>>
                                                        <?= esc($qual) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <span class="icon is-left"><i class="fas fa-certificate"></i></span>
                                    </div>
                                    <?php if (session('errors.qualification')): ?>
                                        <p class="help is-danger"><?= esc(session('errors.qualification')) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <p class="section-divider">
                            <span class="icon is-small"><i class="fas fa-building"></i></span>&nbsp;Données administratives
                        </p>
                        <div class="columns is-multiline">
                            <div class="column is-6">
                                <div class="field">
                                    <label class="label">Date de prise de service</label>
                                    <div class="control has-icons-left">
                                        <input class="input <?= session('errors.hire_date') ? 'is-danger' : '' ?>"
                                               type="date"
                                               name="hire_date"
                                               max="<?= date('Y-m-d') ?>"
                                               value="<?= esc(old('hire_date', $teacher['hire_date'])) ?>">
                                        <span class="icon is-left"><i class="fas fa-calendar-alt"></i></span>
                                    </div>
                                    <?php if (session('errors.hire_date')): ?>
                                        <p class="help is-danger"><?= esc(session('errors.hire_date')) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="column is-6">
                                <div class="field">
                                    <label class="label">Compte utilisateur système</label>
                                    <div class="control has-icons-left">
                                        <div class="select is-fullwidth">
                                            <select name="user_id">
                                                <option value="">— Aucun compte —</option>
                                                <?php foreach ($users as $user): ?>
                                                    <option value="<?= (int) $user['id'] ?>" <?= old('user_id', $teacher['user_id']) == $user['id'] ? 'selected' : '' ?>>
                                                        <?= esc($user['username']) ?> (<?= esc($user['email']) ?>)
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <span class="icon is-left"><i class="fas fa-user-shield"></i></span>
                                    </div>
                                </div>
                            </div>
                            <div class="column is-12">
                                <div class="field">
                                    <label class="label">Statut du profil</label>
                                    <div class="control">
                                        <label class="checkbox">
                                            <input type="checkbox" name="is_active" value="1" <?= $isActive ? 'checked' : '' ?>>
                                            Enseignant actif dans l'établissement
                                        </label>
                                        <div class="mt-2">
                                            <span class="status-chip <?= $isActive ? 'is-active' : 'is-inactive' ?>" id="statusChip">
                                                <span class="icon is-small"><i class="fas <?= $isActive ? 'fa-check-circle' : 'fa-times-circle' ?>"></i></span>
                                                <span id="statusChipText"><?= $isActive ? 'Statut actif' : 'Statut inactif' ?></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="columns mt-4">
                            <div class="column is-8">
                                <button type="submit" class="button btn-submit is-fullwidth">
                                    <span class="icon"><i class="fas fa-save"></i></span>
                                    <span>Enregistrer les modifications</span>
                                </button>
                            </div>
                            <div class="column is-4">
                                <a href="<?= base_url('admin/enseignants/show/' . $teacher['id']) ?>" class="button btn-cancel is-fullwidth">
                                    <span class="icon"><i class="fas fa-times"></i></span>
                                    <span>Annuler</span>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="column is-4">
            <div class="card sidebar-card mb-4">
                <div class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-success"><i class="fas fa-chart-line"></i></span>
                        &nbsp;Indicateurs enseignant
                    </p>
                </div>
                <div class="card-content" style="padding:1rem 1.15rem;">
                    <div class="metric-grid">
                        <div class="metric-box">
                            <div class="heading">Matières</div>
                            <div class="value" style="color:#1d4ed8;"><?= (int) ($teacherStats['subjects_count'] ?? 0) ?></div>
                        </div>
                        <div class="metric-box">
                            <div class="heading">Classes</div>
                            <div class="value" style="color:#0f766e;"><?= (int) ($teacherStats['classes_count'] ?? 0) ?></div>
                        </div>
                        <div class="metric-box">
                            <div class="heading">Élèves</div>
                            <div class="value" style="color:#7c3aed;"><?= (int) ($teacherStats['students_count'] ?? 0) ?></div>
                        </div>
                        <div class="metric-box">
                            <div class="heading">Principal</div>
                            <div class="value" style="color:#b45309;"><?= (int) ($teacherStats['principal_classes_count'] ?? 0) ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card sidebar-card mb-4">
                <div class="card-header">
                    <p class="card-header-title">
                        <span class="icon" style="color:#7c3aed;"><i class="fas fa-balance-scale"></i></span>
                        &nbsp;Conformité éducative
                    </p>
                </div>
                <div class="card-content" style="padding:1rem 1.2rem;">
                    <p style="font-size:.8rem; color:#4b5563; line-height:1.5; margin-bottom:.6rem;">
                        Vérifiez la cohérence entre spécialisation, qualification et affectations effectives pour garantir une conformité pédagogique continue.
                    </p>
                    <ul style="margin:0; padding-left:1.1rem; color:#6b7280; font-size:.77rem; line-height:1.6;">
                        <li>Email unique et traçable</li>
                        <li>Qualification alignée à la discipline</li>
                        <li>Statut actif uniquement si assignations valides</li>
                        <li>Compte utilisateur lié si accès numérique requis</li>
                    </ul>
                </div>
            </div>

            <div class="card sidebar-card">
                <div class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-info"><i class="fas fa-bolt"></i></span>
                        &nbsp;Navigation rapide
                    </p>
                </div>
                <div class="card-content" style="padding:.9rem 1.1rem;">
                    <div class="buttons" style="flex-direction:column; gap:.45rem; align-items:stretch;">
                        <a href="<?= base_url('admin/enseignants/show/' . $teacher['id']) ?>" class="button is-small is-light is-fullwidth quick-btn">
                            <span class="icon"><i class="fas fa-user"></i></span>
                            <span>Profil enseignant</span>
                        </a>
                        <a href="<?= base_url('admin/enseignants/subjects/' . $teacher['id']) ?>" class="button is-small is-light is-fullwidth quick-btn">
                            <span class="icon"><i class="fas fa-book"></i></span>
                            <span>Matières assignées</span>
                        </a>
                        <a href="<?= base_url('admin/enseignants/classes/' . $teacher['id']) ?>" class="button is-small is-light is-fullwidth quick-btn">
                            <span class="icon"><i class="fas fa-school"></i></span>
                            <span>Classes responsables</span>
                        </a>
                        <a href="<?= base_url('admin/etudes/assignments') ?>" class="button is-small is-light is-fullwidth quick-btn">
                            <span class="icon"><i class="fas fa-link"></i></span>
                            <span>Assignations EDT</span>
                        </a>
                        <a href="<?= base_url('admin/enseignants/list') ?>" class="button is-small is-light is-fullwidth quick-btn">
                            <span class="icon"><i class="fas fa-list"></i></span>
                            <span>Liste des enseignants</span>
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
            btn.closest('.notification').remove();
        });
    });

    const statusCheckbox = document.querySelector('input[name="is_active"]');
    const statusChip = document.getElementById('statusChip');
    const statusChipText = document.getElementById('statusChipText');

    if (statusCheckbox && statusChip && statusChipText) {
        statusCheckbox.addEventListener('change', function () {
            if (this.checked) {
                statusChip.classList.add('is-active');
                statusChip.classList.remove('is-inactive');
                statusChip.querySelector('i').className = 'fas fa-check-circle';
                statusChipText.textContent = 'Statut actif';
            } else {
                statusChip.classList.add('is-inactive');
                statusChip.classList.remove('is-active');
                statusChip.querySelector('i').className = 'fas fa-times-circle';
                statusChipText.textContent = 'Statut inactif';
            }
        });
    }
});
</script>

<?= $this->endSection() ?>









