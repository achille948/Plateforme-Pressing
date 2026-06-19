<?php
$title = 'Tableau de bord';
require_once __DIR__ . '/../layouts/admin_header.php';
?>


        <!-- ── AFFICHER LES MESSAGES DE FLASH ── -->
        <?php if (isset($success) && $success): ?>
          <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($success) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        <?php endif; ?>
        <?php if (isset($error) && $error): ?>
          <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        <?php endif; ?>

        <!-- En-tête page -->
        <div class="row align-items-center mb-4">
          <div class="col">
            <h5 class="fw-bold mb-1" style="color:#0D1B2A">Bonjour, <?= htmlspecialchars($user['nom'] . ' ' . $user['prenom']) ?></h5>
            <p class="text-muted mb-0 small">Voici un résumé de l'activité de <?= htmlspecialchars($appName) ?> aujourd'hui.</p>
          </div>
          <div class="col-auto">
            <a href="index.php?action=admin-commandes"
               class="btn btn-sm text-white fw-semibold px-4"
               style="background:#1E3A5F;border-radius:8px">
              <i class="fas fa-plus me-1"></i> Nouvelle commande
            </a>
          </div>
        </div>


        

        <!-- ── FORMULAIRE AJOUT EMPLOYE ── -->
        <!--<div class="card border-0 shadow-sm rounded-4 mb-4 bg-light">
          <div class="card-header bg-white border-bottom px-4 py-3 rounded-top-4">
            <span class="fw-bold" style="color:#0D1B2A">
              <i class="fas fa-user-tie me-2"></i>Ajouter un Employé
            </span>
          </div>
          <div class="card-body px-4 py-3">
            <form method="POST" action="index.php?action=add-employe">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label fw-semibold small" style="color:#0D1B2A">Nom</label>
                  <input type="text" class="form-control" name="nom" placeholder="Nom" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold small" style="color:#0D1B2A">Prénom</label>
                  <input type="text" class="form-control" name="prenom" placeholder="Prénom" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold small" style="color:#0D1B2A">Email</label>
                  <input type="email" class="form-control" name="email" placeholder="Email" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold small" style="color:#0D1B2A">Poste</label>
                  <input type="text" class="form-control" name="poste" placeholder="Poste (ex: Laveur, Repasseur)" value="">
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold small" style="color:#0D1B2A">Mot de passe</label>
                  <input type="password" class="form-control" name="password" placeholder="Mot de passe" required>
                </div>
              </div>
              <button type="submit" class="btn btn-sm fw-semibold mt-3" style="background:#00B4D8;color:#fff">
                <i class="fas fa-plus me-1"></i> Ajouter Employé
              </button>
            </form>
          </div>
        </div>-->

        <!-- ── KPI CARDS ── -->
        <div class="row g-3 mb-4">

          <!-- Clients -->
          <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
              <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                  <span class="text-muted fw-semibold text-uppercase"
                        style="font-size:.72rem;letter-spacing:.8px">Clients</span>
                  <div class="rounded-3 d-flex align-items-center justify-content-center"
                       style="width:40px;height:40px;background:rgba(0,180,216,.12)">
                    <i class="fas fa-users" style="color:#00B4D8"></i>
                  </div>
                </div>
                <div class="fw-bold mb-1" style="font-size:2rem;color:#0D1B2A"><?= isset($total_clients) ? htmlspecialchars($total_clients) : '0' ?></div>
                <div class="text-success small"><i class="fas fa-arrow-up me-1"></i>Automatique</div>
              </div>
              <div class="card-footer border-0 rounded-bottom-4 p-0">
                <div class="rounded-bottom-4" style="height:4px; background:#00B4D8"></div>
              </div>
            </div>
          </div>

          <!-- Commandes -->
          <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
              <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                  <span class="text-muted fw-semibold text-uppercase"
                        style="font-size:.72rem;letter-spacing:.8px">Commandes/jour</span>
                  <div class="rounded-3 d-flex align-items-center justify-content-center"
                       style="width:40px;height:40px;background:rgba(233,196,106,.18)">
                    <i class="fas fa-clipboard-list" style="color:#E9C46A"></i>
                  </div>
                </div>
                <div class="fw-bold mb-1" style="font-size:2rem;color:#0D1B2A"><?= isset($total_commandes) ? htmlspecialchars($total_commandes) : '0' ?></div>
                <div class="text-success small"><i class="fas fa-arrow-up me-1"></i>Automatique</div>
              </div>
              <div class="card-footer border-0 rounded-bottom-4 p-0">
                <div class="rounded-bottom-4" style="height:4px;background:#E9C46A"></div>
              </div>
            </div>
          </div>

          <!-- Chiffre d'affaires -->
          <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
              <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                  <span class="text-muted fw-semibold text-uppercase"
                        style="font-size:.72rem;letter-spacing:.8px">CA mensuel</span>
                  <div class="rounded-3 d-flex align-items-center justify-content-center"
                       style="width:40px;height:40px;background:rgba(45,198,83,.12)">
                    <i class="fas fa-money-bill-wave text-success"></i>
                  </div>
                </div>
                <div class="fw-bold mb-1" style="font-size:1.5rem;color:#0D1B2A"><?= isset($revenus_total) ? number_format($revenus_total, 0, ',', ' ') . ' F' : '0 F' ?></div>
                <div class="text-success small"><i class="fas fa-arrow-up me-1"></i>Automatique</div>
              </div>
              <div class="card-footer border-0 rounded-bottom-4 p-0">
                <div class="rounded-bottom-4" style="height:4px;background:#2DC653"></div>
              </div>
            </div>
          </div>

          <!-- Vêtements en cours -->
          <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
              <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                  <span class="text-muted fw-semibold text-uppercase"
                        style="font-size:.72rem;letter-spacing:.8px">Vêtements en cours</span>
                  <div class="rounded-3 d-flex align-items-center justify-content-center"
                       style="width:40px;height:40px;background:rgba(220,53,69,.1)">
                    <i class="fas fa-tshirt text-danger"></i>
                  </div>
                </div>
                <div class="fw-bold mb-1" style="font-size:2rem;color:#0D1B2A"><?= isset($vetements_en_cours) ? htmlspecialchars($vetements_en_cours) : '0' ?></div>
                <div class="text-danger small"><i class="fas fa-exclamation-circle me-1"></i><?= isset($commandes_en_attente) ? htmlspecialchars($commandes_en_attente) . ' en attente' : 'Aucun en attente' ?></div>
              </div>
              <div class="card-footer border-0 rounded-bottom-4 p-0">
                <div class="rounded-bottom-4" style="height:4px;background:#dc3545"></div>
              </div>
            </div>
          </div>

        </div>
        <!-- /KPI -->


        <!-- ── LIGNE 2 : Table + Panneau droit ── -->
        <div class="row g-3 mb-3">

          <!-- Table commandes récentes -->
          <div class="col-12 col-xl-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">

              <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center px-4 py-3 rounded-top-4">
                <span class="fw-bold" style="color:#0D1B2A">
                  <i class="fas fa-clock me-2 text-muted mx-2"></i>Commandes récentes
                </span>
                <a href="index.php?action=admin-commandes" class="btn btn-sm btn-outline-secondary small">
                  Voir tout <i class="fas fa-arrow-right ms-1"></i>
                </a>
              </div>

              <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 no-dt">
                  <thead class="table-light">
                    <tr>
                      <th class="px-4 text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Client</th>
                      <th class="text-muted fw-semibold text-uppercase"       style="font-size:.7rem;letter-spacing:.8px">Ticket</th>
                      <th class="text-muted fw-semibold text-uppercase"       style="font-size:.7rem;letter-spacing:.8px">Vêtements</th>
                      <th class="text-muted fw-semibold text-uppercase"       style="font-size:.7rem;letter-spacing:.8px">Statut</th>
                      <th class="text-muted fw-semibold text-uppercase"       style="font-size:.7rem;letter-spacing:.8px">Montant</th>
                      <th></th>
                    </tr>
                  </thead>
                  <tbody>

                    <?php if (!empty($derniere_commandes) && is_array($derniere_commandes)): ?>
                      <?php foreach ($derniere_commandes as $cmd): ?>
                        <?php
                          $clientName = trim(($cmd['prenom'] ?? '') . ' ' . ($cmd['nom'] ?? '')) ?: 'Client';
                          $badgeClass = (stripos($cmd['statut'] ?? '', 'prêt') !== false) ? 'success' : ((stripos($cmd['statut'] ?? '', 'livré') !== false) ? 'dark' : 'warning');
                          $badgeStyle = (stripos($cmd['statut'] ?? '', 'prêt') !== false) ? 'background:rgba(45,198,83,.12);color:#1a7d3b' : ((stripos($cmd['statut'] ?? '', 'livré') !== false) ? 'background:rgba(13,27,42,.08);color:#0D1B2A' : 'background:rgba(244,162,97,.15);color:#c45e00');
                        ?>
                        <tr>
                          <td class="px-4">
                            <div class="d-flex align-items-center gap-2">
                              <div class="d-flex align-items-center justify-content-center rounded-circle fw-bold flex-shrink-0"
                                   style="width:36px;height:36px;background:rgba(0,180,216,.15);color:#00B4D8;font-size:.75rem">
                                <?= strtoupper(substr($clientName, 0, 2)) ?>
                              </div>
                              <div>
                                <div class="fw-semibold small"><?= htmlspecialchars($clientName) ?></div>
                                <div class="text-muted" style="font-size:.72rem">Commande #<?= (int) ($cmd['id'] ?? 0) ?></div>
                              </div>
                            </div>
                          </td>
                          <td><code class="text-muted small">#CMD-<?= str_pad((int) ($cmd['id'] ?? 0), 4, '0', STR_PAD_LEFT) ?></code></td>
                          <td class="text-muted small"><?= (int) ($cmd['nombre_vetements'] ?? ($cmd['pieces'] ?? 0)) ?> vêtement<?= (int) ($cmd['nombre_vetements'] ?? ($cmd['pieces'] ?? 0)) > 1 ? 's' : '' ?></td>
                          <td>
                            <span class="badge rounded-pill fw-semibold" style="font-size:.7rem;<?= $badgeStyle ?>">
                              <i class="fas fa-circle me-1" style="font-size:.4rem"></i><?= htmlspecialchars($cmd['statut'] ?? 'En traitement') ?>
                            </span>
                          </td>
                          <td class="fw-bold small"><?= isset($cmd['Montantfinal']) ? number_format((float) $cmd['Montantfinal'], 0, ',', ' ') . ' F' : '0 F' ?></td>
                          <td>
                            <a href="index.php?action=admin-commandes" class="btn btn-sm border small fw-semibold" style="color:#1E3A5F">
                              <i class="fas fa-eye me-1"></i>Voir
                            </a>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    <?php else: ?>
                      <tr>
                        <td colspan="6" class="text-center text-muted small py-4">Aucune commande récente</td>
                      </tr>
                    <?php endif; ?>

                  </tbody>
                </table>
              </div>

            </div>
          </div>

          <!-- Panneau droit -->
          <div class="col-12 col-xl-4 d-flex flex-column gap-3">

            <!-- État des vêtements -->
            <div class="card border-0 shadow-sm rounded-4">
              <div class="card-header bg-white border-bottom px-4 py-3 rounded-top-4">
                <span class="fw-bold small" style="color:#0D1B2A">
                  <i class="fas fa-tshirt me-2 text-muted"></i>État des vêtements
                </span>
              </div>
              <div class="card-body px-4 py-3">

                <?php
                  $statusGroups = [
                    ['label' => 'En attente',   'count' => $nb_en_attente   ?? 0, 'color' => '#F4A261'],
                    ['label' => 'En lavage',    'count' => $nb_en_lavage    ?? 0, 'color' => '#00B4D8'],
                    ['label' => 'En repassage', 'count' => $nb_en_repassage ?? 0, 'color' => '#8D64D8'],
                    ['label' => 'Prêt',         'count' => $nb_pret         ?? 0, 'color' => '#2DC653'],
                  ];
                  $totalForPct = max(1, $total_cmd_for_pct ?? 1);
                  foreach ($statusGroups as $sg):
                    $pct = round(($sg['count'] / $totalForPct) * 100);
                ?>
                <div class="d-flex align-items-center justify-content-between mb-1">
                  <span class="small text-muted"><?= $sg['label'] ?></span>
                  <strong class="small"><?= $sg['count'] ?></strong>
                </div>
                <div class="progress mb-3" style="height:5px">
                  <div class="progress-bar" role="progressbar" style="width:<?= $pct ?>%;background:<?= $sg['color'] ?>"></div>
                </div>
                <?php endforeach; ?>

              </div>
            </div>

            <!-- Actions rapides -->
            <div class="card border-0 shadow-sm rounded-4 my-2">
              <div class="card-header bg-white border-bottom px-4 py-3 rounded-top-4">
                <span class="fw-bold small" style="color:#0D1B2A">
                  <i class="fas fa-bolt me-2 text-muted"></i>Actions rapides
                </span>
              </div>
              <div class="card-body px-4 py-3">
                <div class="row g-2">
                  <div class="col-6">
                    <a href="index.php?action=admin-commandes"
                       class="d-flex flex-column align-items-center gap-2 p-3 rounded-3 border bg-light text-decoration-none text-dark text-center"
                       style="font-size:.75rem;font-weight:600">
                      <i class="fas fa-plus-circle fa-lg" style="color:#1E3A5F"></i>
                      Nouvelle commande
                    </a>
                  </div>
                  <div class="col-6">
                    <a href="index.php?action=admin-clients"
                       class="d-flex flex-column align-items-center gap-2 p-3 rounded-3 border bg-light text-decoration-none text-dark text-center"
                       style="font-size:.75rem;font-weight:600">
                      <i class="fas fa-user-plus fa-lg" style="color:#1E3A5F"></i>
                      Ajouter client
                    </a>
                  </div>
                  <div class="col-6">
                    <a href="index.php?action=admin-rapports"
                       class="d-flex flex-column align-items-center gap-2 p-3 rounded-3 border bg-light text-decoration-none text-dark text-center"
                       style="font-size:.75rem;font-weight:600">
                      <i class="fas fa-chart-line fa-lg" style="color:#1E3A5F"></i>
                      Voir rapports
                    </a>
                  </div>
                  <div class="col-6">
                    <a href="index.php?action=admin-factures"
                       class="d-flex flex-column align-items-center gap-2 p-3 rounded-3 border bg-light text-decoration-none text-dark text-center"
                       style="font-size:.75rem;font-weight:600">
                      <i class="fas fa-file-pdf fa-lg" style="color:#1E3A5F"></i>
                      Factures PDF
                    </a>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>


        <!-- ── LIGNE 3 : Activité + Employés ── -->
        <div class="row g-3">

          <!-- Activité récente -->
          <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
              <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center px-4 py-3 rounded-top-4">
                <span class="fw-bold small" style="color:#0D1B2A">
                  <i class="fas fa-history me-2 text-muted"></i>Activité récente
                </span>
                <a href="index.php?action=admin-rapports" class="btn btn-sm btn-outline-secondary small">
                  Historique <i class="fas fa-arrow-right ms-1"></i>
                </a>
              </div>
              <div class="card-body px-4 py-2">

                <?php if (!empty($activites)): ?>
                  <?php
                    $actColors = ['#2DC653', '#00B4D8', '#E9C46A', '#8D64D8', '#dc3545'];
                    foreach ($activites as $i => $act):
                      $clientAct = trim(($act['prenom'] ?? '') . ' ' . ($act['nom'] ?? '')) ?: 'Client';
                      $acTime = !empty($act['dateDepot']) ? date('d/m/Y H:i', strtotime($act['dateDepot'])) : '—';
                      $color = $actColors[$i % count($actColors)];
                  ?>
                  <div class="d-flex gap-3 py-3 border-bottom align-items-start">
                    <span class="rounded-circle mt-1 flex-shrink-0"
                          style="width:8px;height:8px;background:<?= $color ?>;display:inline-block"></span>
                    <div>
                      <div class="small">Commande <strong>#CMD-<?= str_pad((int)($act['id'] ?? 0), 4, '0', STR_PAD_LEFT) ?></strong>
                        — <?= htmlspecialchars($act['statut'] ?? 'En traitement') ?>
                        par <strong><?= htmlspecialchars($clientAct) ?></strong>
                      </div>
                      <div class="text-muted" style="font-size:.72rem">
                        <i class="fas fa-clock me-1"></i><?= $acTime ?>
                      </div>
                    </div>
                  </div>
                  <?php endforeach; ?>
                <?php else: ?>
                  <div class="text-center text-muted small py-4"><em>Aucune activité récente</em></div>
                <?php endif; ?>

              </div>
            </div>
          </div>

          <!-- Employés actifs -->
          <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
              <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center px-4 py-3 rounded-top-4">
                <span class="fw-bold small" style="color:#0D1B2A">
                  <i class="fas fa-user-check me-2 text-muted"></i>Employés actifs aujourd'hui
                </span>
                <a href="index.php?action=admin-employes" class="btn btn-sm btn-outline-secondary small">
                  Gérer <i class="fas fa-arrow-right ms-1"></i>
                </a>
              </div>
              <div class="card-body px-4 py-2">

                <?php if (!empty($employes_actifs)): ?>
                  <?php foreach ($employes_actifs as $i => $emp):
                    $initials = strtoupper(substr($emp['nom'] ?? 'U', 0, 1) . substr($emp['prenom'] ?? '', 0, 1));
                    $fullname = htmlspecialchars(($emp['nom'] ?? '') . ' ' . ($emp['prenom'] ?? ''));
                    $poste    = htmlspecialchars($emp['poste'] ?? 'Employé');
                    $nbCmd    = (int)($emp['nb_commandes'] ?? 0);
                    $isLast   = ($i === count($employes_actifs) - 1);
                  ?>
                  <div class="d-flex align-items-center gap-3 py-3 <?= !$isLast ? 'border-bottom' : '' ?>">
                    <div class="d-flex align-items-center justify-content-center rounded-circle fw-bold flex-shrink-0"
                         style="width:38px;height:38px;background:#1E3A5F;color:#00B4D8;font-size:.75rem">
                      <?= $initials ?>
                    </div>
                    <div class="flex-grow-1">
                      <div class="fw-semibold small"><?= $fullname ?></div>
                      <div class="text-muted" style="font-size:.72rem"><?= $poste ?></div>
                    </div>
                    <span class="badge rounded-pill bg-primary bg-opacity-10 fw-semibold"
                          style="color:#00B4D8;font-size:.72rem">
                      <?= $nbCmd ?> cmd<?= $nbCmd > 1 ? 's' : '' ?>
                    </span>
                  </div>
                  <?php endforeach; ?>
                <?php else: ?>
                  <div class="text-center text-muted small py-4"><em>Aucun employé enregistré</em></div>
                <?php endif; ?>

              </div>
            </div>

          </div>


          <!--  FORMULAIRE AJOUT ADMIN  -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-light my-3 ml-3">
          <div class="card-header bg-white border-bottom px-4 py-3 rounded-top-4">
            <span class="fw-bold" style="color:#0d1b2a">
              <i class="fas fa-user-plus me-2"></i>Ajouter un Administrateur
            </span>
          </div>
          <div class="card-body px-4 py-3">
            <form method="POST" action="index.php?action=add-admin">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label fw-semibold small" style="color:#0D1B2A">Nom</label>
                  <input type="text" class="form-control" name="nom" placeholder="Nom" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold small" style="color:#0D1B2A">Prénom</label>
                  <input type="text" class="form-control" name="prenom" placeholder="Prénom" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold small" style="color:#0D1B2A">Email</label>
                  <input type="email" class="form-control" name="email" placeholder="Email" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold small" style="color:#0D1B2A">Mot de passe</label>
                  <input type="password" class="form-control" name="password" placeholder="Mot de passe" required>
                </div>
              </div>
              <button type="submit" class="btn btn-sm fw-semibold mt-3" style="background:#1E3A5F; color:#fff; margin-left: 20px; width: 90%;">
                <i class="fas fa-plus me-1"></i> Ajouter Admin
              </button>
            </form>
          </div>
        </div>

        </div>
        <!-- /LIGNE 3 -->

      </div>
      <!-- /CONTENU -->

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>
