<?php require_once __DIR__ . '/../layouts/admin_header.php'; ?>

<?php
$settings = [];
if (!empty($parametres) && is_array($parametres)) {
    foreach ($parametres as $p) {
        $key = $p['cle'] ?? ($p['nom'] ?? null);
        $val = $p['couleur'] ?? ($p['valeur'] ?? ($p['valeur_defaut'] ?? null));
        if ($key) $settings[$key] = $val;
    }
}
$logoPath    = $settings['logo_path']   ?? 'assets/images/logo2.svg';
$themeColor  = $settings['theme_color'] ?? '#0d6efd';
$accentColor = $settings['accent_color'] ?? '#6c757d';
?>

<div class="header-gradient d-flex justify-content-between align-items-center mb-4">
  <div>
    <h4 class="fw-bold mb-1" style="font-size:1.5rem"><i class="fas fa-cog me-2" style="color:#00B4D8"></i>Paramètres</h4>
    <p class="mb-0 opacity-75 small">Consultez et mettez à jour les paramètres système de votre application.</p>
  </div>
</div>

<?php if (!empty($message)): ?>
  <div class="alert alert-<?= $message['type'] ?? 'info' ?> alert-dismissible fade show">
    <?= htmlspecialchars($message['message'] ?? '') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>

<!-- Formulaire paramètres -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
  <div class="card-header bg-white border-bottom px-4 py-3 rounded-top-4">
    <span class="fw-bold text-dark"><i class="fas fa-sliders-h me-2 text-muted"></i>Modifier les paramètres</span>
  </div>
  <div class="card-body p-4">
    <form method="post" action="index.php?action=admin-save-parametres" enctype="multipart/form-data">
      <div class="row g-4">
        <div class="col-md-6">
          <div class="mb-3">
            <label class="form-label fw-semibold">Nom de l'application</label>
            <input type="text" name="app_name" class="form-control"
                   value="<?= htmlspecialchars($settings['app_name'] ?? 'PressNet') ?>">
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Email de notification</label>
            <input type="email" name="site_email" class="form-control"
                   value="<?= htmlspecialchars($settings['site_email'] ?? '') ?>">
          </div>
        </div>
        <div class="col-md-6">
          <div class="mb-3">
            <label class="form-label fw-semibold">Couleur principale (thème)</label>
            <input type="color" name="theme_color" class="form-control form-control-color"
                   value="<?= htmlspecialchars($settings['theme_color'] ?? '#0d6efd') ?>">
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Couleur secondaire (accent)</label>
            <input type="color" name="accent_color" class="form-control form-control-color"
                   value="<?= htmlspecialchars($settings['accent_color'] ?? '#6c757d') ?>">
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Logo de l'application</label>
            <input type="file" name="logo" class="form-control" accept="image/png,image/jpeg,image/webp,image/svg+xml">
            <div class="form-text">Laissez vide pour conserver le logo actuel.</div>
          </div>
        </div>
      </div>
      <div class="pt-2">
        <button class="btn btn-primary"><i class="fas fa-save me-2"></i>Enregistrer les paramètres</button>
      </div>
    </form>
  </div>
</div>

<!-- Aperçu -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
  <div class="card-header bg-white border-bottom px-4 py-3 rounded-top-4">
    <span class="fw-bold text-dark"><i class="fas fa-eye me-2 text-muted"></i>Aperçu rapide</span>
  </div>
  <div class="card-body p-4">
    <div class="d-flex align-items-center gap-3 mb-3">
      <img src="<?= htmlspecialchars($logoPath) ?>" alt="Logo"
           style="width:56px;height:56px;object-fit:contain;border-radius:10px;border:1px solid #e5e7eb;background:#fff;">
      <div>
        <div class="fw-semibold"><?= htmlspecialchars($settings['app_name'] ?? 'PressNet') ?></div>
        <div class="small text-muted">Thème : <?= htmlspecialchars($themeColor) ?> / <?= htmlspecialchars($accentColor) ?></div>
      </div>
    </div>
    <div class="d-flex gap-2">
      <span class="badge" style="background:<?= htmlspecialchars($themeColor) ?>;color:#fff">Principal</span>
      <span class="badge" style="background:<?= htmlspecialchars($accentColor) ?>;color:#fff">Accent</span>
    </div>
  </div>
</div>

<!-- Tableau des paramètres -->
<div class="card border-0 shadow-sm rounded-4">
  <div class="card-header bg-white border-bottom px-4 py-3 rounded-top-4">
    <span class="fw-bold text-dark"><i class="fas fa-table me-2 text-muted"></i>Paramètres enregistrés</span>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th class="px-4 text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Clé</th>
          <th class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Valeur</th>
          <th class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Date MAJ</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($parametres)): ?>
          <tr><td colspan="3" class="text-center text-muted py-4">Aucun paramètre enregistré.</td></tr>
        <?php else: ?>
          <?php foreach ($parametres as $param): ?>
            <tr>
              <td class="px-4"><div class="fw-semibold"><?= htmlspecialchars($param['cle'] ?? '---') ?></div></td>
              <td class="text-muted small"><?= htmlspecialchars($param['couleur'] ?? ($param['valeur'] ?? '---')) ?></td>
              <td class="text-muted small"><?= htmlspecialchars($param['dateMaj'] ?? ($param['date_maj'] ?? '---')) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>
