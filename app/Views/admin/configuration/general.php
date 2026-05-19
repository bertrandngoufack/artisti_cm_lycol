<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .gen-shell{display:flex;flex-direction:column;gap:1.35rem;margin-bottom:2rem}.gen-hero{background:linear-gradient(135deg,#214f72 0%,#2f80a8 58%,#64b5d6 100%);border-radius:18px;box-shadow:0 18px 42px rgba(33,79,114,.26);color:#fff;padding:1.95rem 2.1rem 1.6rem}.gen-hero .eyebrow{font-size:.68rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;opacity:.78;margin-bottom:.5rem}.gen-hero .htitle{font-size:1.75rem;font-weight:800;line-height:1.25;margin:0 0 .45rem;color:#fff}.gen-hero .hsubtitle{font-size:.88rem;line-height:1.6;margin:0;color:rgba(255,255,255,.9)}.gen-card{background:#fff;border-radius:14px;box-shadow:0 2px 14px rgba(0,0,0,.06);overflow:hidden}.gen-card-h{padding:.9rem 1.2rem;border-bottom:1px solid #f1f1f1;background:#f7fbfe;font-size:.92rem;font-weight:700;color:#363636}.gen-card-b{padding:1.2rem}.label{font-size:.74rem;text-transform:uppercase;letter-spacing:.04em;color:#6d6d6d}.input,.select select,.textarea{border-radius:8px}.btn-main{background:linear-gradient(135deg,#214f72,#2f80a8);color:#fff;border:none;border-radius:8px;font-weight:700}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="gen-shell">
    <nav class="breadcrumb" aria-label="breadcrumbs"><ul><li><a href="<?= base_url('admin/configuration') ?>">Configuration</a></li><li class="is-active"><a href="#" aria-current="page">Paramètres généraux</a></li></ul></nav>
    <section class="gen-hero"><p class="eyebrow"><i class="fas fa-school" style="margin-right:6px;"></i>Identité institutionnelle</p><h1 class="htitle">Paramètres Généraux</h1><p class="hsubtitle">Réglez les informations maîtres de l’établissement: identité, contacts, année académique, devise et fuseau horaire.</p></section>
    <?php if (session()->getFlashdata('success')): ?><div class="notification is-success is-light"><button class="delete"></button><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?><div class="notification is-danger is-light"><button class="delete"></button><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>
    <div class="columns is-variable is-4">
        <div class="column is-8">
            <div class="gen-card"><div class="gen-card-h">Informations de l’Établissement</div><div class="gen-card-b">
                <form action="<?= base_url('admin/configuration/save-general') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="columns is-variable is-3">
                        <div class="column is-6"><div class="field"><label class="label">Nom de l'établissement *</label><input class="input" type="text" name="school_name" value="<?= old('school_name', $settings['school_name'] ?? 'KISSAI SCHOOL') ?>" required></div></div>
                        <div class="column is-6"><div class="field"><label class="label">Année académique *</label><div class="select is-fullwidth"><select name="academic_year" required><?php $selectedYear = old('academic_year', $settings['current_academic_year'] ?? ($current_academic_year ?? '')); foreach (($available_academic_years ?? []) as $year): ?><option value="<?= esc($year) ?>" <?= $selectedYear === $year ? 'selected' : '' ?>><?= esc($year) ?></option><?php endforeach; ?></select></div></div></div>
                    </div>
                    <div class="field"><label class="label">Adresse complète *</label><textarea class="textarea" name="school_address" required><?= old('school_address', $settings['school_address'] ?? 'Douala, Cameroun') ?></textarea></div>
                    <div class="columns is-variable is-3">
                        <div class="column is-6"><div class="field"><label class="label">Téléphone *</label><input class="input" type="tel" name="school_phone" value="<?= old('school_phone', $settings['school_phone'] ?? '+237 233 123 456') ?>" required></div></div>
                        <div class="column is-6"><div class="field"><label class="label">Email *</label><input class="input" type="email" name="school_email" value="<?= old('school_email', $settings['school_email'] ?? 'contact@kissai-school.cm') ?>" required></div></div>
                    </div>
                    <div class="columns is-variable is-3">
                        <div class="column is-6"><div class="field"><label class="label">Site web</label><input class="input" type="url" name="school_website" value="<?= old('school_website', $settings['school_website'] ?? '') ?>"></div></div>
                        <div class="column is-3"><div class="field"><label class="label">Devise *</label><div class="select is-fullwidth"><select name="currency" required><?php $currency = old('currency', $settings['currency'] ?? 'FCFA'); foreach (['FCFA'=>'FCFA','USD'=>'USD','EUR'=>'EUR','XAF'=>'XAF'] as $value => $label): ?><option value="<?= $value ?>" <?= $currency === $value ? 'selected' : '' ?>><?= $label ?></option><?php endforeach; ?></select></div></div></div>
                        <div class="column is-3"><div class="field"><label class="label">Fuseau horaire *</label><div class="select is-fullwidth"><select name="timezone" required><?php $timezone = old('timezone', $settings['timezone'] ?? 'Africa/Douala'); foreach (['Africa/Douala','Africa/Lagos','Africa/Kinshasa','Europe/Paris','UTC'] as $value): ?><option value="<?= $value ?>" <?= $timezone === $value ? 'selected' : '' ?>><?= $value ?></option><?php endforeach; ?></select></div></div></div>
                    </div>
                    <div class="buttons mt-4 mb-0"><button type="submit" class="button btn-main"><span class="icon is-small"><i class="fas fa-save"></i></span><span>Sauvegarder</span></button><a href="<?= base_url('admin/configuration') ?>" class="button is-light">Retour</a></div>
                </form>
            </div></div>
        </div>
        <div class="column is-4">
            <div class="gen-card"><div class="gen-card-h">Résumé</div><div class="gen-card-b content"><p><strong>Établissement:</strong> <?= esc($settings['school_name'] ?? 'KISSAI SCHOOL') ?></p><p><strong>Année:</strong> <?= esc($settings['current_academic_year'] ?? ($current_academic_year ?? '—')) ?></p><p><strong>Email:</strong> <?= esc($settings['school_email'] ?? 'contact@kissai-school.cm') ?></p><p><strong>Devise:</strong> <?= esc($settings['currency'] ?? 'FCFA') ?></p><div class="notification is-info is-light"><p>Ces paramètres alimentent les documents officiels, les reçus, les rapports et les écrans institutionnels.</p></div></div></div>
        </div>
    </div>
</div>
<script>document.querySelectorAll('.notification .delete').forEach(btn=>btn.addEventListener('click',()=>btn.closest('.notification').remove()));</script>
<?= $this->endSection() ?>