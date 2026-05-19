<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    /* ETUDES / CLASSES — Charte Indigo/Violet */
    .cls-shell { display:flex; flex-direction:column; gap:1.5rem; margin-bottom:2rem; }
    .cls-hero { background:linear-gradient(135deg,#3a2a7a 0%,#667eea 60%,#764ba2 100%); border-radius:18px; box-shadow:0 18px 44px rgba(58,42,122,.28); color:#fff; padding:2rem 2.25rem 1.75rem; position:relative; overflow:hidden; }
    .cls-hero::before { content:''; position:absolute; top:-80px; right:-60px; width:300px; height:300px; border-radius:50%; background:rgba(255,255,255,.06); }
    .cls-hero::after  { content:''; position:absolute; bottom:-90px; left:-40px; width:240px; height:240px; border-radius:50%; background:rgba(255,255,255,.04); }
    .cls-hero .eyebrow   { font-size:.68rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; opacity:.75; margin-bottom:.6rem; }
    .cls-hero .htitle    { font-size:1.75rem; font-weight:800; color:#fff; line-height:1.25; margin:0 0 .5rem; }
    .cls-hero .hsubtitle { font-size:.875rem; color:rgba(255,255,255,.88); line-height:1.6; margin:0 0 1.1rem; max-width:46rem; }
    .cls-hero .htags { display:flex; flex-wrap:wrap; gap:.45rem; margin-bottom:1.25rem; }
    .cls-hero .htags .tag { background:rgba(255,255,255,.14); border:1px solid rgba(255,255,255,.22); color:#fff; font-size:.72rem; font-weight:600; }
    .cls-hero .btn-accent { background:#ffd166; border:none; color:#2d1b69; font-weight:700; border-radius:9px; }
    .cls-hero .btn-accent:hover { background:#ffbc2e; color:#2d1b69; }
    .cls-hero .btn-ghost  { background:rgba(255,255,255,.14); border:1px solid rgba(255,255,255,.28); color:#fff; border-radius:9px; }
    .cls-hero .btn-ghost:hover { background:rgba(255,255,255,.26); color:#fff; }
    .hero-mini { display:grid; grid-template-columns:repeat(2,1fr); gap:.65rem; }
    .hero-mini-cell { background:rgba(255,255,255,.12); border-radius:10px; padding:.85rem .75rem; text-align:center; }
    .hero-mini-cell .msv { font-size:1.7rem; font-weight:800; line-height:1; color:#fff; }
    .hero-mini-cell .msl { font-size:.68rem; opacity:.75; text-transform:uppercase; letter-spacing:.06em; margin-top:.2rem; }
    .sco-card { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; }
    .sco-card-hdr { padding:.9rem 1.4rem; border-bottom:1px solid #f2f2f2; background:#fafafa; display:flex; align-items:center; justify-content:space-between; }
    .sco-card-hdr-title { font-weight:700; font-size:.93rem; color:#363636; display:flex; align-items:center; gap:.5rem; }
    .sco-card-hdr-title .hbadge { width:30px; height:30px; border-radius:7px; background:linear-gradient(135deg,#3a2a7a,#667eea); display:flex; align-items:center; justify-content:center; color:#fff; font-size:.8rem; }
    .sco-card-body { padding:1.25rem 1.4rem; }
    .pro-table { width:100%; border-collapse:collapse; }
    .pro-table thead th { padding:.7rem 1rem; font-size:.69rem; font-weight:700; text-transform:uppercase; letter-spacing:.07em; color:#888; border-bottom:2px solid #f2f2f2; white-space:nowrap; }
    .pro-table tbody td { padding:.82rem 1rem; font-size:.875rem; border-bottom:1px solid #f5f5f5; vertical-align:middle; }
    .pro-table tbody tr:hover td { background:#f7f7ff; }
    .pro-table tbody tr:last-child td { border-bottom:none; }
    .code-badge { font-family:monospace; font-size:.82rem; font-weight:700; color:#3a2a7a; background:#f0f0ff; padding:.18rem .55rem; border-radius:6px; }
    .cycle-badge { background:#e8f8ee; color:#145a32; border-radius:20px; padding:.18rem .55rem; font-size:.72rem; font-weight:700; }
    .lvl-badge { background:#e8e8ff; color:#5b6fd8; border-radius:20px; padding:.18rem .55rem; font-size:.72rem; font-weight:700; }
    .cap-bar-wrap { display:flex; align-items:center; gap:.5rem; }
    .cap-bar-bg { flex:1; height:6px; background:#f2f2f2; border-radius:3px; overflow:hidden; }
    .cap-bar-fill { height:6px; border-radius:3px; transition:width .4s; }
    .cb-ok   { background:linear-gradient(90deg,#27ae60,#52b788); }
    .cb-warn { background:linear-gradient(90deg,#e67e22,#f39c12); }
    .cb-full { background:linear-gradient(90deg,#c0392b,#e74c3c); }
    .cap-txt { font-size:.75rem; color:#888; white-space:nowrap; }
    .status-badge { display:inline-flex; align-items:center; gap:.3rem; padding:.22rem .65rem; border-radius:20px; font-size:.7rem; font-weight:700; }
    .sb-on  { background:#e6f9f0; color:#1a7a4a; border:1px solid #b2e8cc; }
    .sb-off { background:#fdecea; color:#a32010; border:1px solid #f5b8b0; }
    .pager-bar { display:flex; align-items:center; justify-content:space-between; padding:1rem 1.4rem; border-top:1px solid #f2f2f2; flex-wrap:wrap; gap:.5rem; }
    .pager-info { font-size:.78rem; color:#888; }
    .pager-nav { display:flex; gap:.4rem; }
    .pager-btn { display:flex; align-items:center; justify-content:center; width:34px; height:34px; border-radius:8px; font-size:.8rem; font-weight:600; border:1.5px solid #e8e8e8; color:#555; text-decoration:none; transition:all .18s; }
    .pager-btn:hover { border-color:#667eea; color:#667eea; background:#f0f0ff; }
    .pager-btn.active { background:linear-gradient(135deg,#3a2a7a,#667eea); color:#fff; border-color:transparent; }
    .pager-btn.disabled { opacity:.35; cursor:not-allowed; pointer-events:none; }
    .empty-state { display:flex; flex-direction:column; align-items:center; gap:.6rem; padding:3rem 1rem; color:#bbb; font-size:.875rem; }
    .empty-state i { font-size:2.5rem; opacity:.25; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$currentPage  = (int)($current_page ?? 1);
$totalPages   = (int)($total_pages ?? 1);
$filteredTotal = (int)($filtered_total ?? count($classes ?? []));
$queryBase = array_filter([
    'search'   => $filters['search'] ?? null,
    'cycle_id' => $filters['cycle_id'] ?? null,
    'level'    => $filters['level'] ?? null,
    'status'   => $filters['status'] ?? null,
    'per_page' => $per_page ?? 10,
], fn($v) => $v !== null && $v !== '');
?>
<div class="cls-shell">

    <section class="cls-hero">
        <div class="columns is-vcentered is-variable is-6">
            <div class="column is-7-widescreen is-8-desktop">
                <p class="eyebrow"><i class="fas fa-chalkboard" style="margin-right:6px;"></i>Module Études — Structure Scolaire</p>
                <h1 class="htitle">Gestion des Classes</h1>
                <p class="hsubtitle">CP, CE1, CM1, 6ème, 3ème, Terminale — supervisez effectifs, capacités et cycles. <?= number_format($active_classes ?? 0) ?> classe(s) active(s) sur <?= number_format($total_classes ?? 0) ?> configurée(s).</p>
                <div class="htags">
                    <span class="tag"><span class="icon is-small"><i class="fas fa-chalkboard"></i></span><span><?= number_format($total_classes ?? 0) ?> classes</span></span>
                    <span class="tag"><span class="icon is-small"><i class="fas fa-layer-group"></i></span><span><?= number_format($total_cycles ?? 0) ?> cycles</span></span>
                    <span class="tag"><span class="icon is-small"><i class="fas fa-users"></i></span><span><?= number_format($total_students ?? 0) ?> élèves</span></span>
                </div>
                <div class="buttons mb-0">
                    <a href="<?= base_url('admin/etudes/classes/create') ?>" class="button btn-accent is-small"><span class="icon is-small"><i class="fas fa-plus"></i></span><span>Nouvelle Classe</span></a>
                    <a href="<?= base_url('admin/etudes/cycles') ?>" class="button btn-ghost is-small"><span class="icon is-small"><i class="fas fa-layer-group"></i></span><span>Cycles</span></a>
                    <a href="<?= base_url('admin/etudes') ?>" class="button btn-ghost is-small"><span class="icon is-small"><i class="fas fa-home"></i></span><span>Études</span></a>
                </div>
            </div>
            <div class="column is-5-widescreen is-4-desktop">
                <div class="hero-mini">
                    <div class="hero-mini-cell"><div class="msv"><?= number_format($total_classes ?? 0) ?></div><div class="msl">Total classes</div></div>
                    <div class="hero-mini-cell"><div class="msv"><?= number_format($active_classes ?? 0) ?></div><div class="msl">Actives</div></div>
                    <div class="hero-mini-cell"><div class="msv"><?= number_format($total_students ?? 0) ?></div><div class="msl">Élèves</div></div>
                    <div class="hero-mini-cell"><div class="msv"><?= number_format($total_cycles ?? 0) ?></div><div class="msl">Cycles</div></div>
                </div>
            </div>
        </div>
    </section>

    <?php if (session()->has('success')): ?>
    <div class="notification is-success is-light" style="border-radius:10px;border-left:4px solid #27ae60;">
        <button class="delete"></button>
        <i class="fas fa-check-circle" style="margin-right:6px;"></i><?= esc(session('success')) ?>
    </div>
    <?php endif; ?>
    <?php if (session()->has('error')): ?>
    <div class="notification is-danger is-light" style="border-radius:10px;border-left:4px solid #e74c3c;">
        <button class="delete"></button>
        <i class="fas fa-exclamation-circle" style="margin-right:6px;"></i><?= esc(session('error')) ?>
    </div>
    <?php endif; ?>

    <!-- Filtres -->
    <div class="sco-card">
        <div class="sco-card-hdr">
            <div class="sco-card-hdr-title"><div class="hbadge"><i class="fas fa-filter"></i></div>Filtres de Recherche</div>
        </div>
        <div class="sco-card-body">
            <form method="GET" action="<?= base_url('admin/etudes/classes') ?>">
                <div class="columns is-variable is-3 is-multiline">
                    <div class="column is-4">
                        <div class="field"><label class="label is-small">Recherche</label>
                            <div class="control has-icons-left"><input class="input is-small" type="text" name="search" placeholder="Nom, code ou cycle" value="<?= esc($filters['search'] ?? '') ?>"><span class="icon is-small is-left"><i class="fas fa-search"></i></span></div></div>
                    </div>
                    <div class="column is-3">
                        <div class="field"><label class="label is-small">Cycle</label>
                            <div class="control"><div class="select is-fullwidth is-small"><select name="cycle_id">
                                <option value="">Tous les cycles</option>
                                <?php foreach ($cycles as $cyc): ?>
                                <option value="<?= $cyc['id'] ?>" <?= ($filters['cycle_id'] ?? '') == $cyc['id'] ? 'selected' : '' ?>><?= esc($cyc['name']) ?></option>
                                <?php endforeach; ?>
                            </select></div></div></div>
                    </div>
                    <div class="column is-2">
                        <div class="field"><label class="label is-small">Statut</label>
                            <div class="control"><div class="select is-fullwidth is-small"><select name="status">
                                <option value="">Tous</option>
                                <option value="1" <?= ($filters['status'] ?? '') === '1' ? 'selected' : '' ?>>Actif</option>
                                <option value="0" <?= ($filters['status'] ?? '') === '0' ? 'selected' : '' ?>>Inactif</option>
                            </select></div></div></div>
                    </div>
                    <div class="column is-1">
                        <div class="field"><label class="label is-small">Par page</label>
                            <div class="control"><div class="select is-small is-fullwidth"><select name="per_page">
                                <?php foreach ($per_page_options as $opt): ?>
                                <option value="<?= $opt ?>" <?= (int)($per_page ?? 10) === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                                <?php endforeach; ?>
                            </select></div></div></div>
                    </div>
                </div>
                <div class="buttons mt-2 mb-0">
                    <button type="submit" class="button is-small" style="background:linear-gradient(135deg,#3a2a7a,#667eea);color:#fff;border:none;border-radius:8px;font-weight:600;"><span class="icon is-small"><i class="fas fa-search"></i></span><span>Filtrer</span></button>
                    <a href="<?= base_url('admin/etudes/classes') ?>" class="button is-small is-light" style="border-radius:8px;"><span class="icon is-small"><i class="fas fa-times"></i></span><span>Réinitialiser</span></a>
                </div>
            </form>
        </div>
    </div>

    <!-- Liste -->
    <div class="sco-card">
        <div class="sco-card-hdr">
            <div class="sco-card-hdr-title">
                <div class="hbadge"><i class="fas fa-list"></i></div>
                Liste des Classes
                <span style="background:#f0f0ff;color:#5b6fd8;font-size:.7rem;font-weight:700;padding:.15rem .55rem;border-radius:20px;margin-left:.4rem;"><?= number_format($filteredTotal) ?> résultat(s)</span>
            </div>
            <a href="<?= base_url('admin/etudes/classes/create') ?>" class="button is-small" style="background:#ffd166;color:#2d1b69;border:none;border-radius:8px;font-weight:600;"><span class="icon is-small"><i class="fas fa-plus"></i></span><span>Nouvelle Classe</span></a>
        </div>
        <div style="overflow-x:auto;">
            <?php if (!empty($classes)): ?>
            <table class="pro-table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Nom de la Classe</th>
                        <th>Cycle</th>
                        <th>Niveau</th>
                        <th>Effectif / Capacité</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($classes as $cls):
                    $students = (int)($cls['student_count'] ?? 0);
                    $capacity = (int)($cls['capacity'] ?? 1);
                    $pct = $capacity > 0 ? min(100, round(($students / $capacity) * 100)) : 0;
                    $barClass = $pct >= 90 ? 'cb-full' : ($pct >= 70 ? 'cb-warn' : 'cb-ok');
                    ?>
                    <tr>
                        <td><span class="code-badge"><?= esc($cls['code']) ?></span></td>
                        <td><strong style="color:#1a1a2e;"><?= esc($cls['name']) ?></strong></td>
                        <td><?php if (!empty($cls['cycle_name'])): ?><span class="cycle-badge"><?= esc($cls['cycle_name']) ?></span><?php else: ?><span style="color:#bbb;">—</span><?php endif; ?></td>
                        <td><span class="lvl-badge">Niv. <?= (int)$cls['level'] ?></span></td>
                        <td>
                            <div class="cap-bar-wrap">
                                <span class="cap-txt"><?= $students ?>/<?= $capacity ?></span>
                                <div class="cap-bar-bg"><div class="cap-bar-fill <?= $barClass ?>" style="width:<?= $pct ?>%"></div></div>
                                <span class="cap-txt" style="color:<?= $pct >= 90 ? '#c0392b' : ($pct >= 70 ? '#e67e22' : '#27ae60') ?>;"><?= $pct ?>%</span>
                            </div>
                        </td>
                        <td><?php if ($cls['is_active']): ?><span class="status-badge sb-on"><i class="fas fa-circle" style="font-size:.45rem;"></i> Actif</span><?php else: ?><span class="status-badge sb-off"><i class="fas fa-circle" style="font-size:.45rem;"></i> Inactif</span><?php endif; ?></td>
                        <td>
                            <div class="buttons are-small mb-0">
                                <a href="<?= base_url('admin/etudes/classes/view/' . $cls['id']) ?>" class="button is-small is-light" style="border-radius:7px;" title="Voir"><span class="icon is-small"><i class="fas fa-eye"></i></span></a>
                                <a href="<?= base_url('admin/etudes/classes/' . $cls['id'] . '/edit') ?>" class="button is-small" style="background:#fff8e6;color:#9a6300;border:1px solid #ffd980;border-radius:7px;" title="Modifier"><span class="icon is-small"><i class="fas fa-edit"></i></span></a>
                                <form method="post" action="<?= base_url('admin/etudes/classes/' . $cls['id'] . '/delete') ?>" style="display:inline;" onsubmit="return confirm('Supprimer la classe &quot;<?= esc($cls['name']) ?>&quot; ? Les élèves inscrits bloqueront la suppression.')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="button is-small is-danger is-light" style="border-radius:7px;" title="Supprimer"><span class="icon is-small"><i class="fas fa-trash"></i></span></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-chalkboard"></i>
                <span>Aucune classe ne correspond aux critères de recherche</span>
                <div class="buttons mt-2">
                    <a href="<?= base_url('admin/etudes/classes') ?>" class="button is-small is-light" style="border-radius:8px;">Réinitialiser</a>
                    <a href="<?= base_url('admin/etudes/classes/create') ?>" class="button is-small" style="background:linear-gradient(135deg,#3a2a7a,#667eea);color:#fff;border:none;border-radius:8px;"><span class="icon is-small"><i class="fas fa-plus"></i></span><span>Créer une classe</span></a>
                </div>
            </div>
            <?php endif; ?>
        </div>
        <?php if ($totalPages > 1): ?>
        <div class="pager-bar">
            <div class="pager-info">Page <?= $currentPage ?> / <?= $totalPages ?> &nbsp;—&nbsp; <?= number_format($filteredTotal) ?> classe(s)</div>
            <div class="pager-nav">
                <a href="<?= base_url('admin/etudes/classes?' . http_build_query(array_merge($queryBase, ['page' => 1]))) ?>" class="pager-btn <?= $currentPage <= 1 ? 'disabled' : '' ?>"><i class="fas fa-angle-double-left"></i></a>
                <a href="<?= base_url('admin/etudes/classes?' . http_build_query(array_merge($queryBase, ['page' => max(1, $currentPage - 1)]))) ?>" class="pager-btn <?= $currentPage <= 1 ? 'disabled' : '' ?>"><i class="fas fa-angle-left"></i></a>
                <?php for ($p = max(1, $currentPage - 2); $p <= min($totalPages, $currentPage + 2); $p++): ?>
                <a href="<?= base_url('admin/etudes/classes?' . http_build_query(array_merge($queryBase, ['page' => $p]))) ?>" class="pager-btn <?= $p === $currentPage ? 'active' : '' ?>"><?= $p ?></a>
                <?php endfor; ?>
                <a href="<?= base_url('admin/etudes/classes?' . http_build_query(array_merge($queryBase, ['page' => min($totalPages, $currentPage + 1)]))) ?>" class="pager-btn <?= $currentPage >= $totalPages ? 'disabled' : '' ?>"><i class="fas fa-angle-right"></i></a>
                <a href="<?= base_url('admin/etudes/classes?' . http_build_query(array_merge($queryBase, ['page' => $totalPages]))) ?>" class="pager-btn <?= $currentPage >= $totalPages ? 'disabled' : '' ?>"><i class="fas fa-angle-double-right"></i></a>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
