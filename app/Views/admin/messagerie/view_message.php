<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .message-detail-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 14px;
        padding: 1.2rem 1.5rem;
        color: #fff;
        margin-bottom: 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .8rem;
        flex-wrap: wrap;
    }
    .message-detail-header .hero-title {
        margin: 0;
        line-height: 1.25;
        font-size: 1.26rem;
        font-weight: 800;
        color: #fff;
    }
    .message-detail-header .hero-subtitle {
        margin: .38rem 0 0;
        line-height: 1.45;
        font-size: .84rem;
        color: rgba(255,255,255,.88);
    }
    .pro-card {
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0,0,0,.06);
    }
    .pro-card .card-header {
        background: #fafafa;
        border-bottom: 1px solid #f1f1f1;
    }
    .pro-card .card-header-title {
        font-size: .92rem;
        font-weight: 700;
    }
    .pro-content .label {
        font-size: .73rem;
        letter-spacing: .03em;
        text-transform: uppercase;
        color: #7a7a7a;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="message-detail-header">
    <div>
        <h1 class="hero-title">Détails du Message</h1>
        <p class="hero-subtitle">Consultation, suivi et actions de diffusion du message sélectionné.</p>
    </div>
    <div class="buttons mb-0">
        <a href="<?= base_url('admin/messagerie/messages') ?>" class="button is-light is-small" style="border-radius:8px;">
            <span class="icon"><i class="fas fa-arrow-left"></i></span>
            <span>Journal</span>
        </a>
        <a href="<?= base_url('admin/messagerie') ?>" class="button is-light is-small" style="border-radius:8px;">
            <span class="icon"><i class="fas fa-home"></i></span>
            <span>Messagerie</span>
        </a>
        <a href="<?= base_url('admin/messagerie/message/' . $message['id'] . '/resend') ?>" class="button is-<?= ($message['status']==='DRAFT') ? 'success' : 'info' ?> is-small" style="border-radius:8px;">
            <span class="icon"><i class="fas fa-<?= ($message['status']==='DRAFT') ? 'paper-plane' : 'redo' ?>"></i></span>
            <span><?= ($message['status']==='DRAFT') ? 'Envoyer' : 'Réenvoyer' ?></span>
        </a>
    </div>
</div>

<div class="columns">
    <div class="column is-8">
        <!-- Détails du message -->
        <div class="card pro-card">
            <header class="card-header">
                <p class="card-header-title">
                    <span class="icon"><i class="fas fa-envelope"></i></span>
                    <?= esc($message['title']) ?>
                </p>
            </header>
            <div class="card-content pro-content">
                <div class="content">
                    <div class="field">
                        <label class="label">Titre</label>
                        <p class="subtitle is-5" style="margin-top:.2rem;"><?= esc($message['title']) ?></p>
                    </div>

                    <div class="field">
                        <label class="label">Contenu</label>
                        <div class="box" style="border-radius:10px;">
                            <p><?= nl2br(esc($message['content'])) ?></p>
                        </div>
                    </div>

                    <div class="field">
                        <label class="label">Statut</label>
                        <div class="control">
                            <?php
                            $statusClass = 'is-info';
                            $statusText = $message['status'];
                            switch ($message['status']) {
                                case 'SENT':
                                    $statusClass = 'is-success';
                                    $statusText = 'Envoyé';
                                    break;
                                case 'DELIVERED':
                                    $statusClass = 'is-success';
                                    $statusText = 'Livré';
                                    break;
                                case 'FAILED':
                                    $statusClass = 'is-danger';
                                    $statusText = 'Échoué';
                                    break;
                                case 'DRAFT':
                                    $statusClass = 'is-warning';
                                    $statusText = 'Brouillon';
                                    break;
                            }
                            ?>
                            <span class="tag <?= $statusClass ?> is-medium"><?= $statusText ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="column is-4">
        <!-- Informations -->
        <div class="card pro-card">
            <header class="card-header">
                <p class="card-header-title">
                    <span class="icon"><i class="fas fa-info-circle"></i></span>
                    Informations
                </p>
            </header>
            <div class="card-content">
                <div class="content">
                    <div class="field">
                        <label class="label">Type de destinataire</label>
                        <div class="control">
                            <?php
                            $typeIcon = 'fas fa-user';
                            $typeClass = 'is-dark';
                            $typeText = $message['recipient_type'];
                            switch ($message['recipient_type']) {
                                case 'STUDENTS':
                                    $typeIcon = 'fas fa-user-graduate';
                                    $typeClass = 'is-primary';
                                    $typeText = 'Élèves';
                                    break;
                                case 'PARENTS':
                                    $typeIcon = 'fas fa-users';
                                    $typeClass = 'is-info';
                                    $typeText = 'Parents';
                                    break;
                                case 'STAFF':
                                    $typeIcon = 'fas fa-user-tie';
                                    $typeClass = 'is-warning';
                                    $typeText = 'Personnel';
                                    break;
                                case 'ALL':
                                    $typeIcon = 'fas fa-broadcast-tower';
                                    $typeClass = 'is-success';
                                    $typeText = 'Tous';
                                    break;
                                case 'SPECIFIC':
                                    $typeIcon = 'fas fa-user';
                                    $typeClass = 'is-dark';
                                    $typeText = 'Spécifique';
                                    break;
                            }
                            ?>
                            <span class="tag <?= $typeClass ?>">
                                <span class="icon"><i class="<?= $typeIcon ?>"></i></span>
                                <span><?= $typeText ?></span>
                            </span>
                        </div>
                    </div>

                    <?php if ($message['recipient_type'] === 'SPECIFIC' && !empty($message['recipient_ids'])): ?>
                    <div class="field">
                        <label class="label">Destinataires spécifiques</label>
                        <p class="subtitle is-6"><?= esc($message['recipient_ids']) ?></p>
                    </div>
                    <?php endif; ?>

                    <div class="field">
                        <label class="label">Expéditeur</label>
                        <p class="subtitle is-6"><?= esc($message['sender_name'] ?? 'Système') ?></p>
                    </div>

                    <div class="field">
                        <label class="label">Date de création</label>
                        <p class="subtitle is-6"><?= date('d/m/Y H:i', strtotime($message['created_at'])) ?></p>
                    </div>

                    <?php if ($message['sent_at']): ?>
                    <div class="field">
                        <label class="label">Date d'envoi</label>
                        <p class="subtitle is-6"><?= date('d/m/Y H:i', strtotime($message['sent_at'])) ?></p>
                    </div>
                    <?php endif; ?>

                    <?php if ($message['updated_at'] && $message['updated_at'] !== $message['created_at']): ?>
                    <div class="field">
                        <label class="label">Dernière modification</label>
                        <p class="subtitle is-6"><?= date('d/m/Y H:i', strtotime($message['updated_at'])) ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="card pro-card">
            <header class="card-header">
                <p class="card-header-title">
                    <span class="icon"><i class="fas fa-cogs"></i></span>
                    Actions
                </p>
            </header>
            <div class="card-content">
                <div class="buttons is-flex-direction-column" style="align-items:stretch;gap:.5rem;">
                    <?php if ($message['status'] === 'DRAFT'): ?>
                        <a href="<?= base_url('admin/messagerie/message/' . $message['id'] . '/resend') ?>" class="button is-success is-fullwidth" style="border-radius:9px;">
                            <span class="icon"><i class="fas fa-paper-plane"></i></span>
                            <span>Envoyer maintenant</span>
                        </a>
                    <?php else: ?>
                        <a href="<?= base_url('admin/messagerie/message/' . $message['id'] . '/resend') ?>" class="button is-info is-fullwidth" style="border-radius:9px;">
                            <span class="icon"><i class="fas fa-redo"></i></span>
                            <span>Réenvoyer</span>
                        </a>
                    <?php endif; ?>
                    <a href="<?= base_url('admin/messagerie/compose?template_prefill=' . $message['id']) ?>" class="button is-light is-fullwidth" style="border-radius:9px;">
                        <span class="icon"><i class="fas fa-copy"></i></span>
                        <span>Dupliquer</span>
                    </a>
                    <a href="<?= base_url('admin/messagerie/message/' . $message['id'] . '/delete') ?>"
                       class="button is-danger is-light is-fullwidth" style="border-radius:9px;"
                       onclick="return confirm('Supprimer ce message définitivement ?')">
                        <span class="icon"><i class="fas fa-trash"></i></span>
                        <span>Supprimer</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Statut timeline -->
        <div class="card pro-card">
            <header class="card-header">
                <p class="card-header-title">
                    <span class="icon"><i class="fas fa-history"></i></span>
                    Historique d'état
                </p>
            </header>
            <div class="card-content">
                <div class="content" style="font-size:.84rem;">
                    <div style="display:flex;flex-direction:column;gap:.55rem;">
                        <div style="display:flex;align-items:center;gap:.7rem;">
                            <div style="width:28px;height:28px;border-radius:50%;background:#e6f9f0;border:2px solid #23b26d;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i class="fas fa-plus" style="color:#23b26d;font-size:.6rem;"></i>
                            </div>
                            <div>
                                <div style="font-weight:600;color:#363636;">Créé</div>
                                <div style="font-size:.72rem;color:#aaa;"><?= date('d/m/Y H:i', strtotime($message['created_at'])) ?></div>
                            </div>
                        </div>
                        <?php if (!empty($message['sent_at'])): ?>
                        <div style="display:flex;align-items:center;gap:.7rem;">
                            <div style="width:28px;height:28px;border-radius:50%;background:#e6f0ff;border:2px solid #667eea;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i class="fas fa-paper-plane" style="color:#667eea;font-size:.6rem;"></i>
                            </div>
                            <div>
                                <div style="font-weight:600;color:#363636;">Envoyé</div>
                                <div style="font-size:.72rem;color:#aaa;"><?= date('d/m/Y H:i', strtotime($message['sent_at'])) ?></div>
                            </div>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($message['updated_at']) && $message['updated_at'] !== $message['created_at']): ?>
                        <div style="display:flex;align-items:center;gap:.7rem;">
                            <div style="width:28px;height:28px;border-radius:50%;background:#fff8e6;border:2px solid #f6a623;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i class="fas fa-edit" style="color:#f6a623;font-size:.6rem;"></i>
                            </div>
                            <div>
                                <div style="font-weight:600;color:#363636;">Mis à jour</div>
                                <div style="font-size:.72rem;color:#aaa;"><?= date('d/m/Y H:i', strtotime($message['updated_at'])) ?></div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>







