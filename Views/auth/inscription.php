<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PressNet — Inscription</title>
    <?php $root = defined('ROOT_URL') ? ROOT_URL : 'http://localhost/projet/public'; ?>
    <link rel="stylesheet" href="<?= $root ?>/assets/css/bootstrap.min.css">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0d1b2a 0%, #1e3a5f 45%, #00b4d8 100%);
            font-family: "Segoe UI", Arial, sans-serif;
        }
        .register-card { border-radius: 24px; overflow: hidden; box-shadow: 0 26px 70px rgba(0,0,0,0.35); }
        .hero-side { background: linear-gradient(180deg, #10253d, #1e3a5f); }
        .form-side { background: rgba(255,255,255,0.98); }
        .form-control, .btn-primary { border-radius: 14px; }
        .form-control:focus { border-color: #00b4d8; box-shadow: 0 0 0 0.25rem rgba(0,180,216,0.18); }
        .btn-primary { background: linear-gradient(135deg, #1e3a5f, #00b4d8); border: none; }
        .btn-primary:hover { filter: brightness(1.03); }
    </style>
</head>
<body class="d-flex align-items-center py-4">
    <div class="container">
        <div class="row register-card mx-auto" style="max-width: 1100px;">
            <aside class="col-lg-5 hero-side text-white p-5 d-flex flex-column justify-content-between">
                <div>
                    <small class="text-info text-uppercase">Nouveau client</small>
                    <h1 class="display-6 fw-bold mt-3">Créez votre compte en quelques secondes</h1>
                    <p class="text-light opacity-75 mt-3">Inscription simple, profil client prêt à recevoir vos commandes, vos livraisons et votre suivi de service.</p>
                </div>
                <div class="small text-light opacity-90">
                    <p class="mb-1">✅ Compte client automatiquement activé</p>
                    <p class="mb-1">✅ Accès direct à votre tableau de bord</p>
                    <p class="mb-0">✅ Interface moderne et sécurisée</p>
                </div>
            </aside>

            <section class="col-lg-7 form-side p-5">
                <div class="mb-4">
                    <h2 class="fw-bold text-dark">Créer un compte client</h2>
                    <p class="text-muted mb-0">Remplissez vos informations pour démarrer votre espace client.</p>
                </div>

                <?php if (!empty($error)) : ?>
                    <div class="alert alert-danger rounded-4 mb-4" role="alert"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form action="index.php?action=soumettre-inscription" method="POST" class="needs-validation" novalidate>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nom</label>
                            <input type="text" name="Nom" class="form-control form-control-lg" required placeholder="Votre nom">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Prénom</label>
                            <input type="text" name="Prenom" class="form-control form-control-lg" required placeholder="Votre prénom">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Adresse e-mail</label>
                            <input type="email" name="email" class="form-control form-control-lg" required placeholder="exemple@pressing.cm">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Mot de passe</label>
                            <input type="password" name="password" class="form-control form-control-lg" required placeholder="••••••••">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Adresse de résidence</label>
                            <input type="text" name="adresse" class="form-control form-control-lg" required placeholder="Ex: Rue de l'Envol, Face Boulangerie">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Quartier</label>
                            <input type="text" name="quartier" class="form-control form-control-lg" required placeholder="Ex: Akwa, Bastos, Mimboman">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 mt-4">Créer mon compte</button>
                </form>

                <div class="text-center mt-3 small">
                    <a href="index.php?action=connexion" class="text-decoration-none fw-semibold">J’ai déjà un compte</a>
                </div>
            </section>
        </div>
    </div>
</body>
</html>
