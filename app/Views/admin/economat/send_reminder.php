<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .eco-send-reminder { padding-bottom: 2rem; }
    .eco-send-reminder .hero-card {
        background: linear-gradient(135deg, #1f4f46 0%, #2d6a4f 55%, #84a98c 100%);
        color: #fff;
        border-radius: 24px;
        padding: 2rem;
        box-shadow: 0 24px 60px rgba(31, 79, 70, 0.22);
        margin-bottom: 1.4rem;
    }
    .eco-send-reminder .hero-card .title,
    .eco-send-reminder .hero-card .subtitle { color: #fff; }
    .eco-send-reminder .hero-eyebrow {
        background: rgba(10, 31, 22, 0.45);
        border: 1px solid rgba(255, 255, 255, 0.5);
        color: #fff;
        font-weight: 700;
    }

    .eco-send-reminder .panel-card {
        border-radius: 20px;
        border: 1px solid rgba(15, 23, 42, 0.08);
        box-shadow: 0 14px 34px rgba(15, 23, 42, 0.07);
    }
    .eco-send-reminder .panel-card .card-header {
        border-bottom: 1px solid #f1f5f9;
        background: #fafafa;
    }
    .eco-send-reminder .panel-card .card-header-title {
        font-size: .92rem;
        font-weight: 700;
        color: #243b32;
    }
    .eco-send-reminder .label {
        font-size: .82rem;
        font-weight: 700;
        color: #374151;
    }
    .eco-send-reminder .btn-primary-soft {
        background: #0f4c5c;
        border-color: #0f4c5c;
        color: #fff;
        font-weight: 700;
    }
    .eco-send-reminder .btn-primary-soft:hover { background: #0a3642; border-color: #0a3642; color: #fff; }
    .eco-send-reminder .kpi-pill {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        border-radius: 999px;
        padding: .35rem .65rem;
        font-size: .75rem;
        font-weight: 700;
        background: #ecfeff;
        color: #0f766e;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$paymentRef = ($payment['reference_number'] ?? '') !== '' ? $payment['reference_number'] : 'PAY-' . str_pad((string) ($payment['id'] ?? 0), 6, '0', STR_PAD_LEFT);
$messageValue = old('message', (string) ($default_message ?? ''));
$notifyEmail = old('notify_email', !empty($payment['parent_email']) ? '1' : '');
$notifySms = old('notify_sms', !empty($payment['parent_phone']) ? '1' : '');
$notifyWhatsapp = old('notify_whatsapp', !empty($payment['parent_phone']) ? '1' : '');
?>

<div class="container eco-send-reminder">
    <section class="hero-card">
        <div class="columns is-vcentered">
            <div class="column is-8">
                <p class="tag is-medium mb-3 hero-eyebrow">Economat / Paiements / Rappels</p>
                <h1 class="title is-3 mb-3">Preparer un rappel parent</h1>
                <p class="subtitle is-6 mb-0">Controlez le message et les canaux avant envoi pour garantir une communication professionnelle et traçable.</p>
            </div>
            <div class="column is-4 has-text-right-desktop">
                <div class="buttons is-right">
                    <a href="<?= base_url('admin/economat/payments') ?>" class="button is-light">Retour paiements</a>
                    <a href="<?= base_url('admin/economat/reminders') ?>" class="button btn-primary-soft">Historique rappels</a>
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

    <?php if (!($is_overdue ?? false)): ?>
        <div class="notification is-warning is-light">
            <button class="delete js-del-notif"></button>
            Ce paiement n'est pas en retard. L'envoi de rappel est bloque pour eviter une relance non justifiee.
        </div>
    <?php endif; ?>

    <div class="columns is-variable is-5">
        <div class="column is-8">
            <div class="card panel-card">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-link"><i class="fas fa-paper-plane"></i></span>
                        <span>Envoi du rappel pour <?= esc($paymentRef) ?></span>
                    </p>
                </header>
                <div class="card-content">
                    <form action="<?= base_url('admin/economat/payments/' . ($payment['id'] ?? 0) . '/reminder') ?>" method="post">
                        <?= csrf_field() ?>

                        <div class="field">
                            <label class="label">Message du rappel *</label>
                            <div class="control">
                                <textarea class="textarea" name="message" rows="8" required><?= esc($messageValue) ?></textarea>
                            </div>
                            <p class="help">Message officiel envoye au parent. Vous pouvez personnaliser avant validation.</p>
                        </div>

                        <div class="field">
                            <label class="label">Canaux d'envoi</label>
                            <div class="control" style="display:grid;gap:.35rem;">
                                <label class="checkbox">
                                    <input type="checkbox" name="notify_email" value="1" <?= $notifyEmail ? 'checked' : '' ?>>
                                    Email <?= !empty($payment['parent_email']) ? '(' . esc($payment['parent_email']) . ')' : '(non renseigne)' ?>
                                </label>
                                <label class="checkbox">
                                    <input type="checkbox" name="notify_sms" value="1" <?= $notifySms ? 'checked' : '' ?>>
                                    SMS <?= !empty($payment['parent_phone']) ? '(' . esc($payment['parent_phone']) . ')' : '(non renseigne)' ?>
                                </label>
                                <label class="checkbox">
                                    <input type="checkbox" name="notify_whatsapp" value="1" <?= $notifyWhatsapp ? 'checked' : '' ?>>
                                    WhatsApp <?= !empty($payment['parent_phone']) ? '(' . esc($payment['parent_phone']) . ')' : '(non renseigne)' ?>
                                </label>
                            </div>
                        </div>

                        <div class="buttons mt-4 mb-0">
                            <button type="submit" class="button btn-primary-soft" <?= ($is_overdue ?? false) ? '' : 'disabled' ?>>
                                <span class="icon"><i class="fas fa-paper-plane"></i></span>
                                <span>Envoyer le rappel</span>
                            </button>
                            <a href="<?= base_url('admin/economat/payments') ?>" class="button is-light">Annuler</a>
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
                        <span>Fiche paiement</span>
                    </p>
                </header>
                <div class="card-content" style="display:grid;gap:.5rem;">
                    <p><strong>Reference:</strong> <?= esc($paymentRef) ?></p>
                    <p><strong>Eleve:</strong> <?= esc($payment['student_name'] ?? 'N/A') ?></p>
                    <p><strong>Parent:</strong> <?= esc($payment['parent_name'] ?? 'N/A') ?></p>
                    <p><strong>Frais:</strong> <?= esc($payment['fee_type_name'] ?? 'N/A') ?></p>
                    <p><strong>Montant frais:</strong> <?= number_format((float) ($payment['fee_amount'] ?? 0), 0, ',', ' ') ?> FCFA</p>
                    <p><strong>Date paiement:</strong> <?= !empty($payment['payment_date']) ? date('d/m/Y', strtotime($payment['payment_date'])) : 'N/A' ?></p>
                    <p>
                        <span class="kpi-pill">
                            <span class="icon is-small"><i class="fas fa-flag"></i></span>
                            <span><?= ($is_overdue ?? false) ? 'Paiement en retard' : 'Paiement non echeance' ?></span>
                        </span>
                    </p>
                </div>
            </div>

            <div class="card panel-card">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-info"><i class="fas fa-bolt"></i></span>
                        <span>Liens coherence</span>
                    </p>
                </header>
                <div class="card-content">
                    <div class="buttons" style="flex-direction:column;align-items:stretch;gap:.45rem;">
                        <a href="<?= base_url('admin/economat/payments/' . ($payment['id'] ?? 0)) ?>" class="button is-small is-light is-fullwidth">Voir paiement</a>
                        <a href="<?= base_url('admin/economat/reminders') ?>" class="button is-small is-light is-fullwidth">Historique rappels</a>
                        <a href="<?= base_url('admin/economat/notifications/history') ?>" class="button is-small is-light is-fullwidth">Historique notifications</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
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