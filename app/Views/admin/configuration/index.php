<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .cfg-shell{display:flex;flex-direction:column;gap:1.5rem;margin-bottom:2rem}
    .cfg-hero{background:linear-gradient(135deg,#1f4b6e 0%,#2f6f8f 55%,#4ba3c7 100%);border-radius:18px;box-shadow:0 18px 44px rgba(31,75,110,.28);color:#fff;padding:2rem 2.2rem 1.7rem;position:relative;overflow:hidden}
    .cfg-hero::before{content:'';position:absolute;top:-80px;right:-60px;width:300px;height:300px;border-radius:50%;background:rgba(255,255,255,.06)}
    .cfg-hero::after{content:'';position:absolute;bottom:-90px;left:-40px;width:240px;height:240px;border-radius:50%;background:rgba(255,255,255,.04)}
    .cfg-hero .eyebrow{font-size:.68rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;opacity:.78;margin-bottom:.55rem}
    .cfg-hero .htitle{font-size:1.85rem;font-weight:800;line-height:1.2;margin:0 0 .45rem;color:#fff}
    .cfg-hero .hsubtitle{font-size:.88rem;line-height:1.65;margin:0;color:rgba(255,255,255,.9);max-width:48rem}
    .hero-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:.7rem}
    .hero-cell{background:rgba(255,255,255,.12);border-radius:10px;padding:.9rem .8rem;text-align:center}
    .hero-cell .v{font-size:1.65rem;font-weight:800;line-height:1;color:#fff}
    .hero-cell .l{font-size:.68rem;opacity:.78;text-transform:uppercase;letter-spacing:.06em;margin-top:.2rem}
    .cfg-card{background:#fff;border-radius:14px;box-shadow:0 2px 14px rgba(0,0,0,.06);overflow:hidden}
    .cfg-card-h{padding:.95rem 1.25rem;border-bottom:1px solid #f1f1f1;background:#f7fbfe;display:flex;justify-content:space-between;align-items:center}
    .cfg-card-t{font-size:.93rem;font-weight:700;color:#363636;display:flex;align-items:center;gap:.55rem}
    .cfg-card-t .b{width:30px;height:30px;border-radius:8px;background:linear-gradient(135deg,#1f4b6e,#4ba3c7);display:flex;align-items:center;justify-content:center;color:#fff;font-size:.78rem}
    .cfg-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:1rem}
    @media(max-width:1023px){.cfg-grid{grid-template-columns:repeat(2,minmax(0,1fr));}}
    @media(max-width:680px){.cfg-grid{grid-template-columns:1fr;}}
    .mod{background:#fff;border:1px solid #edf2f6;border-radius:14px;padding:1.2rem;box-shadow:0 8px 20px rgba(20,30,40,.05);display:flex;flex-direction:column;gap:.85rem;min-height:220px}
    .mod .iconbox{width:50px;height:50px;border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.2rem}
    .i-license{background:linear-gradient(135deg,#7d4e00,#f39c12)}
    .i-general{background:linear-gradient(135deg,#1f4b6e,#4ba3c7)}
    .i-appearance{background:linear-gradient(135deg,#6b2f74,#c06ad9)}
    .i-email{background:linear-gradient(135deg,#a23d2d,#ef8354)}
    .i-sms{background:linear-gradient(135deg,#805b10,#f6c453)}
    .i-whatsapp{background:linear-gradient(135deg,#157347,#2bb673)}
    .i-diagnostics{background:linear-gradient(135deg,#36454f,#6c7a89)}
    .i-backup{background:linear-gradient(135deg,#1d3557,#457b9d)}
    .i-logs{background:linear-gradient(135deg,#3d405b,#6d597a)}
    .mod h3{font-size:1rem;font-weight:700;color:#17212b;margin:0}
    .mod p{font-size:.82rem;color:#6f7780;line-height:1.55;margin:0}
    .stats-row{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:1rem}
    @media(max-width:900px){.stats-row{grid-template-columns:repeat(2,minmax(0,1fr));}}
    @media(max-width:560px){.stats-row{grid-template-columns:1fr;}}
    .stat{background:#fff;border-radius:12px;border:1px solid #edf1f5;padding:1rem;text-align:center}
    .stat .v{font-size:1.7rem;font-weight:800;color:#1f4b6e;line-height:1}
    .stat .l{font-size:.7rem;text-transform:uppercase;letter-spacing:.06em;color:#78838d;margin-top:.25rem}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $licenseType = strtoupper($license['license_type'] ?? 'TRIAL'); ?>
<div class="cfg-shell">
    <section class="cfg-hero">
        <div class="columns is-vcentered is-variable is-6">
            <div class="column is-8">
                <p class="eyebrow"><i class="fas fa-cogs" style="margin-right:6px;"></i>Administration centrale</p>
                <h1 class="htitle">Configuration du Système</h1>
                <p class="hsubtitle">Pilotage des paramètres institutionnels, apparence, communications, licence et maintenance dans une interface structurée pour une exploitation scolaire fiable.</p>
                <div class="tags mt-4 mb-0">
                    <span class="tag is-medium"><i class="fas fa-key" style="margin-right:5px;"></i>Licence <?= esc($licenseType) ?></span>
                    <span class="tag is-medium"><i class="fas fa-clock" style="margin-right:5px;"></i>Dernière vérification <?= date('H:i') ?></span>
                </div>
            </div>
            <div class="column is-4">
                <div class="hero-grid">
                    <div class="hero-cell"><div class="v"><?= number_format((int)($system_stats['students'] ?? 0)) ?></div><div class="l">Élèves</div></div>
                    <div class="hero-cell"><div class="v"><?= number_format((int)($system_stats['teachers'] ?? 0)) ?></div><div class="l">Enseignants</div></div>
                    <div class="hero-cell"><div class="v"><?= number_format((int)($system_stats['classes'] ?? 0)) ?></div><div class="l">Classes</div></div>
                    <div class="hero-cell"><div class="v"><?= number_format((int)($system_stats['users'] ?? 0)) ?></div><div class="l">Utilisateurs</div></div>
                </div>
            </div>
        </div>
    </section>

    <?php if ($license): ?>
    <div class="cfg-card">
        <div class="cfg-card-h"><div class="cfg-card-t"><span class="b"><i class="fas fa-key"></i></span>Licence Active</div><a href="<?= base_url('admin/configuration/license') ?>" class="button is-small is-light">Gérer</a></div>
        <div style="padding:1rem 1.25rem;">
            <div class="columns is-variable is-4 is-mobile is-multiline">
                <div class="column is-6-mobile is-3-tablet"><strong>Type</strong><br><span class="tag is-success is-light mt-1"><?= esc($licenseType) ?></span></div>
                <div class="column is-6-mobile is-3-tablet"><strong>Client</strong><br><span class="has-text-grey-dark"><?= esc($license['client_id']) ?></span></div>
                <div class="column is-6-mobile is-3-tablet"><strong>Clé</strong><br><span class="has-text-grey-dark"><?= esc(substr($license['license_key'], 0, 16)) ?>...</span></div>
                <div class="column is-6-mobile is-3-tablet"><strong>Expiration</strong><br><span class="has-text-grey-dark"><?= esc($license['expiry_date']) ?></span></div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="stats-row">
        <div class="stat"><div class="v"><?= esc($system_stats['disk_usage']['used'] ?? 'N/A') ?></div><div class="l">Disque utilisé</div></div>
        <div class="stat"><div class="v"><?= esc($system_stats['memory_usage']['usage'] ?? 'N/A') ?></div><div class="l">Mémoire courante</div></div>
        <div class="stat"><div class="v"><?= esc($system_stats['php_version'] ?? 'N/A') ?></div><div class="l">Version PHP</div></div>
        <div class="stat"><div class="v"><?= esc($system_stats['ci_version'] ?? 'N/A') ?></div><div class="l">Version CI</div></div>
    </div>

    <div class="cfg-grid">
        <div class="mod"><div class="iconbox i-license"><i class="fas fa-key"></i></div><h3>Licence</h3><p>Contrôle de la validité, activation définitive et lecture des informations contractuelles.</p><a href="<?= base_url('admin/configuration/license') ?>" class="button is-warning is-light">Ouvrir</a></div>
        <div class="mod"><div class="iconbox i-general"><i class="fas fa-sliders-h"></i></div><h3>Paramètres généraux</h3><p>Identité de l’établissement, année académique, devise, fuseau horaire et contacts officiels.</p><a href="<?= base_url('admin/configuration/general') ?>" class="button is-info is-light">Configurer</a></div>
        <div class="mod"><div class="iconbox i-appearance"><i class="fas fa-palette"></i></div><h3>Apparence</h3><p>Nom applicatif, logo, favicon, couleurs de marque et métadonnées de présentation.</p><a href="<?= base_url('admin/configuration/appearance') ?>" class="button is-link is-light">Configurer</a></div>
        <div class="mod"><div class="iconbox i-email"><i class="fas fa-envelope"></i></div><h3>Email</h3><p>Configuration SMTP et identité d’expédition pour les communications institutionnelles.</p><a href="<?= base_url('admin/configuration/email') ?>" class="button is-danger is-light">Configurer</a></div>
        <div class="mod"><div class="iconbox i-sms"><i class="fas fa-sms"></i></div><h3>SMS</h3><p>Paramétrage des fournisseurs SMS et des messages transactionnels à l’échelle établissement.</p><a href="<?= base_url('admin/configuration/sms') ?>" class="button is-warning is-light">Configurer</a></div>
        <div class="mod"><div class="iconbox i-whatsapp"><i class="fab fa-whatsapp"></i></div><h3>WhatsApp</h3><p>Intégration des canaux Business pour notifications, rappels et messages automatisés.</p><a href="<?= base_url('admin/configuration/whatsapp') ?>" class="button is-success is-light">Configurer</a></div>
        <div class="mod"><div class="iconbox i-diagnostics"><i class="fas fa-stethoscope"></i></div><h3>Diagnostics</h3><p>Contrôle de santé système, cache, licence, base de données et tests de performance.</p><a href="<?= base_url('admin/configuration/diagnostics') ?>" class="button is-dark is-light">Analyser</a></div>
        <div class="mod"><div class="iconbox i-backup"><i class="fas fa-database"></i></div><h3>Sauvegardes</h3><p>Inventaire des sauvegardes disponibles et génération d’un point de contrôle rapide.</p><a href="<?= base_url('admin/configuration/backup') ?>" class="button is-primary is-light">Consulter</a></div>
        <div class="mod"><div class="iconbox i-logs"><i class="fas fa-file-alt"></i></div><h3>Journaux</h3><p>Lecture des traces applicatives récentes pour support, audit et investigation rapide.</p><a href="<?= base_url('admin/configuration/logs') ?>" class="button is-light">Consulter</a></div>
    </div>

    <div class="buttons">
        <a href="<?= base_url('admin/configuration/diagnostics') ?>" class="button is-info"><span class="icon is-small"><i class="fas fa-stethoscope"></i></span><span>Diagnostics</span></a>
        <a href="<?= base_url('admin/configuration/backup') ?>" class="button is-warning"><span class="icon is-small"><i class="fas fa-download"></i></span><span>Sauvegardes</span></a>
        <a href="<?= base_url('admin/configuration/logs') ?>" class="button is-dark"><span class="icon is-small"><i class="fas fa-file-alt"></i></span><span>Logs</span></a>
        <button onclick="clearCache()" class="button is-danger"><span class="icon is-small"><i class="fas fa-broom"></i></span><span>Vider le cache</span></button>
    </div>
</div>

<script>
function clearCache() {
    if (!confirm('Êtes-vous sûr de vouloir vider le cache ?')) return;
    fetch('<?= base_url('admin/configuration/clear-cache') ?>', {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    }).then(response => response.json()).then(data => {
        alert(data.message || (data.success ? 'Cache vidé avec succès' : 'Erreur lors du vidage du cache'));
        if (data.success) location.reload();
    }).catch(() => alert('Erreur lors du vidage du cache'));
}
</script>
<?= $this->endSection() ?>