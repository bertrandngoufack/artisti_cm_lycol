<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .asgn-view { display: flex; flex-direction: column; gap: 1.2rem; margin-bottom: 2rem; }
    .asgn-view .hero {
        background: linear-gradient(135deg, #4a235a 0%, #6c3483 55%, #8e44ad 100%);
        border-radius: 18px;
        box-shadow: 0 18px 44px rgba(74, 35, 90, .28);
        color: #fff;
        padding: 1.8rem 2rem;
    }
    .asgn-view .hero .title,
    .asgn-view .hero .subtitle { color: #fff; }
    .asgn-view .hero-tag {
        background: rgba(255, 255, 255, .14);
        border: 1px solid rgba(255, 255, 255, .22);
        color: #fff;
        font-weight: 700;
    }

    .asgn-view .panel {
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 2px 14px rgba(0, 0, 0, .06);
        overflow: hidden;
    }
    .asgn-view .panel-head {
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
    .asgn-view .panel-body { padding: 1.15rem 1.2rem 1.25rem; }

    .asgn-view .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .7rem;
    }
    .asgn-view .detail-card {
        border: 1px solid #ececec;
        border-radius: 12px;
        background: #fff;
        padding: .75rem .85rem;
    }
    .asgn-view .detail-card .lbl {
        font-size: .7rem;
        text-transform: uppercase;
        letter-spacing: .06em;
        color: #7a7a7a;
        font-weight: 700;
        margin-bottom: .22rem;
    }
    .asgn-view .detail-card .val {
        font-size: .93rem;
        color: #222;
        font-weight: 700;
        line-height: 1.35;
    }

    .asgn-view .badge {
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        border-radius: 999px;
        padding: .2rem .6rem;
        font-size: .72rem;
        font-weight: 700;
        border: 1px solid transparent;
    }
    .asgn-view .badge-ok { background: #e6f9f0; color: #1a7a4a; border-color: #b2e8cc; }
    .asgn-view .badge-ko { background: #fdecea; color: #a32010; border-color: #f5b8b0; }
    .asgn-view .badge-pri { background: #fff3e0; color: #e65100; border-color: #ffcc80; }
    .asgn-view .badge-sec { background: #f1f5f9; color: #475569; border-color: #d7e0ea; }

    .asgn-view .quick-link {
        justify-content: flex-start;
        border-radius: 8px;
        font-weight: 700;
    }

    @media (max-width: 900px) {
        .asgn-view .detail-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 768px) {
        .asgn-view .hero { padding: 1.3rem 1.2rem; }
        .asgn-view .hero .title { font-size: 1.4rem !important; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$teacherName = trim(($assignment['first_name'] ?? '') . ' ' . ($assignment['last_name'] ?? ''));
$isActive = !empty($assignment['is_active']);
$isPrincipal = !empty($assignment['is_principal']);
?>

<div class="asgn-view">
    <section class="hero">
        <div class="columns is-vcentered">
            <div class="column is-8">
                <p class="tag is-medium hero-tag mb-3">
                    <span class="icon"><i class="fas fa-file-alt"></i></span>&nbsp;Etudes / Assignations
                </p>
                <h1 class="title is-3">Fiche detaillee d'assignation</h1>
                <p class="subtitle is-6">
                    Vue de controle pour verifier l'affectation d'un enseignant a une classe et une matiere,
                    avec traçabilite pedagogique et coherence academique.
                </p>
                <div class="tags">
                    <span class="tag hero-tag">Assignation #<?= (int) ($assignment['id'] ?? 0) ?></span>
                    <span class="tag hero-tag">Annee: <?= esc($assignment['academic_year'] ?? '-') ?></span>
                </div>
            </div>
            <div class="column is-4 has-text-right-desktop">
                <div class="buttons is-right">
                    <a href="<?= base_url('admin/etudes/assignments/edit/' . ($assignment['id'] ?? 0)) ?>" class="button is-light is-small">
                        <span class="icon"><i class="fas fa-pen"></i></span>
                        <span>Modifier</span>
                    </a>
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
                    <span class="icon has-text-link"><i class="fas fa-info-circle"></i></span>
                    <span>Informations de l'assignation</span>
                </div>
                <div class="panel-body">
                    <div class="detail-grid">
                        <div class="detail-card">
                            <div class="lbl">Enseignant</div>
                            <div class="val"><?= esc($teacherName ?: '-') ?></div>
                        </div>
                        <div class="detail-card">
                            <div class="lbl">Email enseignant</div>
                            <div class="val"><?= esc($assignment['teacher_email'] ?? '-') ?></div>
                        </div>
                        <div class="detail-card">
                            <div class="lbl">Classe</div>
                            <div class="val"><?= esc($assignment['class_name'] ?? '-') ?></div>
                        </div>
                        <div class="detail-card">
                            <div class="lbl">Niveau</div>
                            <div class="val"><?= esc($assignment['class_level'] ?? '-') ?></div>
                        </div>
                        <div class="detail-card">
                            <div class="lbl">Matiere</div>
                            <div class="val"><?= esc($assignment['subject_name'] ?? '-') ?></div>
                        </div>
                        <div class="detail-card">
                            <div class="lbl">Code matiere</div>
                            <div class="val"><?= esc($assignment['subject_code'] ?? '-') ?></div>
                        </div>
                        <div class="detail-card">
                            <div class="lbl">Cycle</div>
                            <div class="val"><?= esc($assignment['cycle_name'] ?? '-') ?></div>
                        </div>
                        <div class="detail-card">
                            <div class="lbl">Annee academique</div>
                            <div class="val"><?= esc($assignment['academic_year'] ?? '-') ?></div>
                        </div>
                    </div>

                    <div class="mt-4" style="display:flex;gap:.5rem;flex-wrap:wrap;">
                        <span class="badge <?= $isActive ? 'badge-ok' : 'badge-ko' ?>">
                            <i class="fas fa-circle" style="font-size:.5rem;"></i>
                            <?= $isActive ? 'Actif' : 'Inactif' ?>
                        </span>
                        <span class="badge <?= $isPrincipal ? 'badge-pri' : 'badge-sec' ?>">
                            <i class="fas <?= $isPrincipal ? 'fa-star' : 'fa-user' ?>" style="font-size:.6rem;"></i>
                            <?= $isPrincipal ? 'Principal' : 'Secondaire' ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="column is-4">
            <div class="panel mb-4">
                <div class="panel-head">
                    <span class="icon has-text-success"><i class="fas fa-chart-bar"></i></span>
                    <span>Statistiques</span>
                </div>
                <div class="panel-body">
                    <p><strong>Assignations enseignant:</strong> <?= (int) ($assignment['total_teacher_assignments'] ?? 0) ?></p>
                    <p><strong>Assignations classe:</strong> <?= (int) ($assignment['total_class_assignments'] ?? 0) ?></p>
                    <p><strong>Assignations matiere:</strong> <?= (int) ($assignment['total_subject_assignments'] ?? 0) ?></p>
                    <p><strong>Creee le:</strong> <?= !empty($assignment['created_at']) ? date('d/m/Y H:i', strtotime($assignment['created_at'])) : '-' ?></p>
                </div>
            </div>

            <div class="panel">
                <div class="panel-head">
                    <span class="icon has-text-info"><i class="fas fa-bolt"></i></span>
                    <span>Actions rapides</span>
                </div>
                <div class="panel-body">
                    <div class="buttons" style="flex-direction:column;align-items:stretch;gap:.45rem;">
                        <a href="<?= base_url('admin/etudes/assignments/edit/' . ($assignment['id'] ?? 0)) ?>" class="button is-small is-light is-fullwidth quick-link">
                            <span class="icon"><i class="fas fa-pen"></i></span>
                            <span>Modifier</span>
                        </a>
                        <a href="<?= base_url('admin/etudes/timetable') ?>" class="button is-small is-light is-fullwidth quick-link">
                            <span class="icon"><i class="fas fa-calendar-alt"></i></span>
                            <span>Emplois du temps</span>
                        </a>
                        <a href="<?= base_url('admin/enseignants/show/' . ($assignment['teacher_id'] ?? 0)) ?>" class="button is-small is-light is-fullwidth quick-link">
                            <span class="icon"><i class="fas fa-user-tie"></i></span>
                            <span>Profil enseignant</span>
                        </a>
                        <form method="post" action="<?= base_url('admin/etudes/assignments/delete/' . ($assignment['id'] ?? 0)) ?>" onsubmit="return confirm('Supprimer cette assignation ?');">
                            <?= csrf_field() ?>
                            <button type="submit" class="button is-small is-danger is-light is-fullwidth quick-link">
                                <span class="icon"><i class="fas fa-trash"></i></span>
                                <span>Supprimer</span>
                            </button>
                        </form>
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
