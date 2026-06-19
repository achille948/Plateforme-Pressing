<?php require_once __DIR__ . '/../layouts/employe_header.php'; ?>

<div class="container-fluid py-4">
    <!-- En-tête de la page -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-1"><i class="fas fa-receipt text-primary me-2"></i>Détails de la Commande #CMD-<?= str_pad($commande['id'], 4, '0', STR_PAD_LEFT) ?></h4>
            <p class="text-muted mb-0">Informations complètes sur la prestation</p>
        </div>
        <a href="index.php?action=employe-commandes" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="fas fa-arrow-left me-2"></i>Retour aux commandes
        </a>
    </div>

    <div class="row g-4">
        <!-- Informations Générales -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                    <h6 class="fw-bold text-uppercase text-muted mb-0"><i class="fas fa-info-circle me-2"></i>Informations Générales</h6>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <label class="text-muted small fw-semibold">Statut actuel</label>
                        <div class="mt-1">
                            <?php 
                            $bg = 'bg-secondary';
                            switch(strtolower($commande['statut'])) {
                                case 'en attente': $bg = 'bg-warning text-dark'; break;
                                case 'reçu': $bg = 'bg-info text-dark'; break;
                                case 'en cours': $bg = 'bg-primary'; break;
                                case 'prêt': 
                                case 'pret': $bg = 'bg-success'; break;
                                case 'livré': 
                                case 'livre': $bg = 'bg-success'; break;
                            }
                            ?>
                            <span class="badge <?= $bg ?> fs-6 rounded-pill px-3 py-2"><?= htmlspecialchars($commande['statut']) ?></span>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="text-muted small fw-semibold">Client</label>
                        <div class="fs-5 fw-bold text-dark mt-1">
                            <?= htmlspecialchars($commande['nom'] . ' ' . $commande['prenom']) ?>
                        </div>
                    </div>

                    <div>
                        <label class="text-muted small fw-semibold">Montant Total</label>
                        <div class="fs-2 fw-bold text-primary mt-1">
                            <?= number_format($commande['Montantfinal'], 0, ',', ' ') ?> FCFA
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informations Livraison et Paiement -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                    <h6 class="fw-bold text-uppercase text-muted mb-0"><i class="fas fa-truck me-2"></i>Livraison & Paiement</h6>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <?php if(!empty($reservation)): ?>
                            <div class="col-sm-6">
                                <label class="text-muted small fw-semibold">Mode de livraison</label>
                                <div class="fs-5 fw-bold mt-1 text-capitalize">
                                    <?= htmlspecialchars($reservation['mode_livraison'] ?? 'Non spécifié') ?>
                                </div>
                            </div>
                            
                            <div class="col-sm-6">
                                <label class="text-muted small fw-semibold">Service Express</label>
                                <div class="fs-5 fw-bold mt-1">
                                    <?php if(isset($reservation['is_express']) && $reservation['is_express'] == 1): ?>
                                        <span class="badge bg-danger rounded-pill"><i class="fas fa-bolt me-1"></i> Oui (+50%)</span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-dark border rounded-pill">Non</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <?php if(($reservation['mode_livraison'] ?? '') === 'livraison'): ?>
                                <div class="col-12">
                                    <label class="text-muted small fw-semibold">Adresse de livraison</label>
                                    <div class="fs-6 mt-1 p-3 bg-light rounded-3">
                                        <i class="fas fa-map-marker-alt text-danger me-2"></i>
                                        <?= htmlspecialchars($reservation['adresse_livraison'] ?: '-') ?> 
                                        <?= $reservation['quartier_livraison'] ? '('.htmlspecialchars($reservation['quartier_livraison']).')' : '' ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="col-sm-6">
                                <label class="text-muted small fw-semibold">Mode de paiement</label>
                                <div class="fs-5 fw-bold mt-1 text-capitalize">
                                    <?= htmlspecialchars($reservation['mode_paiement'] ?? 'Non spécifié') ?>
                                </div>
                            </div>
                            
                            <div class="col-sm-6">
                                <label class="text-muted small fw-semibold">Déjà payé</label>
                                <div class="fs-5 fw-bold text-success mt-1">
                                    <?= number_format($deja_paye, 0, ',', ' ') ?> FCFA
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="col-12">
                                <div class="alert alert-light border text-center mb-0">
                                    <i class="fas fa-info-circle text-muted mb-2 fs-4"></i><br>
                                    Aucune information de livraison / réservation pour cette commande.
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Liste des articles -->
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                    <h6 class="fw-bold text-uppercase text-muted mb-0"><i class="fas fa-tshirt me-2"></i>Articles de la commande</h6>
                </div>
                <div class="card-body">
                    <?php if(!empty($articles)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0 rounded-start-3">Vêtement</th>
                                        <th class="border-0">Service</th>
                                        <th class="border-0">Prix unitaire</th>
                                        <th class="border-0 text-center">Quantité</th>
                                        <th class="border-0 rounded-end-3 text-end">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($articles as $art): ?>
                                        <tr>
                                            <td class="fw-semibold">
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-light rounded-circle p-2 me-3 text-center" style="width:40px;height:40px;">
                                                        <i class="fas fa-tshirt text-primary"></i>
                                                    </div>
                                                    <?= htmlspecialchars($art['nom_vetement']) ?>
                                                </div>
                                            </td>
                                            <td><?= htmlspecialchars($art['nom_service']) ?></td>
                                            <td><?= number_format($art['prix_unitaire'], 0, ',', ' ') ?> FCFA</td>
                                            <td class="text-center">
                                                <span class="badge bg-light text-dark border px-2 py-1 fs-6">x<?= htmlspecialchars($art['quantite']) ?></span>
                                            </td>
                                            <td class="text-end fw-bold">
                                                <?= number_format($art['prix_unitaire'] * $art['quantite'], 0, ',', ' ') ?> FCFA
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <div class="text-muted mb-3"><i class="fas fa-box-open fs-1"></i></div>
                            <h6 class="fw-semibold">Aucun article</h6>
                            <p class="text-muted small mb-0">Cette commande ne contient aucun article détaillé.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/employe_footer.php'; ?>
