<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
/* ═════════════════════════════════════════════════════════════
   EXAMENS / CRÉER — Charte LyCol
═════════════════════════════════════════════════════════════ */
.exam-create { padding-bottom: 2rem; }

/* ── HERO ── */
.exam-create .hero-card {
    background: linear-gradient(135deg, #1d3557 0%, #2a6f97 55%, #52b788 100%);
    color: #fff;
    border-radius: 24px;
    padding: 2rem 2.2rem;
    box-shadow: 0 24px 60px rgba(29,53,87,.22);
    margin-bottom: 1.4rem;
}
.exam-create .hero-card .title,
.exam-create .hero-card .subtitle { color: #fff; }
.exam-create .hero-eyebrow {
    background: rgba(255,255,255,.18);
    border: 1px solid rgba(255,255,255,.45);
    color: #fff;
    font-weight: 700;
}
.exam-create .btn-export {
    background: rgba(255,255,255,.22);
    border: 1.5px solid rgba(255,255,255,.55);
    color: #fff; font-weight: 700;
}
.exam-create .btn-export:hover { background: rgba(255,255,255,.36); color: #fff; }

/* ── PANEL CARDS ── */
.exam-create .panel-card {
    background: #fff;
    border-radius: 20px;
    border: 1px solid rgba(15,23,42,.08);
    box-shadow: 0 14px 34px rgba(15,23,42,.07);
    overflow: hidden;
    margin-bottom: 1.2rem;
}
.exam-create .panel-card .card-header { border-bottom: 1px solid #f1f5f9; background: #fafafa; }
.exam-create .panel-card .card-header-title { font-size: .92rem; font-weight: 700; color: #1d3557; }

/* ── FORMS ── */
.exam-create .form-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0,1fr));
    gap: 1rem;
    margin-bottom: 1.2rem;
}
@media (max-width:1000px) { .exam-create .form-grid { grid-template-columns: repeat(2,minmax(0,1fr)); } }
@media (max-width:700px)  { .exam-create .form-grid { grid-template-columns: 1fr; } }
.exam-create .form-group { display: flex; flex-direction: column; }
.exam-create label { font-size: .82rem; font-weight: 700; color: #6b7280; margin-bottom: .5rem; text-transform: uppercase; }
.exam-create input,
.exam-create select,
.exam-create textarea {
    border-radius: 10px;
    border: 1px solid #e5e7eb;
    padding: .75rem 1rem;
    font-size: .86rem;
}
.exam-create input:focus,
.exam-create select:focus,
.exam-create textarea:focus {
    border-color: #2a6f97;
    box-shadow: 0 0 0 3px rgba(42,111,151,.1);
}
.exam-create .form-help { font-size: .75rem; color: #9ca3af; margin-top: .3rem; }
.exam-create .error-alert { background: #fee2e2; border: 1px solid #fecaca; color: #991b1b; padding: .75rem 1rem; border-radius: 10px; margin-bottom: 1.2rem; }

/* ── INFO PILLS ── */
.exam-create .info-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0,1fr));
    gap: .9rem;
    margin-bottom: 1rem;
}
@media (max-width:900px) { .exam-create .info-grid { grid-template-columns: 1fr; } }
.exam-create .info-pill {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: .9rem 1rem;
}
.exam-create .info-pill .k { font-size: .7rem; text-transform: uppercase; letter-spacing: .05em; color: #7b8794; font-weight: 700; }
.exam-create .info-pill .v { margin-top: .3rem; font-size: .9rem; font-weight: 700; color: #1d3557; }

/* ── BUTTONS ── */
.exam-create .btn-submit {
    background: linear-gradient(135deg, #2a6f97, #52b788);
    color: #fff;
    border: none;
    border-radius: 10px;
    padding: .85rem 1.5rem;
    font-weight: 700;
    font-size: .9rem;
    cursor: pointer;
    transition: box-shadow .18s;
}
.exam-create .btn-submit:hover { box-shadow: 0 10px 28px rgba(42,111,151,.24); }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$classes = $classes ?? [];
$academicPeriods = $academicPeriods ?? [];
$subjects = $subjects ?? [];
$current_academic_year = $current_academic_year ?? '2024-2025';
?>

<div class="exam-create">

    <!-- ══════════════════ HERO ══════════════════ -->
    <section class="hero-card">
        <div class="columns is-vcentered mb-0">
            <div class="column is-7">
                <p class="tag is-medium mb-3 hero-eyebrow">
                    <span class="icon"><i class="fas fa-file-signature"></i></span>&nbsp;
                    Créer / Nouvel Examen
                </p>
                <h1 class="title is-3 is-spaced">Créer une Évaluation</h1>
                <p class="subtitle is-6" style="color:rgba(255,255,255,.88);">
                    Paramétrez l'examen (type, classe cible, date, barème, coefficient) en conformité avec l'organisation académique du Cameroun.
                </p>
            </div>
            <div class="column is-5 has-text-right-desktop">
                <div class="buttons is-right">
                    <a href="<?= base_url('admin/examens/exams') ?>" class="button btn-export">
                        <span class="icon"><i class="fas fa-arrow-left"></i></span><span>Retour liste</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ══════════════════ INFOS RAPIDES ══════════════════ -->
    <div class="info-grid">
        <div class="info-pill">
            <div class="k">Année scolaire</div>
            <div class="v"><?= esc($current_academic_year) ?></div>
        </div>
        <div class="info-pill">
            <div class="k">Classes disponibles</div>
            <div class="v"><?= count($classes) ?></div>
        </div>
        <div class="info-pill">
            <div class="k">Périodes actives</div>
            <div class="v"><?= count($academicPeriods) ?></div>
        </div>
    </div>

    <!-- ══════════════════ MESSAGES ══════════════════ -->
    <?php if (session()->has('error')): ?>
    <div class="error-alert">
        <strong>⚠️ Erreur :</strong> <?= esc(session('error')) ?>
    </div>
    <?php endif; ?>

    <?php if (session()->has('errors')): ?>
    <div class="error-alert">
        <strong>⚠️ Validation :</strong>
        <ul style="margin: .5rem 0 0 1.2rem; padding: 0;">
            <?php foreach (session('errors') as $error): ?>
            <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <!-- ══════════════════ FORMULAIRE ══════════════════ -->
    <div class="panel-card">
        <header class="card-header">
            <p class="card-header-title">
                <span class="icon has-text-info"><i class="fas fa-pen"></i></span>
                <span>Paramètres de l'examen</span>
            </p>
        </header>
        <div class="card-content" style="padding: 1.5rem;">

            <form method="post" action="<?= base_url('admin/examens/exams/store') ?>" id="createExamForm">
                <?= csrf_field() ?>

                <!-- ROW 1: Nom + Type -->
                <div class="form-grid">
                    <div class="form-group">
                        <label for="name">Nom de l'examen *</label>
                        <input type="text" id="name" name="name" value="<?= old('name') ?>" 
                               placeholder="ex. Contrôle 1 Français" required>
                        <span class="form-help">Identifiant unique de l'évaluation</span>
                    </div>
                    <div class="form-group">
                        <label for="exam_type">Type d'examen *</label>
                        <select id="exam_type" name="exam_type" required>
                            <option value="">Sélectionner...</option>
                            <option value="CONTINUOUS" <?= old('exam_type') === 'CONTINUOUS' ? 'selected' : '' ?>>Évaluation continue</option>
                            <option value="MIDTERM" <?= old('exam_type') === 'MIDTERM' ? 'selected' : '' ?>>Mi-trimestre</option>
                            <option value="FINAL" <?= old('exam_type') === 'FINAL' ? 'selected' : '' ?>>Examen final</option>
                            <option value="COMPETITIVE" <?= old('exam_type') === 'COMPETITIVE' ? 'selected' : '' ?>>Compétitif</option>
                        </select>
                        <span class="form-help">Norme MINESEC/MINEDUB</span>
                    </div>
                    <div class="form-group">
                        <label for="class_id">Classe cible *</label>
                        <select id="class_id" name="class_id" required>
                            <option value="">Sélectionner...</option>
                            <?php foreach ($classes as $cls): ?>
                            <option value="<?= (int) $cls['id'] ?>" <?= old('class_id') == $cls['id'] ? 'selected' : '' ?>>
                                <?= esc($cls['name']) ?> (Niv. <?= (int)($cls['level'] ?? 0) ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <span class="form-help">Sélectionner la classe</span>
                    </div>
                </div>

                <!-- ROW 2: Date + Total Marks + Coefficient -->
                <div class="form-grid">
                    <div class="form-group">
                        <label for="exam_date">Date de l'examen *</label>
                        <input type="date" id="exam_date" name="exam_date" value="<?= old('exam_date') ?>" required>
                        <span class="form-help">Format: YYYY-MM-DD</span>
                    </div>
                    <div class="form-group">
                        <label for="total_marks">Barème total *</label>
                        <input type="number" id="total_marks" name="total_marks" value="<?= old('total_marks', 20) ?>" 
                               step="0.01" min="1" max="100" required>
                        <span class="form-help">Points maximum (défaut: 20)</span>
                    </div>
                    <div class="form-group">
                        <label for="coefficient">Coefficient</label>
                        <input type="number" id="coefficient" name="coefficient" value="<?= old('coefficient', 1.00) ?>" 
                               step="0.01" min="0.5" max="5">
                        <span class="form-help">Pondération (défaut: 1.00)</span>
                    </div>
                </div>

                <!-- BUTTONS -->
                <div style="display: flex; gap: .75rem; margin-top: 1.5rem;">
                    <button type="submit" class="btn-submit">
                        <span class="icon"><i class="fas fa-save"></i></span>&nbsp;
                        Créer l'examen
                    </button>
                    <a href="<?= base_url('admin/examens/exams') ?>" class="button is-light" 
                       style="border-radius: 10px; padding: .85rem 1.5rem;">
                        Annuler
                    </a>
                </div>
            </form>

        </div>
    </div>

    <!-- ══════════════════ CONTEXTE RÉGLEMENTAIRE ══════════════════ -->
    <div class="panel-card">
        <header class="card-header">
            <p class="card-header-title">
                <span class="icon has-text-warning"><i class="fas fa-gavel"></i></span>
                <span>Normes académiques camerounaises</span>
            </p>
        </header>
        <div class="card-content" style="padding: 1.2rem; font-size: .85rem; color: #6b7280; line-height: 1.8;">
            <div class="columns is-multiline">
                <div class="column is-6">
                    <p class="has-text-weight-semibold" style="color: #1d3557; margin-bottom: .4rem;">MINESEC (Secondaire)</p>
                    <ul style="padding-left: 1rem; margin: 0;">
                        <li>6ème à Terminale (niveaux 9→15)</li>
                        <li>Seuil réussite: 10/20</li>
                        <li>3 trimestres/an</li>
                        <li>Moyenne pondérée par coefficient</li>
                    </ul>
                </div>
                <div class="column is-6">
                    <p class="has-text-weight-semibold" style="color: #1d3557; margin-bottom: .4rem;">MINEDUB (Primaire)</p>
                    <ul style="padding-left: 1rem; margin: 0;">
                        <li>CP à CM2 (niveaux 1→8)</li>
                        <li>Contrôle continu prioritaire</li>
                        <li>Évaluation formative</li>
                        <li>Redoublement si moy. &lt;8</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

</div><!-- .exam-create -->

<?= $this->endSection() ?>
