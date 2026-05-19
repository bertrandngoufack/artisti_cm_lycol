<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .loan-wrap { display:flex; flex-direction:column; gap:1rem; margin-bottom:2rem; }
    .loan-hero { background:linear-gradient(135deg,#153a5b 0%, #1e6091 60%, #3caea3 100%); color:#fff; border-radius:16px; padding:1.6rem 1.8rem; }
    .loan-hero .title { color:#fff; margin-bottom:.35rem; }
    .loan-hero .subtitle { color:rgba(255,255,255,.9); }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="loan-wrap">
<section class="loan-hero">
    <div class="level mb-0">
        <div class="level-left">
            <div class="level-item">
                <div>
                    <h1 class="title is-4 mb-2">Nouvel Emprunt</h1>
                    <p class="subtitle is-6 mb-0">Enregistrer un mouvement de pret avec controle des disponibilites.</p>
                </div>
            </div>
        </div>
        <div class="level-right">
            <div class="level-item">
                <a href="<?= base_url('admin/bibliotheque/loans') ?>" class="button is-light">
                    <span class="icon"><i class="fas fa-arrow-left"></i></span>
                    <span>Retour</span>
                </a>
            </div>
        </div>
    </div>
</section>

<div class="card">
    <div class="card-content">
        <form method="POST" action="<?= base_url('admin/bibliotheque/loans/store') ?>">
            <?= csrf_field() ?>
            <div class="columns">
                <div class="column is-6">
                    <div class="field">
                        <label class="label">Livre</label>
                        <div class="control">
                            <div class="select is-fullwidth">
                                <select name="book_id" required>
                                    <option value="">Sélectionner un livre</option>
                                    <?php if (!empty($books)): ?>
                                        <?php foreach ($books as $book): ?>
                                            <option value="<?= $book['id'] ?>" <?= ((int) ($selectedBookId ?? 0) === (int) $book['id']) ? 'selected' : '' ?>>
                                                <?= esc($book['title']) ?> - <?= esc($book['author']) ?> (<?= (int) ($book['available_copies'] ?? 0) ?> dispo)
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="column is-6">
                    <div class="field">
                        <label class="label">Membre</label>
                        <div class="control">
                            <div class="select is-fullwidth">
                                <select id="member_selector">
                                    <option value="">Choisir un membre (suggestion)</option>
                                    <?php if (!empty($members)): ?>
                                        <?php foreach ($members as $member): ?>
                                            <?php
                                            $fullName = trim(($member['first_name'] ?? '') . ' ' . ($member['last_name'] ?? ''));
                                            $memberType = ($member['member_type'] ?? 'STUDENT') === 'TEACHER' ? 'STAFF' : 'STUDENT';
                                            ?>
                                            <option value="<?= (int) $member['id'] ?>" data-type="<?= esc($memberType) ?>">
                                                <?= esc($fullName !== '' ? $fullName : ('Membre #' . $member['id'])) ?> - <?= esc($member['member_type'] ?? 'STUDENT') ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="field">
                        <label class="label">ID Membre</label>
                        <div class="control">
                            <input class="input" type="number" name="member_id" placeholder="ID du membre" required>
                        </div>
                    </div>
                </div>
            </div>

            <div class="columns">
                <div class="column is-6">
                    <div class="field">
                        <label class="label">Type de Membre</label>
                        <div class="control">
                            <div class="select is-fullwidth">
                                <select name="member_type" required>
                                    <option value="">Sélectionner le type</option>
                                    <option value="STUDENT">Étudiant</option>
                                    <option value="STAFF">Personnel</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="column is-6">
                    <div class="field">
                        <label class="label">Notes</label>
                        <div class="control">
                            <textarea class="textarea" name="notes" placeholder="Notes supplémentaires"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="columns">
                <div class="column is-6">
                    <div class="field">
                        <label class="label">Date d'emprunt</label>
                        <div class="control">
                            <input class="input" type="date" name="loan_date" value="<?= date('Y-m-d') ?>" required>
                        </div>
                    </div>
                </div>
                
                <div class="column is-6">
                    <div class="field">
                        <label class="label">Date de retour prévue</label>
                        <div class="control">
                            <input class="input" type="date" name="due_date" value="<?= date('Y-m-d', strtotime('+14 days')) ?>" required>
                        </div>
                    </div>
                </div>
            </div>

            <div class="field">
                <div class="control">
                    <button type="submit" class="button is-primary">
                        <span class="icon"><i class="fas fa-save"></i></span>
                        <span>Enregistrer l'emprunt</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
</div>

<script>
document.getElementById('member_selector')?.addEventListener('change', function() {
    const selected = this.options[this.selectedIndex];
    const memberId = selected?.value || '';
    const memberType = selected?.dataset?.type || '';

    const idInput = document.querySelector('input[name="member_id"]');
    const typeSelect = document.querySelector('select[name="member_type"]');

    if (idInput && memberId) {
        idInput.value = memberId;
    }

    if (typeSelect && memberType) {
        typeSelect.value = memberType;
    }
});
</script>
<?= $this->endSection() ?>

