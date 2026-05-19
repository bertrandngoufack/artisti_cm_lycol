<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .sec-edit-shell { display:flex; flex-direction:column; gap:1.35rem; margin-bottom:2rem; }
    .sec-edit-hero { background:linear-gradient(135deg,#1f2937 0%,#334155 58%,#475569 100%); border-radius:18px; box-shadow:0 18px 44px rgba(31,41,55,.24); color:#fff; padding:1.9rem 2.1rem 1.6rem; }
    .sec-edit-hero .eyebrow { font-size:.68rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; opacity:.78; margin-bottom:.55rem; }
    .sec-edit-hero .htitle { font-size:1.8rem; font-weight:800; margin:0 0 .45rem; color:#fff; }
    .sec-edit-hero .hsubtitle { font-size:.9rem; line-height:1.6; color:rgba(255,255,255,.88); max-width:44rem; }
    .sec-pane { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; }
    .sec-pane-hd { padding:1rem 1.2rem; border-bottom:1px solid #edf1f4; background:#f8fbfd; font-size:.94rem; font-weight:700; color:#2f3542; }
    .sec-pane-bd { padding:1.2rem; }
    .label { font-size:.74rem; text-transform:uppercase; letter-spacing:.04em; color:#657284; }
    .input,.select select { border-radius:8px; }
    .choice-line { display:flex; gap:1rem; flex-wrap:wrap; align-items:center; min-height:40px; }
    .stat-chip { display:inline-flex; align-items:center; gap:.3rem; padding:.22rem .58rem; border-radius:18px; font-size:.72rem; font-weight:700; background:#eef6ff; color:#275dad; border:1px solid #c7dcfb; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<div class="sec-edit-shell">
    <section class="sec-edit-hero">
        <div class="columns is-vcentered is-variable is-6">
            <div class="column is-8-desktop">
                <p class="eyebrow"><i class="fas fa-user-edit" style="margin-right:6px;"></i>Mise à jour de compte</p>
                <h1 class="htitle"><?= esc($title) ?></h1>
                <p class="hsubtitle">Mettez à jour les informations opérationnelles du compte, son affectation de rôle et son état d’activation sans exposer de champs non supportés par le backend.</p>
            </div>
            <div class="column is-4 has-text-right-desktop">
                <a href="<?= base_url('admin/securite/users/' . $user['id']) ?>" class="button is-light"><span class="icon is-small"><i class="fas fa-arrow-left"></i></span><span>Retour fiche</span></a>
            </div>
        </div>
    </section>

    <div class="columns is-variable is-5">
        <div class="column is-8-desktop">
            <div class="sec-pane">
                <div class="sec-pane-hd">Modification du compte</div>
                <div class="sec-pane-bd">
                    <?php if (!empty($errors)): ?><div class="notification is-danger"><button class="delete"></button><ul><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
                    <form action="<?= base_url('admin/securite/users/' . $user['id'] . '/update') ?>" method="POST">
                        <?= csrf_field() ?>
                        <div class="columns is-multiline">
                            <div class="column is-6"><div class="field"><label class="label">Nom d'utilisateur</label><div class="control"><input class="input" type="text" name="username" value="<?= old('username', $user['username']) ?>" required></div></div></div>
                            <div class="column is-6"><div class="field"><label class="label">Email</label><div class="control"><input class="input" type="email" name="email" value="<?= old('email', $user['email']) ?>" required></div></div></div>
                            <div class="column is-6"><div class="field"><label class="label">Prénom</label><div class="control"><input class="input" type="text" name="first_name" value="<?= old('first_name', $user['first_name']) ?>" required></div></div></div>
                            <div class="column is-6"><div class="field"><label class="label">Nom</label><div class="control"><input class="input" type="text" name="last_name" value="<?= old('last_name', $user['last_name']) ?>" required></div></div></div>
                            <div class="column is-6"><div class="field"><label class="label">Rôle</label><div class="control"><div class="select is-fullwidth"><select name="role_id" required><option value="">Sélectionner un rôle</option><?php foreach ($roles as $role): ?><option value="<?= $role['id'] ?>" <?= old('role_id', $user['role_id']) == $role['id'] ? 'selected' : '' ?>><?= esc($role['name']) ?> - <?= esc($role['description']) ?></option><?php endforeach; ?></select></div></div></div></div>
                            <div class="column is-6"><div class="field"><label class="label">Nouveau mot de passe</label><div class="control"><input class="input" type="password" name="password" minlength="6"></div></div></div>
                            <div class="column is-6"><div class="field"><label class="label">Statut</label><div class="control choice-line"><label class="radio"><input type="radio" name="is_active" value="1" <?= old('is_active', (string) $user['is_active']) === '1' ? 'checked' : '' ?>> Actif</label><label class="radio"><input type="radio" name="is_active" value="0" <?= old('is_active', (string) $user['is_active']) === '0' ? 'checked' : '' ?>> Inactif</label></div></div></div>
                        </div>
                        <div class="field is-grouped mt-4">
                            <div class="control"><button type="submit" class="button is-primary"><span class="icon is-small"><i class="fas fa-save"></i></span><span>Mettre à jour</span></button></div>
                            <div class="control"><a href="<?= base_url('admin/securite/users/' . $user['id']) ?>" class="button is-light">Annuler</a></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="column is-4-desktop">
            <div class="sec-pane">
                <div class="sec-pane-hd">Synthèse</div>
                <div class="sec-pane-bd">
                    <p><span class="stat-chip">ID <?= (int) $user['id'] ?></span></p>
                    <p><strong>Rôle actuel:</strong><br><?= esc($user['role_name'] ?? 'Non assigné') ?></p>
                    <p><strong>Dernière connexion:</strong><br><?= !empty($user['last_login']) ? date('d/m/Y H:i', strtotime($user['last_login'])) : 'Jamais' ?></p>
                    <p><strong>Créé le:</strong><br><?= !empty($user['created_at']) ? date('d/m/Y H:i', strtotime($user['created_at'])) : '—' ?></p>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>




