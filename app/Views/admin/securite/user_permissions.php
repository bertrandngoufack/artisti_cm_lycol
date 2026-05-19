<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .perm-shell { display:flex; flex-direction:column; gap:1.35rem; margin-bottom:2rem; }
    .perm-hero { background:linear-gradient(135deg,#0f172a 0%,#1e3a5f 58%,#2563eb 100%); border-radius:18px; box-shadow:0 18px 44px rgba(15,23,42,.24); color:#fff; padding:1.9rem 2.1rem 1.6rem; }
    .perm-hero .eyebrow { font-size:.68rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; opacity:.78; margin-bottom:.55rem; }
    .perm-hero .htitle { font-size:1.8rem; font-weight:800; margin:0 0 .45rem; color:#fff; }
    .perm-hero .hsubtitle { font-size:.9rem; line-height:1.6; color:rgba(255,255,255,.88); max-width:44rem; }
    .pane { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; }
    .pane-hd { padding:1rem 1.2rem; border-bottom:1px solid #edf1f4; background:#f8fbfd; font-size:.94rem; font-weight:700; color:#2f3542; }
    .pane-bd { padding:1.2rem; }
    .group-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:1rem; }
    @media(max-width:760px){ .group-grid { grid-template-columns:1fr; } }
    .perm-box { border:1px solid #e9eef3; border-radius:12px; padding:1rem; background:#fbfdff; }
    .perm-box h4 { font-size:.95rem; font-weight:700; margin-bottom:.7rem; color:#243447; }
    .perm-box label { display:block; font-size:.84rem; margin-bottom:.5rem; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$currentPermissions = [];
if (!empty($user['permissions'])) {
    $currentPermissions = is_string($user['permissions']) ? (json_decode($user['permissions'], true) ?: []) : $user['permissions'];
}
$permissionGroups = $availablePermissions ?? [];
?>
<div class="perm-shell">
    <section class="perm-hero">
        <div class="columns is-vcentered is-variable is-6">
            <div class="column is-8-desktop">
                <p class="eyebrow"><i class="fas fa-key" style="margin-right:6px;"></i>Surcharges de permissions</p>
                <h1 class="htitle"><?= esc($user['username']) ?></h1>
                <p class="hsubtitle">Définissez des permissions spécifiques à l’utilisateur pour compléter ou restreindre son rôle standard sur les modules critiques.</p>
            </div>
            <div class="column is-4 has-text-right-desktop">
                <a href="<?= base_url('admin/securite/users/' . $user['id']) ?>" class="button is-light">Retour fiche</a>
            </div>
        </div>
    </section>

    <div class="columns is-variable is-5">
        <div class="column is-4-desktop">
            <div class="pane">
                <div class="pane-hd">Profil utilisateur</div>
                <div class="pane-bd">
                    <p><strong>Nom:</strong><br><?= esc(trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''))) ?></p>
                    <p><strong>Email:</strong><br><?= esc($user['email']) ?></p>
                    <p><strong>Rôle:</strong><br><?= esc($user['role_name'] ?? 'Non assigné') ?></p>
                    <p><strong>Statut:</strong><br><?= !empty($user['is_active']) ? 'Actif' : 'Inactif' ?></p>
                </div>
            </div>
        </div>
        <div class="column is-8-desktop">
            <div class="pane">
                <div class="pane-hd">Matrice des permissions</div>
                <div class="pane-bd">
                    <form action="<?= base_url('admin/securite/users/' . $user['id'] . '/permissions') ?>" method="POST">
                        <?= csrf_field() ?>
                        <div class="group-grid">
                            <?php foreach ($permissionGroups as $group => $items): ?>
                                <div class="perm-box">
                                    <h4><?= esc(ucfirst((string) $group)) ?></h4>
                                    <?php foreach ($items as $value => $label): ?>
                                        <label class="checkbox"><input type="checkbox" name="permissions[]" value="<?= esc($value) ?>" <?= in_array($value, $currentPermissions, true) ? 'checked' : '' ?>> <?= esc($label) ?></label>
                                    <?php endforeach; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="field is-grouped mt-4">
                            <div class="control"><button type="submit" class="button is-primary"><span class="icon is-small"><i class="fas fa-save"></i></span><span>Enregistrer</span></button></div>
                            <div class="control"><a href="<?= base_url('admin/securite/users/' . $user['id']) ?>" class="button is-light">Annuler</a></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>




