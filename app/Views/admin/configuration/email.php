<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .mail-shell{display:flex;flex-direction:column;gap:1.35rem;margin-bottom:2rem}.mail-hero{background:linear-gradient(135deg,#7a2f2f 0%,#b34a3c 58%,#e28a57 100%);border-radius:18px;box-shadow:0 18px 42px rgba(122,47,47,.26);color:#fff;padding:1.95rem 2.1rem 1.6rem}.mail-hero .eyebrow{font-size:.68rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;opacity:.78;margin-bottom:.5rem}.mail-hero .htitle{font-size:1.75rem;font-weight:800;line-height:1.25;margin:0 0 .45rem;color:#fff}.mail-hero .hsubtitle{font-size:.88rem;line-height:1.6;margin:0;color:rgba(255,255,255,.9)}.mail-card{background:#fff;border-radius:14px;box-shadow:0 2px 14px rgba(0,0,0,.06);overflow:hidden}.mail-card-h{padding:.9rem 1.2rem;border-bottom:1px solid #f1f1f1;background:#fff8f5;font-size:.92rem;font-weight:700;color:#363636}.mail-card-b{padding:1.2rem}.label{font-size:.74rem;text-transform:uppercase;letter-spacing:.04em;color:#6d6d6d}.input,.select select,.textarea{border-radius:8px}.btn-main{background:linear-gradient(135deg,#7a2f2f,#b34a3c);color:#fff;border:none;border-radius:8px;font-weight:700}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $provider = old('provider', $settings['provider'] ?? 'custom'); ?>
<div class="mail-shell">
    <nav class="breadcrumb" aria-label="breadcrumbs"><ul><li><a href="<?= base_url('admin/configuration') ?>">Configuration</a></li><li class="is-active"><a href="#" aria-current="page">Email</a></li></ul></nav>
    <section class="mail-hero"><p class="eyebrow"><i class="fas fa-envelope" style="margin-right:6px;"></i>Messagerie sortante</p><h1 class="htitle">Configuration Email</h1><p class="hsubtitle">Paramétrez l’expédition institutionnelle et les accès SMTP pour les notifications, reçus, alertes et relances automatiques.</p></section>
    <?php if (session()->getFlashdata('success')): ?><div class="notification is-success is-light"><button class="delete"></button><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?><div class="notification is-danger is-light"><button class="delete"></button><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>
    <div class="columns is-variable is-4">
        <div class="column is-8">
            <div class="mail-card"><div class="mail-card-h">Transport SMTP</div><div class="mail-card-b">
                <form action="<?= base_url('admin/configuration/save-email') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="field"><label class="label">Fournisseur *</label><div class="select is-fullwidth"><select name="provider" id="provider-select" required><option value="">Sélectionner</option><?php foreach (($providers ?? []) as $key => $item): ?><option value="<?= esc($key) ?>" <?= $provider === $key ? 'selected' : '' ?>><?= esc($item['name']) ?></option><?php endforeach; ?></select></div></div>
                    <div class="columns is-variable is-3">
                        <div class="column is-6"><div class="field"><label class="label">Email d'expédition *</label><input class="input" type="email" name="from_email" value="<?= old('from_email', $settings['from_email'] ?? 'info@artistik.cm') ?>" required></div></div>
                        <div class="column is-6"><div class="field"><label class="label">Nom d'expédition *</label><input class="input" type="text" name="from_name" value="<?= old('from_name', $settings['from_name'] ?? 'KISSAI SCHOOL') ?>" required></div></div>
                    </div>
                    <div class="columns is-variable is-3">
                        <div class="column is-6"><div class="field"><label class="label">Serveur SMTP *</label><input class="input" type="text" name="smtp_host" value="<?= old('smtp_host', $settings['smtp_host'] ?? 'mail.smpc.cm') ?>" required></div></div>
                        <div class="column is-3"><div class="field"><label class="label">Port *</label><input class="input" type="number" name="smtp_port" value="<?= old('smtp_port', $settings['smtp_port'] ?? '587') ?>" required></div></div>
                        <div class="column is-3"><div class="field"><label class="label">Chiffrement</label><div class="select is-fullwidth"><select name="smtp_crypto"><option value="tls" <?= old('smtp_crypto', $settings['smtp_crypto'] ?? 'tls') === 'tls' ? 'selected' : '' ?>>TLS</option><option value="ssl" <?= old('smtp_crypto', $settings['smtp_crypto'] ?? '') === 'ssl' ? 'selected' : '' ?>>SSL</option><option value="" <?= old('smtp_crypto', $settings['smtp_crypto'] ?? '') === '' ? 'selected' : '' ?>>Aucun</option></select></div></div></div>
                    </div>
                    <div class="columns is-variable is-3">
                        <div class="column is-6"><div class="field"><label class="label">Nom d'utilisateur SMTP *</label><input class="input" type="text" name="smtp_user" value="<?= old('smtp_user', $settings['smtp_user'] ?? 'tank@smpc.cm') ?>" required></div></div>
                        <div class="column is-6"><div class="field"><label class="label">Mot de passe SMTP *</label><input class="input" type="text" name="smtp_pass" value="<?= old('smtp_pass', $settings['smtp_pass'] ?? 'Bateau@123') ?>" required></div></div>
                    </div>
                    <div class="buttons mt-4 mb-0"><button type="submit" class="button btn-main"><span class="icon is-small"><i class="fas fa-save"></i></span><span>Sauvegarder</span></button><button type="button" class="button is-info" onclick="testEmail(event)"><span class="icon is-small"><i class="fas fa-paper-plane"></i></span><span>Tester</span></button><a href="<?= base_url('admin/configuration') ?>" class="button is-light">Retour</a></div>
                </form>
            </div></div>
        </div>
        <div class="column is-4">
            <div class="mail-card"><div class="mail-card-h">Référence active</div><div class="mail-card-b content"><p><strong>Serveur:</strong> <?= esc($settings['smtp_host'] ?? 'mail.smpc.cm') ?></p><p><strong>Port:</strong> <?= esc($settings['smtp_port'] ?? '587') ?></p><p><strong>Compte SMTP:</strong> <?= esc($settings['smtp_user'] ?? 'tank@smpc.cm') ?></p><p><strong>Adresse From:</strong> <?= esc($settings['from_email'] ?? 'info@artistik.cm') ?></p><div class="field mt-4"><label class="label">Email de test</label><input class="input" type="email" id="test-email" placeholder="destinataire@example.com"></div><button class="button is-info is-fullwidth" onclick="testEmail(event)">Envoyer un test</button></div></div>
        </div>
    </div>
</div>
<script>
function testEmail(evt){const email=document.getElementById('test-email').value;if(!email){alert('Veuillez saisir une adresse email de test');return;}const btn=evt&&evt.target?evt.target:null;const original=btn?btn.innerHTML:'';if(btn){btn.disabled=true;btn.innerHTML='Test en cours...';}fetch('<?= base_url('admin/configuration/test-email') ?>',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded','X-Requested-With':'XMLHttpRequest'},body:'test_email='+encodeURIComponent(email)+'&<?= csrf_token() ?>=<?= csrf_hash() ?>'}).then(r=>r.json()).then(data=>alert(data.message|| (data.success?'Test réussi':'Échec du test'))).catch(()=>alert('Erreur lors du test')).finally(()=>{if(btn){btn.disabled=false;btn.innerHTML=original;}})}
document.querySelectorAll('.notification .delete').forEach(btn=>btn.addEventListener('click',()=>btn.closest('.notification').remove()));
</script>
<?= $this->endSection() ?>