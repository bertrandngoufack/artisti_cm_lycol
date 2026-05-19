<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .eco-notif .btn-contrast-primary { background:#0f4c5c; color:#fff; border-color:#0f4c5c; }
    .eco-notif .btn-contrast-primary:hover { background:#0a3642; color:#fff; border-color:#0a3642; }
    .eco-notif .btn-contrast-info { background:#1a4a80; color:#fff; border-color:#1a4a80; }
    .eco-notif .btn-contrast-info:hover { background:#153a65; color:#fff; border-color:#153a65; }
    .eco-notif .btn-contrast-warn { background:#8b5e00; color:#fff; border-color:#8b5e00; }
    .eco-notif .btn-contrast-warn:hover { background:#6f4a00; color:#fff; border-color:#6f4a00; }
    .eco-notif .btn-contrast-success { background:#1f7a4a; color:#fff; border-color:#1f7a4a; }
    .eco-notif .btn-contrast-success:hover { background:#165a36; color:#fff; border-color:#165a36; }
    .eco-notif .btn-contrast-danger { background:#8b1a1a; color:#fff; border-color:#8b1a1a; }
    .eco-notif .btn-contrast-danger:hover { background:#6e1414; color:#fff; border-color:#6e1414; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container eco-notif">
    <div class="columns">
        <div class="column">
            <h1 class="title">
                <i class="fas fa-bell"></i>
                Gestion des Notifications
            </h1>
        </div>
        <div class="column is-narrow">
            <a href="<?= base_url('admin/economat/notifications/send') ?>" class="button btn-contrast-primary">
                <i class="fas fa-plus"></i>
                Nouvelle Notification
            </a>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="notification is-success">
            <button class="delete"></button>
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="notification is-danger">
            <button class="delete"></button>
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <div class="columns">
        <div class="column">
            <div class="card">
                <header class="card-header">
                    <p class="card-header-title">
                        <i class="fas fa-list"></i>
                        Notifications Récentes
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
                                    <th>Date</th>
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
                                    <td><?= $notification['message'] ?></td>
                                    <td>
                                        <?php if ($notification['status'] === 'sent'): ?>
                                            <span class="tag is-success">Envoyé</span>
                                        <?php else: ?>
                                            <span class="tag is-warning">En attente</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= date('d/m/Y H:i', strtotime($notification['created_at'])) ?></td>
                                    <td>
                                        <div class="buttons are-small">
                                            <button type="button" class="button btn-contrast-info" onclick="viewMessage(<?= (int) $notification['id'] ?>, <?= htmlspecialchars(json_encode($notification['message']), ENT_QUOTES, 'UTF-8') ?>)" title="Voir message">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <a href="<?= base_url('admin/economat/notifications/send?' . http_build_query(['type' => $notification['type'], 'recipients' => $notification['recipients'], 'subject' => 'Renvoi notification #' . $notification['id'], 'message' => $notification['message']])) ?>" 
                                               class="button btn-contrast-warn" title="Renvoyer">
                                                <i class="fas fa-redo"></i>
                                            </a>
                                            <a href="<?= base_url('admin/economat/notifications/send?' . http_build_query(['type' => $notification['type'], 'recipients' => $notification['recipients'], 'subject' => 'Copie notification #' . $notification['id'], 'message' => $notification['message']])) ?>" 
                                               class="button btn-contrast-success" title="Dupliquer">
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
                        Statistiques des Notifications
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
                                <p class="heading">En attente</p>
                                <p class="title has-text-warning">
                                    <?= count(array_filter($notifications, fn($n) => $n['status'] === 'pending')) ?>
                                </p>
                            </div>
                        </div>
                        <div class="column">
                            <div class="box has-text-centered">
                                <p class="heading">Types</p>
                                <p class="title has-text-info">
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
                        <i class="fas fa-history"></i>
                        Actions Rapides
                    </p>
                </header>
                <div class="card-content">
                    <div class="columns">
                        <div class="column">
                            <a href="<?= base_url('admin/economat/notifications/history') ?>" 
                                         class="button btn-contrast-info is-fullwidth">
                                <i class="fas fa-history"></i>
                                Voir l'historique
                            </a>
                        </div>
                        <div class="column">
                            <a href="<?= base_url('admin/economat/notifications/send') ?>" 
                                         class="button btn-contrast-primary is-fullwidth">
                                <i class="fas fa-paper-plane"></i>
                                Envoyer une notification
                            </a>
                        </div>
                        <div class="column">
                            <a href="<?= base_url('admin/economat/notifications/send') ?>" 
                               class="button btn-contrast-warn is-fullwidth">
                                <i class="fas fa-file-alt"></i>
                                Ouvrir l'éditeur de modèles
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



