<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    /* ── Page wrapper ───────────────────────────────────────────── */
    .ens-create { padding-bottom: 2.5rem; display: flex; flex-direction: column; gap: 1.25rem; }

    /* ── Hero ───────────────────────────────────────────────────── */
    .ens-create .create-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 24px;
        box-shadow: 0 24px 56px rgba(102, 126, 234, 0.26);
        color: #fff;
        padding: 2rem;
    }
    .ens-create .create-hero .title,
    .ens-create .create-hero .subtitle { color: #fff; }
    .ens-create .create-hero .title { line-height: 1.2; margin-bottom: .7rem !important; }
    .ens-create .create-hero .subtitle { line-height: 1.55; max-width: 58ch; margin-bottom: 0 !important; }

    .ens-create .hero-badge {
        background: rgba(10, 20, 40, 0.42);
        border: 1px solid rgba(255, 255, 255, 0.52);
        color: #fff; font-weight: 700;
    }
    .ens-create .hero-btn-secondary {
        background: rgba(255,255,255,.92); border-color: rgba(255,255,255,.96);
        color: #2d1f4f; font-weight: 700;
    }
    .ens-create .hero-btn-secondary:hover { background: #fff; border-color: #fff; color: #21163b; }

    /* ── Form card ──────────────────────────────────────────────── */
    .ens-create .form-card {
        border-radius: 20px;
        border: 1px solid rgba(15, 23, 42, 0.09);
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);
    }
    .ens-create .form-card .card-header {
        border-radius: 20px 20px 0 0;
        background: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
        padding: .9rem 1.3rem;
    }
    .ens-create .form-card .card-header-title {
        color: #1f2937; font-size: .95rem;
    }
    .ens-create .section-divider {
        font-size: .72rem; font-weight: 700; text-transform: uppercase;
        letter-spacing: .09em; color: #7c3aed;
        border-bottom: 2px solid #ede9fe;
        padding-bottom: .4rem; margin: 1.4rem 0 1rem;
    }
    .ens-create .label {
        font-size: .82rem; font-weight: 700; color: #374151;
    }
    .ens-create .help-text {
        font-size: .76rem; color: #6b7280; margin-top: .25rem;
    }
    .ens-create .required-star { color: #dc2626; }

    /* ── Submit button ──────────────────────────────────────────── */
    .ens-create .btn-submit {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-color: transparent; color: #fff;
        font-weight: 800; font-size: 1rem;
        height: 3rem; border-radius: 10px;
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.35);
        transition: box-shadow .18s, transform .12s;
    }
    .ens-create .btn-submit:hover {
        box-shadow: 0 14px 30px rgba(102, 126, 234, 0.45);
        transform: translateY(-1px); color: #fff;
    }
    .ens-create .btn-cancel {
        background: #f3f4f6; border-color: #d1d5db;
        color: #374151; font-weight: 700; height: 3rem; border-radius: 10px;
    }
    .ens-create .btn-cancel:hover { background: #e5e7eb; border-color: #9ca3af; color: #1f2937; }

    /* ── Info sidebar ───────────────────────────────────────────── */
    .ens-create .sidebar-card {
        border-radius: 18px;
        border: 1px solid rgba(15, 23, 42, 0.08);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.05);
    }
    .ens-create .sidebar-card .card-header {
        border-radius: 18px 18px 0 0;
        background: #f9fafb; border-bottom: 1px solid #e5e7eb;
        padding: .8rem 1.1rem;
    }
    .ens-create .sidebar-card .card-header-title { font-size: .88rem; color: #1f2937; }

    .ens-create .info-step {
        display: flex; gap: .8rem; align-items: flex-start;
        padding: .7rem 0;
        border-bottom: 1px solid #f3f4f6;
    }
    .ens-create .info-step:last-child { border-bottom: none; }
    .ens-create .step-num {
        width: 28px; height: 28px; border-radius: 50%;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: #fff; font-weight: 800; font-size: .78rem;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0; margin-top: .1rem;
    }
    .ens-create .step-body strong { font-size: .84rem; color: #1f2937; }
    .ens-create .step-body p { font-size: .78rem; color: #6b7280; margin: 0; line-height: 1.45; }

    .ens-create .qual-badge {
        display: inline-block; padding: .15rem .55rem;
        border-radius: 20px; font-size: .74rem; font-weight: 700;
        margin: .15rem .1rem;
    }
    .ens-create .qual-lic  { background: #dbeafe; color: #1d4ed8; }
    .ens-create .qual-mas  { background: #ede9fe; color: #5b21b6; }
    .ens-create .qual-doc  { background: #d1fae5; color: #065f46; }
    .ens-create .qual-cap  { background: #fef3c7; color: #92400e; }
    .ens-create .qual-agr  { background: #fee2e2; color: #991b1b; }

    /* ── Flash messages ─────────────────────────────────────────── */
    .ens-create .flash-error { border-radius: 14px; }

    /* ── Responsive ─────────────────────────────────────────────── */
    @media (max-width: 768px) {
        .ens-create .create-hero { padding: 1.4rem; }
        .ens-create .create-hero .title { font-size: 1.5rem !important; }
        .ens-create .create-hero .subtitle { max-width: none; font-size: .9rem !important; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="ens-create">

    <!-- ──────────────────────────── HERO ───────────────────────── -->
    <section class="create-hero">
        <div class="columns is-vcentered">
            <div class="column is-8">
                <p class="tag is-medium mb-3 hero-badge">
                    <span class="icon"><i class="fas fa-chalkboard-teacher"></i></span>&nbsp;Nouveau membre du corps enseignant
                </p>
                <h1 class="title is-3">Créer un Profil Enseignant</h1>
                <p class="subtitle is-6">
                    Enregistrez un enseignant conformément aux exigences du MINESEC. L'email doit être unique dans le système. Après création, vous pourrez assigner des matières, des classes et configurer les accès.
                </p>
            </div>
            <div class="column is-4 has-text-right-desktop">
                <div class="buttons is-right">
                    <a href="<?= base_url('admin/enseignants/list') ?>" class="button hero-btn-secondary">
                        <span class="icon"><i class="fas fa-list"></i></span>
                        <span>Liste des enseignants</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ── Flash errors ── -->
    <?php if (session()->getFlashdata('error')): ?>
        <div class="notification is-danger flash-error">
            <button class="delete js-delete-notif"></button>
            <span class="icon"><i class="fas fa-exclamation-triangle"></i></span>
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>
    <?php if (!empty(session('errors'))): ?>
        <div class="notification is-danger flash-error">
            <button class="delete js-delete-notif"></button>
            <ul>
                <?php foreach (session('errors') as $err): ?>
                    <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- ────────────────────── FORMULAIRE + SIDEBAR ──────────────── -->
    <div class="columns is-variable is-4">

        <!-- FORMULAIRE -->
        <div class="column is-8">
            <div class="card form-card">
                <div class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-link"><i class="fas fa-user-plus"></i></span>
                        &nbsp;Informations de l'enseignant
                    </p>
                </div>
                <div class="card-content">
                    <form action="<?= base_url('admin/enseignants/store') ?>" method="POST" id="createTeacherForm" novalidate>
                        <?= csrf_field() ?>

                        <!-- ── Identité ── -->
                        <p class="section-divider">
                            <span class="icon is-small"><i class="fas fa-id-card"></i></span>&nbsp;Identité
                        </p>
                        <div class="columns">
                            <div class="column is-6">
                                <div class="field">
                                    <label class="label">
                                        Prénom <span class="required-star">*</span>
                                    </label>
                                    <div class="control has-icons-left">
                                        <input class="input <?= session('errors.first_name') ? 'is-danger' : '' ?>"
                                               type="text" name="first_name"
                                               value="<?= esc(old('first_name')) ?>"
                                               placeholder="Ex: Jean-Marie"
                                               maxlength="100" required>
                                        <span class="icon is-left"><i class="fas fa-user"></i></span>
                                    </div>
                                    <?php if (session('errors.first_name')): ?>
                                        <p class="help is-danger"><?= session('errors.first_name') ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="column is-6">
                                <div class="field">
                                    <label class="label">
                                        Nom de famille <span class="required-star">*</span>
                                    </label>
                                    <div class="control has-icons-left">
                                        <input class="input <?= session('errors.last_name') ? 'is-danger' : '' ?>"
                                               type="text" name="last_name"
                                               value="<?= esc(old('last_name')) ?>"
                                               placeholder="Ex: Kouam"
                                               maxlength="100" required>
                                        <span class="icon is-left"><i class="fas fa-user"></i></span>
                                    </div>
                                    <?php if (session('errors.last_name')): ?>
                                        <p class="help is-danger"><?= session('errors.last_name') ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- ── Contact ── -->
                        <p class="section-divider">
                            <span class="icon is-small"><i class="fas fa-address-book"></i></span>&nbsp;Contact
                        </p>
                        <div class="columns">
                            <div class="column is-6">
                                <div class="field">
                                    <label class="label">
                                        Adresse email <span class="required-star">*</span>
                                    </label>
                                    <div class="control has-icons-left">
                                        <input class="input <?= session('errors.email') ? 'is-danger' : '' ?>"
                                               type="email" name="email"
                                               value="<?= esc(old('email')) ?>"
                                               placeholder="prenom.nom@kissai-school.cm"
                                               required>
                                        <span class="icon is-left"><i class="fas fa-envelope"></i></span>
                                    </div>
                                    <?php if (session('errors.email')): ?>
                                        <p class="help is-danger"><?= session('errors.email') ?></p>
                                    <?php else: ?>
                                        <p class="help-text">Doit être unique dans le système.</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="column is-6">
                                <div class="field">
                                    <label class="label">Téléphone</label>
                                    <div class="control has-icons-left">
                                        <input class="input <?= session('errors.phone') ? 'is-danger' : '' ?>"
                                               type="tel" name="phone"
                                               value="<?= esc(old('phone')) ?>"
                                               placeholder="+237 6 XX XX XX XX"
                                               maxlength="20">
                                        <span class="icon is-left"><i class="fas fa-phone"></i></span>
                                    </div>
                                    <?php if (session('errors.phone')): ?>
                                        <p class="help is-danger"><?= session('errors.phone') ?></p>
                                    <?php else: ?>
                                        <p class="help-text">Format recommandé : +237 6XX XXX XXX</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- ── Profil pédagogique ── -->
                        <p class="section-divider">
                            <span class="icon is-small"><i class="fas fa-graduation-cap"></i></span>&nbsp;Profil pédagogique
                        </p>
                        <div class="columns">
                            <div class="column is-6">
                                <div class="field">
                                    <label class="label">Spécialisation disciplinaire</label>
                                    <div class="control has-icons-left">
                                        <div class="select is-fullwidth">
                                            <select name="specialization">
                                                <option value="">— Sélectionner —</option>
                                                <?php foreach ($specializations as $spec): ?>
                                                    <option value="<?= esc($spec) ?>" <?= old('specialization') === $spec ? 'selected' : '' ?>>
                                                        <?= esc($spec) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <span class="icon is-left"><i class="fas fa-book-open"></i></span>
                                    </div>
                                    <p class="help-text">Disciplines enseignées selon le programme MINESEC.</p>
                                </div>
                            </div>
                            <div class="column is-6">
                                <div class="field">
                                    <label class="label">Qualification académique</label>
                                    <div class="control has-icons-left">
                                        <div class="select is-fullwidth">
                                            <select name="qualification">
                                                <option value="">— Sélectionner —</option>
                                                <?php foreach ($qualifications as $qual): ?>
                                                    <option value="<?= esc($qual) ?>" <?= old('qualification') === $qual ? 'selected' : '' ?>>
                                                        <?= esc($qual) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <span class="icon is-left"><i class="fas fa-certificate"></i></span>
                                    </div>
                                    <p class="help-text">Diplôme le plus élevé obtenu.</p>
                                </div>
                            </div>
                        </div>

                        <!-- ── Administrative ── -->
                        <p class="section-divider">
                            <span class="icon is-small"><i class="fas fa-building"></i></span>&nbsp;Données administratives
                        </p>
                        <div class="columns">
                            <div class="column is-6">
                                <div class="field">
                                    <label class="label">Date de prise de service</label>
                                    <div class="control has-icons-left">
                                        <input class="input <?= session('errors.hire_date') ? 'is-danger' : '' ?>"
                                               type="date" name="hire_date"
                                               value="<?= esc(old('hire_date')) ?>"
                                               max="<?= date('Y-m-d') ?>">
                                        <span class="icon is-left"><i class="fas fa-calendar-alt"></i></span>
                                    </div>
                                    <?php if (session('errors.hire_date')): ?>
                                        <p class="help is-danger"><?= session('errors.hire_date') ?></p>
                                    <?php else: ?>
                                        <p class="help-text">Permet le calcul de l'ancienneté de service.</p>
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
                                                    <option value="<?= (int)$user['id'] ?>" <?= old('user_id') == $user['id'] ? 'selected' : '' ?>>
                                                        <?= esc($user['username']) ?>
                                                        <?php if (!empty($user['first_name']) || !empty($user['last_name'])): ?>
                                                            (<?= esc(trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''))) ?>)
                                                        <?php endif; ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <span class="icon is-left"><i class="fas fa-user-shield"></i></span>
                                    </div>
                                    <p class="help-text">Optionnel — permet à l'enseignant de se connecter au système.</p>
                                </div>
                            </div>
                        </div>

                        <!-- ── Boutons ── -->
                        <div class="columns mt-4">
                            <div class="column is-8">
                                <button type="submit" class="button btn-submit is-fullwidth">
                                    <span class="icon"><i class="fas fa-user-plus"></i></span>
                                    <span>Enregistrer le profil enseignant</span>
                                </button>
                            </div>
                            <div class="column is-4">
                                <a href="<?= base_url('admin/enseignants/list') ?>" class="button btn-cancel is-fullwidth">
                                    <span class="icon"><i class="fas fa-times"></i></span>
                                    <span>Annuler</span>
                                </a>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>

        <!-- SIDEBAR -->
        <div class="column is-4">

            <!-- Étapes post-création -->
            <div class="card sidebar-card mb-4">
                <div class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-success"><i class="fas fa-list-ol"></i></span>
                        &nbsp;Après la création
                    </p>
                </div>
                <div class="card-content" style="padding:1rem 1.2rem;">
                    <div class="info-step">
                        <div class="step-num">1</div>
                        <div class="step-body">
                            <strong>Assigner les matières</strong>
                            <p>Associez les disciplines selon la grille horaire MINESEC et le programme de l'établissement.</p>
                        </div>
                    </div>
                    <div class="info-step">
                        <div class="step-num">2</div>
                        <div class="step-body">
                            <strong>Désigner une classe</strong>
                            <p>Nommez l'enseignant responsable principal d'une classe pour le suivi disciplinaire et pédagogique.</p>
                        </div>
                    </div>
                    <div class="info-step">
                        <div class="step-num">3</div>
                        <div class="step-body">
                            <strong>Configurer les accès</strong>
                            <p>Liez au compte utilisateur pour activer la connexion au module enseignant.</p>
                        </div>
                    </div>
                    <div class="info-step">
                        <div class="step-num">4</div>
                        <div class="step-body">
                            <strong>Intégrer dans l'EDT</strong>
                            <p>Créez les assignations horaires dans le module Études pour la planification académique.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Qualifications reconnues -->
            <div class="card sidebar-card mb-4">
                <div class="card-header">
                    <p class="card-header-title">
                        <span class="icon" style="color:#7c3aed;"><i class="fas fa-graduation-cap"></i></span>
                        &nbsp;Qualifications MINESEC
                    </p>
                </div>
                <div class="card-content" style="padding:1rem 1.2rem;">
                    <p style="font-size:.8rem; color:#6b7280; margin-bottom:.7rem;">Diplômes reconnus pour l'enseignement secondaire au Cameroun :</p>
                    <div>
                        <span class="qual-badge qual-lic">Licence</span>
                        <span class="qual-badge qual-mas">Master</span>
                        <span class="qual-badge qual-doc">Doctorat</span>
                        <span class="qual-badge qual-cap">CAPES</span>
                        <span class="qual-badge qual-agr">Agrégation</span>
                    </div>
                    <p style="font-size:.76rem; color:#9ca3af; margin-top:.75rem;">
                        Le CAPES et l'Agrégation sont les certifications professionnelles spécifiques à l'enseignement délivrées par l'ENS (École Normale Supérieure) du Cameroun.
                    </p>
                </div>
            </div>

            <!-- Liens rapides -->
            <div class="card sidebar-card">
                <div class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-info"><i class="fas fa-bolt"></i></span>
                        &nbsp;Accès rapides
                    </p>
                </div>
                <div class="card-content" style="padding:.9rem 1.1rem;">
                    <div class="buttons" style="flex-direction:column; gap:.4rem; align-items:stretch;">
                        <a href="<?= base_url('admin/enseignants/list') ?>" class="button is-small is-light is-fullwidth" style="justify-content:flex-start;">
                            <span class="icon"><i class="fas fa-list"></i></span>
                            <span>Liste des enseignants</span>
                        </a>
                        <a href="<?= base_url('admin/enseignants/statistics') ?>" class="button is-small is-light is-fullwidth" style="justify-content:flex-start;">
                            <span class="icon"><i class="fas fa-chart-bar"></i></span>
                            <span>Statistiques</span>
                        </a>
                        <a href="<?= base_url('admin/etudes/assignments') ?>" class="button is-small is-light is-fullwidth" style="justify-content:flex-start;">
                            <span class="icon"><i class="fas fa-link"></i></span>
                            <span>Assignations EDT</span>
                        </a>
                        <a href="<?= base_url('admin/etudes/classes') ?>" class="button is-small is-light is-fullwidth" style="justify-content:flex-start;">
                            <span class="icon"><i class="fas fa-school"></i></span>
                            <span>Gestion des classes</span>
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
});
</script>

<?= $this->endSection() ?>
