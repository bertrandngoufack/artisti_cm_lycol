<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .ens-classes { padding-bottom: 2.5rem; display: flex; flex-direction: column; gap: 1.25rem; }

    .ens-classes .classes-hero {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 45%, #0f766e 100%);
        border-radius: 24px;
        box-shadow: 0 24px 56px rgba(37, 99, 235, 0.26);
        color: #fff;
        padding: 2rem;
    }
    .ens-classes .classes-hero .title,
    .ens-classes .classes-hero .subtitle { color: #fff; }
    .ens-classes .classes-hero .title { line-height: 1.2; margin-bottom: .75rem !important; }
    .ens-classes .classes-hero .subtitle { line-height: 1.55; max-width: 64ch; margin-bottom: .8rem !important; }

    .ens-classes .hero-badge {
        background: rgba(7, 20, 38, 0.42);
        border: 1px solid rgba(255, 255, 255, 0.5);
        color: #fff;
        font-weight: 700;
    }
    .ens-classes .hero-btn-primary {
        background: #0f4c5c;
        border-color: #0f4c5c;
        color: #fff;
        font-weight: 700;
    }
    .ens-classes .hero-btn-primary:hover { background: #0a3642; border-color: #0a3642; color: #fff; }
    .ens-classes .hero-btn-secondary {
        background: rgba(255, 255, 255, .93);
        border-color: rgba(255, 255, 255, .96);
        color: #1d2f5e;
        font-weight: 700;
    }
    .ens-classes .hero-btn-secondary:hover { background: #fff; border-color: #fff; color: #162248; }

    .ens-classes .flash-ok,
    .ens-classes .flash-ko { border-radius: 14px; }

    .ens-classes .panel-card {
        border-radius: 20px;
        border: 1px solid rgba(15, 23, 42, 0.09);
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);
        overflow: hidden;
    }
    .ens-classes .panel-card .card-header {
        background: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
        padding: .85rem 1.2rem;
    }
    .ens-classes .panel-card .card-header-title { color: #1f2937; font-size: .92rem; }

    .ens-classes .label { font-size: .82rem; font-weight: 700; color: #374151; }
    .ens-classes .help-text { font-size: .76rem; color: #6b7280; margin-top: .25rem; }

    .ens-classes .btn-assign {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 60%, #0f766e 100%);
        border-color: transparent;
        color: #fff;
        font-weight: 800;
        border-radius: 10px;
        height: 2.8rem;
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
    }
    .ens-classes .btn-assign:hover {
        color: #fff;
        box-shadow: 0 12px 28px rgba(37, 99, 235, 0.4);
    }

    .ens-classes .table thead th {
        font-size: .78rem;
        text-transform: uppercase;
        letter-spacing: .07em;
        color: #6b7280;
        background: #f9fafb;
        border-bottom: 2px solid #e5e7eb;
    }
    .ens-classes .table tbody td { vertical-align: middle; }
    .ens-classes .table tbody tr:hover { background: #f4f8ff; }

    .ens-classes .tag-class {
        background: #dbeafe;
        color: #1e3a8a;
        border-radius: 8px;
        font-weight: 700;
    }
    .ens-classes .tag-level {
        background: #dcfce7;
        color: #166534;
        border-radius: 8px;
        font-weight: 700;
    }
    .ens-classes .tag-series {
        background: #ffedd5;
        color: #9a3412;
        border-radius: 8px;
        font-weight: 700;
    }

    .ens-classes .btn-remove {
        background: #fee2e2;
        border-color: #fecaca;
        color: #991b1b;
        font-weight: 700;
    }
    .ens-classes .btn-remove:hover { background: #fecaca; border-color: #fca5a5; color: #7f1d1d; }

    .ens-classes .metric-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .55rem;
    }
    .ens-classes .metric-box {
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        padding: .65rem .7rem;
        text-align: center;
        background: #fff;
    }
    .ens-classes .metric-box .heading {
        font-size: .67rem;
        text-transform: uppercase;
        color: #6b7280;
        letter-spacing: .06em;
        font-weight: 700;
    }
    .ens-classes .metric-box .value {
        font-size: 1.35rem;
        line-height: 1;
        margin-top: .35rem;
        font-weight: 800;
        color: #1f2937;
    }

    .ens-classes .quick-btn {
        justify-content: flex-start;
        font-weight: 700;
        border-radius: 8px;
    }

    @media (max-width: 768px) {
        .ens-classes .classes-hero { padding: 1.4rem; }
        .ens-classes .classes-hero .title { font-size: 1.5rem !important; }
        .ens-classes .classes-hero .subtitle { max-width: none; font-size: .9rem !important; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
$teacherName = trim(($teacher['first_name'] ?? '') . ' ' . ($teacher['last_name'] ?? ''));
$teacherClasses = $teacher_classes ?? [];
$availableClasses = $available_classes ?? [];
$specialization = $teacher['specialization'] ?? '';
?>

<div class="ens-classes">
    <section class="classes-hero">
        <div class="columns is-vcentered">
            <div class="column is-8">
                <p class="tag is-medium mb-3 hero-badge">
                    <span class="icon"><i class="fas fa-school"></i></span>&nbsp;Pilotage des responsabilités de classe
                </p>
                <h1 class="title is-3">Responsabilités principales</h1>
                <p class="subtitle is-6">
                    Gouvernance des classes confiées à
                    <strong><?= esc($teacherName) ?></strong>
                    avec suivi administratif, accompagnement éducatif et continuité pédagogique conforme aux pratiques du système scolaire camerounais.
                </p>
                <div class="tags">
                    <span class="tag is-medium hero-badge">
                        <span class="icon is-small"><i class="fas fa-id-badge"></i></span>&nbsp;ID #<?= (int) ($teacher['id'] ?? 0) ?>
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
                    <a href="<?= base_url('admin/enseignants/subjects/' . $teacher['id']) ?>" class="button hero-btn-secondary">
                        <span class="icon"><i class="fas fa-book"></i></span>
                        <span>Matières</span>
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
                        <span class="icon has-text-link"><i class="fas fa-user-plus"></i></span>
                        &nbsp;Assigner comme professeur principal
                    </p>
                </div>
                <div class="card-content">
                    <form action="<?= base_url('admin/enseignants/assign-class') ?>" method="post" id="assignClassForm">
                        <?= csrf_field() ?>
                        <input type="hidden" name="teacher_id" value="<?= (int) $teacher['id'] ?>">

                        <div class="columns is-multiline">
                            <div class="column is-8">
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
                                    <p class="help-text">Une nouvelle affectation remplace la responsabilité principale déjà existante pour la classe sélectionnée.</p>
                                </div>
                            </div>

                            <div class="column is-4">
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
                        <span class="icon" style="color:#2563eb;"><i class="fas fa-list-check"></i></span>
                        &nbsp;Classes actuellement pilotées
                    </p>
                </div>
                <div class="card-content">
                    <?php if (!empty($teacherClasses)): ?>
                        <div class="table-container">
                            <table class="table is-fullwidth is-hoverable">
                                <thead>
                                    <tr>
                                        <th>Classe</th>
                                        <th>Niveau</th>
                                        <th>Série</th>
                                        <th class="has-text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($teacherClasses as $class): ?>
                                        <tr>
                                            <td><span class="tag tag-class"><?= esc($class['name'] ?? 'N/A') ?></span></td>
                                            <td><span class="tag tag-level"><?= esc($class['level_name'] ?? 'N/A') ?></span></td>
                                            <td><span class="tag tag-series"><?= esc($class['series_name'] ?? 'Générale') ?></span></td>
                                            <td class="has-text-right">
                                                <form action="<?= base_url('admin/enseignants/remove-class') ?>" method="post" style="display:inline;">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="class_id" value="<?= (int) ($class['id'] ?? 0) ?>">
                                                    <button type="submit" class="button is-small btn-remove"
                                                            onclick="return confirm('Confirmer le retrait de la responsabilité principale pour cette classe ?')">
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
                            <span class="icon is-large has-text-grey-light"><i class="fas fa-school fa-2x"></i></span>
                            <p class="has-text-grey" style="margin-top:.55rem;">Aucune responsabilité principale n'est encore attribuée à cet enseignant.</p>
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
                        &nbsp;Synthèse rapide
                    </p>
                </div>
                <div class="card-content" style="padding:1rem 1.15rem;">
                    <div class="metric-grid">
                        <div class="metric-box">
                            <div class="heading">Responsabilités</div>
                            <div class="value" style="color:#1d4ed8;"><?= count($teacherClasses) ?></div>
                        </div>
                        <div class="metric-box">
                            <div class="heading">Classes actives</div>
                            <div class="value" style="color:#0f766e;"><?= count($availableClasses) ?></div>
                        </div>
                        <div class="metric-box">
                            <div class="heading">Statut</div>
                            <div class="value" style="color:<?= !empty($teacher['is_active']) ? '#047857' : '#b91c1c' ?>;">
                                <?= !empty($teacher['is_active']) ? 'Actif' : 'Inactif' ?>
                            </div>
                        </div>
                        <div class="metric-box">
                            <div class="heading">Cadre</div>
                            <div class="value" style="color:#7c3aed;">Cameroun</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card panel-card mb-4">
                <div class="card-header">
                    <p class="card-header-title">
                        <span class="icon" style="color:#b45309;"><i class="fas fa-scale-balanced"></i></span>
                        &nbsp;Repères institutionnels
                    </p>
                </div>
                <div class="card-content" style="padding:1rem 1.15rem;">
                    <ul style="margin:0; padding-left:1rem; color:#6b7280; font-size:.79rem; line-height:1.6;">
                        <li>Maintenir la continuité pédagogique sur l'année académique</li>
                        <li>Centraliser le suivi administratif de la classe attribuée</li>
                        <li>Assurer la liaison éducative établissement-famille</li>
                        <li>Coordonner avec la scolarité, les études et les conseils de classe</li>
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
                        <a href="<?= base_url('admin/enseignants/subjects/' . $teacher['id']) ?>" class="button is-small is-light is-fullwidth quick-btn">
                            <span class="icon"><i class="fas fa-book"></i></span>
                            <span>Matières enseignées</span>
                        </a>
                        <a href="<?= base_url('admin/etudes/classes') ?>" class="button is-small is-light is-fullwidth quick-btn">
                            <span class="icon"><i class="fas fa-school"></i></span>
                            <span>Module Études / Classes</span>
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









