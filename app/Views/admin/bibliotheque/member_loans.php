<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="level">
        <div class="level-left">
            <div class="level-item">
                <div>
                    <h1 class="title is-4 mb-1">Historique des Emprunts</h1>
                    <p class="subtitle is-6 mb-0"><?= esc(($member['first_name'] ?? '') . ' ' . ($member['last_name'] ?? '')) ?> (<?= esc($memberType ?? 'MEMBER') ?>)</p>
                </div>
            </div>
        </div>
        <div class="level-right">
            <a href="<?= base_url('admin/bibliotheque/members') ?>" class="button is-light">Retour Membres</a>
        </div>
    </div>

    <div class="card">
        <div class="card-content">
            <?php if (!empty($loans)): ?>
                <div class="table-container">
                    <table class="table is-fullwidth is-striped is-hoverable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Livre</th>
                                <th>Date Emprunt</th>
                                <th>Echeance</th>
                                <th>Retour</th>
                                <th>Statut</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($loans as $loan): ?>
                                <tr>
                                    <td>#<?= (int) $loan['id'] ?></td>
                                    <td><?= esc($loan['book_title']) ?></td>
                                    <td><?= !empty($loan['loan_date']) ? date('d/m/Y', strtotime($loan['loan_date'])) : '-' ?></td>
                                    <td><?= !empty($loan['due_date']) ? date('d/m/Y', strtotime($loan['due_date'])) : '-' ?></td>
                                    <td><?= !empty($loan['return_date']) ? date('d/m/Y', strtotime($loan['return_date'])) : '-' ?></td>
                                    <td><span class="tag <?= ($loan['status'] === 'RETURNED') ? 'is-success' : (($loan['status'] === 'OVERDUE') ? 'is-danger' : 'is-warning') ?>"><?= esc($loan['status']) ?></span></td>
                                    <td><a href="<?= base_url('admin/bibliotheque/loans/' . $loan['id']) ?>" class="button is-small is-light">Voir</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="has-text-centered has-text-grey">Aucun emprunt trouve pour ce membre.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
