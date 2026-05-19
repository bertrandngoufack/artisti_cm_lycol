<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
/* ═════════════════════════════════════════════════════════════
   EXAMENS / MODIFIER — Charte LyCol
═════════════════════════════════════════════════════════════ */
.exam-edit { padding-bottom: 2rem; }

/* ── HERO ── */
.exam-edit .hero-card {
    background: linear-gradient(135deg, #1d3557 0%, #2a6f97 55%, #52b788 100%);
    color: #fff;
    border-radius: 24px;
    padding: 2rem 2.2rem;
    box-shadow: 0 24px 60px rgba(29,53,87,.22);
    margin-bottom: 1.4rem;
}
.exam-edit .hero-card .title,
.exam-edit .hero-card .subtitle { color: #fff; }
.exam-edit .hero-eyebrow {
    background: rgba(255,255,255,.18);
    border: 1px solid rgba(255,255,255,.45);
    color: #fff;
    font-weight: 700;
}
.exam-edit .btn-export {
    background: rgba(255,255,255,.22);
    border: 1.5px solid rgba(255,255,255,.55);
    color: #fff; font-weight: 700;
}
.exam-edit .btn-export:hover { background: rgba(255,255,255,.36); color: #fff; }

/* ── PANELS ── */
.exam-edit .panel-card {
    background: #fff;
    border-radius: 20px;
    border: 1px solid rgba(15,23,42,.08);
    box-shadow: 0 14px 34px rgba(15,23,42,.07);
    overflow: hidden;
    margin-bottom: 1.2rem;
}
.exam-edit .panel-card .card-header { border-bottom: 1px solid #f1f5f9; background: #fafafa; }
.exam-edit .panel-card .card-header-title { font-size: .92rem; font-weight: 700; color: #1d3557; }

/* ── KV GRID ── */
.exam-edit .kv-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0,1fr));
    gap: .9rem;
    margin-bottom: 1.2rem;
}
@media (max-width:900px) { .exam-edit .kv-grid { grid-template-columns: 1fr; } }
.exam-edit .kv-card {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: .85rem .95rem;
}
.exam-edit .kv-card .k { font-size: .7rem; text-transform: uppercase; letter-spacing: .05em; color: #7b8794; font-weight: 700; }
.exam-edit .kv-card .v { margin-top: .3rem; font-size: .9rem; font-weight: 700; color: #1d3557; }

/* ── FORMS ── */
.exam-edit .form-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0,1fr));
    gap: 1rem;
    margin-bottom: 1.2rem;
}
@media (max-width:1000px) { .exam-edit .form-grid { grid-template-columns: repeat(2,minmax(0,1fr)); } }
@media (max-width:700px)  { .exam-edit .form-grid { grid-template-columns: 1fr; } }
.exam-edit .form-group { display: flex; flex-direction: column; }
.exam-edit label { font-size: .82rem; font-weight: 700; color: #6b7280; margin-bottom: .5rem; text-transform: uppercase; }
.exam-edit input,
.exam-edit select,
.exam-edit textarea {
    border-radius: 10px;
    border: 1px solid #e5e7eb;
    padding: .75rem 1rem;
    font-size: .86rem;
}
.exam-edit input:focus,
.exam-edit select:focus {
    border-color: #2a6f97;
    box-shadow: 0 0 0 3px rgba(42,111,151,.1);
}
.exam-edit .form-help { font-size: .75rem; color: #9ca3af; margin-top: .3rem; }

/* ── BUTTONS ── */
.exam-edit .btn-submit {
    background: linear-gradient(135deg, #2a6f97, #52b788);
    color: #fff;
    border: none;
    border-radius: 10px;
    padding: .85rem 1.5rem;
    font-weight: 700;
    font-size: .9rem;
    cursor: pointer;
}
.exam-edit .btn-submit:hover { box-shadow: 0 10px 28px rgba(42,111,151,.24); }
.exam-edit .btn-danger {
    background: #fee2e2;
    color: #991b1b;
    border: 1px solid #fecaca;
    border-radius: 10px;
    padding: .85rem 1.5rem;
    font-weight: 700;
    cursor: pointer;
}
.exam-edit .btn-danger:hover { background: #fecaca; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$exam = $exam ?? [];
$classes = $classes ?? [];
$current_academic_year = $current_academic_year ?? '2024-2025';
?>

<div class="exam-edit">

    <!-- ══════════════════ HERO ══════════════════ -->
    <section class="hero-card">
        <div class="columns is-vcentered mb-0">
            <div class="column is-7">
                <p class="tag is-medium mb-3 hero-eyebrow">
                    <span class="icon"><i class="fas fa-edit"></i></span>&nbsp;
                    Modifier / Examen
                </p>
                <h1 class="title is-3 is-spaced">Modifier l'Examen</h1>
                <p class="subtitle is-6" style="color:rgba(255,255,255,.88);">
                    Ajustez les paramètres (date, classe, barème, coefficient) sans rompre la cohérence des notes et bulletins déjà générés.
                </p>
            </div>
            <div class="column is-5 has-text-right-desktop">
                <div class="buttons is-right">
                    <a href="<?= base_url('admin/examens/exams/' . (int)($exam['id'] ?? 0) . '/view') ?>" class="button btn-export">
                        <span class="icon"><i class="fas fa-eye"></i></span><span>Voir détail</span>
                    </a>
                    <a href="<?= base_url('admin/examens/exams') ?>" class="button btn-export">
                        <span class="icon"><i class="fas fa-arrow-left"></i></span><span>Retour</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ══════════════════ INFOS ACTUELLES ══════════════════ -->
    <div class="kv-grid">
        <div class="kv-card">
            <div class="k">ID Examen</div>
            <div class="v">#<?= (int)($exam['id'] ?? 0) ?></div>
        </div>
        <div class="kv-card">
            <div class="k">Année scolaire</div>
            <div class="v"><?= esc($exam['academic_year'] ?? $current_academic_year) ?></div>
        </div>
        <div class="kv-card">
            <div class="k">Créé le</div>
            <div class="v"><?= $exam['created_at'] ? date_format(date_create($exam['created_at']), 'd/m/Y') : 'N/A' ?></div>
        </div>
    </div>

    <!-- ══════════════════ FORMULAIRE ══════════════════ -->
    <div class="panel-card">
        <header class="card-header">
            <p class="card-header-title">
                <span class="icon has-text-warning"><i class="fas fa-sliders-h"></i></span>
                <span>Paramètres modifiables</span>
            </p>
        </header>
        <div class="card-content" style="padding: 1.5rem;">

            <form method="post" action="<?= base_url('admin/examens/exams/' . (int)($exam['id'] ?? 0) . '/update') ?>">
                <?= csrf_field() ?>

                <!-- ROW 1 -->
                <div class="form-grid">
                    <div class="form-group">
                        <label for="name">Nom de l'examen *</label>
                        <input type="text" id="name" name="name" value="<?= old('name', $exam['name'] ?? '') ?>" required>
                        <span class="form-help">Identifiant unique</span>
                    </div>
                    <div class="form-group">
                        <label for="exam_type">Type d'examen *</label>
                        <select id="exam_type" name="exam_type" required>
                            <option value="CONTINUOUS" <?= old('exam_type', $exam['exam_type'] ?? '') === 'CONTINUOUS' ? 'selected' : '' ?>>Évaluation continue</option>
                            <option value="MIDTERM" <?= old('exam_type', $exam['exam_type'] ?? '') === 'MIDTERM' ? 'selected' : '' ?>>Mi-trimestre</option>
                            <option value="FINAL" <?= old('exam_type', $exam['exam_type'] ?? '') === 'FINAL' ? 'selected' : '' ?>>Examen final</option>
                            <option value="COMPETITIVE" <?= old('exam_type', $exam['exam_type'] ?? '') === 'COMPETITIVE' ? 'selected' : '' ?>>Compétitif</option>
                        </select>
                        <span class="form-help">Type d'évaluation</span>
                    </div>
                    <div class="form-group">
                        <label for="class_id">Classe cible *</label>
                        <select id="class_id" name="class_id" required>
                            <?php foreach ($classes as $cls): ?>
                            <option value="<?= (int)$cls['id'] ?>" <?= old('class_id', $exam['class_id'] ?? 0) == $cls['id'] ? 'selected' : '' ?>>
                                <?= esc($cls['name']) ?> (Niv. <?= (int)($cls['level'] ?? 0) ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <span class="form-help">Ne pas modifier si notes saisies</span>
                    </div>
                </div>

                <!-- ROW 2 -->
                <div class="form-grid">
                    <div class="form-group">
                        <label for="exam_date">Date de l'examen *</label>
                        <input type="date" id="exam_date" name="exam_date" value="<?= old('exam_date', $exam['exam_date'] ?? '') ?>" required>
                        <span class="form-help">Format: YYYY-MM-DD</span>
                    </div>
                    <div class="form-group">
                        <label for="total_marks">Barème total *</label>
                        <input type="number" id="total_marks" name="total_marks" value="<?= old('total_marks', $exam['total_marks'] ?? 20) ?>" 
                               step="0.01" min="1" required>
                        <span class="form-help">Points maximum</span>
                    </div>
                    <div class="form-group">
                        <label for="coefficient">Coefficient</label>
                        <input type="number" id="coefficient" name="coefficient" value="<?= old('coefficient', $exam['coefficient'] ?? 1.00) ?>" 
                               step="0.01" min="0.5">
                        <span class="form-help">Pondération</span>
                    </div>
                </div>

                <!-- ROW 3: Status -->
                <div class="form-grid">
                    <div class="form-group">
                        <label for="status">Statut de l'examen</label>
                        <select id="status" name="status">
                            <option value="SCHEDULED" <?= old('status', $exam['status'] ?? 'SCHEDULED') === 'SCHEDULED' ? 'selected' : '' ?>>Programmé</option>
                            <option value="IN_PROGRESS" <?= old('status', $exam['status'] ?? 'SCHEDULED') === 'IN_PROGRESS' ? 'selected' : '' ?>>En cours</option>
                            <option value="COMPLETED" <?= old('status', $exam['status'] ?? 'SCHEDULED') === 'COMPLETED' ? 'selected' : '' ?>>Terminé</option>
                            <option value="CANCELLED" <?= old('status', $exam['status'] ?? 'SCHEDULED') === 'CANCELLED' ? 'selected' : '' ?>>Annulé</option>
                        </select>
                        <span class="form-help">Progression de l'évaluation</span>
                    </div>
                </div>

                <!-- BUTTONS -->
                <div style="display: flex; gap: .75rem; margin-top: 1.5rem;">
                    <button type="submit" class="btn-submit">
                        <span class="icon"><i class="fas fa-save"></i></span>&nbsp;
                        Enregistrer les modifications
                    </button>
                    <a href="<?= base_url('admin/examens/exams') ?>" class="button is-light" 
                       style="border-radius: 10px; padding: .85rem 1.5rem;">
                        Annuler
                    </a>
                </div>
            </form>

        </div>
    </div>

    <!-- ══════════════════ ZONE DANGER ══════════════════ -->
    <div class="panel-card" style="border-left: 4px solid #dc2626;">
        <header class="card-header" style="background: #fef2f2;">
            <p class="card-header-title" style="color: #991b1b;">
                <span class="icon" style="color: #dc2626;"><i class="fas fa-trash"></i></span>
                <span>Zone dangereuse</span>
            </p>
        </header>
        <div class="card-content" style="padding: 1.2rem;">
            <p style="font-size: .85rem; color: #6b7280; margin-bottom: 1rem;">
                Supprimer cet examen supprimera aussi toutes les notes associées. Cette action est irréversible.
            </p>
            <form method="post" action="<?= base_url('admin/examens/exams/' . (int)($exam['id'] ?? 0) . '/delete') ?>" 
                  onsubmit="return confirm('Êtes-vous certain ? Cette action est irréversible.');">
                <?= csrf_field() ?>
                <button type="submit" class="btn-danger">
                    <span class="icon"><i class="fas fa-trash-alt"></i></span>&nbsp;
                    Supprimer cet examen
                </button>
            </form>
        </div>
    </div>

</div><!-- .exam-edit -->

<?= $this->endSection() ?>
