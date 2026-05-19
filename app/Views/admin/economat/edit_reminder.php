<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .eco-rem-edit { padding-bottom: 2rem; }
    .eco-rem-edit .hero-card {
        background: linear-gradient(135deg, #235347 0%, #2d6a4f 55%, #74c69d 100%);
        color: #fff;
        border-radius: 24px;
        padding: 2rem;
        box-shadow: 0 24px 60px rgba(45, 106, 79, 0.22);
        margin-bottom: 1.4rem;
    }
    .eco-rem-edit .hero-card .title,
    .eco-rem-edit .hero-card .subtitle { color: #fff; }
    .eco-rem-edit .hero-eyebrow {
        background: rgba(10, 31, 22, 0.45);
        border: 1px solid rgba(255, 255, 255, 0.5);
        color: #ffffff;
        font-weight: 700;
    }

    .eco-rem-edit .panel-card {
        border-radius: 20px;
        border: 1px solid rgba(15, 23, 42, 0.08);
        box-shadow: 0 14px 34px rgba(15, 23, 42, 0.07);
    }
    .eco-rem-edit .panel-card .card-header {
        border-bottom: 1px solid #f1f5f9;
        background: #fafafa;
    }
    .eco-rem-edit .panel-card .card-header-title {
        font-size: .92rem;
        font-weight: 700;
        color: #243b32;
    }
    .eco-rem-edit .label { font-size: .82rem; font-weight: 700; color: #374151; }
    .eco-rem-edit .btn-primary-soft {
        background: #0f4c5c;
        border-color: #0f4c5c;
        color: #fff;
        font-weight: 700;
    }
    .eco-rem-edit .btn-primary-soft:hover { background: #0a3642; border-color: #0a3642; color: #fff; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$selectedPaymentId = old('payment_id', (string) ($reminder['payment_id'] ?? ''));
$messageValue = old('message', (string) ($reminder['message'] ?? ''));
$notifyEmail = old('notify_email', !empty($reminder['email_sent']) ? '1' : '');
$notifySms = old('notify_sms', !empty($reminder['sms_sent']) ? '1' : '');
$notifyWhatsapp = old('notify_whatsapp', !empty($reminder['whatsapp_sent']) ? '1' : '');
?>
<div class="container eco-rem-edit">
    <?php if (!empty($economat_year_fallback) && !empty($economat_fallback_message)): ?>
        <article class="message is-warning is-light">
            <div class="message-body">
                <strong>Contexte académique:</strong> <?= esc($economat_fallback_message) ?>
            </div>
        </article>
    <?php endif; ?>

    <section class="hero-card">
        <div class="columns is-vcentered">
            <div class="column is-8">
                <p class="tag is-medium mb-3 hero-eyebrow">Economat / Rappels</p>
                <h1 class="title is-3 mb-3">Modifier un rappel</h1>
                <p class="subtitle is-6 mb-0">Mettez a jour le message, les canaux traces et le paiement associe sans perdre la traçabilite historique.</p>
            </div>
            <div class="column is-4 has-text-right-desktop">
                <div class="buttons is-right">
                    <a href="<?= base_url('admin/economat/reminders?academic_year=' . urlencode((string) ($selected_academic_year ?? ''))) ?>" class="button is-light">Retour rappels</a>
                    <a href="<?= base_url('admin/economat/payments?academic_year=' . urlencode((string) ($selected_academic_year ?? ''))) ?>" class="button btn-primary-soft">Paiements</a>
                </div>
            </div>
        </div>
    </section>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="notification is-danger is-light">
            <button class="delete js-del-notif"></button>
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <div class="columns is-variable is-5">
        <div class="column is-8">
            <div class="card panel-card">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-link"><i class="fas fa-pen"></i></span>
                        <span>Edition du rappel #<?= (int) ($reminder['id'] ?? 0) ?></span>
                    </p>
                </header>
                <div class="card-content">
                    <form action="<?= base_url('admin/economat/reminders/' . ($reminder['id'] ?? 0) . '/update') ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="academic_year" value="<?= esc($selected_academic_year ?? '') ?>">

                        <div class="field">
                            <label class="label">Paiement concerne *</label>
                            <div class="control">
                                <div class="select is-fullwidth">
                                    <select name="payment_id" required>
                                        <?php foreach (($paymentOptions ?? []) as $payment): ?>
                                            <?php $reference = $payment['reference_number'] ?: 'PAY-' . str_pad((string) $payment['id'], 6, '0', STR_PAD_LEFT); ?>
                                              <option value="<?= (int) $payment['id'] ?>" <?= (string) $payment['id'] === (string) $selectedPaymentId ? 'selected' : '' ?>>
                                                <?= esc($reference) ?> - <?= esc($payment['student_name'] ?? 'N/A') ?> - <?= esc($payment['fee_type_name'] ?? 'N/A') ?> - <?= number_format((float) ($payment['amount_paid'] ?? 0), 0, ',', ' ') ?> FCFA
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="field">
                            <label class="label">Message *</label>
                            <div class="control">
                                  <textarea class="textarea" name="message" rows="5" required><?= esc($messageValue) ?></textarea>
                            </div>
                        </div>

                        <div class="field">
                            <label class="label">Canaux traces</label>
                            <div class="control" style="display:grid;gap:.35rem;">
                                  <label class="checkbox"><input type="checkbox" name="notify_email" value="1" <?= $notifyEmail ? 'checked' : '' ?>> Email</label>
                                  <label class="checkbox"><input type="checkbox" name="notify_sms" value="1" <?= $notifySms ? 'checked' : '' ?>> SMS</label>
                                  <label class="checkbox"><input type="checkbox" name="notify_whatsapp" value="1" <?= $notifyWhatsapp ? 'checked' : '' ?>> WhatsApp</label>
                            </div>
                        </div>

                        <div class="buttons mt-4 mb-0">
                            <button type="submit" class="button btn-primary-soft">
                                <span class="icon"><i class="fas fa-save"></i></span>
                                <span>Mettre a jour</span>
                            </button>
                            <a href="<?= base_url('admin/economat/reminders?academic_year=' . urlencode((string) ($selected_academic_year ?? ''))) ?>" class="button is-light">Annuler</a>
                            <button type="button" class="button is-danger is-light" onclick="confirmDeleteReminder()">
                                <span class="icon"><i class="fas fa-trash"></i></span>
                                <span>Supprimer</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="column is-4">
            <div class="card panel-card mb-4">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-success"><i class="fas fa-info-circle"></i></span>
                        <span>Details</span>
                    </p>
                </header>
                <div class="card-content">
                    <p><strong>Reference:</strong> <?= esc(($reminder['reference_number'] ?? '') !== '' ? $reminder['reference_number'] : 'PAY-' . str_pad((string) ($reminder['payment_id'] ?? 0), 6, '0', STR_PAD_LEFT)) ?></p>
                    <p><strong>Eleve:</strong> <?= esc($reminder['student_name'] ?? 'N/A') ?></p>
                    <p><strong>Frais:</strong> <?= esc($reminder['fee_type_name'] ?? 'N/A') ?></p>
                    <p><strong>Envoye le:</strong> <?= !empty($reminder['sent_at']) ? date('d/m/Y H:i', strtotime($reminder['sent_at'])) : 'N/A' ?></p>
                </div>
            </div>

            <div class="card panel-card">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-info"><i class="fas fa-bolt"></i></span>
                        <span>Actions rapides</span>
                    </p>
                </header>
                <div class="card-content">
                    <div class="buttons" style="flex-direction:column;align-items:stretch;gap:.45rem;">
                        <a href="<?= base_url('admin/economat/payments/' . ($reminder['payment_id'] ?? 0) . '/reminder') ?>" class="button is-small is-light is-fullwidth">
                            <span class="icon"><i class="fas fa-paper-plane"></i></span>
                            <span>Renvoyer maintenant</span>
                        </a>
                        <a href="<?= base_url('admin/economat/notifications/history?academic_year=' . urlencode((string) ($selected_academic_year ?? ''))) ?>" class="button is-small is-light is-fullwidth">
                            <span class="icon"><i class="fas fa-history"></i></span>
                            <span>Historique notifications</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<form id="deleteReminderForm" method="POST" action="<?= base_url('admin/economat/reminders/' . ($reminder['id'] ?? 0) . '/delete') ?>" style="display:none;">
    <?= csrf_field() ?>
    <input type="hidden" name="academic_year" value="<?= esc($selected_academic_year ?? '') ?>">
</form>

<script>
function confirmDeleteReminder() {
    if (confirm('Supprimer ce rappel ?')) {
        document.getElementById('deleteReminderForm').submit();
    }
}

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.js-del-notif').forEach(function (button) {
        button.addEventListener('click', function () {
            const notif = button.closest('.notification');
            if (notif) notif.remove();
        });
    });
});
</script>

<?= $this->endSection() ?>
