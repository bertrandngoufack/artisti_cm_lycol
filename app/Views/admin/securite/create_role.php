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
    .compliance-note { border:1px solid #e8eef5; background:#f7fbff; border-radius:12px; padding:.9rem 1rem; margin-bottom:1rem; }
    .quick-actions { display:flex; flex-wrap:wrap; gap:.55rem; margin-bottom:.75rem; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$errors = session()->getFlashdata('errors') ?? [];
$currentPermissions = old('permissions', []);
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
<div class="role-form-shell">
    <section class="role-form-hero">
        <div class="columns is-vcentered is-variable is-6">
            <div class="column is-8-desktop">
                <p class="eyebrow"><i class="fas fa-user-tag" style="margin-right:6px;"></i>Création de rôle</p>
                <h1 class="htitle"><?= esc($title) ?></h1>
                <p class="hsubtitle">Définissez un rôle fonctionnel clair, documenté et prêt à être attribué aux utilisateurs du système.</p>
            </div>
            <div class="column is-4 has-text-right-desktop"><a href="<?= base_url('admin/securite/roles') ?>" class="button is-light">Retour liste</a></div>
        </div>
    </section>

    <div class="pane">
        <div class="pane-hd">Paramètres du rôle</div>
        <div class="pane-bd">
            <?php if (!empty($errors)): ?><div class="notification is-danger"><button class="delete"></button><ul><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
            <form action="<?= base_url('admin/securite/roles/store') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="compliance-note">
                    <strong>Conformité institutionnelle</strong><br>
                    Les rôles doivent respecter la séparation des responsabilités administratives et la traçabilité des actions, conformément aux exigences de gouvernance des établissements scolaires.
                </div>
                <div class="columns is-multiline">
                    <div class="column is-5"><div class="field"><label class="label">Nom du rôle</label><div class="control"><input class="input" type="text" name="name" value="<?= old('name') ?>" required></div></div></div>
                    <div class="column is-7"><div class="field"><label class="label">Description</label><div class="control"><textarea class="textarea" name="description" required><?= old('description') ?></textarea></div></div></div>
                    <div class="column is-12">
                        <div class="field">
                            <label class="label">Permissions</label>
                            <div class="quick-actions">
                                <button type="button" class="button is-small is-light" onclick="toggleAllPermissions(true)">Tout cocher</button>
                                <button type="button" class="button is-small is-light" onclick="toggleAllPermissions(false)">Tout décocher</button>
                            </div>
                            <div class="group-grid">
                                <?php foreach ($permissionGroups as $group => $items): ?>
                                    <div class="perm-box">
                                        <h4><?= esc($group) ?></h4>
                                        <?php foreach ($items as $value => $label): ?>
                                            <label class="checkbox"><input type="checkbox" name="permissions[]" value="<?= esc($value) ?>" <?= in_array($value, $currentPermissions, true) ? 'checked' : '' ?>> <?= esc($label) ?></label>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="field is-grouped mt-4">
                    <div class="control"><button type="submit" class="button is-primary">Créer le rôle</button></div>
                    <div class="control"><a href="<?= base_url('admin/securite/roles') ?>" class="button is-light">Annuler</a></div>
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
</script>
<?= $this->endSection() ?>




