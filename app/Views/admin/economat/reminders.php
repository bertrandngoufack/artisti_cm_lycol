<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .economat-reminders { padding-bottom: 2rem; }
    .economat-reminders .hero-card { background: linear-gradient(135deg, #235347 0%, #2d6a4f 55%, #74c69d 100%); color: #fff; border-radius: 24px; padding: 2rem; box-shadow: 0 24px 60px rgba(45, 106, 79, 0.22); margin-bottom: 1.5rem; }
    .economat-reminders .hero-card .title,
    .economat-reminders .hero-card .subtitle { color: #fff; }
    .economat-reminders .hero-eyebrow {
        background: rgba(10, 31, 22, 0.45);
        border: 1px solid rgba(255, 255, 255, 0.5);
        color: #ffffff;
        font-weight: 700;
    }
    .economat-reminders .hero-stats .tag {
        background: rgba(13, 35, 26, 0.58);
        border: 1px solid rgba(255, 255, 255, 0.42);
        color: #ffffff;
        font-weight: 700;
    }
    .economat-reminders .btn-hero-secondary {
        background: rgba(255, 255, 255, 0.88);
        border-color: rgba(255, 255, 255, 0.92);
        color: #1d3a30;
        font-weight: 700;
    }
    .economat-reminders .btn-hero-secondary:hover {
        background: #ffffff;
        border-color: #ffffff;
        color: #132922;
    }
    .economat-reminders .btn-hero-primary {
        background: #0f4c5c;
        border-color: #0f4c5c;
        color: #ffffff;
        font-weight: 700;
    }
    .economat-reminders .btn-hero-primary:hover {
        background: #0a3642;
        border-color: #0a3642;
        color: #ffffff;
    }
    .economat-reminders .metric-card,
    .economat-reminders .panel-card { border-radius: 20px; border: 1px solid rgba(15, 23, 42, 0.08); box-shadow: 0 14px 34px rgba(15, 23, 42, 0.07); }
    .economat-reminders .table thead th { font-size: .82rem; text-transform: uppercase; letter-spacing: .06em; color: #6b7280; }
    .economat-reminders .message-preview { max-width: 24rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $channelStats = $channel_stats ?? ['sms' => 0, 'email' => 0, 'whatsapp' => 0]; ?>
<div class="container economat-reminders">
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
                <p class="tag is-medium mb-3 hero-eyebrow">Suivi des relances</p>
                <h1 class="title is-3 mb-3">Historique des Rappels</h1>
                <p class="subtitle is-6 mb-4">Traçabilité des relances associées aux paiements, avec canaux réellement journalisés et consultation rapide des messages envoyés.</p>
                <div class="tags hero-stats">
                    <span class="tag">SMS: <?= number_format((int) $channelStats['sms']) ?></span>
                    <span class="tag">Email: <?= number_format((int) $channelStats['email']) ?></span>
                    <span class="tag">WhatsApp: <?= number_format((int) $channelStats['whatsapp']) ?></span>
                </div>
            </div>
            <div class="column is-4 has-text-right-desktop">
                <div class="buttons is-right">
                    <a href="/admin/economat/payments?academic_year=<?= urlencode($selected_academic_year ?? '') ?>" class="button btn-hero-secondary">Retour paiements</a>
                    <a href="/admin/economat/reminders/create?academic_year=<?= urlencode($selected_academic_year ?? '') ?>" class="button btn-hero-primary">Nouveau rappel</a>
                </div>
                <?php if (!empty($latest_reminder_at)): ?>
                    <p class="is-size-7 mt-3">Derniere relance enregistree le <?= date('d/m/Y a H:i', strtotime($latest_reminder_at)) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <div class="columns is-multiline mb-2">
        <div class="column is-3"><div class="box metric-card has-text-centered"><p class="heading">Total rappels</p><p class="title has-text-link"><?= number_format((int) ($total_reminders ?? 0), 0, ',', ' ') ?></p></div></div>
        <div class="column is-3"><div class="box metric-card has-text-centered"><p class="heading">Envoyes aujourd'hui</p><p class="title has-text-success"><?= number_format((int) ($today_reminders ?? 0), 0, ',', ' ') ?></p></div></div>
        <div class="column is-3"><div class="box metric-card has-text-centered"><p class="heading">Contacts email</p><p class="title has-text-info"><?= number_format((int) $channelStats['email'], 0, ',', ' ') ?></p></div></div>
        <div class="column is-3"><div class="box metric-card has-text-centered"><p class="heading">Contacts mobiles</p><p class="title has-text-warning-dark"><?= number_format((int) ($channelStats['sms'] + $channelStats['whatsapp']), 0, ',', ' ') ?></p></div></div>
    </div>

    <div class="box panel-card">
        <div class="level mb-4">
            <div class="level-left"><h2 class="title is-5 mb-0">Journal des rappels</h2></div>
            <div class="level-right"><a href="/admin/economat/notifications/history" class="button is-small is-light">Historique notifications</a></div>
        </div>
        <div class="table-container">
            <table class="table is-fullwidth is-hoverable">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Eleve</th>
                        <th>Frais</th>
                        <th>Montant</th>
                        <th>Contacts</th>
                        <th>Canaux</th>
                        <th>Message</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($reminders)): ?>
                        <?php foreach ($reminders as $reminder): ?>
                            <tr>
                                <td>
                                    <strong><?= !empty($reminder['sent_at']) ? date('d/m/Y', strtotime($reminder['sent_at'])) : 'N/A' ?></strong><br>
                                    <small class="has-text-grey"><?= !empty($reminder['sent_at']) ? date('H:i', strtotime($reminder['sent_at'])) : '' ?></small>
                                </td>
                                <td>
                                    <strong><?= esc($reminder['student_name'] ?? 'N/A') ?></strong><br>
                                    <small class="has-text-grey"><?= esc(($reminder['reference_number'] ?? '') !== '' ? $reminder['reference_number'] : 'Sans reference') ?></small>
                                </td>
                                <td><?= esc($reminder['fee_type_name'] ?? 'N/A') ?></td>
                                <td><strong><?= number_format((float) ($reminder['amount_paid'] ?? 0), 0, ',', ' ') ?> FCFA</strong></td>
                                <td>
                                    <?php if (!empty($reminder['sent_to_phone'])): ?><div><span class="icon"><i class="fas fa-phone"></i></span> <?= esc($reminder['sent_to_phone']) ?></div><?php endif; ?>
                                    <?php if (!empty($reminder['sent_to_email'])): ?><div><span class="icon"><i class="fas fa-envelope"></i></span> <?= esc($reminder['sent_to_email']) ?></div><?php endif; ?>
                                </td>
                                <td>
                                    <div class="tags">
                                        <?php if (!empty($reminder['sms_sent'])): ?><span class="tag is-link is-light">SMS</span><?php endif; ?>
                                        <?php if (!empty($reminder['email_sent'])): ?><span class="tag is-info is-light">Email</span><?php endif; ?>
                                        <?php if (!empty($reminder['whatsapp_sent'])): ?><span class="tag is-success is-light">WhatsApp</span><?php endif; ?>
                                    </div>
                                </td>
                                <td><button type="button" class="button is-white p-0 has-text-link js-view-message" data-message="<?= esc($reminder['message'] ?? '', 'attr') ?>"><span class="message-preview"><?= esc($reminder['message'] ?? 'Aucun message') ?></span></button></td>
                                <td>
                                    <div class="buttons are-small">
                                        <a href="/admin/economat/reminders/<?= $reminder['id'] ?>/edit?academic_year=<?= urlencode($selected_academic_year ?? '') ?>" class="button is-warning is-light" title="Modifier"><span class="icon"><i class="fas fa-edit"></i></span></a>
                                        <?php if (!empty($reminder['payment_id'])): ?><a href="/admin/economat/payments/<?= $reminder['payment_id'] ?>/reminder" class="button is-success is-light" title="Renvoyer"><span class="icon"><i class="fas fa-redo"></i></span></a><?php endif; ?>
                                        <button type="button" class="button is-danger is-light" onclick="confirmDeleteReminder(<?= (int) $reminder['id'] ?>)" title="Supprimer"><span class="icon"><i class="fas fa-trash"></i></span></button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="8" class="has-text-centered has-text-grey">Aucun rappel enregistre.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<form id="deleteReminderForm" method="POST" style="display:none;">
    <?= csrf_field() ?>
    <input type="hidden" name="academic_year" value="<?= esc($selected_academic_year ?? '') ?>">
</form>

<div class="modal" id="messageModal">
    <div class="modal-background"></div>
    <div class="modal-card">
        <header class="modal-card-head">
            <p class="modal-card-title">Message du rappel</p>
            <button class="delete" aria-label="close"></button>
        </header>
        <section class="modal-card-body">
            <div class="content"><p id="messageContent"></p></div>
        </section>
        <footer class="modal-card-foot">
            <button class="button">Fermer</button>
        </footer>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('messageModal');
    const content = document.getElementById('messageContent');

    function closeModal() {
        modal.classList.remove('is-active');
    }

    document.querySelectorAll('.js-view-message').forEach(function (button) {
        button.addEventListener('click', function () {
            content.textContent = this.dataset.message || 'Aucun message disponible.';
            modal.classList.add('is-active');
        });
    });

    modal.querySelector('.modal-background').addEventListener('click', closeModal);
    modal.querySelector('.delete').addEventListener('click', closeModal);
    modal.querySelector('.modal-card-foot .button').addEventListener('click', closeModal);
});

function confirmDeleteReminder(reminderId) {
    if (confirm('Supprimer ce rappel ?')) {
        const form = document.getElementById('deleteReminderForm');
        form.action = '/admin/economat/reminders/' + reminderId + '/delete';
        form.submit();
    }
}
</script>

<?= $this->endSection() ?>


