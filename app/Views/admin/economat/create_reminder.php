<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .eco-rem-create { padding-bottom: 2rem; }
    .eco-rem-create .hero-card {
        background: linear-gradient(135deg, #235347 0%, #2d6a4f 55%, #74c69d 100%);
        color: #fff;
        border-radius: 24px;
        padding: 2rem;
        box-shadow: 0 24px 60px rgba(45, 106, 79, 0.22);
        margin-bottom: 1.4rem;
    }
    .eco-rem-create .hero-card .title,
    .eco-rem-create .hero-card .subtitle { color: #fff; }
    .eco-rem-create .hero-eyebrow {
        background: rgba(10, 31, 22, 0.45);
        border: 1px solid rgba(255, 255, 255, 0.5);
        color: #ffffff;
        font-weight: 700;
    }
    .eco-rem-create .hero-stats .tag {
        background: rgba(13, 35, 26, 0.58);
        border: 1px solid rgba(255, 255, 255, 0.42);
        color: #ffffff;
        font-weight: 700;
    }

    .eco-rem-create .panel-card {
        border-radius: 20px;
        border: 1px solid rgba(15, 23, 42, 0.08);
        box-shadow: 0 14px 34px rgba(15, 23, 42, 0.07);
    }
    .eco-rem-create .panel-card .card-header {
        border-bottom: 1px solid #f1f5f9;
        background: #fafafa;
    }
    .eco-rem-create .panel-card .card-header-title {
        font-size: .92rem;
        font-weight: 700;
        color: #243b32;
    }
    .eco-rem-create .label { font-size: .82rem; font-weight: 700; color: #374151; }
    .eco-rem-create .help { font-size: .74rem; color: #6b7280; }

    .eco-rem-create .btn-primary-soft {
        background: #0f4c5c;
        border-color: #0f4c5c;
        color: #fff;
        font-weight: 700;
    }
    .eco-rem-create .btn-primary-soft:hover { background: #0a3642; border-color: #0a3642; color: #fff; }

    .eco-rem-create .template-btn {
        border-radius: 8px;
        font-weight: 700;
        justify-content: flex-start;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $paymentCount = count($paymentOptions ?? []); ?>
<div class="container eco-rem-create">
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
                <h1 class="title is-3 mb-3">Creer un rappel de paiement</h1>
                <p class="subtitle is-6 mb-4">Enregistrez une relance traçable, rattachee a un paiement existant, avec selection des canaux utilises (email, SMS, WhatsApp).</p>
                <div class="tags hero-stats">
                    <span class="tag">Année: <?= esc($selected_academic_year ?? '') ?></span>
                    <span class="tag">Paiements disponibles: <?= number_format($paymentCount) ?></span>
                </div>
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
                        <span>Informations du rappel</span>
                    </p>
                </header>
                <div class="card-content">
                    <form action="<?= base_url('admin/economat/reminders/store') ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="academic_year" value="<?= esc($selected_academic_year ?? '') ?>">

                        <div class="field">
                            <label class="label">Paiement concerne *</label>
                            <div class="control">
                                <div class="select is-fullwidth">
                                    <select name="payment_id" required>
                                        <option value="">Selectionner un paiement</option>
                                        <?php foreach (($paymentOptions ?? []) as $payment): ?>
                                            <?php $reference = $payment['reference_number'] ?: 'PAY-' . str_pad((string) $payment['id'], 6, '0', STR_PAD_LEFT); ?>
                                            <option value="<?= (int) $payment['id'] ?>" <?= (string) old('payment_id') === (string) $payment['id'] ? 'selected' : '' ?>>
                                                <?= esc($reference) ?> - <?= esc($payment['student_name'] ?? 'N/A') ?> - <?= esc($payment['fee_type_name'] ?? 'N/A') ?> - <?= number_format((float) ($payment['amount_paid'] ?? 0), 0, ',', ' ') ?> FCFA
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <p class="help">Selectionnez le paiement exact pour garantir la coherence de journalisation.</p>
                        </div>

                        <div class="field">
                            <label class="label">Message *</label>
                            <div class="control">
                                <textarea class="textarea" name="message" rows="5" placeholder="Message du rappel..." required><?= esc(old('message')) ?></textarea>
                            </div>
                        </div>

                        <div class="field">
                            <label class="label">Canaux a tracer</label>
                            <div class="control" style="display:grid;gap:.35rem;">
                                <label class="checkbox"><input type="checkbox" name="notify_email" value="1" <?= old('notify_email', '1') ? 'checked' : '' ?>> Email</label>
                                <label class="checkbox"><input type="checkbox" name="notify_sms" value="1" <?= old('notify_sms') ? 'checked' : '' ?>> SMS</label>
                                <label class="checkbox"><input type="checkbox" name="notify_whatsapp" value="1" <?= old('notify_whatsapp') ? 'checked' : '' ?>> WhatsApp</label>
                            </div>
                        </div>

                        <div class="buttons mt-4 mb-0">
                            <button type="submit" class="button btn-primary-soft">
                                <span class="icon"><i class="fas fa-save"></i></span>
                                <span>Creer le rappel</span>
                            </button>
                            <a href="<?= base_url('admin/economat/reminders?academic_year=' . urlencode((string) ($selected_academic_year ?? ''))) ?>" class="button is-light">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="column is-4">
            <div class="card panel-card mb-4">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-info"><i class="fas fa-lightbulb"></i></span>
                        <span>Modeles rapides</span>
                    </p>
                </header>
                <div class="card-content">
                    <div class="buttons" style="flex-direction:column;align-items:stretch;gap:.45rem;">
                        <button type="button" class="button is-small is-light template-btn" onclick="loadTemplate('payment_reminder')">Rappel de paiement</button>
                        <button type="button" class="button is-small is-light template-btn" onclick="loadTemplate('overdue_payment')">Paiement en retard</button>
                        <button type="button" class="button is-small is-light template-btn" onclick="loadTemplate('partial_payment')">Paiement partiel</button>
                    </div>
                </div>
            </div>

            <div class="card panel-card">
                <header class="card-header">
                    <p class="card-header-title">
                        <span class="icon has-text-success"><i class="fas fa-shield-alt"></i></span>
                        <span>Bonnes pratiques</span>
                    </p>
                </header>
                <div class="card-content">
                    <ul style="margin:0;padding-left:1rem;color:#6b7280;font-size:.8rem;line-height:1.6;">
                        <li>Verifier le paiement associe avant envoi</li>
                        <li>Eviter les doublons de relance le meme jour</li>
                        <li>Utiliser un message clair et factuel</li>
                        <li>Conserver la traçabilite des canaux utilises</li>
                    </ul>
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

function loadTemplate(type) {
    const templates = {
        payment_reminder: 'Bonjour, nous vous rappelons que le paiement des frais de scolarite est attendu. Merci de proceder au reglement dans les meilleurs delais.',
        overdue_payment: 'Bonjour, nous constatons un retard de paiement. Merci de regulariser votre situation rapidement pour eviter toute suspension de service.',
        partial_payment: 'Bonjour, nous avons enregistre un paiement partiel. Merci de completer le montant restant pour finaliser le reglement.'
    };

    const textarea = document.querySelector('textarea[name="message"]');
    if (textarea) textarea.value = templates[type] || '';
}
</script>

<?= $this->endSection() ?>
