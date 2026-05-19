<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .logs-shell { display:flex; flex-direction:column; gap:1.35rem; margin-bottom:2rem; }
    .logs-hero { background:linear-gradient(135deg,#1f2937 0%,#334155 58%,#475569 100%); border-radius:18px; box-shadow:0 18px 42px rgba(31,41,55,.25); color:#fff; padding:1.95rem 2.1rem 1.6rem; }
    .logs-hero .eyebrow { font-size:.68rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; opacity:.8; margin-bottom:.5rem; }
    .logs-hero .htitle { font-size:1.75rem; font-weight:800; line-height:1.25; margin:0 0 .45rem; color:#fff; }
    .logs-hero .hsubtitle { font-size:.88rem; line-height:1.6; margin:0; color:rgba(255,255,255,.92); max-width:52rem; }
    .logs-hero .tag { background:rgba(15,23,42,.35); color:#fff; border:1px solid rgba(255,255,255,.35); }

    .logs-card { background:#fff; border-radius:14px; box-shadow:0 2px 14px rgba(0,0,0,.06); overflow:hidden; }
    .logs-card-h { padding:.9rem 1.2rem; border-bottom:1px solid #edf1f4; background:#f8fbfd; font-size:.92rem; font-weight:700; color:#2f3542; }
    .logs-card-b { padding:1.2rem; }

    .stats-grid { display:grid; grid-template-columns:repeat(6, minmax(0,1fr)); gap:.7rem; }
    @media(max-width:1100px){ .stats-grid { grid-template-columns:repeat(3, minmax(0,1fr)); } }
    @media(max-width:640px){ .stats-grid { grid-template-columns:repeat(2, minmax(0,1fr)); } }
    .stat-chip { border-radius:10px; padding:.7rem .6rem; text-align:center; border:1px solid #e9eef4; background:#fff; }
    .stat-chip .v { font-size:1.15rem; font-weight:800; line-height:1; }
    .stat-chip .l { font-size:.67rem; text-transform:uppercase; letter-spacing:.06em; color:#738194; margin-top:.2rem; }
    .s-critical .v { color:#b42318; }
    .s-error .v { color:#c2410c; }
    .s-warning .v { color:#b45309; }
    .s-info .v { color:#1d4ed8; }
    .s-debug .v { color:#6d28d9; }
    .s-other .v { color:#334155; }

    .label { font-size:.74rem; text-transform:uppercase; letter-spacing:.04em; color:#6b7280; }
    .input, .select select { border-radius:8px; }

    .file-list { display:flex; flex-direction:column; gap:.5rem; max-height:580px; overflow:auto; }
    .file-item { display:block; text-decoration:none; color:#334155; border:1px solid #e9eef4; border-radius:10px; padding:.62rem .7rem; background:#fff; }
    .file-item:hover { background:#f8fbff; border-color:#d7e5fb; }
    .file-item.is-active { background:#eaf2ff; border-color:#93c5fd; }
    .file-meta { font-size:.72rem; color:#7a8698; margin-top:.1rem; }

    .log-board { background:#0f172a; border-radius:12px; border:1px solid #1e293b; max-height:640px; overflow:auto; padding:.75rem; }
    .log-line { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace; font-size:.78rem; color:#dbe8ff; padding:.22rem .4rem; border-radius:6px; margin-bottom:.2rem; white-space:pre-wrap; word-break:break-word; }
    .log-line.level-critical { color:#fecaca; background:rgba(127,29,29,.38); }
    .log-line.level-error { color:#fed7aa; background:rgba(124,45,18,.34); }
    .log-line.level-warning { color:#fde68a; background:rgba(113,63,18,.28); }
    .log-line.level-info { color:#bfdbfe; background:rgba(30,64,175,.25); }
    .log-line.level-debug { color:#ddd6fe; background:rgba(91,33,182,.25); }

    .action-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:.65rem; }
    @media(max-width:540px){ .action-grid { grid-template-columns:1fr; } }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="logs-shell">
    <nav class="breadcrumb" aria-label="breadcrumbs">
        <ul>
            <li><a href="<?= base_url('admin/configuration') ?>">Configuration</a></li>
            <li class="is-active"><a href="#" aria-current="page">Journaux</a></li>
        </ul>
    </nav>

    <section class="logs-hero">
        <div class="columns is-vcentered is-variable is-6">
            <div class="column is-8-desktop">
                <p class="eyebrow"><i class="fas fa-clipboard-list" style="margin-right:6px;"></i>Observabilite et traces</p>
                <h1 class="htitle">Journaux Système</h1>
                <p class="hsubtitle">Surveillez les erreurs, avertissements et événements applicatifs pour maintenir la continuité pédagogique et administrative de l’établissement.</p>
            </div>
            <div class="column is-4-desktop">
                <div class="tags is-justify-content-flex-end">
                    <span class="tag is-medium"><i class="fas fa-file" style="margin-right:5px;"></i><?= number_format(count($log_files ?? [])) ?> fichier(s)</span>
                    <span class="tag is-medium"><i class="fas fa-stream" style="margin-right:5px;"></i><?= number_format(count($recent_log_lines ?? [])) ?> ligne(s)</span>
                </div>
            </div>
        </div>
    </section>

    <?php if (!empty($today_log_file)): ?>
        <div class="notification is-success is-light mb-0">
            <strong>Statut du jour (<?= esc(date('d/m/Y')) ?>):</strong>
            Fichier <strong><?= esc($today_log_file['name']) ?></strong> détecté,
            mis à jour le <strong><?= esc($today_log_file['modified_at']) ?></strong>
            avec <strong><?= number_format((int)($today_log_lines ?? 0)) ?> ligne(s)</strong>.
        </div>
    <?php else: ?>
        <div class="notification is-warning is-light mb-0">
            <strong>Statut du jour (<?= esc(date('d/m/Y')) ?>):</strong>
            aucun fichier de log daté d'aujourd'hui n'a été trouvé.
        </div>
    <?php endif; ?>

    <div class="logs-card">
        <div class="logs-card-h">Indicateurs sur la sélection courante</div>
        <div class="logs-card-b">
            <div class="stats-grid">
                <div class="stat-chip s-critical"><div class="v"><?= number_format((int)($log_level_stats['critical'] ?? 0)) ?></div><div class="l">Critical</div></div>
                <div class="stat-chip s-error"><div class="v"><?= number_format((int)($log_level_stats['error'] ?? 0)) ?></div><div class="l">Error</div></div>
                <div class="stat-chip s-warning"><div class="v"><?= number_format((int)($log_level_stats['warning'] ?? 0)) ?></div><div class="l">Warning</div></div>
                <div class="stat-chip s-info"><div class="v"><?= number_format((int)($log_level_stats['info'] ?? 0)) ?></div><div class="l">Info</div></div>
                <div class="stat-chip s-debug"><div class="v"><?= number_format((int)($log_level_stats['debug'] ?? 0)) ?></div><div class="l">Debug</div></div>
                <div class="stat-chip s-other"><div class="v"><?= number_format((int)($log_level_stats['other'] ?? 0)) ?></div><div class="l">Autres</div></div>
            </div>
        </div>
    </div>

    <div class="columns is-variable is-4">
        <div class="column is-4-desktop">
            <div class="logs-card">
                <div class="logs-card-h">Fichiers de logs</div>
                <div class="logs-card-b">
                    <?php if (!empty($log_files)): ?>
                        <div class="file-list">
                            <?php foreach ($log_files as $file): ?>
                                <a class="file-item <?= (($selected_file ?? '') === ($file['name'] ?? '')) ? 'is-active' : '' ?>" href="<?= base_url('admin/configuration/logs?file=' . urlencode($file['name']) . '&lines=' . (int)($selected_limit ?? 120)) ?>">
                                    <strong><?= esc($file['name']) ?></strong>
                                    <div class="file-meta"><?= number_format(((int) $file['size']) / 1024, 1) ?> KB • <?= esc($file['modified_at']) ?></div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="has-text-grey">Aucun fichier log disponible.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="logs-card" style="margin-top:1rem;">
                <div class="logs-card-h">Actions Maintenance</div>
                <div class="logs-card-b">
                    <div class="action-grid">
                        <a class="button is-link is-light" href="<?= base_url('admin/configuration/diagnostics') ?>">Diagnostics</a>
                        <a class="button is-primary is-light" href="<?= base_url('admin/configuration/backup') ?>">Sauvegardes</a>
                        <a class="button is-warning is-light" href="<?= base_url('admin/configuration/generate-report') ?>" target="_blank">Rapport JSON</a>
                        <button class="button is-danger is-light" onclick="clearConfigCache()">Vider le cache</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="column is-8-desktop">
            <div class="logs-card">
                <div class="logs-card-h">Lecture des journaux</div>
                <div class="logs-card-b">
                    <form method="get" action="<?= base_url('admin/configuration/logs') ?>" class="mb-4">
                        <div class="columns is-variable is-3">
                            <div class="column is-7">
                                <div class="field mb-0">
                                    <label class="label">Fichier sélectionné</label>
                                    <div class="select is-fullwidth">
                                        <select name="file">
                                            <?php foreach (($log_files ?? []) as $file): ?>
                                                <option value="<?= esc($file['name']) ?>" <?= (($selected_file ?? '') === ($file['name'] ?? '')) ? 'selected' : '' ?>>
                                                    <?= esc($file['name']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="column is-3">
                                <div class="field mb-0">
                                    <label class="label">Nombre de lignes</label>
                                    <input class="input" type="number" name="lines" min="50" max="500" step="10" value="<?= (int)($selected_limit ?? 120) ?>">
                                </div>
                            </div>
                            <div class="column is-2 is-flex is-align-items-end">
                                <button class="button is-info is-fullwidth" type="submit">Charger</button>
                            </div>
                        </div>
                    </form>

                    <?php if (!empty($selected_file_meta)): ?>
                        <p class="mb-3 has-text-grey" style="font-size:.82rem;">
                            Fichier: <strong><?= esc($selected_file_meta['name']) ?></strong>
                            • Taille: <?= number_format(((int) $selected_file_meta['size']) / 1024, 1) ?> KB
                            • Modifié le: <?= esc($selected_file_meta['modified_at']) ?>
                        </p>
                    <?php endif; ?>

                    <div class="log-board">
                        <?php if (!empty($recent_log_lines)): ?>
                            <?php foreach ($recent_log_lines as $line): ?>
                                <?php
                                $upperLine = strtoupper((string) $line);
                                $lineClass = '';
                                if (str_contains($upperLine, 'CRITICAL')) {
                                    $lineClass = 'level-critical';
                                } elseif (str_contains($upperLine, 'ERROR')) {
                                    $lineClass = 'level-error';
                                } elseif (str_contains($upperLine, 'WARNING')) {
                                    $lineClass = 'level-warning';
                                } elseif (str_contains($upperLine, 'INFO')) {
                                    $lineClass = 'level-info';
                                } elseif (str_contains($upperLine, 'DEBUG')) {
                                    $lineClass = 'level-debug';
                                }
                                ?>
                                <div class="log-line <?= $lineClass ?>"><?= esc($line) ?></div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="log-line">Aucune entrée récente disponible.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function clearConfigCache() {
    if (!confirm('Confirmer le vidage du cache applicatif ?')) {
        return;
    }

    fetch('<?= base_url('admin/configuration/clear-cache') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: '<?= csrf_token() ?>=<?= csrf_hash() ?>'
    })
    .then((response) => response.json())
    .then((data) => {
        alert(data.message || (data.success ? 'Cache vidé.' : 'Erreur de cache.'));
    })
    .catch(() => alert('Erreur lors du vidage du cache.'));
}
</script>
<?= $this->endSection() ?>