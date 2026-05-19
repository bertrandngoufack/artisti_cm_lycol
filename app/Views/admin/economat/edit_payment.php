<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .economat-edit-payment {
        padding-bottom: 2rem;
    }

    .economat-edit-payment .edit-hero {
        background: linear-gradient(135deg, #0f4c5c 0%, #1f7a8c 70%, #2a9d8f 100%);
        border-radius: 24px;
        color: #fff;
        padding: 1.9rem;
        box-shadow: 0 24px 60px rgba(15, 76, 92, 0.24);
        margin-bottom: 1.5rem;
    }

    .economat-edit-payment .edit-hero .title,
    .economat-edit-payment .edit-hero .subtitle,
    .economat-edit-payment .edit-hero .tag {
        color: #fff;
    }

    .economat-edit-payment .hero-chip {
        background: rgba(14, 24, 38, 0.45);
        border: 1px solid rgba(255, 255, 255, 0.48);
        color: #fff;
        font-weight: 700;
    }

    .economat-edit-payment .edit-card {
        border-radius: 20px;
        border: 1px solid rgba(15, 23, 42, 0.08);
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.05);
    }

    .economat-edit-payment .summary-box,
    .economat-edit-payment .trace-box {
        border-radius: 14px;
    }

    .economat-edit-payment .summary-box {
        border: 1px solid rgba(31, 122, 140, 0.2);
    }

    .economat-edit-payment .trace-box {
        border: 1px solid rgba(245, 158, 11, 0.25);
        background: rgba(254, 243, 199, 0.45);
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php $paymentMethods = ['CASH' => 'Espèces', 'CHECK' => 'Chèque', 'BANK_TRANSFER' => 'Virement bancaire', 'MOBILE_MONEY' => 'Mobile Money']; ?>

<div class="container economat-edit-payment">
    <section class="edit-hero">
        <div class="columns is-vcentered">
            <div class="column is-8">
                <p class="tag is-medium mb-3 hero-chip">Révision de transaction</p>
                <h1 class="title is-3">
                    <span class="icon"><i class="fas fa-edit"></i></span>
                    Modifier le Paiement
                </h1>
                <p class="subtitle">Mettez à jour la transaction en préservant la cohérence SQL, l'année académique et la traçabilité administrative.</p>
                <div class="tags mt-3">
                    <span class="tag hero-chip">Année: <?= esc($selected_academic_year) ?></span>
                    <span class="tag hero-chip">Réf: <?= esc($payment['reference_number'] ?: 'PAY-' . str_pad((string) $payment['id'], 6, '0', STR_PAD_LEFT)) ?></span>
                </div>
            </div>
            <div class="column is-4 has-text-right-desktop">
                <div class="buttons is-right">
                    <a href="/admin/economat/payments/<?= $payment['id'] ?>" class="button is-light">Voir</a>
                    <a href="/admin/economat/payments?academic_year=<?= urlencode($selected_academic_year) ?>" class="button is-light">Retour</a>
                </div>
            </div>
        </div>
    </section>

    <div class="box edit-card">
        <div class="columns is-vcentered mb-2">
        <div class="column">
            <h2 class="title is-5 mb-1">Formulaire de mise à jour</h2>
            <p class="subtitle is-6">Les champs obligatoires sont validés côté interface et côté contrôleur.</p>
        </div>

        </div>
        <form action="/admin/economat/payments/<?= $payment['id'] ?>/update" method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="academic_year" value="<?= esc(old('academic_year', $payment['academic_year'] ?? $selected_academic_year)) ?>">

            <div class="columns is-multiline">
                <div class="column is-6">
                    <div class="field">
                        <label class="label">Élève *</label>
                        <div class="control">
                            <div class="select is-fullwidth">
                                <select name="student_id" required>
                                    <?php foreach ($students as $student): ?>
                                        <?php $selectedStudentId = old('student_id', $payment['student_id']); ?>
                                        <option value="<?= $student['id'] ?>" <?= (string) $selectedStudentId === (string) $student['id'] ? 'selected' : '' ?>>
                                            <?= esc(trim(($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? ''))) ?>
                                            <?= !empty($student['matricule']) ? ' (' . esc($student['matricule']) . ')' : '' ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="column is-6">
                    <div class="field">
                        <label class="label">Type de frais *</label>
                        <div class="control">
                            <div class="select is-fullwidth">
                                <select id="fee-type-select" name="fee_type_id" required>
                                    <?php foreach ($feeTypes as $feeType): ?>
                                        <?php $selectedFeeTypeId = old('fee_type_id', $payment['fee_type_id']); ?>
                                        <option value="<?= $feeType['id'] ?>" data-amount="<?= esc((string) ($feeType['amount'] ?? 0)) ?>" <?= (string) $selectedFeeTypeId === (string) $feeType['id'] ? 'selected' : '' ?>>
                                            <?= esc($feeType['name']) ?> - <?= number_format((float) ($feeType['amount'] ?? 0), 0, ',', ' ') ?> FCFA
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="column is-4">
                    <div class="field">
                        <label class="label">Montant payé *</label>
                        <div class="control">
                            <input id="amount-paid-input" class="input" type="number" name="amount_paid" value="<?= esc(old('amount_paid', $payment['amount_paid'])) ?>" min="0" step="100" required>
                        </div>
                    </div>
                </div>
                <div class="column is-4">
                    <div class="field">
                        <label class="label">Date de paiement *</label>
                        <div class="control">
                            <input class="input" type="date" name="payment_date" value="<?= esc(old('payment_date', $payment['payment_date'])) ?>" required>
                        </div>
                    </div>
                </div>
                <div class="column is-4">
                    <div class="field">
                        <label class="label">Méthode de paiement *</label>
                        <div class="control">
                            <div class="select is-fullwidth">
                                <select name="payment_method" required>
                                    <?php $selectedMethod = old('payment_method', $payment['payment_method']); ?>
                                    <?php foreach ($paymentMethods as $value => $label): ?>
                                        <option value="<?= $value ?>" <?= $selectedMethod === $value ? 'selected' : '' ?>><?= $label ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="column is-6">
                    <div class="field">
                        <label class="label">Référence</label>
                        <div class="control">
                            <input class="input" type="text" name="reference_number" value="<?= esc(old('reference_number', $payment['reference_number'])) ?>" maxlength="50">
                        </div>
                    </div>
                </div>
                <div class="column is-6">
                    <div class="field">
                        <label class="label">Année académique</label>
                        <div class="control">
                            <div class="select is-fullwidth">
                                <select disabled>
                                    <?php foreach ($available_academic_years as $year): ?>
                                        <option value="<?= esc($year) ?>" <?= $year === ($payment['academic_year'] ?? $selected_academic_year) ? 'selected' : '' ?>><?= esc($year) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="column is-12">
                    <div class="field">
                        <label class="label">Notes</label>
                        <div class="control">
                            <textarea class="textarea" name="notes" maxlength="500"><?= esc(old('notes', $payment['notes'] ?? '')) ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="notification is-light mb-5 summary-box">
                <div class="columns">
                    <div class="column"><strong>Montant du frais :</strong> <span id="total-amount">0 FCFA</span></div>
                    <div class="column"><strong>Montant saisi :</strong> <span id="paid-amount">0 FCFA</span></div>
                    <div class="column"><strong>Reste théorique :</strong> <span id="remaining-amount">0 FCFA</span></div>
                </div>
            </div>

            <div class="notification mb-5 trace-box">
                <div class="columns">
                    <div class="column"><strong>ID:</strong> <?= $payment['id'] ?></div>
                    <div class="column"><strong>Créé le:</strong> <?= !empty($payment['created_at']) ? date('d/m/Y H:i', strtotime($payment['created_at'])) : 'N/A' ?></div>
                    <div class="column"><strong>Mis à jour:</strong> <?= !empty($payment['updated_at']) ? date('d/m/Y H:i', strtotime($payment['updated_at'])) : 'N/A' ?></div>
                </div>
            </div>

            <div class="field is-grouped">
                <div class="control">
                    <button type="submit" class="button is-primary">Mettre à jour</button>
                </div>
                <div class="control">
                    <a href="/admin/economat/payments/<?= $payment['id'] ?>" class="button is-light">Annuler</a>
                </div>
                <div class="control">
                    <button type="button" class="button is-danger" onclick="confirmDelete(<?= $payment['id'] ?>)">Supprimer</button>
                </div>
            </div>
        </form>
    </div>
</div>

<form id="deletePaymentForm" method="POST" style="display:none;" action="/admin/economat/payments/<?= $payment['id'] ?>/delete">
    <?= csrf_field() ?>
</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const feeTypeSelect = document.getElementById('fee-type-select');
    const amountInput = document.getElementById('amount-paid-input');
    const totalAmountSpan = document.getElementById('total-amount');
    const paidAmountSpan = document.getElementById('paid-amount');
    const remainingAmountSpan = document.getElementById('remaining-amount');

    function formatMoney(value) {
        return Number(value || 0).toLocaleString('fr-FR') + ' FCFA';
    }

    function updateAmounts() {
        const selectedOption = feeTypeSelect.options[feeTypeSelect.selectedIndex];
        const totalAmount = parseFloat(selectedOption?.dataset.amount || 0);
        const paidAmount = parseFloat(amountInput.value || 0);
        const remainingAmount = totalAmount - paidAmount;

        totalAmountSpan.textContent = formatMoney(totalAmount);
        paidAmountSpan.textContent = formatMoney(paidAmount);
        remainingAmountSpan.textContent = formatMoney(remainingAmount);
        remainingAmountSpan.style.color = remainingAmount > 0 ? '#e76f51' : '#2a9d8f';
    }

    feeTypeSelect.addEventListener('change', updateAmounts);
    amountInput.addEventListener('input', updateAmounts);
    updateAmounts();
});

function confirmDelete(paymentId) {
    if (confirm('Supprimer définitivement ce paiement ?')) {
        document.getElementById('deletePaymentForm').submit();
    }
}
</script>

<?= $this->endSection() ?>


