<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .asgn-create { display: flex; flex-direction: column; gap: 1.2rem; margin-bottom: 2rem; }
    .asgn-create .hero {
        background: linear-gradient(135deg, #4a235a 0%, #6c3483 55%, #8e44ad 100%);
        border-radius: 18px;
        box-shadow: 0 18px 44px rgba(74, 35, 90, .28);
        color: #fff;
        padding: 1.8rem 2rem;
    }
    .asgn-create .hero .title,
    .asgn-create .hero .subtitle { color: #fff; }
    .asgn-create .hero .title { margin-bottom: .55rem !important; }
    .asgn-create .hero .subtitle { max-width: 60ch; line-height: 1.55; }
    .asgn-create .hero-tag {
        background: rgba(255, 255, 255, .14);
        border: 1px solid rgba(255, 255, 255, .22);
        color: #fff;
        font-weight: 700;
    }

    .asgn-create .panel {
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 2px 14px rgba(0, 0, 0, .06);
        overflow: hidden;
    }
    .asgn-create .panel-head {
        border-bottom: 1px solid #f1f1f1;
        background: #fafafa;
        padding: .9rem 1.2rem;
        font-size: .92rem;
        font-weight: 700;
        color: #303030;
        display: flex;
        align-items: center;
        gap: .55rem;
    }
    .asgn-create .panel-body { padding: 1.15rem 1.2rem 1.25rem; }
    .asgn-create .label { font-size: .8rem; font-weight: 700; }
    .asgn-create .help { font-size: .74rem; }

    .asgn-create .quick-link {
        justify-content: flex-start;
        border-radius: 8px;
        font-weight: 700;
    }

    @media (max-width: 768px) {
        .asgn-create .hero { padding: 1.3rem 1.2rem; }
        .asgn-create .hero .title { font-size: 1.4rem !important; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$totalTeachers = count($teachers ?? []);
$totalSubjects = count($subjects ?? []);
$totalClasses = count($classes ?? []);
$currentYear = old('academic_year', $current_academic_year ?? ((new \Config\AcademicYear())->getCurrentAcademicYear()));
?>

<div class="asgn-create">
    <section class="hero">
        <div class="columns is-vcentered">
            <div class="column is-8">
                <p class="tag is-medium hero-tag mb-3">
                    <span class="icon"><i class="fas fa-link"></i></span>&nbsp;Etudes / Assignations
                </p>
                <h1 class="title is-3">Nouvelle assignation pedagogique</h1>
                <p class="subtitle is-6">
                    Creez une liaison enseignant-classe-matiere avec annee academique pour garder la coherence
                    des emplois du temps, du suivi pedagogique et des rapports scolaires.
                </p>
                <div class="tags">
                    <span class="tag hero-tag">Enseignants: <?= number_format($totalTeachers) ?></span>
                    <span class="tag hero-tag">Matieres: <?= number_format($totalSubjects) ?></span>
                    <span class="tag hero-tag">Classes: <?= number_format($totalClasses) ?></span>
                </div>
            </div>
            <div class="column is-4 has-text-right-desktop">
                <div class="buttons is-right">
                    <a href="<?= base_url('admin/etudes/assignments') ?>" class="button is-light is-small">
                        <span class="icon"><i class="fas fa-arrow-left"></i></span>
                        <span>Retour liste</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <?php if (session()->has('error')): ?>
        <div class="notification is-danger is-light">
            <button class="delete js-del-notif"></button>
            <?= esc(session('error')) ?>
        </div>
    <?php endif; ?>

    <div class="columns is-variable is-4">
        <div class="column is-8">
            <div class="panel">
                <div class="panel-head">
                    <span class="icon has-text-link"><i class="fas fa-pen"></i></span>
                    <span>Parametres de l'assignation</span>
                </div>
                <div class="panel-body">
                    <form action="<?= base_url('admin/etudes/assignments/store') ?>" method="post">
                        <?= csrf_field() ?>

                        <div class="columns is-multiline">
                            <div class="column is-6">
                                <div class="field">
                                    <label class="label" for="teacher_id">Enseignant *</label>
                                    <div class="control">
                                        <div class="select is-fullwidth <?= session('errors.teacher_id') ? 'is-danger' : '' ?>">
                                            <select id="teacher_id" name="teacher_id" required>
                                                <option value="">Selectionner un enseignant</option>
                                                <?php foreach (($teachers ?? []) as $teacher): ?>
                                                    <option value="<?= (int) $teacher['id'] ?>" <?= old('teacher_id') == $teacher['id'] ? 'selected' : '' ?>>
                                                        <?= esc(($teacher['first_name'] ?? '') . ' ' . ($teacher['last_name'] ?? '')) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <?php if (session('errors.teacher_id')): ?><p class="help is-danger"><?= esc(session('errors.teacher_id')) ?></p><?php endif; ?>
                                </div>
                            </div>

                            <div class="column is-6">
                                <div class="field">
                                    <label class="label" for="subject_id">Matiere *</label>
                                    <div class="control">
                                        <div class="select is-fullwidth <?= session('errors.subject_id') ? 'is-danger' : '' ?>">
                                            <select id="subject_id" name="subject_id" required>
                                                <option value="">Selectionner une matiere</option>
                                                <?php foreach (($subjects ?? []) as $subject): ?>
                                                    <option value="<?= (int) $subject['id'] ?>" <?= old('subject_id') == $subject['id'] ? 'selected' : '' ?>>
                                                        <?= esc($subject['name'] ?? '') ?> (<?= esc($subject['code'] ?? '') ?>)
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <?php if (session('errors.subject_id')): ?><p class="help is-danger"><?= esc(session('errors.subject_id')) ?></p><?php endif; ?>
                                </div>
                            </div>

                            <div class="column is-6">
                                <div class="field">
                                    <label class="label" for="class_id">Classe *</label>
                                    <div class="control">
                                        <div class="select is-fullwidth <?= session('errors.class_id') ? 'is-danger' : '' ?>">
                                            <select id="class_id" name="class_id" required>
                                                <option value="">Selectionner une classe</option>
                                                <?php foreach (($classes ?? []) as $class): ?>
                                                    <option value="<?= (int) $class['id'] ?>" <?= old('class_id') == $class['id'] ? 'selected' : '' ?>>
                                                        <?= esc($class['name'] ?? '') ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <?php if (session('errors.class_id')): ?><p class="help is-danger"><?= esc(session('errors.class_id')) ?></p><?php endif; ?>
                                </div>
                            </div>

                            <div class="column is-6">
                                <div class="field">
                                    <label class="label" for="academic_year">Annee academique *</label>
                                    <div class="control">
                                        <input class="input <?= session('errors.academic_year') ? 'is-danger' : '' ?>"
                                               type="text"
                                               id="academic_year"
                                               name="academic_year"
                                               value="<?= esc($currentYear) ?>"
                                               required>
                                    </div>
                                    <?php if (session('errors.academic_year')): ?><p class="help is-danger"><?= esc(session('errors.academic_year')) ?></p><?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="field mt-3">
                            <label class="checkbox">
                                <input type="checkbox" name="is_principal" value="1" <?= old('is_principal') ? 'checked' : '' ?>>
                                Enseignant principal pour cette classe
                            </label>
                        </div>

                        <div class="buttons mt-4 mb-0">
                            <button type="submit" class="button" style="background:linear-gradient(135deg,#4a235a,#8e44ad);color:#fff;border:none;">
                                <span class="icon"><i class="fas fa-save"></i></span>
                                <span>Creer l'assignation</span>
                            </button>
                            <a href="<?= base_url('admin/etudes/assignments') ?>" class="button is-light">
                                <span class="icon"><i class="fas fa-times"></i></span>
                                <span>Annuler</span>
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="column is-4">
            <div class="panel">
                <div class="panel-head">
                    <span class="icon has-text-info"><i class="fas fa-bolt"></i></span>
                    <span>Acces rapides</span>
                </div>
                <div class="panel-body">
                    <div class="buttons" style="flex-direction:column; align-items:stretch; gap:.45rem;">
                        <a href="<?= base_url('admin/etudes/assignments') ?>" class="button is-small is-light is-fullwidth quick-link">
                            <span class="icon"><i class="fas fa-list"></i></span>
                            <span>Liste assignations</span>
                        </a>
                        <a href="<?= base_url('admin/etudes/timetable') ?>" class="button is-small is-light is-fullwidth quick-link">
                            <span class="icon"><i class="fas fa-calendar-alt"></i></span>
                            <span>Emplois du temps</span>
                        </a>
                        <a href="<?= base_url('admin/enseignants/list') ?>" class="button is-small is-light is-fullwidth quick-link">
                            <span class="icon"><i class="fas fa-user-tie"></i></span>
                            <span>Module enseignants</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.js-del-notif').forEach(function (btn) {
    btn.addEventListener('click', function () {
        const notif = btn.closest('.notification');
        if (notif) notif.remove();
    });
});
</script>

<?= $this->endSection() ?>
