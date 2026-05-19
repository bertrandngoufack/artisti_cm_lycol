<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
/* ================================================================
   SUBJECTS INDEX — Charte LyCol Bleu Royal + Accent Indigo
================================================================ */
.sub-shell { display:flex; flex-direction:column; gap:1.5rem; margin-bottom:2.5rem; }

/* Hero */
.sub-hero {
    background: linear-gradient(135deg, #1a237e 0%, #3949ab 50%, #1565c0 100%);
    border-radius: 18px;
    box-shadow: 0 18px 44px rgba(26,35,126,.30);
    color: #fff;
    padding: 1.85rem 2.2rem 1.6rem;
    position: relative;
    overflow: hidden;
}
.sub-hero::before { content:''; position:absolute; top:-80px; right:-60px; width:300px; height:300px; border-radius:50%; background:rgba(255,255,255,.07); }
.sub-hero::after  { content:''; position:absolute; bottom:-90px; left:-40px; width:240px; height:240px; border-radius:50%; background:rgba(255,255,255,.04); }
.sub-hero .eyebrow  { font-size:.67rem; font-weight:700; letter-spacing:.14em; text-transform:uppercase; opacity:.76; margin-bottom:.55rem; }
.sub-hero .htitle   { font-size:1.75rem; font-weight:800; color:#fff; line-height:1.2; margin:0 0 .4rem; }
.sub-hero .hsubt    { font-size:.85rem; color:rgba(255,255,255,.87); line-height:1.6; margin:0 0 1.1rem; max-width:46rem; }
.sub-hero .btn-accent { background:#ffd166; border:none; color:#1a237e; font-weight:700; border-radius:8px; }
.sub-hero .btn-accent:hover { background:#ffbc2e; }
.sub-hero .btn-ghost  { background:rgba(255,255,255,.14); border:1px solid rgba(255,255,255,.27); color:#fff; border-radius:8px; }
.sub-hero .btn-ghost:hover  { background:rgba(255,255,255,.26); }
.hero-kpi-grid { display:grid; grid-template-columns:repeat(2,1fr); gap:.65rem; }
.hero-kpi-cell { background:rgba(255,255,255,.13); border-radius:10px; padding:.8rem .7rem; text-align:center; border:1px solid rgba(255,255,255,.1); }
.hero-kpi-cell .sv { font-size:1.75rem; font-weight:800; color:#fff; line-height:1; }
.hero-kpi-cell .sl { font-size:.65rem; opacity:.75; text-transform:uppercase; letter-spacing:.07em; margin-top:.18rem; }

/* KPI strip */
.kpi-strip { display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:.9rem; }
.kpi-tile { background:#fff; border-radius:13px; box-shadow:0 2px 12px rgba(0,0,0,.06); padding:1.05rem 1.1rem; display:flex; align-items:center; gap:.8rem; }
.kpi-icon { width:42px; height:42px; border-radius:10px; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:1rem; color:#fff; }
.ki-total   { background:linear-gradient(135deg,#1a237e,#3949ab); }
.ki-active  { background:linear-gradient(135deg,#0f4a35,#27ae60); }
.ki-assign  { background:linear-gradient(135deg,#5a1a80,#8e44ad); }
.ki-timetable{ background:linear-gradient(135deg,#7b341e,#c0392b); }
.kpi-body .tv { font-size:1.5rem; font-weight:800; color:#1a1a2e; line-height:1; }
.kpi-body .tl { font-size:.67rem; font-weight:600; color:#999; text-transform:uppercase; letter-spacing:.05em; margin-top:.15rem; }

/* Filter bar */
.filter-bar { background:#fff; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,.05); padding:.9rem 1.2rem; display:flex; align-items:center; gap:.8rem; flex-wrap:wrap; border:1px solid rgba(0,0,0,.04); }
.filter-input { border:1px solid #ddd; border-radius:8px; padding:.5rem .8rem; font-size:.83rem; outline:none; transition:border-color .18s; }
.filter-input:focus { border-color:#3949ab; box-shadow:0 0 0 2px rgba(57,73,171,.15); }
.filter-select { border:1px solid #ddd; border-radius:8px; padding:.5rem .7rem; font-size:.83rem; background:#fff; color:#333; outline:none; }
.filter-select:focus { border-color:#3949ab; }
.filter-btn { background:linear-gradient(135deg,#1a237e,#3949ab); color:#fff; border:none; border-radius:8px; padding:.52rem 1.1rem; font-size:.82rem; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:.4rem; }
.filter-btn:hover { opacity:.9; }
.filter-reset { background:#f5f5f5; color:#666; border:1px solid #ddd; border-radius:8px; padding:.52rem .9rem; font-size:.82rem; font-weight:600; cursor:pointer; }

/* Subject cards grid */
.sub-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:1.1rem; }
@media(max-width:1200px){ .sub-grid{grid-template-columns:repeat(2,1fr);} }
@media(max-width:700px)  { .sub-grid{grid-template-columns:1fr;} }

.sub-card { background:#fff; border-radius:15px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; border:1.5px solid transparent; transition:all .18s; }
.sub-card:hover { border-color:#3949ab; box-shadow:0 8px 28px rgba(57,73,171,.16); transform:translateY(-2px); }
.sub-card-stripe { height:4px; background:linear-gradient(90deg,#1a237e,#3949ab,#1565c0); }
.sub-card-body { padding:1.15rem 1.25rem .85rem; }
.sub-card-head  { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:.75rem; }
.sub-icon-wrap  { width:44px; height:44px; border-radius:11px; background:linear-gradient(135deg,#1a237e,#3949ab); display:flex; align-items:center; justify-content:center; color:#fff; font-size:1.05rem; flex-shrink:0; }
.sub-status-active { background:#e9f7ef; color:#27ae60; border-radius:20px; font-size:.65rem; font-weight:700; padding:.18rem .55rem; display:inline-flex; align-items:center; gap:.28rem; }
.sub-status-inactive { background:#fef5f5; color:#e74c3c; border-radius:20px; font-size:.65rem; font-weight:700; padding:.18rem .55rem; display:inline-flex; align-items:center; gap:.28rem; }
.sub-name { font-size:1rem; font-weight:800; color:#1a1a2e; margin:.1rem 0 .2rem; line-height:1.2; }
.sub-code { display:inline-block; background:#eef0ff; color:#3949ab; border-radius:6px; padding:.1rem .5rem; font-size:.72rem; font-weight:700; margin-bottom:.6rem; }
.sub-meta-row { display:flex; gap:.6rem; flex-wrap:wrap; margin-bottom:.75rem; }
.sub-meta-pill { display:inline-flex; align-items:center; gap:.28rem; font-size:.73rem; font-weight:600; border-radius:7px; padding:.22rem .55rem; }
.smp-coeff   { background:#eef0ff; color:#3949ab; }
.smp-hours   { background:#e9f7ef; color:#27ae60; }
.smp-classes { background:#fef5e9; color:#e67e22; }
.smp-assign  { background:#fdf2f0; color:#c0392b; }
.sub-desc { font-size:.77rem; color:#888; line-height:1.5; max-height:2.8rem; overflow:hidden; margin-bottom:.3rem; }
.sub-card-foot { padding:.7rem 1.25rem; border-top:1px solid #f2f2f2; background:#fafafa; display:flex; align-items:center; gap:.5rem; }
.btn-view   { background:#eef0ff; color:#3949ab; border:none; border-radius:7px; font-size:.74rem; font-weight:700; padding:.38rem .75rem; cursor:pointer; display:inline-flex; align-items:center; gap:.35rem; text-decoration:none; }
.btn-edit   { background:#e9f7ef; color:#27ae60; border:none; border-radius:7px; font-size:.74rem; font-weight:700; padding:.38rem .75rem; cursor:pointer; display:inline-flex; align-items:center; gap:.35rem; text-decoration:none; }
.btn-delete { background:#fef5f5; color:#e74c3c; border:none; border-radius:7px; font-size:.74rem; font-weight:700; padding:.38rem .7rem; cursor:pointer; display:inline-flex; align-items:center; gap:.35rem; }

/* Sidebar */
.sub-panel { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; border:1px solid rgba(0,0,0,.04); }
.sub-panel-hdr { padding:.8rem 1.15rem; border-bottom:1px solid #f2f2f2; background:#fafafa; display:flex; align-items:center; gap:.5rem; }
.sub-panel-badge { width:28px; height:28px; border-radius:7px; background:linear-gradient(135deg,#1a237e,#3949ab); display:flex; align-items:center; justify-content:center; color:#fff; font-size:.72rem; flex-shrink:0; }
.sub-panel-title { font-weight:700; font-size:.86rem; color:#363636; }
.coeff-row { display:flex; align-items:center; justify-content:space-between; padding:.6rem 1.15rem; border-bottom:1px solid #f8f8f8; }
.coeff-row:last-child { border-bottom:none; }
.coeff-row .cr-name { font-size:.8rem; color:#333; font-weight:600; max-width:160px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.coeff-bar-bg  { height:5px; background:#f0f0f5; border-radius:3px; width:80px; }
.coeff-bar-fill{ height:5px; background:linear-gradient(90deg,#1a237e,#3949ab); border-radius:3px; }
.coeff-val { font-size:.78rem; font-weight:800; color:#1a237e; min-width:28px; text-align:right; }

/* Empty state */
.empty-state { text-align:center; padding:3rem 1rem; }
.empty-icon { font-size:3rem; color:#ddd; margin-bottom:1rem; }
.empty-title { font-size:1rem; font-weight:700; color:#aaa; margin-bottom:.4rem; }
.empty-sub   { font-size:.82rem; color:#bbb; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="sub-shell">

    <?php if (!empty($etudes_year_fallback) && !empty($etudes_fallback_message)): ?>
    <article class="message is-warning is-light" style="border-radius:10px;">
        <div class="message-body">
            <strong>Contexte académique :</strong> <?= esc($etudes_fallback_message) ?>
        </div>
    </article>
    <?php endif; ?>

    <!-- HERO -->
    <section class="sub-hero">
        <div class="columns is-vcentered is-variable is-6">
            <div class="column is-7-widescreen is-8-desktop">
                <p class="eyebrow"><i class="fas fa-book-open mr-1"></i>Module Études · LyCol — Système Éducatif Camerounais</p>
                <h1 class="htitle">Gestion des Matières</h1>
                <p class="hsubt">
                    Catalogue complet des matières enseignées : Mathématiques, Français, SVT, Physique-Chimie…
                    Coefficients et volumes horaires conformes au programme MINESEC / MINESUP.
                </p>
                <div class="tags mb-3">
                    <span class="tag is-light">Année académique: <?= esc($selected_academic_year ?? '') ?></span>
                    <?php if (!empty($selected_academic_year_dates['start']) && !empty($selected_academic_year_dates['end'])): ?>
                    <span class="tag is-light">Période: <?= date('d/m/Y', strtotime($selected_academic_year_dates['start'])) ?> - <?= date('d/m/Y', strtotime($selected_academic_year_dates['end'])) ?></span>
                    <?php endif; ?>
                </div>
                <div class="buttons mb-0">
                    <a href="<?= base_url('admin/etudes/subjects/create?academic_year=' . urlencode((string) ($selected_academic_year ?? ''))) ?>" class="button btn-accent">
                        <span class="icon"><i class="fas fa-plus"></i></span><span>Nouvelle Matière</span>
                    </a>
                    <a href="<?= base_url('admin/etudes') ?>" class="button btn-ghost is-small">
                        <span class="icon is-small"><i class="fas fa-arrow-left"></i></span><span>Module Études</span>
                    </a>
                    <a href="<?= base_url('admin/etudes/assignments') ?>" class="button btn-ghost is-small">
                        <span class="icon is-small"><i class="fas fa-user-tie"></i></span><span>Assignations</span>
                    </a>
                </div>
            </div>
            <div class="column is-5-widescreen is-4-desktop">
                <div class="hero-kpi-grid">
                    <div class="hero-kpi-cell">
                        <div class="sv"><?= $total_subjects ?></div>
                        <div class="sl">Total matières</div>
                    </div>
                    <div class="hero-kpi-cell">
                        <div class="sv"><?= $active_subjects ?></div>
                        <div class="sl">Actives</div>
                    </div>
                    <div class="hero-kpi-cell">
                        <div class="sv"><?= $total_assignments ?></div>
                        <div class="sl">Assignations</div>
                    </div>
                    <div class="hero-kpi-cell">
                        <div class="sv"><?= $total_timetables ?></div>
                        <div class="sl">Séances EDT</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FLASH -->
    <?php if (session()->getFlashdata('success')): ?>
    <div class="notification is-success is-light" style="border-radius:10px;">
        <button class="delete" onclick="this.parentElement.remove()"></button>
        <i class="fas fa-check-circle mr-2"></i><?= esc(session()->getFlashdata('success')) ?>
    </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
    <div class="notification is-danger is-light" style="border-radius:10px;">
        <button class="delete" onclick="this.parentElement.remove()"></button>
        <i class="fas fa-exclamation-circle mr-2"></i><?= esc(session()->getFlashdata('error')) ?>
    </div>
    <?php endif; ?>

    <!-- KPI STRIP -->
    <div class="kpi-strip">
        <div class="kpi-tile">
            <div class="kpi-icon ki-total"><i class="fas fa-book-open"></i></div>
            <div class="kpi-body"><div class="tv"><?= $total_subjects ?></div><div class="tl">Total Matières</div></div>
        </div>
        <div class="kpi-tile">
            <div class="kpi-icon ki-active"><i class="fas fa-check-circle"></i></div>
            <div class="kpi-body"><div class="tv"><?= $active_subjects ?></div><div class="tl">Matières Actives</div></div>
        </div>
        <div class="kpi-tile">
            <div class="kpi-icon ki-assign"><i class="fas fa-user-tie"></i></div>
            <div class="kpi-body"><div class="tv"><?= $total_assignments ?></div><div class="tl">Assignations</div></div>
        </div>
        <div class="kpi-tile">
            <div class="kpi-icon ki-timetable"><i class="fas fa-calendar-week"></i></div>
            <div class="kpi-body"><div class="tv"><?= $total_timetables ?></div><div class="tl">Séances EDT</div></div>
        </div>
        <div class="kpi-tile">
            <div class="kpi-icon" style="background:linear-gradient(135deg,#0f766e,#14b8a6);"><i class="fas fa-school"></i></div>
            <div class="kpi-body"><div class="tv"><?= (int) ($total_classes_year ?? 0) ?></div><div class="tl">Classes Année</div></div>
        </div>
    </div>

    <!-- FILTRES -->
    <form method="get" action="<?= base_url('admin/etudes/subjects') ?>">
        <div class="filter-bar">
            <i class="fas fa-search" style="color:#aaa;"></i>
            <input type="text" name="search" class="filter-input" placeholder="Rechercher une matière…" value="<?= esc($search) ?>" style="flex:1;min-width:180px;">
            <select name="status" class="filter-select">
                <option value="">Tous les statuts</option>
                <option value="1" <?= $status==='1'?'selected':'' ?>>Actives</option>
                <option value="0" <?= $status==='0'?'selected':'' ?>>Inactives</option>
            </select>
            <select name="academic_year" class="filter-select">
                <?php foreach (($available_academic_years ?? []) as $academicYear): ?>
                <option value="<?= esc($academicYear) ?>" <?= (string) ($selected_academic_year ?? '') === (string) $academicYear ? 'selected' : '' ?>><?= esc($academicYear) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="sort" class="filter-select">
                <option value="name"        <?= $sort==='name'?'selected':'' ?>>Nom A→Z</option>
                <option value="code"        <?= $sort==='code'?'selected':'' ?>>Code</option>
                <option value="coefficient" <?= $sort==='coefficient'?'selected':'' ?>>Coefficient ↓</option>
                <option value="created_at"  <?= $sort==='created_at'?'selected':'' ?>>Date création</option>
            </select>
            <button type="submit" class="filter-btn"><i class="fas fa-filter"></i> Filtrer</button>
            <a href="<?= base_url('admin/etudes/subjects?academic_year=' . urlencode((string) ($selected_academic_year ?? ''))) ?>" class="filter-reset">Réinitialiser</a>
        </div>
    </form>

    <!-- CONTENU PRINCIPAL -->
    <div class="columns is-variable is-5">

        <!-- GRILLE DE CARTES -->
        <div class="column is-8-desktop is-9-widescreen">

            <?php if (!empty($subjects)): ?>
            <div class="sub-grid">
            <?php foreach ($subjects as $sub): ?>
                <div class="sub-card">
                    <div class="sub-card-stripe"></div>
                    <div class="sub-card-body">
                        <div class="sub-card-head">
                            <div class="sub-icon-wrap"><i class="fas fa-book-open"></i></div>
                            <?php if ($sub['is_active']): ?>
                            <span class="sub-status-active"><i class="fas fa-circle" style="font-size:.45rem;"></i> Actif</span>
                            <?php else: ?>
                            <span class="sub-status-inactive"><i class="fas fa-circle" style="font-size:.45rem;"></i> Inactif</span>
                            <?php endif; ?>
                        </div>
                        <div class="sub-name"><?= esc($sub['name']) ?></div>
                        <div><span class="sub-code"><?= esc($sub['code']) ?></span></div>
                        <div class="sub-meta-row">
                            <span class="sub-meta-pill smp-coeff"><i class="fas fa-balance-scale" style="font-size:.65rem;"></i> Coeff. <?= number_format((float)$sub['coefficient'],2) ?></span>
                            <?php if (!empty($sub['hours_per_week'])): ?>
                            <span class="sub-meta-pill smp-hours"><i class="fas fa-clock" style="font-size:.65rem;"></i> <?= number_format((float)$sub['hours_per_week'],1) ?>h/sem</span>
                            <?php endif; ?>
                            <?php if (!empty($sub['nb_classes'])): ?>
                            <span class="sub-meta-pill smp-classes"><i class="fas fa-chalkboard" style="font-size:.65rem;"></i> <?= (int)$sub['nb_classes'] ?> classe<?= $sub['nb_classes']>1?'s':'' ?></span>
                            <?php endif; ?>
                            <?php if (!empty($sub['nb_assignments'])): ?>
                            <span class="sub-meta-pill smp-assign"><i class="fas fa-user-tie" style="font-size:.65rem;"></i> <?= (int)$sub['nb_assignments'] ?> assign.</span>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($sub['description'])): ?>
                        <div class="sub-desc"><?= esc($sub['description']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="sub-card-foot">
                        <a href="<?= base_url('admin/etudes/subjects/view/' . $sub['id'] . '?academic_year=' . urlencode((string) ($selected_academic_year ?? ''))) ?>" class="btn-view"><i class="fas fa-eye"></i> Voir</a>
                        <a href="<?= base_url('admin/etudes/subjects/edit/' . $sub['id'] . '?academic_year=' . urlencode((string) ($selected_academic_year ?? ''))) ?>" class="btn-edit"><i class="fas fa-pen"></i> Modifier</a>
                        <form method="post" action="<?= base_url('admin/etudes/subjects/delete/' . $sub['id']) ?>" style="margin-left:auto;" onsubmit="return confirmDelete(this, '<?= esc($sub['name']) ?>')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="academic_year" value="<?= esc($selected_academic_year ?? '') ?>">
                            <button type="submit" class="btn-delete"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="sub-panel">
                <div class="empty-state">
                    <div class="empty-icon"><i class="fas fa-book-open"></i></div>
                    <div class="empty-title">Aucune matière trouvée</div>
                    <div class="empty-sub">
                        <?= !empty($search) ? 'Aucun résultat pour « ' . esc($search) . ' »' : 'Créez votre première matière pour démarrer.' ?>
                    </div>
                    <a href="<?= base_url('admin/etudes/subjects/create?academic_year=' . urlencode((string) ($selected_academic_year ?? ''))) ?>" class="button is-small mt-4" style="background:linear-gradient(135deg,#1a237e,#3949ab);color:#fff;border:none;border-radius:8px;font-weight:700;">
                        <span class="icon is-small"><i class="fas fa-plus"></i></span><span>Nouvelle Matière</span>
                    </a>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- SIDEBAR -->
        <div class="column is-4-desktop is-3-widescreen">

            <!-- Top coefficients -->
            <div class="sub-panel mb-4">
                <div class="sub-panel-hdr">
                    <div class="sub-panel-badge"><i class="fas fa-balance-scale"></i></div>
                    <span class="sub-panel-title">Top Coefficients</span>
                </div>
                <?php
                $sorted_coeff = $subjects;
                usort($sorted_coeff, fn($a,$b) => $b['coefficient'] <=> $a['coefficient']);
                $max_coeff = !empty($sorted_coeff) ? (float)$sorted_coeff[0]['coefficient'] : 1;
                $shown = 0;
                foreach ($sorted_coeff as $s):
                    if ($shown >= 8) break;
                    $shown++;
                    $pct = $max_coeff > 0 ? round(($s['coefficient']/$max_coeff)*100) : 0;
                ?>
                <div class="coeff-row">
                    <span class="cr-name"><?= esc($s['name']) ?></span>
                    <div class="coeff-bar-bg"><div class="coeff-bar-fill" style="width:<?= $pct ?>%"></div></div>
                    <span class="coeff-val"><?= number_format((float)$s['coefficient'],2) ?></span>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Action rapide -->
            <div class="sub-panel" style="background:linear-gradient(135deg,#f0f2ff,#e8ebff);">
                <div class="sub-panel-hdr" style="background:transparent;border-bottom:1px solid rgba(57,73,171,.1);">
                    <div class="sub-panel-badge"><i class="fas fa-bolt"></i></div>
                    <span class="sub-panel-title">Actions Rapides</span>
                </div>
                <div style="padding:1rem 1.1rem;display:flex;flex-direction:column;gap:.55rem;">
                    <a href="<?= base_url('admin/etudes/subjects/create?academic_year=' . urlencode((string) ($selected_academic_year ?? ''))) ?>" class="button is-small is-fullwidth" style="background:linear-gradient(135deg,#1a237e,#3949ab);color:#fff;border:none;font-weight:700;border-radius:8px;justify-content:flex-start;gap:.5rem;">
                        <i class="fas fa-plus"></i> Nouvelle Matière
                    </a>
                    <a href="<?= base_url('admin/etudes/assignments') ?>" class="button is-small is-fullwidth" style="background:#fff;color:#3949ab;border:1px solid #c5cae9;font-weight:700;border-radius:8px;justify-content:flex-start;gap:.5rem;">
                        <i class="fas fa-user-tie"></i> Gérer Assignations
                    </a>
                    <a href="<?= base_url('admin/etudes/timetable') ?>" class="button is-small is-fullwidth" style="background:#fff;color:#3949ab;border:1px solid #c5cae9;font-weight:700;border-radius:8px;justify-content:flex-start;gap:.5rem;">
                        <i class="fas fa-calendar-week"></i> Emplois du Temps
                    </a>
                    <a href="<?= base_url('admin/etudes/reports') ?>" class="button is-small is-fullwidth" style="background:#fff;color:#3949ab;border:1px solid #c5cae9;font-weight:700;border-radius:8px;justify-content:flex-start;gap:.5rem;">
                        <i class="fas fa-chart-bar"></i> Rapports Pédagogiques
                    </a>
                </div>
                <div style="padding:.8rem 1.1rem;background:rgba(255,255,255,.6);margin:.6rem;border-radius:9px;">
                    <p style="font-size:.74rem;color:#3949ab;font-weight:700;margin-bottom:.4rem;"><i class="fas fa-info-circle mr-1"></i>Conseil MINESEC</p>
                    <p style="font-size:.72rem;color:#555;line-height:1.6;">Les coefficients doivent respecter les barèmes officiels de l'OBC (Office du Baccalauréat du Cameroun) pour les épreuves nationales.</p>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Modal de confirmation suppression -->
<div id="delete-modal" class="modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;align-items:center;justify-content:center;">
    <div style="background:#fff;border-radius:16px;padding:2rem;max-width:400px;width:90%;text-align:center;">
        <div style="font-size:2.5rem;color:#e74c3c;margin-bottom:.8rem;"><i class="fas fa-exclamation-triangle"></i></div>
        <h3 style="font-size:1.1rem;font-weight:800;color:#1a1a2e;margin-bottom:.5rem;">Supprimer cette matière ?</h3>
        <p id="delete-modal-msg" style="font-size:.84rem;color:#666;margin-bottom:1.2rem;line-height:1.6;"></p>
        <div style="display:flex;gap:.7rem;justify-content:center;">
            <button onclick="cancelDelete()" style="background:#f5f5f5;color:#666;border:1px solid #ddd;border-radius:8px;padding:.6rem 1.3rem;font-weight:700;cursor:pointer;">Annuler</button>
            <button id="delete-confirm-btn" style="background:#e74c3c;color:#fff;border:none;border-radius:8px;padding:.6rem 1.3rem;font-weight:700;cursor:pointer;">Supprimer</button>
        </div>
    </div>
</div>

<script>
let _pendingDeleteForm = null;

function confirmDelete(form, name) {
    _pendingDeleteForm = form;
    document.getElementById('delete-modal-msg').textContent =
        'La matière « ' + name + ' » sera définitivement supprimée. Les assignations et séances EDT liées seront affectées.';
    const modal = document.getElementById('delete-modal');
    modal.style.display = 'flex';
    return false;
}
function cancelDelete() {
    document.getElementById('delete-modal').style.display = 'none';
    _pendingDeleteForm = null;
}
document.getElementById('delete-confirm-btn').addEventListener('click', () => {
    if (_pendingDeleteForm) _pendingDeleteForm.submit();
});
document.getElementById('delete-modal').addEventListener('click', function(e) {
    if (e.target === this) cancelDelete();
});
</script>
<?= $this->endSection() ?>
