<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .perm-shell { display:flex; flex-direction:column; gap:1.35rem; margin-bottom:2rem; }
    .perm-hero { background:linear-gradient(135deg,#2d1e5f 0%,#5a189a 60%,#7b2cbf 100%); border-radius:18px; box-shadow:0 18px 44px rgba(45,30,95,.24); color:#fff; padding:1.9rem 2.1rem 1.6rem; }
    .perm-hero .eyebrow { font-size:.68rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; opacity:.78; margin-bottom:.55rem; }
    .perm-hero .htitle { font-size:1.8rem; font-weight:800; margin:0 0 .45rem; color:#fff; }
    .perm-hero .hsubtitle { font-size:.9rem; line-height:1.6; color:rgba(255,255,255,.88); max-width:44rem; }
    .pane { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; }
    .pane-hd { padding:1rem 1.2rem; border-bottom:1px solid #edf1f4; background:#fbf8ff; font-size:.94rem; font-weight:700; color:#2f3542; }
    .pane-bd { padding:1.2rem; }
    .group-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:1rem; }
    @media(max-width:760px){ .group-grid { grid-template-columns:1fr; } }
    .perm-box { border:1px solid #eee9fb; border-radius:12px; padding:1rem; background:#fcfbff; }
    .perm-box h4 { font-size:.95rem; font-weight:700; margin-bottom:.7rem; color:#4b267b; }
    .perm-box label { display:block; font-size:.84rem; margin-bottom:.5rem; }
    .quick-actions { display:flex; flex-wrap:wrap; gap:.55rem; margin-bottom:.75rem; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$currentPermissions = !empty($role['permissions']) ? (is_string($role['permissions']) ? (json_decode($role['permissions'], true) ?: []) : $role['permissions']) : [];
$permissionGroups = $availablePermissions ?? [
    'Economat' => ['economat.view' => 'Voir les paiements', 'economat.create' => 'Créer des paiements', 'economat.edit' => 'Modifier les paiements', 'economat.delete' => 'Supprimer les paiements'],
    'Scolarite' => ['scolarite.view' => 'Voir les étudiants', 'scolarite.create' => 'Créer des étudiants', 'scolarite.edit' => 'Modifier les étudiants', 'scolarite.delete' => 'Supprimer les étudiants'],
    'Etudes' => ['etudes.view' => 'Voir les classes', 'etudes.create' => 'Créer des classes', 'etudes.edit' => 'Modifier les classes', 'etudes.delete' => 'Supprimer les classes'],
    'Examens' => ['examens.view' => 'Voir les examens', 'examens.create' => 'Créer des examens', 'examens.edit' => 'Modifier les examens', 'examens.delete' => 'Supprimer les examens'],
    'Enseignants' => ['enseignants.view' => 'Voir les enseignants', 'enseignants.create' => 'Créer des enseignants', 'enseignants.edit' => 'Modifier les enseignants', 'enseignants.delete' => 'Supprimer les enseignants'],
    'Bibliotheque' => ['bibliotheque.view' => 'Voir les livres', 'bibliotheque.create' => 'Créer des livres', 'bibliotheque.edit' => 'Modifier les livres', 'bibliotheque.delete' => 'Supprimer les livres'],
    'Messagerie' => ['messagerie.view' => 'Voir les messages', 'messagerie.send' => 'Envoyer des messages', 'messagerie.templates' => 'Gérer les templates', 'messagerie.settings' => 'Configurer la messagerie'],
    'Securite' => ['securite.view' => 'Voir le module sécurité', 'securite.users' => 'Gérer les utilisateurs', 'securite.roles' => 'Gérer les rôles', 'securite.permissions' => 'Gérer les permissions', 'securite.audit' => 'Voir les logs d\'audit'],
    'Configuration' => ['configuration.view' => 'Voir la configuration', 'configuration.edit' => 'Modifier la configuration'],
];
?>
<div class="perm-shell">
    <section class="perm-hero">
        <div class="columns is-vcentered is-variable is-6">
            <div class="column is-8-desktop">
                <p class="eyebrow"><i class="fas fa-key" style="margin-right:6px;"></i>Matrice d’accès du rôle</p>
                <h1 class="htitle"><?= esc($role['name']) ?></h1>
                <p class="hsubtitle">Ajustez le périmètre des accès attribués à ce rôle pour refléter précisément sa mission dans l’organisation.</p>
            </div>
            <div class="column is-4 has-text-right-desktop"><a href="<?= base_url('admin/securite/roles/' . $role['id']) ?>" class="button is-light">Retour fiche</a></div>
        </div>
    </section>
    <div class="pane">
        <div class="pane-hd">Permissions par module</div>
        <div class="pane-bd">
            <form action="<?= base_url('admin/securite/roles/' . $role['id'] . '/permissions') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="quick-actions">
                    <button type="button" class="button is-small is-light" onclick="toggleAllPermissions(true)">Tout cocher</button>
                    <button type="button" class="button is-small is-light" onclick="toggleAllPermissions(false)">Tout décocher</button>
                    <button type="button" class="button is-small is-light" onclick="applyProfile('pedagogique')">Profil pédagogique</button>
                    <button type="button" class="button is-small is-light" onclick="applyProfile('administratif')">Profil administratif</button>
                </div>
                <div class="group-grid">
                    <?php foreach ($permissionGroups as $group => $items): ?>
                        <div class="perm-box">
                            <h4><?= esc($group) ?></h4>
                            <?php foreach ($items as $value => $label): ?>
                                <label class="checkbox"><input type="checkbox" name="permissions[]" value="<?= esc($value) ?>" data-perm="<?= esc($value) ?>" <?= in_array($value, $currentPermissions, true) ? 'checked' : '' ?>> <?= esc($label) ?></label>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="field is-grouped mt-4">
                    <div class="control"><button type="submit" class="button is-primary">Enregistrer</button></div>
                    <div class="control"><a href="<?= base_url('admin/securite/roles/' . $role['id']) ?>" class="button is-light">Annuler</a></div>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function toggleAllPermissions(checked) {
    document.querySelectorAll('input[name="permissions[]"]').forEach(function (el) {
        el.checked = checked;
    });
}

function applyProfile(profile) {
    const pedagogique = ['scolarite.', 'etudes.', 'examens.', 'enseignants.'];
    const administratif = ['securite.', 'configuration.', 'economat.', 'messagerie.', 'bibliotheque.', 'statistiques.'];
    const allowed = profile === 'pedagogique' ? pedagogique : administratif;

    document.querySelectorAll('input[name="permissions[]"]').forEach(function (el) {
        const key = (el.dataset.perm || '').toLowerCase();
        el.checked = allowed.some(function (prefix) {
            return key.startsWith(prefix);
        });
    });
}
</script>
<?= $this->endSection() ?>




