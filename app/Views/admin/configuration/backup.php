<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="columns">
        <div class="column">
            <nav class="breadcrumb" aria-label="breadcrumbs">
                <ul>
                    <li><a href="<?= base_url('admin/configuration') ?>">Configuration</a></li>
                    <li class="is-active"><a href="#" aria-current="page">Sauvegardes</a></li>
                </ul>
            </nav>
            <h1 class="title"><i class="fas fa-database"></i> Sauvegardes Système</h1>
            <p class="subtitle">Contrôle des sauvegardes applicatives et base de données</p>
        </div>
        <div class="column is-narrow">
            <a href="<?= base_url('admin/configuration/create-backup') ?>" class="button is-primary">
                <span class="icon"><i class="fas fa-plus"></i></span>
                <span>Créer une sauvegarde</span>
            </a>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
    <div class="notification is-success"><button class="delete"></button><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
    <div class="notification is-danger"><button class="delete"></button><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <div class="columns">
        <div class="column is-4">
            <div class="box">
                <h3 class="title is-5">Connexion Base</h3>
                <p><strong>Hôte :</strong> <?= esc($db_config['hostname'] ?? 'N/A') ?></p>
                <p><strong>Port :</strong> <?= esc((string) ($db_config['port'] ?? 'N/A')) ?></p>
                <p><strong>Base :</strong> <?= esc($db_config['database'] ?? 'N/A') ?></p>
                <p><strong>Utilisateur :</strong> <?= esc($db_config['username'] ?? 'N/A') ?></p>
            </div>
        </div>
        <div class="column is-8">
            <div class="box">
                <h3 class="title is-5">Fichiers de Sauvegarde</h3>
                <div class="table-container">
                    <table class="table is-fullwidth is-striped">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Taille</th>
                                <th>Dernière modification</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($backup_files)): ?>
                                <?php foreach ($backup_files as $file): ?>
                                <tr>
                                    <td><?= esc($file['name']) ?></td>
                                    <td><?= number_format(((int) $file['size']) / 1024, 1) ?> KB</td>
                                    <td><?= esc($file['modified_at']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="3" class="has-text-centered has-text-grey">Aucune sauvegarde détectée</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.notification .delete').forEach(btn => btn.addEventListener('click', () => btn.closest('.notification').remove()));
</script>
<?= $this->endSection() ?>