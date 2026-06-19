<?php require_once __DIR__ . '/../layouts/admin_header.php'; ?>

<?php
// Récupérer le paramètre de recherche
$searchQuery = trim($_GET['search'] ?? '');
$filteredCommandes = $commandes;

// Filtrer les commandes selon la recherche
if (!empty($searchQuery)) {
    $searchLower = strtolower($searchQuery);
    $filteredCommandes = array_filter($commandes, function($cmd) use ($searchLower) {
        $id = strtolower($cmd['id'] ?? '');
        $numero = strtolower('#cmd-' . str_pad($cmd['id'] ?? 0, 4, '0', STR_PAD_LEFT));
        $nom = strtolower($cmd['nom'] ?? '');
        $prenom = strtolower($cmd['prenom'] ?? '');
        $email = strtolower($cmd['email'] ?? '');
        $status = strtolower($cmd['statut'] ?? '');
        $type = strtolower($cmd['type_service'] ?? '');
        
        return strpos($numero, $searchLower) !== false
            || strpos($id, $searchLower) !== false
            || strpos($nom, $searchLower) !== false
            || strpos($prenom, $searchLower) !== false
            || strpos($email, $searchLower) !== false
            || strpos($status, $searchLower) !== false
            || strpos($type, $searchLower) !== false;
    });
    
    // Réinitialiser les clés du tableau
    $filteredCommandes = array_values($filteredCommandes);
}

$totalCommandes = count($filteredCommandes);
$pending = 0; $lavage = 0; $ready = 0; $delivered = 0;
foreach ($filteredCommandes as $commande) {
    $status = strtolower($commande['statut'] ?? '');
    if (strpos($status, 'prêt') !== false || strpos($status, 'pret') !== false) {
        $ready++;
    } elseif (strpos($status, 'lavage') !== false) {
        $lavage++;
    } elseif (strpos($status, 'livré') !== false || strpos($status, 'livre') !== false) {
        $delivered++;
    } else {
        $pending++;
    }
}
?>

<!-- KPI statuts -->
<!-- KPI statuts -->
<div class="header-gradient d-flex justify-content-between align-items-center mb-4">
  <div>
    <h4 class="fw-bold mb-1" style="font-size:1.5rem"><i class="fas fa-clipboard-list me-2" style="color:#00B4D8"></i>Commandes<?php if (!empty($searchQuery)): ?> - Résultats de recherche<?php endif; ?></h4>
    <p class="mb-0 opacity-75 small">
      Supervisez et mettez à jour l'état de toutes les commandes.
      <?php if (!empty($searchQuery)): ?>
        <br><strong>Recherche:</strong> <code><?= htmlspecialchars($searchQuery) ?></code> 
        <a href="index.php?action=admin-commandes" style="margin-left:10px;" class="text-decoration-none">✕ Réinitialiser</a>
      <?php endif; ?>
    </p>
  </div>
  <div class="d-flex gap-2">
    <button onclick="window.print()" class="btn btn-sm" style="background:rgba(255,255,255,.15);color:#fff;border-radius:12px;border:1px solid rgba(255,255,255,.2)">
      <i class="fas fa-print me-1"></i> Imprimer
    </button>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3">
    <div class="card border-0 shadow-sm rounded-4 text-center py-3">
      <div class="fw-bold" style="font-size:1.6rem;color:#0D1B2A"><?= $totalCommandes ?></div>
      <div class="text-muted text-uppercase fw-semibold" style="font-size:.65rem;letter-spacing:.6px">Total</div>
      <div class="mt-2"><span class="badge bg-secondary bg-opacity-10 text-secondary fw-semibold" style="font-size:.68rem">Toutes</span></div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="card border-0 shadow-sm rounded-4 text-center py-3">
      <div class="fw-bold text-warning" style="font-size:1.6rem"><?= $pending ?></div>
      <div class="text-muted text-uppercase fw-semibold" style="font-size:.65rem;letter-spacing:.6px">En attente</div>
      <div class="mt-2">
        <div class="progress mx-3" style="height:4px">
          <div class="progress-bar bg-warning" style="width:<?= $totalCommandes ? round($pending / $totalCommandes * 100) : 0 ?>%"></div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="card border-0 shadow-sm rounded-4 text-center py-3">
      <div class="fw-bold text-info" style="font-size:1.6rem"><?= $lavage ?></div>
      <div class="text-muted text-uppercase fw-semibold" style="font-size:.65rem;letter-spacing:.6px">En lavage</div>
      <div class="mt-2">
        <div class="progress mx-3" style="height:4px">
          <div class="progress-bar bg-info" style="width:<?= $totalCommandes ? round($lavage / $totalCommandes * 100) : 0 ?>%"></div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="card border-0 shadow-sm rounded-4 text-center py-3">
      <div class="fw-bold text-success" style="font-size:1.6rem"><?= $ready ?></div>
      <div class="text-muted text-uppercase fw-semibold" style="font-size:.65rem;letter-spacing:.6px">Prêt</div>
      <div class="mt-2">
        <div class="progress mx-3" style="height:4px">
          <div class="progress-bar bg-success" style="width:<?= $totalCommandes ? round($ready / $totalCommandes * 100) : 0 ?>%"></div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Tableau -->
<div class="card border-0 shadow-sm rounded-4">
  <div class="card-header bg-white border-bottom px-4 py-3 rounded-top-4 d-flex justify-content-between align-items-center">
    <span class="fw-bold text-dark"><i class="fas fa-list me-2 text-muted"></i>Toutes les commandes</span>
    <a href="#" class="btn btn-sm btn-outline-danger fw-semibold"><i class="fas fa-file-pdf me-1"></i> Exporter</a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th class="px-4 text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Commande</th>
          <th class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Client</th>
          <th class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Service</th>
          <th class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Pièces</th>
          <th class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Statut</th>
          <th class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Montant</th>
          <th class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">MAJ</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($filteredCommandes)): ?>
          <tr><td colspan="7" class="text-center text-muted py-4"><em><?= !empty($searchQuery) ? "Aucun résultat pour \"$searchQuery\"" : "Aucune donnée" ?></em></td></tr>
        <?php else: ?>
          <?php foreach ($filteredCommandes as $commande): ?>
            <?php
              $client     = trim(($commande['nom'] ?? '') . ' ' . ($commande['prenom'] ?? '')) ?: '(Client non identifié)';
              $service    = htmlspecialchars($commande['type'] ?? $commande['type_service'] ?? '(Service non renseigné)');
              $pieces     = (int) ($commande['pieces'] ?? 0);
              $status     = trim((string) ($commande['statut'] ?? 'En attente'));
              $statusSafe = htmlspecialchars($status);
              if (stripos($status, 'prêt') !== false || stripos($status, 'pret') !== false) {
                $badgeStyle = 'background:#E8F7EE;color:#1E7A42;border:1px solid #A8E3BF;';
              } elseif (stripos($status, 'lavage') !== false) {
                $badgeStyle = 'background:#EAF7FB;color:#0A6D88;border:1px solid #A4D8E7;';
              } elseif (stripos($status, 'livré') !== false || stripos($status, 'livre') !== false) {
                $badgeStyle = 'background:#EEF1F5;color:#334155;border:1px solid #CBD5E1;';
              } else {
                $badgeStyle = 'background:#FFF6E5;color:#A45F00;border:1px solid #F2C36B;';
              }
              $date   = !empty($commande['dateDepot']) ? date('d/m/Y', strtotime($commande['dateDepot'])) : '-';
              $amount = number_format((float) ($commande['Montantfinal'] ?? 0), 0, ',', ' ');
            ?>
            <tr>
              <td class="px-4">
                <code class="text-muted small"><?= htmlspecialchars($commande['numero'] ?? '#CMD-' . str_pad($commande['id'] ?? 0, 4, '0', STR_PAD_LEFT)) ?></code>
                <div class="text-muted small"><?= $date ?></div>
              </td>
              <td class="text-muted small"><?= htmlspecialchars($client) ?></td>
              <td class="text-muted small"><?= $service ?></td>
              <td class="fw-bold small"><?= $pieces ?> pièce<?= $pieces > 1 ? 's' : '' ?></td>
              <td><span class="badge rounded-pill fw-semibold" style="font-size:.7rem;<?= $badgeStyle ?>"><?= $statusSafe ?></span></td>
              <td class="fw-bold small"><?= $amount ?> F</td>
              <td>
                <form method="post" action="index.php?action=admin-update-commande" class="d-flex flex-column gap-2">
                  <input type="hidden" name="id" value="<?= (int) ($commande['id'] ?? 0) ?>">
                  <div class="d-flex gap-2 align-items-center">
                    <select name="statut" class="form-select form-select-sm" style="width:130px" title="Statut">
                      <option value="En attente" <?= $status === 'En attente' ? 'selected' : '' ?>>En attente</option>
                      <option value="En cours"   <?= $status === 'En cours'   ? 'selected' : '' ?>>En cours</option>
                      <option value="Prêt"       <?= $status === 'Prêt'       ? 'selected' : '' ?>>Prêt</option>
                      <option value="Livré"      <?= $status === 'Livré'      ? 'selected' : '' ?>>Livré</option>
                    </select>
                    <select name="id_employer" class="form-select form-select-sm" style="width:130px" title="Employé">
                      <option value="">Non assigné</option>
                      <?php foreach ($employes ?? [] as $emp): ?>
                        <option value="<?= $emp['id'] ?>" <?= (($commande['id_employer'] ?? '') == $emp['id']) ? 'selected' : '' ?>>
                          <?= htmlspecialchars($emp['nom'] . ' ' . $emp['prenom']) ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <button class="btn btn-sm btn-primary fw-semibold w-100"><i class="fas fa-check me-1"></i>Valider</button>
                  <a href="index.php?action=admin-commande-details&id=<?= (int) ($commande['id'] ?? 0) ?>" class="btn btn-sm btn-outline-secondary w-100 mt-1">
                    <i class="fas fa-eye me-1"></i> Détails
                  </a>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>



<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>
