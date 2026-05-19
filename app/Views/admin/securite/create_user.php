<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .sec-form-shell { display:flex; flex-direction:column; gap:1.35rem; margin-bottom:2rem; }
    .sec-form-hero { background:linear-gradient(135deg,#12344d 0%,#1d5c7a 55%,#2a7da0 100%); border-radius:18px; box-shadow:0 18px 44px rgba(18,52,77,.24); color:#fff; padding:1.9rem 2.1rem 1.6rem; }
    .sec-form-hero .eyebrow { font-size:.68rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; opacity:.78; margin-bottom:.55rem; }
    .sec-form-hero .htitle { font-size:1.8rem; font-weight:800; margin:0 0 .45rem; color:#fff; }
    .sec-form-hero .hsubtitle { font-size:.9rem; line-height:1.6; color:rgba(255,255,255,.88); max-width:44rem; }
    .sec-pane { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; }
    .sec-pane-hd { padding:1rem 1.2rem; border-bottom:1px solid #edf1f4; background:#f8fbfd; font-size:.94rem; font-weight:700; color:#2f3542; }
    .sec-pane-bd { padding:1.2rem; }
    .label { font-size:.74rem; text-transform:uppercase; letter-spacing:.04em; color:#657284; }
    .input,.select select { border-radius:8px; }
    .choice-line { display:flex; gap:1rem; flex-wrap:wrap; align-items:center; min-height:40px; }
    .note-list { display:flex; flex-direction:column; gap:.7rem; }
    .note-item { padding:.75rem .85rem; background:#f7fafc; border-radius:10px; border:1px solid #edf1f4; font-size:.84rem; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<div class="sec-form-shell">
    <section class="sec-form-hero">
        <div class="columns is-vcentered is-variable is-6">
            <div class="column is-8-desktop">
                <p class="eyebrow"><i class="fas fa-user-plus" style="margin-right:6px;"></i>Provisionnement sécurisé</p>
                <h1 class="htitle">Nouvel Utilisateur</h1>
                <p class="hsubtitle">Créez un compte d’accès opérationnel avec identité, rôle, état d’activation et coordonnées de contact cohérents avec le référentiel sécurité.</p>
            </div>
            <div class="column is-4 has-text-right-desktop">
                <a href="<?= base_url('admin/securite/users') ?>" class="button is-light"><span class="icon is-small"><i class="fas fa-arrow-left"></i></span><span>Retour à la liste</span></a>
            </div>
        </div>
    </section>

    <div class="columns is-variable is-5">
        <div class="column is-8-desktop">
            <div class="sec-pane">
                <div class="sec-pane-hd">Informations du compte</div>
                <div class="sec-pane-bd">
                    <?php if (!empty($errors)): ?>
                        <div class="notification is-danger">
                            <button class="delete"></button>
                            <ul><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?= base_url('admin/securite/users/store') ?>">
                        <?= csrf_field() ?>
                        <div class="columns is-multiline">
                            <div class="column is-6"><div class="field"><label class="label">Prénom</label><div class="control"><input class="input <?= isset($errors['first_name']) ? 'is-danger' : '' ?>" type="text" name="first_name" value="<?= old('first_name') ?>" required></div></div></div>
                            <div class="column is-6"><div class="field"><label class="label">Nom</label><div class="control"><input class="input <?= isset($errors['last_name']) ? 'is-danger' : '' ?>" type="text" name="last_name" value="<?= old('last_name') ?>" required></div></div></div>
                            <div class="column is-6"><div class="field"><label class="label">Nom d'utilisateur</label><div class="control"><input class="input <?= isset($errors['username']) ? 'is-danger' : '' ?>" type="text" name="username" value="<?= old('username') ?>" required></div></div></div>
                            <div class="column is-6"><div class="field"><label class="label">Email</label><div class="control"><input class="input <?= isset($errors['email']) ? 'is-danger' : '' ?>" type="email" name="email" value="<?= old('email') ?>" required></div></div></div>
                            <div class="column is-6"><div class="field"><label class="label">Rôle</label><div class="control"><div class="select is-fullwidth"><select name="role_id" required><option value="">Sélectionner un rôle</option><?php foreach ($roles as $role): ?><option value="<?= $role['id'] ?>" <?= old('role_id') == $role['id'] ? 'selected' : '' ?>><?= esc($role['name']) ?> - <?= esc($role['description']) ?></option><?php endforeach; ?></select></div></div></div></div>
                            <div class="column is-6"><div class="field"><label class="label">Mot de passe</label><div class="control"><input class="input <?= isset($errors['password']) ? 'is-danger' : '' ?>" type="password" name="password" required></div></div></div>
                            <div class="column is-6"><div class="field"><label class="label">Confirmation mot de passe</label><div class="control"><input class="input <?= isset($errors['password_confirm']) ? 'is-danger' : '' ?>" type="password" name="password_confirm" required></div></div></div>
                            <div class="column is-12"><div class="field"><label class="label">Statut</label><div class="control choice-line"><label class="radio"><input type="radio" name="is_active" value="1" <?= old('is_active', '1') === '1' ? 'checked' : '' ?>> Actif</label><label class="radio"><input type="radio" name="is_active" value="0" <?= old('is_active') === '0' ? 'checked' : '' ?>> Inactif</label></div></div></div>
                        </div>
                        <div class="field is-grouped mt-4">
                            <div class="control"><button type="submit" class="button is-primary"><span class="icon is-small"><i class="fas fa-save"></i></span><span>Créer l'utilisateur</span></button></div>
                            <div class="control"><a href="<?= base_url('admin/securite/users') ?>" class="button is-light">Annuler</a></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="column is-4-desktop">
            <div class="sec-pane">
                <div class="sec-pane-hd">Référentiel de création</div>
                <div class="sec-pane-bd">
                    <div class="note-list">
                        <div class="note-item">Le nom d’utilisateur et l’email doivent être uniques.</div>
                        <div class="note-item">Le rôle attribué détermine les permissions par défaut sur la plateforme.</div>
                        <div class="note-item">Les permissions utilisateur spécifiques se gèrent depuis la fiche utilisateur.</div>
                    </div>
                </div>
            </div>
            <div class="sec-pane" style="margin-top:1rem;">
                <div class="sec-pane-hd">Rôles actifs</div>
                <div class="sec-pane-bd">
                    <div class="note-list">
                        <?php foreach ($roles as $role): ?>
                            <div class="note-item"><strong><?= esc($role['name']) ?></strong><br><?= esc($role['description']) ?></div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>







