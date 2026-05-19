<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .economat-create-payment {
        padding-bottom: 2rem;
    }

    .economat-create-payment .create-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 24px;
        color: #fff;
        padding: 1.9rem;
        box-shadow: 0 24px 60px rgba(82, 67, 170, 0.22);
        margin-bottom: 1.5rem;
    }

    .economat-create-payment .create-hero .title,
    .economat-create-payment .create-hero .subtitle,
    .economat-create-payment .create-hero .tag,
    .economat-create-payment .create-hero .label {
        color: #fff;
    }

    .economat-create-payment .create-hero .title {
        display: flex;
        align-items: flex-start;
        gap: 0.55rem;
        line-height: 1.18;
        margin-bottom: 0.85rem !important;
        word-break: break-word;
    }

    .economat-create-payment .create-hero .title .icon {
        margin-top: 0.12rem;
        flex: 0 0 auto;
    }

    .economat-create-payment .create-hero .subtitle {
        line-height: 1.55;
        max-width: 60ch;
        margin-bottom: 0.9rem !important;
    }

    .economat-create-payment .hero-eyebrow {
        background: rgba(14, 24, 38, 0.35);
        border: 1px solid rgba(255, 255, 255, 0.45);
        color: #ffffff;
        font-weight: 700;
    }

    .economat-create-payment .hero-meta .tag {
        background: rgba(14, 24, 38, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.5);
        color: #ffffff;
        font-weight: 700;
    }

    .economat-create-payment .hero-meta .tag strong {
        color: #ffffff;
    }

    .economat-create-payment .create-card {
        border-radius: 20px;
        border: 1px solid rgba(15, 23, 42, 0.08);
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.05);
    }

    .economat-create-payment .summary-box {
        border-radius: 14px;
        border: 1px solid rgba(102, 126, 234, 0.2);
    }

    .economat-create-payment .action-primary {
        background: #0f4c5c;
        border-color: #0f4c5c;
        color: #fff;
        font-weight: 700;
    }

    .economat-create-payment .action-primary:hover {
        background: #0a3642;
        border-color: #0a3642;
        color: #fff;
    }

    .economat-create-payment .action-secondary {
        background: #374151;
        border-color: #374151;
        color: #fff;
    }

    .economat-create-payment .action-secondary:hover {
        background: #1f2937;
        border-color: #1f2937;
        color: #fff;
    }

    @media (max-width: 768px) {
        .economat-create-payment .create-hero {
            padding: 1.4rem;
        }

        .economat-create-payment .create-hero .title {
            font-size: 1.55rem !important;
            line-height: 1.22;
        }

        .economat-create-payment .create-hero .subtitle {
            max-width: none;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php $paymentMethods = ['CASH' => 'Espèces', 'CHECK' => 'Chèque', 'BANK_TRANSFER' => 'Virement bancaire', 'MOBILE_MONEY' => 'Mobile Money']; ?>

<div class="container economat-create-payment">
    <?php if (!empty($economat_year_fallback) && !empty($economat_fallback_message)): ?>
        <article class="message is-warning is-light">
            <div class="message-body">
                <strong>Contexte académique:</strong> <?= esc($economat_fallback_message) ?>
            </div>
        </article>
    <?php endif; ?>

    <section class="create-hero">
        <div class="columns is-vcentered">
            <div class="column is-8">
                <p class="tag is-medium mb-3 hero-eyebrow">Encaissement scolaire</p>
                <h1 class="title is-3 mb-3">
                    <span class="icon"><i class="fas fa-plus-circle"></i></span>
                    Nouveau Paiement
                </h1>
                <p class="subtitle is-6">Enregistrez un paiement en gardant la traçabilité académique (année scolaire), la référence de caisse et la conformité des montants.</p>
                <div class="tags mt-3 hero-meta">
                    <span class="tag is-medium"><strong>Année :</strong>&nbsp;<?= esc($selected_academic_year) ?></span>
                    <span class="tag is-medium"><?= date('d/m/Y', strtotime($selected_academic_year_dates['start_date'] ?? $academic_year_start)) ?> - <?= date('d/m/Y', strtotime($selected_academic_year_dates['end_date'] ?? $academic_year_end)) ?></span>
                </div>
            </div>
            <div class="column is-4 has-text-right-desktop">
                <a href="/admin/economat/payments?academic_year=<?= urlencode($selected_academic_year) ?>" class="button action-secondary">
                    <span class="icon"><i class="fas fa-arrow-left"></i></span>
                    <span>Retour à la liste</span>
                </a>
            </div>
        </div>
    </section>

    <div class="box create-card">
        <form action="/admin/economat/payments/store" method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="academic_year" value="<?= esc(old('academic_year', $selected_academic_year)) ?>">

            <div class="columns is-multiline">
                <div class="column is-6">
                    <div class="field">
                        <label class="label">Élève *</label>
                        <div class="control">
                            <div class="select is-fullwidth">
                                <select name="student_id" required>
                                    <option value="">Sélectionner un élève</option>
                                    <?php foreach ($students as $student): ?>
                                        <option value="<?= $student['id'] ?>" <?= old('student_id') == $student['id'] ? 'selected' : '' ?>>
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
                                    <option value="">Sélectionner le type de frais</option>
                                    <?php foreach ($feeTypes as $feeType): ?>
                                        <option value="<?= $feeType['id'] ?>" data-amount="<?= esc((string) ($feeType['amount'] ?? 0)) ?>" <?= old('fee_type_id') == $feeType['id'] ? 'selected' : '' ?>>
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
                        <label class="label">Montant payé (FCFA) *</label>
                        <div class="control">
                            <input id="amount-paid-input" class="input" type="number" name="amount_paid" value="<?= esc(old('amount_paid')) ?>" min="0" step="100" required>
                        </div>
                    </div>
                </div>
                <div class="column is-4">
                    <div class="field">
                        <label class="label">Date de paiement *</label>
                        <div class="control">
                            <input class="input" type="date" name="payment_date" value="<?= esc(old('payment_date', date('Y-m-d'))) ?>" required>
                        </div>
                    </div>
                </div>
                <div class="column is-4">
                    <div class="field">
                        <label class="label">Méthode de paiement *</label>
                        <div class="control">
                            <div class="select is-fullwidth">
                                <select name="payment_method" required>
                                    <option value="">Sélectionner la méthode</option>
                                    <?php foreach ($paymentMethods as $value => $label): ?>
                                        <option value="<?= $value ?>" <?= old('payment_method') === $value ? 'selected' : '' ?>><?= $label ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="column is-6">
                    <div class="field">
                        <label class="label">Numéro de référence</label>
                        <div class="control">
                            <input class="input" type="text" name="reference_number" value="<?= esc(old('reference_number')) ?>" placeholder="PAY-2026-001" maxlength="50">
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
                                        <option value="<?= esc($year) ?>" <?= $year === $selected_academic_year ? 'selected' : '' ?>><?= esc($year) ?></option>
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
                            <textarea class="textarea" name="notes" maxlength="500" placeholder="Informations complémentaires sur ce paiement"><?= esc(old('notes')) ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="notification is-light mb-5 summary-box">
                <div class="columns">
                    <div class="column">
                        <strong>Montant du frais :</strong> <span id="total-amount">0 FCFA</span>
                    </div>
                    <div class="column">
                        <strong>Montant saisi :</strong> <span id="paid-amount">0 FCFA</span>
                    </div>
                    <div class="column">
                        <strong>Reste théorique :</strong> <span id="remaining-amount">0 FCFA</span>
                    </div>
                </div>
            </div>

            <div class="field is-grouped">
                <div class="control">
                    <button type="submit" class="button action-primary">
                        <span class="icon"><i class="fas fa-save"></i></span>
                        <span>Enregistrer le paiement</span>
                    </button>
                </div>
                <div class="control">
                    <a href="/admin/economat/payments?academic_year=<?= urlencode($selected_academic_year) ?>" class="button action-secondary">Annuler</a>
                </div>
            </div>
        </form>
    </div>
</div>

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
</script>

<?= $this->endSection() ?>


