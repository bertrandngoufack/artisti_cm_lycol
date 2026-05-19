<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .lic-shell{display:flex;flex-direction:column;gap:1.35rem;margin-bottom:2rem}.lic-hero{background:linear-gradient(135deg,#6f4a00 0%,#b67b11 58%,#f2b84b 100%);border-radius:18px;box-shadow:0 18px 42px rgba(111,74,0,.26);color:#fff;padding:1.95rem 2.1rem 1.6rem}.lic-hero .eyebrow{font-size:.68rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;opacity:.8;margin-bottom:.5rem}.lic-hero .htitle{font-size:1.75rem;font-weight:800;line-height:1.25;margin:0 0 .45rem;color:#fff}.lic-hero .hsubtitle{font-size:.88rem;line-height:1.6;margin:0;color:rgba(255,255,255,.92)}.lic-card{background:#fff;border-radius:14px;box-shadow:0 2px 14px rgba(0,0,0,.06);overflow:hidden}.lic-card-h{padding:.9rem 1.2rem;border-bottom:1px solid #f1f1f1;background:#fff9ef;font-size:.92rem;font-weight:700;color:#363636}.lic-card-b{padding:1.2rem}.metric{background:#fff;border:1px solid #edf1f5;border-radius:12px;padding:1rem;text-align:center}.metric .v{font-size:1.35rem;font-weight:800;color:#6f4a00}.metric .l{font-size:.72rem;text-transform:uppercase;letter-spacing:.05em;color:#75808a}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $hasLicense = isset($license) && $license; ?>
<?php $licenseType = strtoupper($license['license_type'] ?? 'AUCUNE'); ?>
<div class="lic-shell">
    <nav class="breadcrumb" aria-label="breadcrumbs"><ul><li><a href="<?= base_url('admin/configuration') ?>">Configuration</a></li><li class="is-active"><a href="#" aria-current="page">Licence</a></li></ul></nav>
    <section class="lic-hero"><p class="eyebrow"><i class="fas fa-key" style="margin-right:6px;"></i>Contrat logiciel</p><h1 class="htitle">Gestion de Licence</h1><p class="hsubtitle">Suivi de l’activation, du statut contractuel et de la validité opérationnelle de l’environnement LyCol Professional.</p></section>
    <?php if ($hasLicense): ?>
    <div class="columns is-variable is-4">
        <div class="column is-8">
            <div class="lic-card"><div class="lic-card-h">Licence courante</div><div class="lic-card-b">
                <div class="columns is-variable is-3 is-multiline">
                    <div class="column is-6"><strong>Clé</strong><br><code><?= esc($license['license_key']) ?></code></div>
                    <div class="column is-6"><strong>Client ID</strong><br><?= esc($license['client_id']) ?></div>
                    <div class="column is-4"><strong>Type</strong><br><span class="tag is-warning is-light mt-1"><?= esc($licenseType) ?></span></div>
                    <div class="column is-4"><strong>Statut</strong><br><span class="tag <?= ($license['status'] ?? '') === 'ACTIVE' ? 'is-success' : 'is-danger' ?> is-light mt-1"><?= esc($license['status'] ?? 'INCONNU') ?></span></div>
                    <div class="column is-4"><strong>Expiration</strong><br><?= esc($license['expiry_date'] ?? 'N/A') ?></div>
                    <div class="column is-6"><strong>Émise le</strong><br><?= !empty($license['issued_date']) ? esc(date('d/m/Y', strtotime($license['issued_date']))) : 'N/A' ?></div>
                    <div class="column is-6"><strong>Mise à jour</strong><br><?= !empty($license['updated_at']) ? esc(date('d/m/Y H:i', strtotime($license['updated_at']))) : 'N/A' ?></div>
                </div>
                <div class="buttons mt-5 mb-0"><button class="button is-info" onclick="checkLicenseValidity()"><span class="icon is-small"><i class="fas fa-check-circle"></i></span><span>Vérifier</span></button><?php if (($license['license_type'] ?? '') !== 'PERMANENT'): ?><button class="button is-success" onclick="activateDefinitiveLicense()"><span class="icon is-small"><i class="fas fa-crown"></i></span><span>Activer la licence définitive</span></button><?php endif; ?><button class="button is-light" onclick="showLicenseInfo()">Détails</button><a href="<?= base_url('admin/configuration') ?>" class="button is-light">Retour</a></div>
            </div></div>
        </div>
        <div class="column is-4">
            <div class="columns is-mobile is-multiline">
                <div class="column is-12"><div class="metric"><div class="v"><?= esc($licenseType) ?></div><div class="l">Type de licence</div></div></div>
                <div class="column is-12"><div class="metric"><div class="v"><?= esc(($license['status'] ?? 'INCONNU')) ?></div><div class="l">Statut</div></div></div>
                <div class="column is-12"><div class="metric"><div class="v"><?= ($license['expiry_date'] ?? '') === '2099-12-31' ? 'ILLIMITÉE' : esc($license['expiry_date'] ?? 'N/A') ?></div><div class="l">Validité</div></div></div>
            </div>
        </div>
    </div>
    <div class="lic-card"><div class="lic-card-h">Positionnement</div><div class="lic-card-b content"><?php if (($license['license_type'] ?? '') === 'PERMANENT'): ?><div class="notification is-success is-light"><p>Licence définitive active: pas d’expiration opérationnelle, environnement prêt pour un usage de production durable.</p></div><?php else: ?><div class="notification is-warning is-light"><p>Licence temporaire détectée: prévoir l’activation définitive pour sécuriser la continuité du service.</p></div><?php endif; ?></div></div>
    <?php else: ?>
    <div class="notification is-danger is-light"><strong>Aucune licence n’est configurée.</strong> Le système doit être activé avant exploitation complète.</div>
    <?php endif; ?>
</div>
<div class="modal" id="licenseInfoModal"><div class="modal-background" onclick="closeLicenseInfoModal()"></div><div class="modal-card"><header class="modal-card-head"><p class="modal-card-title">Détails de licence</p><button class="delete" aria-label="close" onclick="closeLicenseInfoModal()"></button></header><section class="modal-card-body"><div id="licenseInfoContent"></div></section><footer class="modal-card-foot"><button class="button" onclick="closeLicenseInfoModal()">Fermer</button></footer></div></div>
<script>
function checkLicenseValidity(){fetch('<?= base_url('admin/configuration/check-license') ?>',{method:'GET',headers:{'X-Requested-With':'XMLHttpRequest'}}).then(r=>r.json()).then(data=>showNotification(data.valid?'Licence valide et opérationnelle':'Licence invalide: '+(data.message||''),data.valid?'success':'danger')).catch(()=>showNotification('Erreur lors de la vérification','danger'));}
function activateDefinitiveLicense(){if(confirm('Voulez-vous activer une licence définitive ?')){window.location.href='<?= base_url('admin/configuration/activate-definitive-license') ?>';}}
function showLicenseInfo(){document.getElementById('licenseInfoModal').classList.add('is-active');document.getElementById('licenseInfoContent').innerHTML=`<div class="content"><p><strong>Clé:</strong> <?= $hasLicense ? esc($license['license_key']) : 'N/A' ?></p><p><strong>Client:</strong> <?= $hasLicense ? esc($license['client_id']) : 'N/A' ?></p><p><strong>Type:</strong> <?= $hasLicense ? esc($licenseType) : 'N/A' ?></p><p><strong>Statut:</strong> <?= $hasLicense ? esc($license['status']) : 'N/A' ?></p><p><strong>Expiration:</strong> <?= $hasLicense ? esc($license['expiry_date']) : 'N/A' ?></p><p><strong>PHP:</strong> <?= esc(PHP_VERSION) ?></p><p><strong>CodeIgniter:</strong> <?= esc(
CodeIgniter\CodeIgniter::CI_VERSION) ?></p></div>`;}
function closeLicenseInfoModal(){document.getElementById('licenseInfoModal').classList.remove('is-active');}
function showNotification(message,type){const notification=document.createElement('div');notification.className=`notification is-${type} is-light`;notification.style.position='fixed';notification.style.top='20px';notification.style.right='20px';notification.style.zIndex='9999';notification.innerHTML=`<button class="delete" onclick="this.parentElement.remove()"></button>${message}`;document.body.appendChild(notification);setTimeout(()=>notification.remove(),5000);}
</script>
<?= $this->endSection() ?>