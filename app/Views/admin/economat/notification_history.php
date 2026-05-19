<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .eco-notif-history .btn-contrast-primary { background:#0f4c5c; color:#fff; border-color:#0f4c5c; }
    .eco-notif-history .btn-contrast-primary:hover { background:#0a3642; color:#fff; border-color:#0a3642; }
    .eco-notif-history .btn-contrast-secondary { background:#374151; color:#fff; border-color:#374151; }
    .eco-notif-history .btn-contrast-secondary:hover { background:#1f2937; color:#fff; border-color:#1f2937; }
    .eco-notif-history .btn-contrast-info { background:#1a4a80; color:#fff; border-color:#1a4a80; }
    .eco-notif-history .btn-contrast-info:hover { background:#153a65; color:#fff; border-color:#153a65; }
    .eco-notif-history .btn-contrast-warn { background:#8b5e00; color:#fff; border-color:#8b5e00; }
    .eco-notif-history .btn-contrast-warn:hover { background:#6f4a00; color:#fff; border-color:#6f4a00; }
    .eco-notif-history .btn-contrast-success { background:#1f7a4a; color:#fff; border-color:#1f7a4a; }
    .eco-notif-history .btn-contrast-success:hover { background:#165a36; color:#fff; border-color:#165a36; }
    .eco-notif-history .btn-contrast-accent { background:#8b5e00; color:#fff; border-color:#8b5e00; }
    .eco-notif-history .btn-contrast-accent:hover { background:#6f4a00; color:#fff; border-color:#6f4a00; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php $filters = $filters ?? ['type' => '', 'status' => '', 'start_date' => '', 'end_date' => '']; ?>

<div class="container eco-notif-history">
    <div class="columns">
        <div class="column">
            <h1 class="title">
                <i class="fas fa-history"></i>
                Historique des Notifications
            </h1>
        </div>
        <div class="column is-narrow">
            <a href="<?= base_url('admin/economat/notifications') ?>" class="button btn-contrast-secondary">
                <i class="fas fa-arrow-left"></i>
                Retour aux notifications
            </a>
        </div>
    </div>

    <div class="columns">
        <div class="column">
            <div class="card">
                <header class="card-header">
                    <p class="card-header-title">
                        <i class="fas fa-list"></i>
                        Historique Complet
                    </p>
                </header>
                <div class="card-content">
                    <div class="table-container">
                        <table class="table is-fullwidth is-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Type</th>
                                    <th>Destinataires</th>
                                    <th>Message</th>
                                    <th>Statut</th>
                                    <th>Envoyé le</th>
                                    <th>Destinataires</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($notifications as $notification): ?>
                                <tr>
                                    <td><?= $notification['id'] ?></td>
                                    <td>
                                        <span class="tag is-info">
                                            <?= ucfirst(str_replace('_', ' ', $notification['type'])) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="tag is-light">
                                            <?= ucfirst($notification['recipients']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="content">
                                            <p class="is-size-7"><?= substr($notification['message'], 0, 50) ?>...</p>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($notification['status'] === 'sent'): ?>
                                            <span class="tag is-success">Envoyé</span>
                                        <?php else: ?>
                                            <span class="tag is-warning">En attente</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= date('d/m/Y H:i', strtotime($notification['sent_at'])) ?></td>
                                    <td>
                                        <span class="tag is-info">
                                            <?= $notification['recipients_count'] ?> destinataires
                                        </span>
                                    </td>
                                    <td>
                                        <div class="buttons are-small">
                                            <button type="button" class="button btn-contrast-info" onclick="viewMessage(<?= $notification['id'] ?>, <?= htmlspecialchars(json_encode($notification['message']), ENT_QUOTES, 'UTF-8') ?>)">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <a href="<?= base_url('admin/economat/notifications/send?' . http_build_query(['type' => $notification['type'], 'recipients' => $notification['recipients'], 'subject' => 'Renvoi notification #' . $notification['id'], 'message' => $notification['message']])) ?>" class="button btn-contrast-warn">
                                                <i class="fas fa-redo"></i>
                                            </a>
                                            <a href="<?= base_url('admin/economat/notifications/send?' . http_build_query(['type' => $notification['type'], 'recipients' => $notification['recipients'], 'subject' => 'Copie notification #' . $notification['id'], 'message' => $notification['message']])) ?>" class="button btn-contrast-success">
                                                <i class="fas fa-copy"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="columns">
        <div class="column">
            <div class="card">
                <header class="card-header">
                    <p class="card-header-title">
                        <i class="fas fa-chart-bar"></i>
                        Statistiques de l'Historique
                    </p>
                </header>
                <div class="card-content">
                    <div class="columns">
                        <div class="column">
                            <div class="box has-text-centered">
                                <p class="heading">Total Notifications</p>
                                <p class="title"><?= count($notifications) ?></p>
                            </div>
                        </div>
                        <div class="column">
                            <div class="box has-text-centered">
                                <p class="heading">Envoyées</p>
                                <p class="title has-text-success">
                                    <?= count(array_filter($notifications, fn($n) => $n['status'] === 'sent')) ?>
                                </p>
                            </div>
                        </div>
                        <div class="column">
                            <div class="box has-text-centered">
                                <p class="heading">Total Destinataires</p>
                                <p class="title has-text-info">
                                    <?= array_sum(array_column($notifications, 'recipients_count')) ?>
                                </p>
                            </div>
                        </div>
                        <div class="column">
                            <div class="box has-text-centered">
                                <p class="heading">Types Utilisés</p>
                                <p class="title has-text-warning">
                                    <?= count(array_unique(array_column($notifications, 'type'))) ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="columns">
        <div class="column">
            <div class="card">
                <header class="card-header">
                    <p class="card-header-title">
                        <i class="fas fa-filter"></i>
                        Filtres et Recherche
                    </p>
                </header>
                <div class="card-content">
                    <form method="get" action="<?= base_url('admin/economat/notifications/history') ?>">
                        <div class="columns">
                            <div class="column">
                                <div class="field">
                                    <label class="label">Type de notification</label>
                                    <div class="control">
                                        <div class="select is-fullwidth">
                                            <select name="type">
                                                <option value="">Tous les types</option>
                                                <option value="payment_reminder" <?= ($filters['type'] === 'payment_reminder') ? 'selected' : '' ?>>Rappel de paiement</option>
                                                <option value="payment_confirmation" <?= ($filters['type'] === 'payment_confirmation') ? 'selected' : '' ?>>Confirmation de paiement</option>
                                                <option value="overdue_payment" <?= ($filters['type'] === 'overdue_payment') ? 'selected' : '' ?>>Paiement en retard</option>
                                                <option value="general" <?= ($filters['type'] === 'general') ? 'selected' : '' ?>>Général</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="column">
                                <div class="field">
                                    <label class="label">Statut</label>
                                    <div class="control">
                                        <div class="select is-fullwidth">
                                            <select name="status">
                                                <option value="">Tous les statuts</option>
                                                <option value="sent" <?= ($filters['status'] === 'sent') ? 'selected' : '' ?>>Envoyé</option>
                                                <option value="pending" <?= ($filters['status'] === 'pending') ? 'selected' : '' ?>>En attente</option>
                                                <option value="failed" <?= ($filters['status'] === 'failed') ? 'selected' : '' ?>>Échoué</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="column">
                                <div class="field">
                                    <label class="label">Date de début</label>
                                    <div class="control">
                                        <input class="input" type="date" name="start_date" value="<?= esc($filters['start_date']) ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="column">
                                <div class="field">
                                    <label class="label">Date de fin</label>
                                    <div class="control">
                                        <input class="input" type="date" name="end_date" value="<?= esc($filters['end_date']) ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="column is-narrow">
                                <div class="field">
                                    <label class="label">&nbsp;</label>
                                    <div class="control">
                                        <button type="submit" class="button btn-contrast-primary">
                                            <i class="fas fa-search"></i>
                                            Filtrer
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="columns">
        <div class="column">
            <div class="card">
                <header class="card-header">
                    <p class="card-header-title">
                        <i class="fas fa-download"></i>
                        Export
                    </p>
                </header>
                <div class="card-content">
                    <div class="columns">
                        <div class="column">
                            <a href="<?= base_url('admin/economat/reports/export/csv') ?>?type=notifications<?= !empty(array_filter($filters)) ? '&' . http_build_query(array_filter($filters)) : '' ?>" 
                               class="button btn-contrast-primary is-fullwidth">
                                <i class="fas fa-file-csv"></i>
                                Exporter en CSV
                            </a>
                        </div>
                        <div class="column">
                            <a href="<?= base_url('admin/economat/notifications/send') ?>" 
                               class="button btn-contrast-accent is-fullwidth">
                                <i class="fas fa-paper-plane"></i>
                                Envoyer notification
                            </a>
                        </div>
                        <div class="column">
                            <a href="<?= base_url('admin/economat/notifications') ?>" 
                               class="button btn-contrast-info is-fullwidth">
                                <i class="fas fa-list"></i>
                                Voir notifications actives
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function viewMessage(notificationId, message) {
    alert('Notification #' + notificationId + "\n\n" + message);
}

document.addEventListener('DOMContentLoaded', function() {
    // Supprimer les notifications
    document.querySelectorAll('.notification .delete').forEach(function(button) {
        button.addEventListener('click', function() {
            this.parentNode.remove();
        });
    });
});
</script>

<?= $this->endSection() ?>



