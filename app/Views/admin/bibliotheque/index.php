<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .lib-shell { display:flex; flex-direction:column; gap:1.2rem; margin-bottom:2rem; }
    .lib-hero { background:linear-gradient(140deg, #0f2f4f 0%, #1e5f86 56%, #2a9d8f 100%); border-radius:18px; padding:2rem 2.1rem; color:#fff; box-shadow:0 18px 42px rgba(15,47,79,.25); }
    .lib-hero .eyebrow { font-size:.7rem; text-transform:uppercase; letter-spacing:.12em; opacity:.82; font-weight:700; margin-bottom:.5rem; }
    .lib-hero .title-main { font-size:1.9rem; font-weight:800; color:#fff; margin:0; }
    .lib-hero .subtitle-main { margin-top:.45rem; font-size:.93rem; line-height:1.55; opacity:.92; max-width:46rem; }
    .lib-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:.9rem; }
    @media (max-width:980px) { .lib-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } }
    @media (max-width:560px) { .lib-grid { grid-template-columns:1fr; } }
    .kpi { background:#fff; border-radius:12px; border:1px solid #edf2f7; padding:1rem; text-align:center; }
    .kpi .kpi-value { font-size:1.55rem; font-weight:800; color:#1b4f72; line-height:1.1; }
    .kpi .kpi-label { margin-top:.28rem; font-size:.72rem; letter-spacing:.05em; text-transform:uppercase; color:#7b8794; }
    .lib-card { background:#fff; border-radius:14px; box-shadow:0 3px 16px rgba(17,24,39,.06); overflow:hidden; }
    .lib-head { display:flex; justify-content:space-between; align-items:center; padding:.9rem 1.1rem; border-bottom:1px solid #edf2f7; background:#f8fbfd; }
    .lib-head .t { font-size:.92rem; font-weight:700; color:#2f3a4a; }
    .lib-pill { display:inline-flex; border-radius:999px; font-size:.72rem; padding:.26rem .65rem; font-weight:700; background:#e9f4ff; color:#1f5d92; }
    .lib-table { width:100%; border-collapse:collapse; }
    .lib-table thead th { padding:.72rem .9rem; font-size:.68rem; text-transform:uppercase; letter-spacing:.07em; color:#7b8794; border-bottom:2px solid #edf2f7; }
    .lib-table tbody td { padding:.8rem .9rem; border-bottom:1px solid #f1f4f7; font-size:.86rem; }
    .lib-table tbody tr:hover td { background:#f7fcff; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="lib-shell">
    <section class="lib-hero">
        <div class="columns is-vcentered is-variable is-6">
            <div class="column is-8-desktop">
                <p class="eyebrow"><i class="fas fa-book-reader" style="margin-right:6px"></i>Administration documentaire</p>
                <h1 class="title-main">Tableau de Bord Bibliotheque</h1>
                <p class="subtitle-main">Pilotage des collections, des emprunts et de l'acces eleves/enseignants avec une lecture operationnelle claire pour l'administration scolaire.</p>
            </div>
            <div class="column is-4 has-text-right-desktop">
                <a href="<?= base_url('admin/bibliotheque/books/add') ?>" class="button is-light is-medium">
                    <span class="icon"><i class="fas fa-plus"></i></span>
                    <span>Nouveau Livre</span>
                </a>
            </div>
        </div>
    </section>

    <section class="lib-grid">
        <article class="kpi"><div class="kpi-value"><?= number_format($total_books ?? 0) ?></div><div class="kpi-label">Total Livres</div></article>
        <article class="kpi"><div class="kpi-value"><?= number_format($available_books ?? 0) ?></div><div class="kpi-label">Disponibles</div></article>
        <article class="kpi"><div class="kpi-value"><?= number_format($active_loans ?? 0) ?></div><div class="kpi-label">Emprunts Actifs</div></article>
        <article class="kpi"><div class="kpi-value"><?= number_format($overdue_loans ?? 0) ?></div><div class="kpi-label">Retards</div></article>
    </section>

    <section class="lib-card">
        <div class="lib-head">
            <div class="t"><i class="fas fa-book" style="margin-right:7px"></i>Derniers Livres</div>
            <span class="lib-pill"><?= count($recent_books ?? []) ?> enregistrements</span>
        </div>
        <div style="overflow-x:auto;">
            <table class="lib-table">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Auteur</th>
                        <th>Categorie</th>
                        <th>ISBN</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($recent_books)): ?>
                        <?php foreach ($recent_books as $book): ?>
                            <tr>
                                <td><strong><?= esc($book['title']) ?></strong></td>
                                <td><?= esc($book['author']) ?></td>
                                <td><?= esc($book['category'] ?? 'N/A') ?></td>
                                <td><?= esc($book['isbn'] ?? '-') ?></td>
                                <td><?= (int) ($book['available_copies'] ?? 0) ?>/<?= (int) ($book['total_copies'] ?? 0) ?></td>
                                <td>
                                    <div class="buttons are-small mb-0">
                                        <a href="<?= base_url('admin/bibliotheque/books/' . $book['id']) ?>" class="button is-light" title="Voir"><i class="fas fa-eye"></i></a>
                                        <a href="<?= base_url('admin/bibliotheque/books/' . $book['id'] . '/edit') ?>" class="button is-warning is-light" title="Modifier"><i class="fas fa-edit"></i></a>
                                        <?php if ((int) ($book['available_copies'] ?? 0) > 0): ?>
                                            <a href="<?= base_url('admin/bibliotheque/loans/create?book_id=' . $book['id']) ?>" class="button is-success is-light" title="Emprunter"><i class="fas fa-hand-holding"></i></a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="has-text-centered">Aucun livre enregistre</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="lib-card">
        <div class="lib-head">
            <div class="t"><i class="fas fa-history" style="margin-right:7px"></i>Derniers Emprunts</div>
            <span class="lib-pill"><?= count($recent_loans ?? []) ?> mouvements</span>
        </div>
        <div style="overflow-x:auto;">
            <table class="lib-table">
                <thead>
                    <tr>
                        <th>Livre</th>
                        <th>Membre</th>
                        <th>Emprunt</th>
                        <th>Echeance</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($recent_loans)): ?>
                        <?php foreach ($recent_loans as $loan): ?>
                            <?php $s = $loan['status'] ?? 'BORROWED'; ?>
                            <tr>
                                <td><?= esc($loan['book_title'] ?? ('Livre #' . $loan['book_id'])) ?></td>
                                <td><?= esc($loan['member_name'] ?? ('Membre #' . $loan['member_id'])) ?></td>
                                <td><?= !empty($loan['loan_date']) ? date('d/m/Y', strtotime($loan['loan_date'])) : '-' ?></td>
                                <td><?= !empty($loan['due_date']) ? date('d/m/Y', strtotime($loan['due_date'])) : '-' ?></td>
                                <td>
                                    <span class="tag <?= $s === 'RETURNED' ? 'is-success' : ($s === 'OVERDUE' ? 'is-danger' : 'is-warning') ?>">
                                        <?= esc($s) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?= base_url('admin/bibliotheque/loans/' . $loan['id']) ?>" class="button is-small is-light">Voir</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="has-text-centered">Aucun emprunt recent</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <div class="buttons is-flex-wrap-wrap">
        <a href="<?= base_url('admin/bibliotheque/books') ?>" class="button is-primary is-light">Gestion Livres</a>
        <a href="<?= base_url('admin/bibliotheque/loans') ?>" class="button is-success is-light">Gestion Emprunts</a>
        <a href="<?= base_url('admin/bibliotheque/members') ?>" class="button is-info is-light">Gestion Membres</a>
        <a href="<?= base_url('admin/bibliotheque/reports') ?>" class="button is-warning is-light">Rapports</a>
    </div>
</div>
<?= $this->endSection() ?>




