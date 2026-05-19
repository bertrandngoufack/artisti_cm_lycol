<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .economat-payments {
        padding-bottom: 2rem;
    }

    .economat-payments .payments-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 24px;
        color: #fff;
        padding: 2rem;
        box-shadow: 0 24px 60px rgba(82, 67, 170, 0.22);
        margin-bottom: 1.5rem;
    }

    .economat-payments .payments-hero .title,
    .economat-payments .payments-hero .subtitle,
    .economat-payments .payments-hero .tag {
        color: #fff;
    }

    .economat-payments .payments-hero .title {
        line-height: 1.25;
        margin-bottom: 0.85rem;
        text-wrap: balance;
    }

    .economat-payments .payments-hero .subtitle {
        line-height: 1.58;
        color: rgba(255, 255, 255, 0.96);
        max-width: 50rem;
    }

    .economat-payments .payments-hero .columns {
        align-items: flex-start;
    }

    .economat-payments .hero-eyebrow {
        background: rgba(14, 24, 38, 0.35);
        border: 1px solid rgba(255, 255, 255, 0.45);
        color: #ffffff;
        font-weight: 700;
    }

    .economat-payments .year-chip {
        border: 1px solid rgba(255, 255, 255, 0.36);
        background: rgba(11, 20, 32, 0.28);
        color: #ffffff;
        font-weight: 700;
    }

    .economat-payments .year-chip.is-selected {
        background: #ffffff;
        border-color: #ffffff;
        color: #2f2461;
    }

    .economat-payments .metric-card {
        border: 1px solid rgba(102, 126, 234, 0.14);
        border-radius: 18px;
        box-shadow: 0 16px 40px rgba(15, 23, 42, 0.07);
        height: 100%;
    }

    .economat-payments .filters-box,
    .economat-payments .payments-box {
        border-radius: 20px;
        border: 1px solid rgba(15, 23, 42, 0.08);
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.05);
    }

    .economat-payments .table thead th {
        font-size: 0.82rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #6b7280;
    }

    .economat-payments .table td {
        vertical-align: middle;
    }

    .economat-payments .amount-pill {
        font-weight: 700;
        color: #146c43;
    }

    @media screen and (max-width: 1023px) {
        .economat-payments .payments-hero {
            padding: 1.5rem;
        }

        .economat-payments .payments-hero .title {
            font-size: 1.7rem;
        }

        .economat-payments .payments-hero .subtitle {
            font-size: 0.98rem;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
$filters = $filters ?? [];
$pagination = $pagination ?? ['page' => 1, 'per_page' => 10, 'total' => 0, 'total_pages' => 1];
$queryBase = $filters;
unset($queryBase['page']);
$paymentMethods = ['CASH' => 'Espèces', 'CHECK' => 'Chèque', 'BANK_TRANSFER' => 'Virement', 'MOBILE_MONEY' => 'Mobile Money'];
$paymentStatuses = ['paid' => 'Payé', 'pending' => 'À venir', 'overdue' => 'En retard'];
?>

<div class="container economat-payments">
    <?php if (!empty($economat_year_fallback) && !empty($economat_fallback_message)): ?>
        <article class="message is-warning is-light">
            <div class="message-body">
                <strong>Contexte académique:</strong> <?= esc($economat_fallback_message) ?>
            </div>
        </article>
    <?php endif; ?>

    <section class="payments-hero">
        <div class="columns is-vcentered">
            <div class="column is-8">
                <p class="tag is-medium mb-3 hero-eyebrow">Module Economat</p>
                <h1 class="title is-3 mb-3">Gestion des Paiements</h1>
                <p class="subtitle is-6 mb-4">Pilotage des encaissements, rappels et contrôles de cohérence pour l'année académique <?= esc($selected_academic_year) ?>.</p>
                <div class="tags">
                    <?php foreach ($available_academic_years as $year): ?>
                        <a class="tag year-chip <?= $year === $selected_academic_year ? 'is-selected' : '' ?>" href="/admin/economat/payments?academic_year=<?= urlencode($year) ?>">
                            <?= esc($year) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="column is-4 has-text-right-desktop">
                <div class="buttons is-right">
                    <a href="/admin/economat/payments/create?academic_year=<?= urlencode($selected_academic_year) ?>" class="button is-primary is-inverted">
                        <span class="icon"><i class="fas fa-plus"></i></span>
                        <span>Nouveau paiement</span>
                    </a>
                    <a href="/admin/economat/reminders" class="button is-light">
                        <span class="icon"><i class="fas fa-history"></i></span>
                        <span>Rappels</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div class="columns is-multiline mb-2">
        <div class="column is-3"><div class="box metric-card"><p class="heading">Recettes</p><p class="title is-4 has-text-success"><?= number_format((float) ($total_revenue ?? 0), 0, ',', ' ') ?> FCFA</p></div></div>
        <div class="column is-3"><div class="box metric-card"><p class="heading">Paiements</p><p class="title is-4 has-text-link"><?= number_format((int) ($paid_payments ?? 0), 0, ',', ' ') ?></p></div></div>
        <div class="column is-3"><div class="box metric-card"><p class="heading">À venir</p><p class="title is-4 has-text-warning-dark"><?= number_format((int) ($pending_payments ?? 0), 0, ',', ' ') ?></p></div></div>
        <div class="column is-3"><div class="box metric-card"><p class="heading">En retard</p><p class="title is-4 has-text-danger"><?= number_format((int) ($overdue_payments ?? 0), 0, ',', ' ') ?></p></div></div>
    </div>

    <div class="box filters-box">
        <form method="GET" action="/admin/economat/payments">
            <div class="columns is-multiline">
                <div class="column is-3">
                    <label class="label">Année académique</label>
                    <div class="select is-fullwidth">
                        <select name="academic_year">
                            <?php foreach ($available_academic_years as $year): ?>
                                <option value="<?= esc($year) ?>" <?= $year === $selected_academic_year ? 'selected' : '' ?>><?= esc($year) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="column is-3">
                    <label class="label">Élève</label>
                    <div class="select is-fullwidth">
                        <select name="student_id">
                            <option value="">Tous les élèves</option>
                            <?php foreach ($students as $student): ?>
                                <option value="<?= $student['id'] ?>" <?= ($filters['student_id'] ?? '') === (string) $student['id'] ? 'selected' : '' ?>>
                                    <?= esc(trim(($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? ''))) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="column is-2">
                    <label class="label">Type de frais</label>
                    <div class="select is-fullwidth">
                        <select name="fee_type_id">
                            <option value="">Tous</option>
                            <?php foreach ($feeTypes as $feeType): ?>
                                <option value="<?= $feeType['id'] ?>" <?= ($filters['fee_type_id'] ?? '') === (string) $feeType['id'] ? 'selected' : '' ?>><?= esc($feeType['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="column is-2">
                    <label class="label">Statut</label>
                    <div class="select is-fullwidth">
                        <select name="status">
                            <option value="">Tous</option>
                            <?php foreach ($paymentStatuses as $value => $label): ?>
                                <option value="<?= $value ?>" <?= ($filters['status'] ?? '') === $value ? 'selected' : '' ?>><?= $label ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="column is-2">
                    <label class="label">Par page</label>
                    <div class="select is-fullwidth">
                        <select name="per_page">
                            <?php foreach ([10, 25, 50, 100] as $size): ?>
                                <option value="<?= $size ?>" <?= (int) ($pagination['per_page'] ?? 10) === $size ? 'selected' : '' ?>><?= $size ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="column is-8">
                    <label class="label">Recherche</label>
                    <input class="input" type="text" name="search" value="<?= esc($filters['search'] ?? '') ?>" placeholder="Référence, élève, type de frais">
                </div>
                <div class="column is-4 is-flex is-align-items-flex-end">
                    <div class="buttons">
                        <button type="submit" class="button is-info">
                            <span class="icon"><i class="fas fa-filter"></i></span>
                            <span>Filtrer</span>
                        </button>
                        <a href="/admin/economat/payments?academic_year=<?= urlencode($selected_academic_year) ?>" class="button is-light">Réinitialiser</a>
                        <a href="/admin/economat/reports/export/csv?<?= http_build_query($queryBase) ?>" class="button is-success is-light">Exporter CSV</a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="box payments-box">
        <div class="level">
            <div class="level-left">
                <div class="level-item"><strong><?= number_format((int) ($pagination['total'] ?? 0), 0, ',', ' ') ?></strong>&nbsp;paiement(s) trouvé(s)</div>
            </div>
            <div class="level-right">
                <div class="level-item has-text-grey">Période académique: <?= date('d/m/Y', strtotime($selected_academic_year_dates['start_date'] ?? $academic_year_start)) ?> - <?= date('d/m/Y', strtotime($selected_academic_year_dates['end_date'] ?? $academic_year_end)) ?></div>
            </div>
        </div>

        <div class="table-container">
            <table class="table is-fullwidth is-hoverable">
                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Élève</th>
                        <th>Frais</th>
                        <th>Montant</th>
                        <th>Date</th>
                        <th>Méthode</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($payments)): ?>
                        <?php foreach ($payments as $payment): ?>
                            <?php $status = strtotime($payment['payment_date']) < strtotime(date('Y-m-d')) ? 'overdue' : 'paid'; ?>
                            <tr>
                                <td><strong><?= esc($payment['reference_number'] ?: 'PAY-' . str_pad((string) $payment['id'], 6, '0', STR_PAD_LEFT)) ?></strong></td>
                                <td><?= esc($payment['student_name'] ?? 'N/A') ?></td>
                                <td><?= esc($payment['fee_type_name'] ?? 'N/A') ?></td>
                                <td><span class="amount-pill"><?= number_format((float) ($payment['amount_paid'] ?? 0), 0, ',', ' ') ?> FCFA</span></td>
                                <td><?= !empty($payment['payment_date']) ? date('d/m/Y', strtotime($payment['payment_date'])) : 'N/A' ?></td>
                                <td><span class="tag is-light"><?= esc($paymentMethods[$payment['payment_method']] ?? $payment['payment_method']) ?></span></td>
                                <td><span class="tag <?= $status === 'overdue' ? 'is-danger is-light' : 'is-success is-light' ?>"><?= $status === 'overdue' ? 'En retard' : 'Payé' ?></span></td>
                                <td>
                                    <div class="buttons are-small">
                                        <a href="/admin/economat/payments/<?= $payment['id'] ?>" class="button is-info is-light" title="Voir"><span class="icon"><i class="fas fa-eye"></i></span></a>
                                        <a href="/admin/economat/payments/<?= $payment['id'] ?>/edit" class="button is-warning is-light" title="Modifier"><span class="icon"><i class="fas fa-edit"></i></span></a>
                                        <a href="/admin/economat/payments/<?= $payment['id'] ?>/reminder" class="button is-link is-light" title="Preparer un rappel"><span class="icon"><i class="fas fa-bell"></i></span></a>
                                        <button type="button" class="button is-danger is-light" onclick="confirmDelete(<?= $payment['id'] ?>)" title="Supprimer"><span class="icon"><i class="fas fa-trash"></i></span></button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="8" class="has-text-centered has-text-grey">Aucun paiement trouvé pour ces filtres.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if (($pagination['total_pages'] ?? 1) > 1): ?>
            <nav class="pagination is-centered mt-4" role="navigation" aria-label="pagination">
                <?php $previousPage = max(1, $pagination['page'] - 1); ?>
                <?php $nextPage = min($pagination['total_pages'], $pagination['page'] + 1); ?>
                <a class="pagination-previous" href="/admin/economat/payments?<?= http_build_query(array_merge($queryBase, ['page' => $previousPage])) ?>" <?= $pagination['page'] <= 1 ? 'disabled' : '' ?>>Précédent</a>
                <a class="pagination-next" href="/admin/economat/payments?<?= http_build_query(array_merge($queryBase, ['page' => $nextPage])) ?>" <?= $pagination['page'] >= $pagination['total_pages'] ? 'disabled' : '' ?>>Suivant</a>
                <ul class="pagination-list">
                    <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                        <?php if ($i === 1 || $i === $pagination['total_pages'] || abs($i - $pagination['page']) <= 1): ?>
                            <li><a class="pagination-link <?= $i === $pagination['page'] ? 'is-current' : '' ?>" href="/admin/economat/payments?<?= http_build_query(array_merge($queryBase, ['page' => $i])) ?>"><?= $i ?></a></li>
                        <?php elseif ($i === 2 || $i === $pagination['total_pages'] - 1): ?>
                            <li><span class="pagination-ellipsis">&hellip;</span></li>
                        <?php endif; ?>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</div>

<form id="deletePaymentForm" method="POST" style="display:none;">
    <?= csrf_field() ?>
    <input type="hidden" name="academic_year" value="<?= esc($selected_academic_year) ?>">
</form>

<script>
function confirmDelete(paymentId) {
    if (confirm('Supprimer définitivement ce paiement ?')) {
        const form = document.getElementById('deletePaymentForm');
        form.action = '/admin/economat/payments/' + paymentId + '/delete';
        form.submit();
    }
}
</script>

<?= $this->endSection() ?>
