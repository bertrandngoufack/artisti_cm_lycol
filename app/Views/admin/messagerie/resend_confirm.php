<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    /* === RESEND CONFIRM — Charte LyCol === */
    .resend-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 18px;
        padding: 2rem 2.25rem 1.75rem;
        color: #fff;
        margin-bottom: 1.5rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 12px 35px rgba(102,126,234,.28);
    }
    .resend-hero::before {
        content: '';
        position: absolute; top: -50px; right: -50px;
        width: 220px; height: 220px; border-radius: 50%;
        background: rgba(255,255,255,.06);
    }
    .resend-hero .hero-title {
        font-size: 1.45rem; font-weight: 800; line-height: 1.25;
        color: #fff; margin-bottom: .5rem;
    }
    .resend-hero .hero-subtitle {
        font-size: .86rem; color: rgba(255,255,255,.88);
        line-height: 1.55; margin: 0;
    }
    .resend-hero .eyebrow {
        font-size: .68rem; font-weight: 700; letter-spacing: .12em;
        text-transform: uppercase; opacity: .72; margin-bottom: .6rem;
    }

    .confirm-wrap {
        max-width: 780px;
        margin: 0 auto;
    }

    .confirm-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 4px 24px rgba(0,0,0,.08);
        overflow: hidden;
        margin-bottom: 1.25rem;
    }
    .confirm-card-header {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #f2f2f2;
        background: #fafafa;
        display: flex; align-items: center; gap: .6rem;
    }
    .confirm-card-header-title {
        font-weight: 700; font-size: .95rem; color: #363636;
    }
    .confirm-card-body { padding: 1.5rem; }

    /* Message preview box */
    .msg-preview-box {
        background: #faf9ff;
        border: 1.5px solid #e8e3ff;
        border-radius: 12px;
        padding: 1.25rem 1.4rem;
        margin-bottom: 1.25rem;
    }
    .msg-preview-title {
        font-size: 1.08rem; font-weight: 800; color: #2d1f7a;
        margin-bottom: .35rem;
    }
    .msg-preview-content {
        font-size: .875rem; color: #555; line-height: 1.6;
        max-height: 140px; overflow-y: auto;
    }

    /* Infos grid */
    .info-row {
        display: flex; align-items: center; gap: .65rem;
        padding: .55rem 0;
        border-bottom: 1px solid #f5f5f5;
        font-size: .875rem;
    }
    .info-row:last-child { border-bottom: none; }
    .info-label {
        font-size: .7rem; font-weight: 700; text-transform: uppercase;
        letter-spacing: .06em; color: #999; min-width: 130px;
    }
    .info-value { color: #363636; font-weight: 600; }

    /* Status badge */
    .sbadge {
        display: inline-flex; align-items: center; gap: .28rem;
        padding: .22rem .6rem; border-radius: 20px;
        font-size: .7rem; font-weight: 700; white-space: nowrap;
    }
    .sbadge::before {
        content: ''; width: 6px; height: 6px; border-radius: 50%;
        background: currentColor;
    }
    .sbadge-sent      { background:#e6f9f0;color:#1a7a4a;border:1px solid #b2e8cc; }
    .sbadge-draft     { background:#fff8e6;color:#9a6300;border:1px solid #ffd980; }
    .sbadge-delivered { background:#e6f0ff;color:#1a50aa;border:1px solid #b2ccff; }
    .sbadge-failed    { background:#fdecea;color:#a32010;border:1px solid #f5b8b0; }

    /* Recipient badge */
    .rbadge {
        display: inline-flex; align-items: center; gap: .28rem;
        padding: .22rem .58rem; border-radius: 20px;
        font-size: .7rem; font-weight: 600;
    }
    .rcpt-all      { background:#eee8ff;color:#5a35c5; }
    .rcpt-students { background:#e6f7ff;color:#0a6aaa; }
    .rcpt-parents  { background:#e6fff4;color:#0a7a40; }
    .rcpt-staff    { background:#fff3e6;color:#9a5500; }
    .rcpt-specific { background:#f4f4f4;color:#555; }

    /* Warning banner */
    .warn-banner {
        background: #fff8e0;
        border: 1.5px solid #ffd97a;
        border-radius: 10px;
        padding: .9rem 1.1rem;
        display: flex; align-items: flex-start; gap: .8rem;
        margin-bottom: 1.25rem;
        font-size: .84rem; color: #7a5200;
        line-height: 1.5;
    }
    .warn-banner i { font-size: 1.2rem; margin-top: .05rem; flex-shrink: 0; }

    /* Action buttons */
    .btn-resend {
        background: linear-gradient(135deg,#667eea,#764ba2);
        border: none; color: #fff; font-weight: 700;
        padding: .7rem 1.8rem; border-radius: 10px;
        font-size: .9rem; cursor: pointer;
        box-shadow: 0 4px 14px rgba(102,126,234,.35);
        transition: opacity .18s, transform .18s;
        display: inline-flex; align-items: center; gap: .5rem;
    }
    .btn-resend:hover { opacity: .88; transform: translateY(-1px); color: #fff; }
    .btn-cancel {
        background: #f5f5f5; border: 1.5px solid #e0e0e0;
        color: #555; font-weight: 600;
        padding: .7rem 1.4rem; border-radius: 10px;
        font-size: .9rem; cursor: pointer;
        transition: background .18s;
        display: inline-flex; align-items: center; gap: .5rem;
        text-decoration: none;
    }
    .btn-cancel:hover { background: #ebebeb; color: #333; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Hero Header -->
<div class="resend-hero">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.8rem;">
        <div>
            <p class="eyebrow">
                <i class="fas fa-redo" style="margin-right:5px;opacity:.8;"></i>
                Module Messagerie — LyCol
            </p>
            <h1 class="hero-title">Confirmer le Renvoi du Message</h1>
            <p class="hero-subtitle">
                Vérifiez les détails du message avant de confirmer l'envoi immédiat.
            </p>
        </div>
        <div class="buttons mb-0">
            <a href="<?= base_url('admin/messagerie/message/' . $message['id']) ?>" class="button is-light is-small" style="border-radius:8px;">
                <span class="icon"><i class="fas fa-arrow-left"></i></span>
                <span>Retour au message</span>
            </a>
            <a href="<?= base_url('admin/messagerie/messages') ?>" class="button is-light is-small" style="border-radius:8px;">
                <span class="icon"><i class="fas fa-list-ul"></i></span>
                <span>Journal</span>
            </a>
        </div>
    </div>
</div>

<?php if (session()->getFlashdata('error')): ?>
<div class="notification is-danger is-light mb-4" style="border-radius:10px;font-size:.88rem;">
    <button class="delete"></button>
    <?= esc(session()->getFlashdata('error')) ?>
</div>
<?php endif; ?>

<div class="confirm-wrap">

    <!-- Warning banner selon le statut -->
    <?php
    $prevStatus = $message['status'] ?? 'DRAFT';
    $rcptTypeMap = [
        'ALL'      => ['cls'=>'rcpt-all',      'icon'=>'broadcast-tower', 'lbl'=>'Tous'],
        'STUDENTS' => ['cls'=>'rcpt-students', 'icon'=>'user-graduate',   'lbl'=>'Élèves'],
        'PARENTS'  => ['cls'=>'rcpt-parents',  'icon'=>'users',           'lbl'=>'Parents'],
        'STAFF'    => ['cls'=>'rcpt-staff',    'icon'=>'user-tie',        'lbl'=>'Personnel'],
        'SPECIFIC' => ['cls'=>'rcpt-specific', 'icon'=>'user',            'lbl'=>'Spécifique'],
    ];
    $rt = $rcptTypeMap[$message['recipient_type'] ?? 'ALL'] ?? $rcptTypeMap['ALL'];
    $stMap = [
        'SENT'      => ['cls'=>'sbadge-sent',      'lbl'=>'Envoyé'],
        'DRAFT'     => ['cls'=>'sbadge-draft',     'lbl'=>'Brouillon'],
        'DELIVERED' => ['cls'=>'sbadge-delivered', 'lbl'=>'Livré'],
        'FAILED'    => ['cls'=>'sbadge-failed',    'lbl'=>'Échec'],
    ];
    $st = $stMap[$prevStatus] ?? ['cls'=>'sbadge-draft','lbl'=>$prevStatus];
    $isSent = in_array($prevStatus, ['SENT','DELIVERED']);
    ?>
    <div class="warn-banner">
        <i class="fas fa-exclamation-triangle"></i>
        <div>
            <?php if ($isSent): ?>
                Ce message a déjà été <strong>envoyé</strong> le <?= date('d/m/Y à H:i', strtotime($message['sent_at'] ?? 'now')) ?>.
                Confirmer va le <strong>réenvoyer immédiatement</strong> à tous les destinataires sélectionnés et
                mettre à jour la date d'envoi.
            <?php else: ?>
                Ce message est actuellement en <strong>brouillon</strong>.
                Confirmer va l'<strong>envoyer immédiatement</strong> à tous les destinataires sélectionnés.
            <?php endif; ?>
        </div>
    </div>

    <!-- Détails du message -->
    <div class="confirm-card">
        <div class="confirm-card-header">
            <div style="width:28px;height:28px;border-radius:7px;background:linear-gradient(135deg,#667eea,#764ba2);display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-envelope" style="color:#fff;font-size:.78rem;"></i>
            </div>
            <span class="confirm-card-header-title">Aperçu du message</span>
        </div>
        <div class="confirm-card-body">
            <div class="msg-preview-box">
                <div class="msg-preview-title"><?= esc($message['title']) ?></div>
                <div class="msg-preview-content"><?= nl2br(esc($message['content'])) ?></div>
            </div>

            <div class="info-row">
                <span class="info-label">Statut actuel</span>
                <span class="info-value">
                    <span class="sbadge <?= $st['cls'] ?>"><?= $st['lbl'] ?></span>
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Destinataires</span>
                <span class="info-value">
                    <span class="rbadge <?= $rt['cls'] ?>">
                        <i class="fas fa-<?= $rt['icon'] ?>" style="font-size:.62rem;"></i>
                        <?= $rt['lbl'] ?>
                    </span>
                </span>
            </div>
            <?php if (!empty($message['sender_name'])): ?>
            <div class="info-row">
                <span class="info-label">Expéditeur</span>
                <span class="info-value"><?= esc($message['sender_name']) ?></span>
            </div>
            <?php endif; ?>
            <div class="info-row">
                <span class="info-label">Créé le</span>
                <span class="info-value"><?= date('d/m/Y à H:i', strtotime($message['created_at'])) ?></span>
            </div>
            <?php if (!empty($message['sent_at'])): ?>
            <div class="info-row">
                <span class="info-label">Dernier envoi</span>
                <span class="info-value"><?= date('d/m/Y à H:i', strtotime($message['sent_at'])) ?></span>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Formulaire de confirmation POST -->
    <div class="confirm-card">
        <div class="confirm-card-header">
            <div style="width:28px;height:28px;border-radius:7px;background:linear-gradient(135deg,#23b26d,#1a8c54);display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-paper-plane" style="color:#fff;font-size:.78rem;"></i>
            </div>
            <span class="confirm-card-header-title">
                <?= $isSent ? 'Confirmer le renvoi' : "Confirmer l'envoi" ?>
            </span>
        </div>
        <div class="confirm-card-body">
            <p style="font-size:.875rem;color:#555;margin-bottom:1.25rem;line-height:1.6;">
                <?php if ($isSent): ?>
                    Le message sera <strong style="color:#1a7a4a;">réenvoyé immédiatement</strong>. La date d'envoi sera
                    actualisée à <strong><?= date('d/m/Y à H:i') ?></strong> et le statut restera <em>Envoyé</em>.
                <?php else: ?>
                    Le message sera <strong style="color:#1a7a4a;">envoyé immédiatement</strong> et son statut passera
                    de <em>Brouillon</em> à <em>Envoyé</em>. Cette action est irréversible.
                <?php endif; ?>
            </p>

            <form method="POST" action="<?= base_url('admin/messagerie/message/' . $message['id'] . '/resend') ?>">
                <?= csrf_field() ?>
                <div class="buttons" style="gap:.75rem;">
                    <button type="submit" class="btn-resend">
                        <i class="fas fa-<?= $isSent ? 'redo' : 'paper-plane' ?>"></i>
                        <?= $isSent ? 'Confirmer le renvoi' : "Confirmer l'envoi" ?>
                    </button>
                    <a href="<?= base_url('admin/messagerie/message/' . $message['id']) ?>" class="btn-cancel">
                        <i class="fas fa-times"></i>
                        Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
// Notification delete button
document.querySelectorAll('.notification .delete').forEach(function(btn) {
    btn.addEventListener('click', function() {
        this.closest('.notification').remove();
    });
});
</script>

<?= $this->endSection() ?>
