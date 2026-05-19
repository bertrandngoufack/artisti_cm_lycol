<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    /* ========================================================
       SCOLARITE / STUDENTS — Charte LyCol Teal
       Gradient: #0f4c5c → #1f7a8c  Accent: #bfdbf7
    ======================================================== */
    .sco-shell { display:flex; flex-direction:column; gap:1.5rem; margin-bottom:2rem; }

    /* ---- Hero ---- */
    .sco-hero {
        background: linear-gradient(135deg, #0f4c5c 0%, #1f7a8c 65%, #2a9d8f 100%);
        border-radius: 18px;
        box-shadow: 0 16px 40px rgba(15,76,92,.28);
        color: #fff;
        padding: 2rem 2.25rem 1.75rem;
        position: relative;
        overflow: hidden;
    }
    .sco-hero::before {
        content:''; position:absolute; top:-70px; right:-70px;
        width:280px; height:280px; border-radius:50%;
        background:rgba(255,255,255,.06);
    }
    .sco-hero::after {
        content:''; position:absolute; bottom:-80px; left:-30px;
        width:210px; height:210px; border-radius:50%;
        background:rgba(255,255,255,.04);
    }
    .sco-hero .hero-eyebrow {
        font-size:.68rem; font-weight:700; letter-spacing:.12em;
        text-transform:uppercase; opacity:.75; margin-bottom:.6rem;
    }
    .sco-hero .hero-title {
        font-size:1.75rem; font-weight:800; color:#fff;
        line-height:1.25; margin:0 0 .5rem;
    }
    .sco-hero .hero-subtitle {
        font-size:.875rem; color:rgba(255,255,255,.88);
        line-height:1.6; margin:0 0 1.1rem;
        max-width:46rem;
    }
    .sco-hero .hero-tags { display:flex; flex-wrap:wrap; gap:.45rem; margin-bottom:1.25rem; }
    .sco-hero .hero-tags .tag {
        background:rgba(255,255,255,.14);
        border:1px solid rgba(255,255,255,.22);
        color:#fff; font-size:.72rem; font-weight:600;
    }
    .sco-hero .btn-accent {
        background:#ffb347; border:none; color:#3d2000;
        font-weight:700; border-radius:9px;
        transition:background .2s;
    }
    .sco-hero .btn-accent:hover { background:#ffa020; color:#3d2000; }
    .sco-hero .btn-ghost {
        background:rgba(255,255,255,.14);
        border:1px solid rgba(255,255,255,.28);
        color:#fff; border-radius:9px;
        transition:background .2s;
    }
    .sco-hero .btn-ghost:hover { background:rgba(255,255,255,.26); color:#fff; }

    /* Live mini-stats in hero */
    .hero-mini-stats { display:grid; grid-template-columns:repeat(2,1fr); gap:.65rem; }
    .hero-mini-stat {
        background:rgba(255,255,255,.12); border-radius:10px;
        padding:.85rem .75rem; text-align:center;
    }
    .hero-mini-stat .msv { font-size:1.7rem; font-weight:800; line-height:1; color:#fff; }
    .hero-mini-stat .msl { font-size:.68rem; opacity:.75; text-transform:uppercase; letter-spacing:.06em; margin-top:.2rem; }

    /* ---- KPI Cards ---- */
    .kpi-row { display:grid; grid-template-columns:repeat(4,1fr); gap:1rem; }
    @media(max-width:1023px){ .kpi-row{grid-template-columns:repeat(2,1fr);} }
    @media(max-width:600px) { .kpi-row{grid-template-columns:1fr;} }

    .kpi-card {
        border-radius:14px; padding:1.35rem 1.2rem;
        display:flex; align-items:center; gap:1rem;
        box-shadow:0 4px 18px rgba(0,0,0,.07);
        text-decoration:none;
        transition:transform .2s, box-shadow .2s;
    }
    .kpi-card:hover { transform:translateY(-3px); box-shadow:0 8px 26px rgba(0,0,0,.12); }
    .kpi-card.k-total  { background:linear-gradient(135deg,#0f4c5c,#1f7a8c); }
    .kpi-card.k-active { background:linear-gradient(135deg,#2a9d8f,#52b788); }
    .kpi-card.k-new    { background:linear-gradient(135deg,#f4a261,#e76f51); }
    .kpi-card.k-inactive{ background:linear-gradient(135deg,#7f5539,#b08968); }
    .kpi-icon {
        width:52px; height:52px; border-radius:12px;
        background:rgba(255,255,255,.2);
        display:flex; align-items:center; justify-content:center;
        flex-shrink:0; font-size:1.4rem; color:#fff;
    }
    .kpi-val { font-size:1.9rem; font-weight:800; color:#fff; line-height:1; }
    .kpi-lbl { font-size:.7rem; font-weight:700; text-transform:uppercase; letter-spacing:.07em; color:rgba(255,255,255,.82); margin-top:.2rem; }
    .kpi-sub { font-size:.68rem; color:rgba(255,255,255,.6); margin-top:.15rem; }

    /* ---- Filter Card ---- */
    .sco-card {
        background:#fff; border-radius:14px;
        box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden;
    }
    .sco-card-hdr {
        padding:.9rem 1.4rem;
        border-bottom:1px solid #f2f2f2;
        background:#fafafa;
        display:flex; align-items:center; justify-content:space-between;
    }
    .sco-card-hdr-title {
        font-weight:700; font-size:.93rem; color:#363636;
        display:flex; align-items:center; gap:.5rem;
    }
    .sco-card-hdr-title .hdr-badge {
        width:30px; height:30px; border-radius:7px;
        background:linear-gradient(135deg,#0f4c5c,#1f7a8c);
        display:flex; align-items:center; justify-content:center;
        color:#fff; font-size:.8rem;
    }
    .sco-card-body { padding:1.25rem 1.4rem; }

    /* ---- Pro Table ---- */
    .pro-table { width:100%; border-collapse:collapse; }
    .pro-table thead th {
        padding:.7rem 1rem; font-size:.69rem; font-weight:700;
        text-transform:uppercase; letter-spacing:.07em; color:#888;
        border-bottom:2px solid #f2f2f2; white-space:nowrap;
    }
    .pro-table tbody td {
        padding:.82rem 1rem; font-size:.875rem;
        border-bottom:1px solid #f5f5f5; vertical-align:middle;
    }
    .pro-table tbody tr:hover td { background:#f7fbfd; }
    .pro-table tbody tr:last-child td { border-bottom:none; }

    /* Badges statuts */
    .sbadge {
        display:inline-flex; align-items:center; gap:.3rem;
        padding:.22rem .65rem; border-radius:20px;
        font-size:.7rem; font-weight:700; white-space:nowrap;
    }
    .sbadge::before { content:''; width:6px; height:6px; border-radius:50%; background:currentColor; }
    .sb-active   { background:#e6f9f0; color:#1a7a4a; border:1px solid #b2e8cc; }
    .sb-inactive { background:#fdecea; color:#a32010; border:1px solid #f5b8b0; }
    .sb-graduated{ background:#e6f0ff; color:#1a50aa; border:1px solid #b2ccff; }
    .sb-transfer { background:#fff8e6; color:#9a6300; border:1px solid #ffd980; }
    .sb-suspended{ background:#f4f4f4; color:#555;    border:1px solid #ddd; }

    /* Genre badges */
    .gbadge { display:inline-flex; align-items:center; gap:.3rem; padding:.22rem .6rem; border-radius:20px; font-size:.7rem; font-weight:700; }
    .gb-m { background:#e6f0ff; color:#1a50aa; }
    .gb-f { background:#fde8f5; color:#8a1060; }

    /* Class badge */
    .cbadge { background:#eee8ff; color:#5a35c5; border-radius:20px; padding:.22rem .65rem; font-size:.72rem; font-weight:700; }

    /* Student name */
    .stu-name { font-weight:700; color:#1a2a35; margin-bottom:2px; }
    .stu-meta  { font-size:.74rem; color:#aaa; }
    .stu-mat   { font-family:monospace; font-size:.8rem; font-weight:700; color:#0f4c5c; }

    /* Pager */
    .pager-bar { display:flex; align-items:center; justify-content:space-between; padding:1rem 1.4rem; border-top:1px solid #f2f2f2; flex-wrap:wrap; gap:.5rem; }
    .pager-info { font-size:.78rem; color:#888; }
    .pager-nav { display:flex; gap:.4rem; }
    .pager-btn { display:flex; align-items:center; justify-content:center; width:34px; height:34px; border-radius:8px; font-size:.8rem; font-weight:600; border:1.5px solid #e8e8e8; color:#555; text-decoration:none; transition:all .18s; }
    .pager-btn:hover { border-color:#0f4c5c; color:#0f4c5c; background:#e8f5f7; }
    .pager-btn.active { background:linear-gradient(135deg,#0f4c5c,#1f7a8c); color:#fff; border-color:transparent; }
    .pager-btn.disabled { opacity:.35; cursor:not-allowed; pointer-events:none; }

    /* Empty state */
    .empty-state { display:flex; flex-direction:column; align-items:center; gap:.6rem; padding:3rem 1rem; color:#bbb; font-size:.875rem; }
    .empty-state i { font-size:2.5rem; opacity:.25; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="sco-shell">

    <!-- ====================================================
         HERO BANNER
    ==================================================== -->
    <section class="sco-hero">
        <div class="columns is-vcentered is-variable is-6">
            <div class="column is-7-widescreen is-8-desktop">
                <p class="hero-eyebrow">
                    <i class="fas fa-user-graduate" style="margin-right:6px;"></i>
                    Module Scolarité — LyCol Gestion Scolaire
                </p>
                <h1 class="hero-title">Gestion des Élèves</h1>
                <p class="hero-subtitle">
                    Suivi administratif, filtres dynamiques et actions sécurisées sur l'année académique
                    <strong style="color:#ffe8a0;"><?= esc($current_academic_year ?? '—') ?></strong>.
                    <?= number_format((int)($studentStats['total'] ?? 0)) ?> élève(s) enregistré(s).
                </p>
                <div class="hero-tags">
                    <span class="tag">
                        <span class="icon is-small"><i class="fas fa-calendar-alt"></i></span>
                        <span><?= esc($current_academic_year ?? '—') ?></span>
                    </span>
                    <span class="tag">
                        <span class="icon is-small"><i class="fas fa-clock"></i></span>
                        <span>Du <?= date('d/m/Y', strtotime($academic_year_dates['start_date'] ?? 'now')) ?> au <?= date('d/m/Y', strtotime($academic_year_dates['end_date'] ?? 'now')) ?></span>
                    </span>
                    <span class="tag">
                        <span class="icon is-small"><i class="fas fa-users"></i></span>
                        <span><?= (int)($studentStats['total'] ?? 0) ?> élève(s)</span>
                    </span>
                </div>
                <div class="buttons mb-0">
                    <a href="<?= base_url('admin/scolarite/students/create') ?>" class="button btn-accent is-small">
                        <span class="icon is-small"><i class="fas fa-plus"></i></span>
                        <span>Nouvel Élève</span>
                    </a>
                    <a href="<?= base_url('admin/scolarite/absences') ?>" class="button btn-ghost is-small">
                        <span class="icon is-small"><i class="fas fa-calendar-times"></i></span>
                        <span>Absences</span>
                    </a>
                    <a href="<?= base_url('admin/scolarite/discipline') ?>" class="button btn-ghost is-small">
                        <span class="icon is-small"><i class="fas fa-exclamation-triangle"></i></span>
                        <span>Discipline</span>
                    </a>
                    <a href="<?= base_url('admin/scolarite/reports') ?>" class="button btn-ghost is-small">
                        <span class="icon is-small"><i class="fas fa-chart-bar"></i></span>
                        <span>Rapports</span>
                    </a>
                </div>
            </div>
            <div class="column is-5-widescreen is-4-desktop">
                <div class="hero-mini-stats">
                    <div class="hero-mini-stat">
                        <div class="msv"><?= number_format((int)($studentStats['total'] ?? 0)) ?></div>
                        <div class="msl">Total élèves</div>
                    </div>
                    <div class="hero-mini-stat">
                        <div class="msv"><?= number_format((int)($studentStats['active'] ?? 0)) ?></div>
                        <div class="msl">Actifs</div>
                    </div>
                    <div class="hero-mini-stat">
                        <div class="msv"><?= number_format((int)($studentStats['new_this_month'] ?? 0)) ?></div>
                        <div class="msl">Nouveaux ce mois</div>
                    </div>
                    <div class="hero-mini-stat">
                        <div class="msv"><?= number_format((int)($studentStats['inactive'] ?? 0)) ?></div>
                        <div class="msl">Inactifs</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ====================================================
         KPI CARDS
    ==================================================== -->
    <div class="kpi-row">
        <a href="<?= base_url('admin/scolarite/students') ?>" class="kpi-card k-total">
            <div class="kpi-icon"><i class="fas fa-users"></i></div>
            <div>
                <div class="kpi-val"><?= number_format((int)($studentStats['total'] ?? 0)) ?></div>
                <div class="kpi-lbl">Total Élèves</div>
                <div class="kpi-sub">Toutes classes</div>
            </div>
        </a>
        <a href="<?= base_url('admin/scolarite/students?status=ACTIVE') ?>" class="kpi-card k-active">
            <div class="kpi-icon"><i class="fas fa-user-check"></i></div>
            <div>
                <div class="kpi-val"><?= number_format((int)($studentStats['active'] ?? 0)) ?></div>
                <div class="kpi-lbl">Élèves Actifs</div>
                <div class="kpi-sub">Inscrits en cours</div>
            </div>
        </a>
        <a href="<?= base_url('admin/scolarite/students') ?>" class="kpi-card k-new">
            <div class="kpi-icon"><i class="fas fa-user-plus"></i></div>
            <div>
                <div class="kpi-val"><?= number_format((int)($studentStats['new_this_month'] ?? 0)) ?></div>
                <div class="kpi-lbl">Nouveaux ce Mois</div>
                <div class="kpi-sub">Dernières inscriptions</div>
            </div>
        </a>
        <a href="<?= base_url('admin/scolarite/absences') ?>" class="kpi-card k-inactive">
            <div class="kpi-icon"><i class="fas fa-calendar-times"></i></div>
            <div>
                <div class="kpi-val"><?= number_format((int)($studentStats['inactive'] ?? 0)) ?></div>
                <div class="kpi-lbl">Inactifs / Transférés</div>
                <div class="kpi-sub">Hors effectif actif</div>
            </div>
        </a>
    </div>

    <!-- ====================================================
         FILTRES
    ==================================================== -->
    <div class="sco-card">
        <div class="sco-card-hdr">
            <div class="sco-card-hdr-title">
                <div class="hdr-badge"><i class="fas fa-filter"></i></div>
                Filtres de Recherche
            </div>
        </div>
        <div class="sco-card-body">
            <form method="GET" action="<?= base_url('admin/scolarite/students') ?>">
                <div class="columns is-variable is-3 is-multiline">
                    <div class="column is-3">
                        <div class="field">
                            <label class="label is-small">Année Académique</label>
                            <div class="control">
                                <div class="select is-fullwidth is-small">
                                    <select name="academic_year">
                                        <?php foreach ($available_academic_years as $year): ?>
                                            <option value="<?= esc($year) ?>" <?= $year === $filters['academic_year'] ? 'selected' : '' ?>>
                                                <?= esc($year) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="column is-3">
                        <div class="field">
                            <label class="label is-small">Classe</label>
                            <div class="control">
                                <div class="select is-fullwidth is-small">
                                    <select name="class_id">
                                        <option value="">Toutes les classes</option>
                                        <?php foreach ($classes as $class): ?>
                                            <option value="<?= $class->id ?>" <?= $class->id == $filters['class_id'] ? 'selected' : '' ?>>
                                                <?= esc($class->name) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="column is-2">
                        <div class="field">
                            <label class="label is-small">Statut</label>
                            <div class="control">
                                <div class="select is-fullwidth is-small">
                                    <select name="status">
                                        <option value="">Tous les statuts</option>
                                        <option value="ACTIVE"      <?= $filters['status'] === 'ACTIVE'      ? 'selected' : '' ?>>Actif</option>
                                        <option value="INACTIVE"    <?= $filters['status'] === 'INACTIVE'    ? 'selected' : '' ?>>Inactif</option>
                                        <option value="GRADUATED"   <?= $filters['status'] === 'GRADUATED'   ? 'selected' : '' ?>>Diplômé</option>
                                        <option value="TRANSFERRED" <?= $filters['status'] === 'TRANSFERRED' ? 'selected' : '' ?>>Transféré</option>
                                        <option value="SUSPENDED"   <?= $filters['status'] === 'SUSPENDED'   ? 'selected' : '' ?>>Suspendu</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="column is-3">
                        <div class="field">
                            <label class="label is-small">Recherche libre</label>
                            <div class="control has-icons-left">
                                <input class="input is-small" type="text" name="search"
                                       placeholder="Nom, prénom ou matricule"
                                       value="<?= esc($filters['search'] ?? '') ?>">
                                <span class="icon is-small is-left"><i class="fas fa-search"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="column is-1">
                        <div class="field">
                            <label class="label is-small">Par page</label>
                            <div class="control">
                                <div class="select is-small is-fullwidth">
                                    <select name="per_page">
                                        <?php foreach ([5, 10, 20, 50] as $opt): ?>
                                            <option value="<?= $opt ?>" <?= (int)($filters['per_page'] ?? 10) === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="buttons mt-2 mb-0">
                    <button type="submit" class="button is-small" style="background:linear-gradient(135deg,#0f4c5c,#1f7a8c);color:#fff;border:none;border-radius:8px;font-weight:600;">
                        <span class="icon is-small"><i class="fas fa-search"></i></span>
                        <span>Filtrer</span>
                    </button>
                    <a href="<?= base_url('admin/scolarite/students') ?>" class="button is-small is-light" style="border-radius:8px;">
                        <span class="icon is-small"><i class="fas fa-times"></i></span>
                        <span>Réinitialiser</span>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- ====================================================
         LISTE DES ÉLÈVES
    ==================================================== -->
    <div class="sco-card">
        <div class="sco-card-hdr">
            <div class="sco-card-hdr-title">
                <div class="hdr-badge"><i class="fas fa-list"></i></div>
                Liste des Élèves
                <span style="background:#e8f5f7;color:#0f4c5c;font-size:.7rem;font-weight:700;padding:.15rem .55rem;border-radius:20px;margin-left:.4rem;">
                    <?= number_format((int)($pagination['total'] ?? count($students))) ?> résultat(s)
                </span>
            </div>
            <a href="<?= base_url('admin/scolarite/students/create') ?>" class="button is-small" style="background:#ffb347;color:#3d2000;border:none;border-radius:8px;font-weight:600;">
                <span class="icon is-small"><i class="fas fa-plus"></i></span>
                <span>Nouvel Élève</span>
            </a>
        </div>
        <div style="overflow-x:auto;">
            <?php if (!empty($students)): ?>
            <table class="pro-table">
                <thead>
                    <tr>
                        <th>Matricule</th>
                        <th>Nom &amp; Prénom</th>
                        <th>Classe</th>
                        <th>Genre</th>
                        <th>Date de Naissance</th>
                        <th>Parent / Contact</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                    <?php
                    $statusMap = [
                        'ACTIVE'      => ['cls' => 'sb-active',   'lbl' => 'Actif'],
                        'INACTIVE'    => ['cls' => 'sb-inactive', 'lbl' => 'Inactif'],
                        'GRADUATED'   => ['cls' => 'sb-graduated','lbl' => 'Diplômé'],
                        'TRANSFERRED' => ['cls' => 'sb-transfer', 'lbl' => 'Transféré'],
                        'SUSPENDED'   => ['cls' => 'sb-suspended','lbl' => 'Suspendu'],
                    ];
                    $st = $statusMap[$student->status] ?? ['cls' => 'sb-inactive', 'lbl' => esc($student->status)];
                    $birthDate = $student->birth_date ?? $student->date_of_birth ?? null;
                    ?>
                    <tr>
                        <td><span class="stu-mat"><?= esc($student->matricule) ?></span></td>
                        <td>
                            <div class="stu-name"><?= esc($student->last_name . ' ' . $student->first_name) ?></div>
                            <?php if (!empty($student->email)): ?>
                            <div class="stu-meta"><?= esc($student->email) ?></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (!empty($student->class_name)): ?>
                                <span class="cbadge"><?= esc($student->class_name) ?></span>
                            <?php else: ?>
                                <span style="color:#bbb;font-size:.78rem;">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="gbadge <?= $student->gender === 'M' ? 'gb-m' : 'gb-f' ?>">
                                <i class="fas fa-<?= $student->gender === 'M' ? 'mars' : 'venus' ?>" style="font-size:.65rem;"></i>
                                <?= $student->gender === 'M' ? 'Masc.' : 'Fém.' ?>
                            </span>
                        </td>
                        <td style="font-size:.82rem; white-space:nowrap;">
                            <?php if ($birthDate): ?>
                                <?= date('d/m/Y', strtotime($birthDate)) ?>
                                <br><span class="stu-meta"><?= date_diff(date_create($birthDate), date_create('today'))->y ?> ans</span>
                            <?php else: ?>
                                <span style="color:#bbb;">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div style="font-size:.82rem; font-weight:600; color:#2c2c2c;"><?= esc($student->parent_name ?? '—') ?></div>
                            <?php if (!empty($student->parent_phone)): ?>
                            <div class="stu-meta">
                                <a href="tel:<?= esc($student->parent_phone) ?>" style="color:#1f7a8c;">
                                    <i class="fas fa-phone" style="font-size:.65rem;margin-right:3px;"></i><?= esc($student->parent_phone) ?>
                                </a>
                            </div>
                            <?php endif; ?>
                        </td>
                        <td><span class="sbadge <?= $st['cls'] ?>"><?= $st['lbl'] ?></span></td>
                        <td>
                            <div class="buttons are-small mb-0">
                                <a href="<?= base_url('admin/scolarite/students/' . $student->id . '/view') ?>"
                                   class="button is-small is-light" style="border-radius:7px;" title="Voir le profil">
                                    <span class="icon is-small"><i class="fas fa-eye"></i></span>
                                </a>
                                <a href="<?= base_url('admin/scolarite/students/' . $student->id . '/edit') ?>"
                                   class="button is-small" style="background:#fff8e6;color:#9a6300;border:1px solid #ffd980;border-radius:7px;" title="Modifier">
                                    <span class="icon is-small"><i class="fas fa-edit"></i></span>
                                </a>
                                <form method="post" action="<?= base_url('admin/scolarite/students/' . $student->id . '/delete') ?>" style="display:inline;"
                                      onsubmit="return confirm('Supprimer définitivement cet élève ?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="button is-small is-danger is-light" style="border-radius:7px;" title="Supprimer">
                                        <span class="icon is-small"><i class="fas fa-trash"></i></span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-users"></i>
                <span>Aucun élève ne correspond aux critères de recherche</span>
                <div class="buttons mt-2">
                    <a href="<?= base_url('admin/scolarite/students') ?>" class="button is-small is-light" style="border-radius:8px;">
                        Réinitialiser les filtres
                    </a>
                    <a href="<?= base_url('admin/scolarite/students/create') ?>" class="button is-small" style="background:linear-gradient(135deg,#0f4c5c,#1f7a8c);color:#fff;border:none;border-radius:8px;">
                        <span class="icon is-small"><i class="fas fa-plus"></i></span>
                        <span>Ajouter un élève</span>
                    </a>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <?php
        $currentPage = (int)($pagination['page'] ?? 1);
        $totalPages  = (int)($pagination['total_pages'] ?? 1);
        $queryBase = array_filter([
            'academic_year' => $filters['academic_year'] ?? null,
            'class_id'      => $filters['class_id'] ?? null,
            'status'        => $filters['status'] ?? null,
            'search'        => $filters['search'] ?? null,
            'per_page'      => $filters['per_page'] ?? 10,
        ], static fn($v) => $v !== null && $v !== '');
        ?>
        <?php if ($totalPages > 1): ?>
        <div class="pager-bar">
            <div class="pager-info">
                Page <?= $currentPage ?> / <?= $totalPages ?>
                &nbsp;—&nbsp; <?= number_format((int)($pagination['total'] ?? 0)) ?> élève(s) au total
            </div>
            <div class="pager-nav">
                <a href="<?= base_url('admin/scolarite/students?' . http_build_query(array_merge($queryBase, ['page' => 1]))) ?>"
                   class="pager-btn <?= $currentPage <= 1 ? 'disabled' : '' ?>" title="Première page">
                    <i class="fas fa-angle-double-left"></i>
                </a>
                <a href="<?= base_url('admin/scolarite/students?' . http_build_query(array_merge($queryBase, ['page' => max(1, $currentPage - 1)]))) ?>"
                   class="pager-btn <?= $currentPage <= 1 ? 'disabled' : '' ?>">
                    <i class="fas fa-angle-left"></i>
                </a>
                <?php
                $start = max(1, $currentPage - 2);
                $end   = min($totalPages, $currentPage + 2);
                for ($p = $start; $p <= $end; $p++): ?>
                <a href="<?= base_url('admin/scolarite/students?' . http_build_query(array_merge($queryBase, ['page' => $p]))) ?>"
                   class="pager-btn <?= $p === $currentPage ? 'active' : '' ?>"><?= $p ?></a>
                <?php endfor; ?>
                <a href="<?= base_url('admin/scolarite/students?' . http_build_query(array_merge($queryBase, ['page' => min($totalPages, $currentPage + 1)]))) ?>"
                   class="pager-btn <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
                    <i class="fas fa-angle-right"></i>
                </a>
                <a href="<?= base_url('admin/scolarite/students?' . http_build_query(array_merge($queryBase, ['page' => $totalPages]))) ?>"
                   class="pager-btn <?= $currentPage >= $totalPages ? 'disabled' : '' ?>" title="Dernière page">
                    <i class="fas fa-angle-double-right"></i>
                </a>
            </div>
        </div>
        <?php endif; ?>
    </div>

</div>
<?= $this->endSection() ?>

