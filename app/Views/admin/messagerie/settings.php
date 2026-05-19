<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .msg-set-shell { display: flex; flex-direction: column; gap: 1.2rem; margin-bottom: 2rem; }
    .msg-set-hero {
        background: linear-gradient(135deg, #7a2f2f 0%, #b34a3c 58%, #e28a57 100%);
        border-radius: 18px;
        box-shadow: 0 18px 42px rgba(122, 47, 47, .26);
        color: #fff;
        padding: 1.8rem 2rem 1.5rem;
    }
    .msg-set-hero .eyebrow {
        font-size: .68rem;
        font-weight: 700;
        letter-spacing: .12em;
        text-transform: uppercase;
        opacity: .8;
        margin-bottom: .45rem;
    }
    .msg-set-hero .hero-title { margin: 0; color: #fff; font-size: 1.8rem; line-height: 1.2; }
    .msg-set-hero .hero-subtitle { margin-top: .5rem; color: rgba(255,255,255,.9); font-size: .9rem; }

    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: .9rem;
    }
    .kpi-card {
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 2px 14px rgba(0,0,0,.06);
        padding: .95rem 1rem;
    }
    .kpi-label { color: #8a8a8a; font-size: .72rem; text-transform: uppercase; letter-spacing: .08em; }
    .kpi-value { color: #2f2f2f; font-size: 1.4rem; font-weight: 800; line-height: 1.2; margin-top: .15rem; }

    .set-card { background: #fff; border-radius: 14px; box-shadow: 0 2px 14px rgba(0,0,0,.06); overflow: hidden; margin-bottom: 1rem; }
    .set-card-header {
        padding: .85rem 1.1rem;
        border-bottom: 1px solid #f2f2f2;
        background: #fff8f5;
        font-size: .92rem;
        font-weight: 700;
        color: #363636;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
    }
    .set-card-body { padding: 1.1rem; }

    .tag-state { border-radius: 999px; padding: .2rem .6rem; font-size: .72rem; font-weight: 700; }
    .tag-on { background: #e8f8ef; color: #1f7a45; border: 1px solid #bfe8cf; }
    .tag-off { background: #fdeeee; color: #a73434; border: 1px solid #f3c0c0; }

    .label { font-size: .73rem; text-transform: uppercase; letter-spacing: .05em; color: #6d6d6d; }
    .input, .textarea, .select select { border-radius: 8px; }

    .btn-main {
        background: linear-gradient(135deg, #7a2f2f, #b34a3c);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-weight: 700;
    }

    .help-list { margin: 0; padding-left: 1.1rem; color: #595959; font-size: .86rem; }
    .help-list li { margin-bottom: .35rem; }

    @media (max-width: 900px) {
        .kpi-grid { grid-template-columns: 1fr; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="msg-set-shell">
    <nav class="breadcrumb" aria-label="breadcrumbs">
        <ul>
            <li><a href="<?= base_url('admin/messagerie') ?>">Messagerie</a></li>
            <li class="is-active"><a href="#" aria-current="page">Configuration</a></li>
        </ul>
    </nav>

    <section class="msg-set-hero">
        <p class="eyebrow"><i class="fas fa-sliders-h" style="margin-right:6px;"></i>Centre de pilotage</p>
        <h1 class="hero-title">Configuration Messagerie</h1>
        <p class="hero-subtitle">Supervisez les canaux institutionnels, la qualité d'envoi et la conformité opérationnelle pour les communications scolaires.</p>
    </section>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="notification is-success is-light">
            <button class="delete"></button>
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="notification is-danger is-light">
            <button class="delete"></button>
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('warning')): ?>
        <div class="notification is-warning is-light">
            <button class="delete"></button>
            <?= esc(session()->getFlashdata('warning')) ?>
        </div>
    <?php endif; ?>

    <div class="kpi-grid">
        <article class="kpi-card">
            <p class="kpi-label">Messages aujourd'hui</p>
            <p class="kpi-value"><?= number_format($stats['today_messages'] ?? 0) ?></p>
        </article>
        <article class="kpi-card">
            <p class="kpi-label">Messages ce mois</p>
            <p class="kpi-value"><?= number_format($stats['month_messages'] ?? 0) ?></p>
        </article>
        <article class="kpi-card">
            <p class="kpi-label">Limite quotidienne</p>
            <p class="kpi-value"><?= number_format($settings['daily_message_limit'] ?? 1000) ?></p>
        </article>
    </div>

    <div class="columns is-variable is-4">
        <div class="column is-8">
            <div class="set-card">
                <header class="set-card-header">
                    <span><i class="fas fa-cogs" style="margin-right:6px;"></i>Configuration Générale</span>
                </header>
                <div class="set-card-body">
                    <form method="POST" action="<?= base_url('admin/messagerie/settings/save') ?>">
                    <?= csrf_field() ?>
                    
                    <div class="field">
                        <label class="label">Nom de l'expéditeur par défaut</label>
                        <div class="control">
                            <input class="input" type="text" name="default_sender_name" 
                                   value="<?= esc($settings['default_sender_name'] ?? 'LYCOL - KISSAI SCHOOL') ?>" 
                                   placeholder="Nom de l'expéditeur">
                        </div>
                        <p class="help">Nom qui apparaîtra comme expéditeur des messages</p>
                    </div>

                    <div class="field">
                        <label class="label">Email de l'expéditeur par défaut</label>
                        <div class="control">
                            <input class="input" type="email" name="default_sender_email" 
                                   value="<?= esc($settings['default_sender_email'] ?? 'noreply@lycol.cm') ?>" 
                                   placeholder="Email de l'expéditeur">
                        </div>
                        <p class="help">Email qui sera utilisé pour l'envoi des messages</p>
                    </div>

                    <div class="field">
                        <label class="label">Limite de messages par jour</label>
                        <div class="control">
                            <input class="input" type="number" name="daily_message_limit" 
                                   value="<?= esc($settings['daily_message_limit'] ?? 1000) ?>" 
                                   min="1" max="10000">
                        </div>
                        <p class="help">Nombre maximum de messages pouvant être envoyés par jour</p>
                    </div>

                    <div class="field">
                        <label class="label">Taille maximale des pièces jointes (MB)</label>
                        <div class="control">
                            <input class="input" type="number" name="max_attachment_size" 
                                   value="<?= esc($settings['max_attachment_size'] ?? 10) ?>" 
                                   min="1" max="50">
                        </div>
                        <p class="help">Taille maximale autorisée pour les pièces jointes</p>
                    </div>

                    <div class="field">
                        <div class="control">
                            <label class="checkbox">
                                <input type="checkbox" name="enable_notifications" value="1" 
                                       <?= ($settings['enable_notifications'] ?? true) ? 'checked' : '' ?>>
                                Activer les notifications par email
                            </label>
                        </div>
                    </div>

                    <div class="field">
                        <div class="control">
                            <label class="checkbox">
                                <input type="checkbox" name="enable_sms" value="1" 
                                       <?= ($settings['enable_sms'] ?? false) ? 'checked' : '' ?>>
                                Activer l'envoi de SMS
                            </label>
                        </div>
                    </div>

                    <div class="field">
                        <div class="control">
                            <label class="checkbox">
                                <input type="checkbox" name="enable_whatsapp" value="1" 
                                       <?= ($settings['enable_whatsapp'] ?? false) ? 'checked' : '' ?>>
                                Activer l'envoi WhatsApp
                            </label>
                        </div>
                    </div>

                    <div class="buttons mt-4 mb-0">
                        <button type="submit" class="button btn-main">
                            <span class="icon is-small"><i class="fas fa-save"></i></span>
                            <span>Sauvegarder la configuration</span>
                        </button>
                        <a href="<?= base_url('admin/messagerie') ?>" class="button is-light">Retour module</a>
                    </div>
                </form>
                </div>
            </div>

            <div class="set-card">
                <header class="set-card-header">
                    <span><i class="fas fa-envelope" style="margin-right:6px;"></i>Configuration SMTP</span>
                </header>
                <div class="set-card-body">
                    <form method="POST" action="<?= base_url('admin/messagerie/settings/smtp') ?>" id="smtp-form">
                    <?= csrf_field() ?>
                    
                    <div class="columns">
                        <div class="column is-6">
                            <div class="field">
                                <label class="label">Serveur SMTP</label>
                                <div class="control">
                                    <input class="input" type="text" name="smtp_host" 
                                           value="<?= esc($settings['smtp_host'] ?? 'smtp.gmail.com') ?>" 
                                           placeholder="smtp.gmail.com">
                                </div>
                            </div>
                        </div>
                        <div class="column is-6">
                            <div class="field">
                                <label class="label">Port SMTP</label>
                                <div class="control">
                                    <input class="input" type="number" name="smtp_port" 
                                           value="<?= esc($settings['smtp_port'] ?? 587) ?>" 
                                           placeholder="587">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="columns">
                        <div class="column is-6">
                            <div class="field">
                                <label class="label">Nom d'utilisateur SMTP</label>
                                <div class="control">
                                    <input class="input" type="text" name="smtp_username" 
                                           value="<?= esc($settings['smtp_username'] ?? '') ?>" 
                                           placeholder="votre-email@gmail.com">
                                </div>
                            </div>
                        </div>
                        <div class="column is-6">
                            <div class="field">
                                <label class="label">Mot de passe SMTP</label>
                                <div class="control">
                                    <input class="input" type="password" name="smtp_password" 
                                           value="<?= esc($settings['smtp_password'] ?? '') ?>" 
                                           placeholder="Mot de passe">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="field">
                        <div class="control">
                            <label class="checkbox">
                                <input type="checkbox" name="smtp_encryption" value="1" 
                                       <?= ($settings['smtp_encryption'] ?? true) ? 'checked' : '' ?>>
                                Utiliser le chiffrement SSL/TLS
                            </label>
                        </div>
                    </div>

                    <div class="columns is-variable is-3">
                        <div class="column is-8">
                            <div class="field">
                                <label class="label">Email de test SMTP</label>
                                <div class="control">
                                    <input class="input" id="smtp-test-email" type="email" value="<?= esc($settings['default_sender_email'] ?? '') ?>" placeholder="destinataire@example.com">
                                </div>
                            </div>
                        </div>
                        <div class="column is-4" style="display:flex;align-items:flex-end;">
                            <button type="button" class="button is-warning is-fullwidth" id="smtp-test-btn" onclick="runSmtpTest()">
                                <span class="icon is-small"><i class="fas fa-paper-plane"></i></span>
                                <span>Tester SMTP</span>
                            </button>
                        </div>
                    </div>

                    <div class="buttons mt-2 mb-0">
                        <button type="submit" class="button is-info">
                            <span class="icon is-small"><i class="fas fa-save"></i></span>
                            <span>Sauvegarder SMTP</span>
                        </button>
                    </div>
                </form>
                </div>
            </div>

            <div class="set-card">
                <header class="set-card-header">
                    <span><i class="fas fa-mobile-alt" style="margin-right:6px;"></i>Configuration SMS</span>
                </header>
                <div class="set-card-body">
                    <form method="POST" action="<?= base_url('admin/messagerie/settings/sms') ?>">
                    <?= csrf_field() ?>
                    
                    <div class="field">
                        <label class="label">Fournisseur SMS</label>
                        <div class="control">
                            <div class="select is-fullwidth">
                                <select name="sms_provider">
                                    <option value="twilio" <?= ($settings['sms_provider'] ?? '') === 'twilio' ? 'selected' : '' ?>>Twilio</option>
                                    <option value="africastalking" <?= ($settings['sms_provider'] ?? '') === 'africastalking' ? 'selected' : '' ?>>Africa's Talking</option>
                                    <option value="orange" <?= ($settings['sms_provider'] ?? '') === 'orange' ? 'selected' : '' ?>>Orange SMS</option>
                                    <option value="mtn" <?= ($settings['sms_provider'] ?? '') === 'mtn' ? 'selected' : '' ?>>MTN SMS</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="columns">
                        <div class="column is-6">
                            <div class="field">
                                <label class="label">Clé API</label>
                                <div class="control">
                                    <input class="input" type="text" name="sms_api_key" 
                                           value="<?= esc($settings['sms_api_key'] ?? '') ?>" 
                                           placeholder="Clé API SMS">
                                </div>
                            </div>
                        </div>
                        <div class="column is-6">
                            <div class="field">
                                <label class="label">Clé secrète</label>
                                <div class="control">
                                    <input class="input" type="password" name="sms_api_secret" 
                                           value="<?= esc($settings['sms_api_secret'] ?? '') ?>" 
                                           placeholder="Clé secrète SMS">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="field">
                        <label class="label">Numéro d'expéditeur</label>
                        <div class="control">
                            <input class="input" type="text" name="sms_sender_id" 
                                   value="<?= esc($settings['sms_sender_id'] ?? 'LYCOL') ?>" 
                                   placeholder="LYCOL">
                        </div>
                        <p class="help">Nom ou numéro qui apparaîtra comme expéditeur des SMS</p>
                    </div>

                    <div class="buttons mt-2 mb-0">
                        <button type="submit" class="button is-info">
                            <span class="icon is-small"><i class="fas fa-save"></i></span>
                            <span>Sauvegarder SMS</span>
                        </button>
                        <a href="<?= base_url('admin/messagerie/settings/test-sms') ?>" class="button is-light">Tester SMS</a>
                    </div>
                </form>
                </div>
            </div>

            <div class="set-card">
                <header class="set-card-header">
                    <span><i class="fab fa-whatsapp" style="margin-right:6px;"></i>Configuration WhatsApp Business</span>
                </header>
                <div class="set-card-body">
                    <form method="POST" action="<?= base_url('admin/messagerie/settings/whatsapp') ?>">
                    <?= csrf_field() ?>
                    
                    <div class="field">
                        <label class="label">Fournisseur WhatsApp Business</label>
                        <div class="control">
                            <div class="select is-fullwidth">
                                <select name="whatsapp_provider">
                                    <option value="twilio" <?= ($settings['whatsapp_provider'] ?? '') === 'twilio' ? 'selected' : '' ?>>Twilio WhatsApp</option>
                                    <option value="meta" <?= ($settings['whatsapp_provider'] ?? '') === 'meta' ? 'selected' : '' ?>>Meta WhatsApp Business API</option>
                                    <option value="africastalking" <?= ($settings['whatsapp_provider'] ?? '') === 'africastalking' ? 'selected' : '' ?>>Africa's Talking WhatsApp</option>
                                    <option value="messagebird" <?= ($settings['whatsapp_provider'] ?? '') === 'messagebird' ? 'selected' : '' ?>>MessageBird WhatsApp</option>
                                </select>
                            </div>
                        </div>
                        <p class="help">Sélectionnez votre fournisseur WhatsApp Business API</p>
                    </div>

                    <div class="columns">
                        <div class="column is-6">
                            <div class="field">
                                <label class="label">Account SID</label>
                                <div class="control">
                                    <input class="input" type="text" name="whatsapp_account_sid" 
                                           value="<?= esc($settings['whatsapp_account_sid'] ?? '') ?>" 
                                           placeholder="AC...">
                                </div>
                                <p class="help">Account SID de votre compte WhatsApp Business</p>
                            </div>
                        </div>
                        <div class="column is-6">
                            <div class="field">
                                <label class="label">Auth Token</label>
                                <div class="control">
                                    <input class="input" type="password" name="whatsapp_auth_token" 
                                           value="<?= esc($settings['whatsapp_auth_token'] ?? '') ?>" 
                                           placeholder="Token d'authentification">
                                </div>
                                <p class="help">Token d'authentification WhatsApp Business</p>
                            </div>
                        </div>
                    </div>

                    <div class="columns">
                        <div class="column is-6">
                            <div class="field">
                                <label class="label">Numéro WhatsApp Business</label>
                                <div class="control">
                                    <input class="input" type="text" name="whatsapp_phone_number" 
                                           value="<?= esc($settings['whatsapp_phone_number'] ?? '') ?>" 
                                           placeholder="+237123456789">
                                </div>
                                <p class="help">Numéro WhatsApp Business vérifié et approuvé</p>
                            </div>
                        </div>
                        <div class="column is-6">
                            <div class="field">
                                <label class="label">Webhook URL</label>
                                <div class="control">
                                    <input class="input" type="url" name="whatsapp_webhook_url" 
                                           value="<?= esc($settings['whatsapp_webhook_url'] ?? base_url('admin/messagerie/webhook/whatsapp')) ?>" 
                                           placeholder="URL du webhook">
                                </div>
                                <p class="help">URL pour recevoir les notifications WhatsApp</p>
                            </div>
                        </div>
                    </div>

                    <div class="field">
                        <label class="label">Template de message par défaut</label>
                        <div class="control">
                            <textarea class="textarea" name="whatsapp_default_template" 
                                      rows="4" 
                                      placeholder="Template par défaut pour WhatsApp..."><?= esc($settings['whatsapp_default_template'] ?? '') ?></textarea>
                        </div>
                        <p class="help">Template par défaut pour les messages WhatsApp (variables: {name}, {message}, {date})</p>
                    </div>

                    <div class="columns">
                        <div class="column is-6">
                            <div class="field">
                                <div class="control">
                                    <label class="checkbox">
                                        <input type="checkbox" name="whatsapp_media_enabled" value="1" 
                                               <?= ($settings['whatsapp_media_enabled'] ?? false) ? 'checked' : '' ?>>
                                        Activer l'envoi de médias
                                    </label>
                                </div>
                                <p class="help">Images, documents, PDF</p>
                            </div>
                        </div>
                        <div class="column is-6">
                            <div class="field">
                                <div class="control">
                                    <label class="checkbox">
                                        <input type="checkbox" name="whatsapp_buttons_enabled" value="1" 
                                               <?= ($settings['whatsapp_buttons_enabled'] ?? false) ? 'checked' : '' ?>>
                                        Activer les boutons interactifs
                                    </label>
                                </div>
                                <p class="help">Boutons de réponse rapide</p>
                            </div>
                        </div>
                    </div>

                    <div class="buttons mt-2 mb-0">
                        <button type="submit" class="button is-success">
                            <span class="icon is-small"><i class="fas fa-save"></i></span>
                            <span>Sauvegarder WhatsApp</span>
                        </button>
                        <a href="<?= base_url('admin/messagerie/settings/test-whatsapp') ?>" class="button is-light">Tester WhatsApp</a>
                        <a href="<?= base_url('admin/messagerie/settings/whatsapp-templates') ?>" class="button is-light">Templates WhatsApp</a>
                    </div>
                </form>
                </div>
            </div>
        </div>

        <div class="column is-4">
            <div class="set-card">
                <header class="set-card-header">
                    <span><i class="fas fa-chart-line" style="margin-right:6px;"></i>Statut des Services</span>
                </header>
                <div class="set-card-body content">
                    <p><strong>Email</strong>
                        <span class="tag-state <?= ($settings['enable_notifications'] ?? true) ? 'tag-on' : 'tag-off' ?>" style="margin-left:.45rem;">
                            <?= ($settings['enable_notifications'] ?? true) ? 'Actif' : 'Inactif' ?>
                        </span>
                    </p>
                    <p><strong>SMS</strong>
                        <span class="tag-state <?= ($settings['enable_sms'] ?? false) ? 'tag-on' : 'tag-off' ?>" style="margin-left:.45rem;">
                            <?= ($settings['enable_sms'] ?? false) ? 'Actif' : 'Inactif' ?>
                        </span>
                    </p>
                    <p><strong>WhatsApp</strong>
                        <span class="tag-state <?= ($settings['enable_whatsapp'] ?? false) ? 'tag-on' : 'tag-off' ?>" style="margin-left:.45rem;">
                            <?= ($settings['enable_whatsapp'] ?? false) ? 'Actif' : 'Inactif' ?>
                        </span>
                    </p>
                </div>
            </div>

            <div class="set-card">
                <header class="set-card-header">
                    <span><i class="fas fa-bolt" style="margin-right:6px;"></i>Actions Rapides</span>
                </header>
                <div class="set-card-body">
                    <div class="buttons">
                        <a href="<?= base_url('admin/messagerie/settings/backup') ?>" class="button is-info is-fullwidth">Sauvegarder la configuration</a>
                        <a href="<?= base_url('admin/messagerie/settings/restore') ?>" class="button is-warning is-fullwidth">Restaurer la configuration</a>
                        <a href="<?= base_url('admin/messagerie/settings/reset') ?>" class="button is-danger is-fullwidth" onclick="return confirm('Êtes-vous sûr de vouloir réinitialiser la configuration ?')">Réinitialiser</a>
                    </div>
                </div>
            </div>

            <div class="set-card">
                <header class="set-card-header">
                    <span><i class="fas fa-info-circle" style="margin-right:6px;"></i>Conformité Opérationnelle</span>
                </header>
                <div class="set-card-body">
                    <ul class="help-list">
                        <li>SMTP Messagerie reprend automatiquement la référence du menu Configuration Email si non renseigné localement.</li>
                        <li>Les paramètres de ce module sont persistés en base avec des clés préfixées pour éviter les collisions globales.</li>
                        <li>Canaux Cameroun: Orange/MTN (SMS), WhatsApp Business API, SMTP institutionnel sécurisé.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function runSmtpTest() {
    const emailInput = document.getElementById('smtp-test-email');
    const button = document.getElementById('smtp-test-btn');
    const smtpForm = document.getElementById('smtp-form');
    const csrfField = smtpForm.querySelector('input[name="<?= csrf_token() ?>"]');
    const testEmail = (emailInput.value || '').trim();

    if (!testEmail) {
        alert('Veuillez saisir une adresse email de test.');
        return;
    }

    const originalLabel = button.innerHTML;
    button.disabled = true;
    button.innerHTML = '<span>Test en cours...</span>';

    const payload = new URLSearchParams();
    payload.append('test_email', testEmail);
    if (csrfField) {
        payload.append('<?= csrf_token() ?>', csrfField.value);
    }

    fetch('<?= base_url('admin/messagerie/settings/test-smtp') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: payload.toString()
    })
    .then(response => response.json())
    .then(data => {
        alert(data.message || (data.success ? 'Test SMTP réussi.' : 'Test SMTP échoué.'));
    })
    .catch(() => {
        alert('Erreur lors du test SMTP.');
    })
    .finally(() => {
        button.disabled = false;
        button.innerHTML = originalLabel;
    });
}

document.querySelectorAll('.notification .delete').forEach(function(btn) {
    btn.addEventListener('click', function() {
        const notice = btn.closest('.notification');
        if (notice) {
            notice.remove();
        }
    });
});
</script>

<?= $this->endSection() ?>
