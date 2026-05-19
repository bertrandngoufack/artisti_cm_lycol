<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .role-form-shell { display:flex; flex-direction:column; gap:1.35rem; margin-bottom:2rem; }
    .role-form-hero { background:linear-gradient(135deg,#2d1e5f 0%,#5a189a 60%,#7b2cbf 100%); border-radius:18px; box-shadow:0 18px 44px rgba(45,30,95,.24); color:#fff; padding:1.9rem 2.1rem 1.6rem; }
    .role-form-hero .eyebrow { font-size:.68rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; opacity:.78; margin-bottom:.55rem; }
    .role-form-hero .htitle { font-size:1.8rem; font-weight:800; margin:0 0 .45rem; color:#fff; }
    .role-form-hero .hsubtitle { font-size:.9rem; line-height:1.6; color:rgba(255,255,255,.88); max-width:44rem; }
    .pane { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; }
    .pane-hd { padding:1rem 1.2rem; border-bottom:1px solid #edf1f4; background:#fbf8ff; font-size:.94rem; font-weight:700; color:#2f3542; }
    .pane-bd { padding:1.2rem; }
    .label { font-size:.74rem; text-transform:uppercase; letter-spacing:.04em; color:#657284; }
    .input,.textarea { border-radius:8px; }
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
$errors = session()->getFlashdata('errors') ?? [];
$currentPermissions = [];
if (!empty($role['permissions'])) {
    $currentPermissions = is_string($role['permissions']) ? (json_decode($role['permissions'], true) ?: []) : $role['permissions'];
}
$permissionGroups = $availablePermissions ?? [
    'Economat' => ['economat.view' => 'Voir les paiements', 'economat.create' => 'Creer des paiements', 'economat.edit' => 'Modifier les paiements', 'economat.delete' => 'Supprimer les paiements'],
    'Scolarite' => ['scolarite.view' => 'Voir les etudiants', 'scolarite.create' => 'Creer des etudiants', 'scolarite.edit' => 'Modifier les etudiants', 'scolarite.delete' => 'Supprimer les etudiants'],
    'Etudes' => ['etudes.view' => 'Voir les classes', 'etudes.create' => 'Creer des classes', 'etudes.edit' => 'Modifier les classes', 'etudes.delete' => 'Supprimer les classes'],
    'Examens' => ['examens.view' => 'Voir les examens', 'examens.create' => 'Creer des examens', 'examens.edit' => 'Modifier les examens', 'examens.delete' => 'Supprimer les examens'],
    'Enseignants' => ['enseignants.view' => 'Voir les enseignants', 'enseignants.create' => 'Creer des enseignants', 'enseignants.edit' => 'Modifier les enseignants', 'enseignants.delete' => 'Supprimer les enseignants'],
    'Bibliotheque' => ['bibliotheque.view' => 'Voir les livres', 'bibliotheque.create' => 'Creer des livres', 'bibliotheque.edit' => 'Modifier les livres', 'bibliotheque.delete' => 'Supprimer les livres'],
    'Messagerie' => ['messagerie.view' => 'Voir les messages', 'messagerie.send' => 'Envoyer des messages', 'messagerie.templates' => 'Gerer les templates', 'messagerie.settings' => 'Configurer la messagerie'],
    'Securite' => ['securite.view' => 'Voir le module securite', 'securite.users' => 'Gerer les utilisateurs', 'securite.roles' => 'Gerer les roles', 'securite.permissions' => 'Gerer les permissions', 'securite.audit' => 'Voir les logs d audit'],
    'Configuration' => ['configuration.view' => 'Voir la configuration', 'configuration.edit' => 'Modifier la configuration'],
];
?>
<div class="role-form-shell">
    <section class="role-form-hero">
        <div class="columns is-vcentered is-variable is-6">
            <div class="column is-8-desktop">
                <p class="eyebrow"><i class="fas fa-user-shield" style="margin-right:6px;"></i>Mise a jour de role</p>
                <h1 class="htitle"><?= esc($title) ?></h1>
                <p class="hsubtitle">Ajustez la definition du role et sa matrice d acces tout en conservant une structure coherente pour les affectations existantes.</p>
            </div>
            <div class="column is-4 has-text-right-desktop"><a href="<?= base_url('admin/securite/roles/' . $role['id']) ?>" class="button is-light">Retour fiche</a></div>
        </div>
    </section>

    <div class="pane">
        <div class="pane-hd">Parametres du role</div>
        <div class="pane-bd">
            <?php if (!empty($errors)): ?>
                <div class="notification is-danger"><button class="delete"></button><ul><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul></div>
            <?php endif; ?>
            <form action="<?= base_url('admin/securite/roles/' . $role['id'] . '/update') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="columns is-multiline">
                    <div class="column is-5"><div class="field"><label class="label">Nom du role</label><div class="control"><input class="input" type="text" name="name" value="<?= old('name', $role['name']) ?>" required></div></div></div>
                    <div class="column is-7"><div class="field"><label class="label">Description</label><div class="control"><textarea class="textarea" name="description" required><?= old('description', $role['description']) ?></textarea></div></div></div>
                    <div class="column is-12">
                        <div class="field">
                            <label class="label">Permissions</label>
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
                        </div>
                    </div>
                </div>
                <div class="field is-grouped mt-4">
                    <div class="control"><button type="submit" class="button is-primary">Mettre a jour</button></div>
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
