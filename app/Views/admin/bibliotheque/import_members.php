<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="columns is-centered">
        <div class="column is-8">
            <div class="card">
                <header class="card-header">
                    <p class="card-header-title">Import des Membres Bibliotheque</p>
                </header>
                <div class="card-content">
                    <div class="notification is-info is-light">
                        Format CSV attendu (avec en-tete): first_name,last_name,email,phone,member_type
                    </div>

                    <form method="POST" action="<?= base_url('admin/bibliotheque/members/import') ?>" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <div class="field">
                            <label class="label">Fichier CSV</label>
                            <div class="control">
                                <input class="input" type="file" name="import_file" accept=".csv" required>
                            </div>
                        </div>

                        <div class="buttons">
                            <button type="submit" class="button is-primary">Lancer Import</button>
                            <a href="<?= base_url('admin/bibliotheque/members') ?>" class="button is-light">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
