<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    /* ETUDES / CYCLES — Charte Vert-Émeraude */
    .cyc-shell { display:flex; flex-direction:column; gap:1.5rem; margin-bottom:2rem; }
    .cyc-hero { background:linear-gradient(135deg,#145a32 0%,#1e8449 55%,#27ae60 100%); border-radius:18px; box-shadow:0 16px 40px rgba(20,90,50,.28); color:#fff; padding:2rem 2.25rem 1.75rem; position:relative; overflow:hidden; }
    .cyc-hero::before { content:''; position:absolute; top:-70px; right:-60px; width:280px; height:280px; border-radius:50%; background:rgba(255,255,255,.06); }
    .cyc-hero::after  { content:''; position:absolute; bottom:-80px; left:-30px; width:210px; height:210px; border-radius:50%; background:rgba(255,255,255,.04); }
    .cyc-hero .eyebrow  { font-size:.68rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; opacity:.75; margin-bottom:.6rem; }
    .cyc-hero .htitle   { font-size:1.75rem; font-weight:800; color:#fff; line-height:1.25; margin:0 0 .5rem; }
    .cyc-hero .hsubtitle{ font-size:.875rem; color:rgba(255,255,255,.88); line-height:1.6; margin:0 0 1.1rem; max-width:46rem; }
    .cyc-hero .htags { display:flex; flex-wrap:wrap; gap:.45rem; margin-bottom:1.25rem; }
    .cyc-hero .htags .tag { background:rgba(255,255,255,.14); border:1px solid rgba(255,255,255,.22); color:#fff; font-size:.72rem; font-weight:600; }
    .cyc-hero .btn-accent { background:#ffd166; border:none; color:#145a32; font-weight:700; border-radius:9px; }
    .cyc-hero .btn-accent:hover { background:#ffbc2e; color:#145a32; }
    .cyc-hero .btn-ghost { background:rgba(255,255,255,.14); border:1px solid rgba(255,255,255,.28); color:#fff; border-radius:9px; }
    .cyc-hero .btn-ghost:hover { background:rgba(255,255,255,.26); color:#fff; }
    .hero-mini { display:grid; grid-template-columns:repeat(2,1fr); gap:.65rem; }
    .hero-mini-cell { background:rgba(255,255,255,.12); border-radius:10px; padding:.85rem .75rem; text-align:center; }
    .hero-mini-cell .msv { font-size:1.7rem; font-weight:800; line-height:1; color:#fff; }
    .hero-mini-cell .msl { font-size:.68rem; opacity:.75; text-transform:uppercase; letter-spacing:.06em; margin-top:.2rem; }
    .cyc-card { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; }
    .cyc-card-hdr { padding:.9rem 1.4rem; border-bottom:1px solid #f2f2f2; background:#fafafa; display:flex; align-items:center; justify-content:space-between; }
    .cyc-card-hdr-title { font-weight:700; font-size:.93rem; color:#363636; display:flex; align-items:center; gap:.5rem; }
    .cyc-card-hdr-title .hbadge { width:30px; height:30px; border-radius:7px; background:linear-gradient(135deg,#145a32,#27ae60); display:flex; align-items:center; justify-content:center; color:#fff; font-size:.8rem; }
    .pro-table { width:100%; border-collapse:collapse; }
    .pro-table thead th { padding:.7rem 1rem; font-size:.69rem; font-weight:700; text-transform:uppercase; letter-spacing:.07em; color:#888; border-bottom:2px solid #f2f2f2; white-space:nowrap; }
    .pro-table tbody td { padding:.9rem 1rem; font-size:.875rem; border-bottom:1px solid #f5f5f5; vertical-align:middle; }
    .pro-table tbody tr:hover td { background:#f2fff7; }
    .pro-table tbody tr:last-child td { border-bottom:none; }
    .cycle-code { font-family:monospace; font-size:.82rem; font-weight:700; color:#145a32; background:#e8f8ee; padding:.18rem .55rem; border-radius:6px; }
    .status-badge { display:inline-flex; align-items:center; gap:.3rem; padding:.22rem .65rem; border-radius:20px; font-size:.7rem; font-weight:700; }
    .sb-on  { background:#e6f9f0; color:#1a7a4a; border:1px solid #b2e8cc; }
    .sb-off { background:#fdecea; color:#a32010; border:1px solid #f5b8b0; }
    .class-pill { background:#e8e8ff; color:#5b6fd8; border-radius:20px; padding:.18rem .55rem; font-size:.72rem; font-weight:700; }
    .cap-text { font-size:.78rem; color:#888; }
    .empty-state { display:flex; flex-direction:column; align-items:center; gap:.6rem; padding:3rem 1rem; color:#bbb; font-size:.875rem; }
    .empty-state i { font-size:2.5rem; opacity:.25; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$totalCycles  = count($cycles ?? []);
$activeCycles = count(array_filter($cycles ?? [], fn($c) => ($c['is_active'] ?? 0)));
$totalClasses = array_sum(array_column($cycles ?? [], 'class_count'));
$totalCap     = array_sum(array_column($cycles ?? [], 'total_capacity'));
?>
<div class="cyc-shell">

    <section class="cyc-hero">
        <div class="columns is-vcentered is-variable is-6">
            <div class="column is-7-widescreen is-8-desktop">
                <p class="eyebrow"><i class="fas fa-layer-group" style="margin-right:6px;"></i>Module Études — Organisation Pédagogique</p>
                <h1 class="htitle">Gestion des Cycles d'Études</h1>
                <p class="hsubtitle">Maternelle, Primaire, Secondaire, Supérieur — structurez les niveaux d'études conformément au système éducatif camerounais. <?= number_format($totalCycles) ?> cycle(s) configuré(s).</p>
                <div class="htags">
                    <span class="tag"><span class="icon is-small"><i class="fas fa-layer-group"></i></span><span><?= number_format($totalCycles) ?> cycles</span></span>
                    <span class="tag"><span class="icon is-small"><i class="fas fa-chalkboard"></i></span><span><?= number_format($totalClasses) ?> classes associées</span></span>
                    <span class="tag"><span class="icon is-small"><i class="fas fa-users"></i></span><span><?= number_format($totalCap) ?> places capacité</span></span>
                </div>
                <div class="buttons mb-0">
                    <a href="<?= base_url('admin/etudes/cycles/create') ?>" class="button btn-accent is-small"><span class="icon is-small"><i class="fas fa-plus"></i></span><span>Nouveau Cycle</span></a>
                    <a href="<?= base_url('admin/etudes/classes') ?>" class="button btn-ghost is-small"><span class="icon is-small"><i class="fas fa-chalkboard"></i></span><span>Classes</span></a>
                    <a href="<?= base_url('admin/etudes') ?>" class="button btn-ghost is-small"><span class="icon is-small"><i class="fas fa-home"></i></span><span>Tableau de bord</span></a>
                </div>
            </div>
            <div class="column is-5-widescreen is-4-desktop">
                <div class="hero-mini">
                    <div class="hero-mini-cell"><div class="msv"><?= number_format($totalCycles) ?></div><div class="msl">Total cycles</div></div>
                    <div class="hero-mini-cell"><div class="msv"><?= number_format($activeCycles) ?></div><div class="msl">Actifs</div></div>
                    <div class="hero-mini-cell"><div class="msv"><?= number_format($totalClasses) ?></div><div class="msl">Classes</div></div>
                    <div class="hero-mini-cell"><div class="msv"><?= number_format($totalCap) ?></div><div class="msl">Capacité</div></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Messages flash -->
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

    <div class="cyc-card">
        <div class="cyc-card-hdr">
            <div class="cyc-card-hdr-title">
                <div class="hbadge"><i class="fas fa-layer-group"></i></div>
                Liste des Cycles
                <span style="background:#e8f8ee;color:#145a32;font-size:.7rem;font-weight:700;padding:.15rem .55rem;border-radius:20px;margin-left:.4rem;"><?= number_format($totalCycles) ?> cycle(s)</span>
            </div>
            <a href="<?= base_url('admin/etudes/cycles/create') ?>" class="button is-small" style="background:#ffd166;color:#145a32;border:none;border-radius:8px;font-weight:600;">
                <span class="icon is-small"><i class="fas fa-plus"></i></span><span>Nouveau Cycle</span>
            </a>
        </div>
        <div style="overflow-x:auto;">
            <?php if (!empty($cycles)): ?>
            <table class="pro-table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Nom du Cycle</th>
                        <th>Classes</th>
                        <th>Capacité Totale</th>
                        <th>Description</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cycles as $cycle): ?>
                    <tr>
                        <td><span class="cycle-code"><?= esc($cycle['code']) ?></span></td>
                        <td><strong style="color:#1a1a2e;"><?= esc($cycle['name']) ?></strong></td>
                        <td><span class="class-pill"><?= (int)($cycle['class_count'] ?? 0) ?> classe(s)</span></td>
                        <td><span class="cap-text"><i class="fas fa-users" style="font-size:.7rem;margin-right:3px;color:#888;"></i><?= number_format((int)($cycle['total_capacity'] ?? 0)) ?> élèves</span></td>
                        <td style="max-width:200px;"><span style="font-size:.8rem;color:#666;"><?= esc(mb_strimwidth($cycle['description'] ?? '—', 0, 60, '…')) ?></span></td>
                        <td>
                            <?php if ($cycle['is_active']): ?>
                            <span class="status-badge sb-on"><i class="fas fa-circle" style="font-size:.45rem;"></i> Actif</span>
                            <?php else: ?>
                            <span class="status-badge sb-off"><i class="fas fa-circle" style="font-size:.45rem;"></i> Inactif</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="buttons are-small mb-0">
                                <a href="<?= base_url('admin/etudes/cycles/edit/' . $cycle['id']) ?>" class="button is-small" style="background:#fff8e6;color:#9a6300;border:1px solid #ffd980;border-radius:7px;" title="Modifier"><span class="icon is-small"><i class="fas fa-edit"></i></span></a>
                                <form method="post" action="<?= base_url('admin/etudes/cycles/delete/' . $cycle['id']) ?>" style="display:inline;" onsubmit="return confirm('Supprimer le cycle &quot;<?= esc($cycle['name']) ?>&quot; ? Les classes actives associées bloqueront la suppression.')">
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
                <i class="fas fa-layer-group"></i>
                <span>Aucun cycle configuré</span>
                <a href="<?= base_url('admin/etudes/cycles/create') ?>" class="button is-small" style="background:linear-gradient(135deg,#145a32,#27ae60);color:#fff;border:none;border-radius:8px;margin-top:.5rem;">
                    <span class="icon is-small"><i class="fas fa-plus"></i></span><span>Créer le premier cycle</span>
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
