<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($appName) ?> — Connexion</title>
    <?php $root = defined('ROOT_URL') ? ROOT_URL : 'http://localhost/projet/public'; ?>
    <link rel="stylesheet" href="<?= $root ?>/assets/css/bootstrap.min.css">
    <style>
        body {
            min-height: 100vh;
            background:
                linear-gradient(135deg, rgba(13,27,42,0.97), rgba(30,58,95,0.97)),
                url('<?= $root ?>/assets/images/machine.svg') center/cover no-repeat;
            font-family: "Segoe UI", Arial, sans-serif;
        }
        .auth-card { border: 0; border-radius: 24px; overflow: hidden; box-shadow: 0 24px 60px rgba(0,0,0,0.35); }
        .hero-panel { background: linear-gradient(180deg, #10253d 0%, #1e3a5f 100%); }
        .hero-panel small { letter-spacing: .18rem; text-transform: uppercase; }
        .form-panel { background: rgba(255,255,255,0.98); }
        .form-control, .btn-primary { border-radius: 14px; }
        .form-control:focus { border-color: #00b4d8; box-shadow: 0 0 0 0.25rem rgba(0,180,216,0.18); }
        .btn-primary { background: linear-gradient(135deg, #1e3a5f, #00b4d8); border: none; }
        .btn-primary:hover { filter: brightness(1.03); }
    </style>
</head>
<body class="d-flex align-items-center py-4">
    <div class="container">
        <div class="row auth-card mx-auto shadow-lg" style="max-width: 1040px;">
            <aside class="col-lg-5 hero-panel text-white p-5 d-flex flex-column justify-content-between">
                <div>
                    <small class="text-info"><?= htmlspecialchars($appName) ?></small>
                    <h1 class="display-6 fw-bold mt-3">Bienvenue dans votre espace professionnel</h1>
                    <p class="text-light opacity-75 mt-3">Connexion sécurisée, gestion des commandes, suivi des livraisons et tableau de bord dédié à votre activité.</p>
                </div>
                <ul class="list-unstyled small text-light opacity-90 mt-4">
                    <li class="mb-2">• Suivi en temps réel</li>
                    <li class="mb-2">• Gestion de commandes et clients</li>
                    <li>• Interface moderne et rapide</li>
                </ul>
            </aside>

            <section class="col-lg-7 form-panel p-5">
                <div class="text-center text-lg-start mb-4">
                    <h2 class="fw-bold text-dark">Connexion</h2>
                    <p class="text-muted mb-0">Saisissez vos identifiants pour accéder à votre tableau de bord.</p>
                </div>

                <?php if (!empty($error)) : ?>
                    <div class="alert alert-danger rounded-4 mb-4" role="alert"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form action="index.php?action=soumettre-connexion" method="POST" class="needs-validation" novalidate>
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Adresse e-mail</label>
                        <input type="email" id="email" name="email" class="form-control form-control-lg" placeholder="exemple@pressing.cm" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Mot de passe</label>
                        <input type="password" id="password" name="password" class="form-control form-control-lg" placeholder="••••••••" required>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4 small">
                        <span class="text-muted">Le système détectera automatiquement votre profil.</span>
                        <a href="index.php?action=inscription" class="text-decoration-none fw-semibold">Créer un compte</a>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100">Se connecter</button>
                </form>
            </section>
        </div>
    </div>
</body>
</html>
