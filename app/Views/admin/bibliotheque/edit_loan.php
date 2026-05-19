<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .edit-loan-wrap { display: flex; flex-direction: column; gap: 1rem; margin-bottom: 2rem; }
    .edit-loan-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff;
        border-radius: 16px;
        padding: 1.5rem 1.7rem;
        box-shadow: 0 12px 26px rgba(102, 126, 234, 0.28);
    }
    .edit-loan-hero .hero-eyebrow {
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        opacity: 0.82;
        margin-bottom: 0.45rem;
    }
    .edit-loan-hero .hero-title {
        font-size: 1.7rem;
        font-weight: 800;
        line-height: 1.22;
        margin: 0 0 0.35rem;
        color: inherit;
    }
    .edit-loan-hero .hero-subtitle {
        font-size: 0.9rem;
        line-height: 1.55;
        margin: 0;
        color: rgba(255, 255, 255, 0.92);
        max-width: 44rem;
    }
    .edit-loan-hero .tag { color: inherit; }
    .form-card { border-radius: 14px; }
    .meta-box {
        background: #f7f8ff;
        border: 1px solid rgba(102, 126, 234, 0.2);
        border-radius: 12px;
        padding: 0.9rem;
    }
    .meta-label {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #6b7280;
        font-weight: 700;
    }
    .meta-value {
        margin-top: 0.2rem;
        color: #2f2f4f;
        font-weight: 700;
    }
    @media (max-width: 768px) {
        .edit-loan-hero {
            padding: 1.25rem 1.2rem;
        }
        .edit-loan-hero .hero-title {
            font-size: 1.35rem;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="edit-loan-wrap">
    <section class="edit-loan-hero">
        <div class="columns is-vcentered is-variable is-5 mb-0">
            <div class="column is-8-desktop">
                <p class="hero-eyebrow">Mouvement bibliotheque</p>
                <h1 class="hero-title">Modifier un emprunt</h1>
                <p class="hero-subtitle">Mise a jour des informations d un mouvement bibliotheque avec controle de coherence.</p>
            </div>
            <div class="column is-4-desktop has-text-right-desktop">
                <div class="buttons is-right mb-0">
                    <span class="tag is-medium is-light">
                        <span class="icon"><i class="fas fa-fingerprint"></i></span>
                        <span>ID #<?= (int) ($loan['id'] ?? 0) ?></span>
                    </span>
                    <a href="<?= base_url('admin/bibliotheque/loans') ?>" class="button is-light">
                        <span class="icon"><i class="fas fa-arrow-left"></i></span>
                        <span>Retour</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <?php if (!empty($errors) || session()->getFlashdata('errors')): ?>
        <?php $viewErrors = $errors ?? session()->getFlashdata('errors'); ?>
        <div class="notification is-danger is-light">
            <button class="delete" onclick="this.parentElement.remove()"></button>
            <p class="has-text-weight-semibold mb-2">Veuillez corriger les champs suivants:</p>
            <ul>
                <?php foreach ((array) $viewErrors as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card form-card">
        <div class="card-content">
            <form method="POST" action="<?= base_url('admin/bibliotheque/loans/' . (int) ($loan['id'] ?? 0) . '/update') ?>">
                <?= csrf_field() ?>

                <div class="columns is-multiline">
                    <div class="column is-4-desktop">
                        <div class="meta-box">
                            <p class="meta-label">Date emprunt</p>
                            <p class="meta-value"><?= !empty($loan['loan_date']) ? date('d/m/Y', strtotime($loan['loan_date'])) : 'N/A' ?></p>
                        </div>
                    </div>
                    <div class="column is-4-desktop">
                        <div class="meta-box">
                            <p class="meta-label">Statut</p>
                            <p class="meta-value"><?= esc($loan['status'] ?? 'N/A') ?></p>
                        </div>
                    </div>
                    <div class="column is-4-desktop">
                        <div class="meta-box">
                            <p class="meta-label">Type membre</p>
                            <p class="meta-value"><?= esc($loan['member_type'] ?? 'N/A') ?></p>
                        </div>
                    </div>
                </div>

                <div class="columns">
                    <div class="column is-6">
                        <div class="field">
                            <label class="label">Livre</label>
                            <div class="control">
                                <div class="select is-fullwidth">
                                    <select name="book_id" required>
                                        <option value="">Selectionner un livre</option>
                                        <?php foreach (($books ?? []) as $book): ?>
                                            <option value="<?= (int) $book['id'] ?>" <?= ((int) ($loan['book_id'] ?? 0) === (int) $book['id']) ? 'selected' : '' ?>>
                                                <?= esc($book['title'] ?? 'Sans titre') ?> - <?= esc($book['author'] ?? 'Auteur inconnu') ?>
                                                (<?= (int) ($book['available_copies'] ?? 0) ?>/<?= (int) ($book['total_copies'] ?? 0) ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="column is-6">
                        <div class="field">
                            <label class="label">ID membre</label>
                            <div class="control">
                                <input class="input" type="number" name="member_id" min="1" required value="<?= esc((string) ($loan['member_id'] ?? '')) ?>">
                            </div>
                            <p class="help">Conserver l identifiant utilise a la creation de l emprunt.</p>
                        </div>
                    </div>
                </div>

                <div class="columns">
                    <div class="column is-6">
                        <div class="field">
                            <label class="label">Date de retour prevue</label>
                            <div class="control">
                                <input class="input" type="date" name="due_date" required value="<?= esc((string) ($loan['due_date'] ?? '')) ?>">
                            </div>
                        </div>
                    </div>
                    <div class="column is-6">
                        <div class="field">
                            <label class="label">Notes</label>
                            <div class="control">
                                <textarea class="textarea" name="notes" rows="3" placeholder="Commentaires de suivi"><?= esc((string) ($loan['notes'] ?? '')) ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="field is-grouped is-justify-content-flex-end mt-4">
                    <p class="control">
                        <a href="<?= base_url('admin/bibliotheque/loans/' . (int) ($loan['id'] ?? 0)) ?>" class="button is-light">
                            <span class="icon"><i class="fas fa-eye"></i></span>
                            <span>Voir details</span>
                        </a>
                    </p>
                    <p class="control">
                        <button type="submit" class="button is-primary">
                            <span class="icon"><i class="fas fa-save"></i></span>
                            <span>Enregistrer les modifications</span>
                        </button>
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
