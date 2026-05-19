<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .ov-shell { display:flex; flex-direction:column; gap:1rem; margin-bottom:2rem; }
    .ov-hero { background:linear-gradient(135deg,#5a1f1f 0%, #8f2d2d 62%, #d8572a 100%); color:#fff; border-radius:16px; padding:1.5rem 1.8rem; }
    .ov-hero .title { color:#fff; margin-bottom:.25rem; }
    .ov-card { background:#fff; border-radius:12px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; }
    .ov-card .head { display:flex; justify-content:space-between; align-items:center; padding:.85rem 1rem; border-bottom:1px solid #edf2f7; background:#fcf8f5; }
    .ov-table { width:100%; border-collapse:collapse; }
    .ov-table th { font-size:.68rem; text-transform:uppercase; letter-spacing:.06em; color:#7b8794; padding:.72rem .9rem; border-bottom:2px solid #edf2f7; }
    .ov-table td { padding:.78rem .9rem; border-bottom:1px solid #f1f4f7; font-size:.86rem; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="ov-shell">
    <section class="ov-hero">
        <div class="columns is-vcentered">
            <div class="column is-8">
                <h1 class="title is-4"><i class="fas fa-exclamation-triangle" style="margin-right:8px"></i>Emprunts en Retard</h1>
                <p class="subtitle is-6 mb-0" style="color:rgba(255,255,255,.9)">Suivi des prets depasses pour action pedagogique et administrative rapide.</p>
            </div>
            <div class="column is-4 has-text-right-desktop">
                <span class="tag is-warning is-medium"><?= (int) ($totalOverdue ?? 0) ?> retard(s)</span>
            </div>
        </div>
    </section>

    <div class="ov-card">
        <div class="head">
            <strong>Liste detaillee</strong>
            <div class="buttons are-small mb-0">
                <a href="<?= base_url('admin/bibliotheque/loans/export') ?>" class="button is-light">Exporter CSV</a>
                <a href="<?= base_url('admin/bibliotheque/loans') ?>" class="button is-light">Retour Emprunts</a>
            </div>
        </div>
        <div style="overflow-x:auto;">
            <table class="ov-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Livre</th>
                        <th>Membre</th>
                        <th>Echeance</th>
                        <th>Jours Retard</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($overdueLoans)): ?>
                        <?php foreach ($overdueLoans as $loan): ?>
                            <tr>
                                <td>#<?= (int) $loan['id'] ?></td>
                                <td>
                                    <strong><?= esc($loan['book_title']) ?></strong>
                                    <div style="font-size:.75rem;color:#7b8794;"><?= esc($loan['book_author']) ?></div>
                                </td>
                                <td>
                                    <strong><?= esc($loan['member_name']) ?></strong>
                                    <div style="font-size:.75rem;color:#7b8794;"><?= esc($loan['member_email']) ?></div>
                                </td>
                                <td><?= !empty($loan['due_date']) ? date('d/m/Y', strtotime($loan['due_date'])) : '-' ?></td>
                                <td><span class="tag is-danger"><?= (int) ($loan['days_overdue'] ?? 0) ?> jour(s)</span></td>
                                <td>
                                    <a href="<?= base_url('admin/bibliotheque/loans/' . $loan['id'] . '/return') ?>" class="button is-small is-success" onclick="return confirm('Confirmer le retour de ce livre ?')">Retourner</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="has-text-centered">Aucun emprunt en retard.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
