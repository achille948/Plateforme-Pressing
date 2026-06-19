<?php

namespace App\Controllers;

use App\Models\User;

/**
 * Contrôleur du Profil Client
 * Gère l'affichage et la modification du profil
 */
class ProfileController extends BaseController {
    
    protected $userModel;

    public function __construct() {
        parent::__construct();
        $this->checkLogin(['client']);
        $this->userModel = new User();
    }

    /**
     * Afficher le profil du client
     */
    public function index() {
        $user = $_SESSION['user'];
        $id = $user['id'];

        $sql = "SELECT u.*, c.adresse, c.quartier, c.dateInscription 
                FROM Utilisateur u 
                LEFT JOIN Client c ON c.id_utilisateur = u.id 
                WHERE u.id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $fullUser = $stmt->fetch(\PDO::FETCH_ASSOC);

        if ($fullUser) {
            $fullUser['role'] = $user['role']; // keep role from session
            $data = [
                'user' => $fullUser
            ];
        } else {
            $data = [
                'user' => $user
            ];
        }

        return $this->render('profile/index', $data);
    }

    /**
     * Mettre à jour les informations personnelles
     */
    public function updateProfile() {
        header('Content-Type: application/json');

        $user = $_SESSION['user'];

        if (!isset($_POST['nom']) || !isset($_POST['prenom'])) {
            echo json_encode(['success' => false, 'message' => 'Données manquantes']);
            exit;
        }

        try {
            $sql = "UPDATE Utilisateur SET nom = :nom, prenom = :prenom WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            
            $result = $stmt->execute([
                'nom' => trim($_POST['nom']),
                'prenom' => trim($_POST['prenom']),
                'id' => $user['id']
            ]);

            if ($result) {
                // Mettre à jour la session
                $_SESSION['user']['nom'] = trim($_POST['nom']);
                $_SESSION['user']['prenom'] = trim($_POST['prenom']);

                echo json_encode(['success' => true, 'message' => 'Profil mis à jour']);
            } else {
                throw new \Exception('Erreur lors de la mise à jour');
            }

        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }

        exit;
    }

    /**
     * Mettre à jour le mot de passe
     */
    public function updatePassword() {
        header('Content-Type: application/json');

        $user = $_SESSION['user'];

        if (!isset($_POST['old_password']) || !isset($_POST['new_password'])) {
            echo json_encode(['success' => false, 'message' => 'Données manquantes']);
            exit;
        }

        try {
            // Vérifier le mot de passe actuel
            $sql = "SELECT password FROM Utilisateur WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $user['id']]);
            $result = $stmt->fetch();

            if (!$result || !password_verify($_POST['old_password'], $result['password'])) {
                throw new \Exception('Mot de passe actuel incorrect');
            }

            // Mettre à jour le nouveau mot de passe
            $hashed = password_hash($_POST['new_password'], PASSWORD_BCRYPT);
            
            $sql = "UPDATE Utilisateur SET password = :password WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            
            $stmt->execute([
                'password' => $hashed,
                'id' => $user['id']
            ]);

            echo json_encode(['success' => true, 'message' => 'Mot de passe mis à jour']);

        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }

        exit;
    }

    /**
     * Ajouter une adresse de livraison
     */
    public function addAddress() {
        header('Content-Type: application/json');

        $user = $_SESSION['user'];

        if (!isset($_POST['adresse']) || !isset($_POST['quartier'])) {
            echo json_encode(['success' => false, 'message' => 'Données manquantes']);
            exit;
        }

        try {
            // Mettre à jour l'adresse du client
            $sql = "UPDATE Client SET adresse = :adresse, quartier = :quartier WHERE id_utilisateur = :id";
            $stmt = $this->db->prepare($sql);
            
            $result = $stmt->execute([
                'adresse' => trim($_POST['adresse']),
                'quartier' => trim($_POST['quartier']),
                'id' => $user['id']
            ]);

            if ($result) {
                $_SESSION['user']['adresse'] = trim($_POST['adresse']);
                $_SESSION['user']['quartier'] = trim($_POST['quartier']);

                echo json_encode(['success' => true, 'message' => 'Adresse ajoutée']);
            } else {
                throw new \Exception('Erreur lors de l\'ajout');
            }

        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }

        exit;
    }

    /**
     * Upload la photo de profil de l'utilisateur
     */
    public function uploadProfilePhoto() {
        header('Content-Type: application/json');

        $user = $_SESSION['user'];

        if (!isset($_FILES['photo'])) {
            echo json_encode(['success' => false, 'message' => 'Aucune photo fournie']);
            exit;
        }

        try {
            $file = $_FILES['photo'];

            // Vérifications
            if ($file['error'] !== UPLOAD_ERR_OK) {
                throw new \Exception('Erreur lors du téléchargement: ' . $file['error']);
            }

            // Vérifier la taille (max 5MB)
            if ($file['size'] > 5 * 1024 * 1024) {
                throw new \Exception('La photo ne doit pas dépasser 5MB');
            }

            // Vérifier le type MIME
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
            if (!in_array($mimeType, $allowedMimes)) {
                throw new \Exception('Format d\'image non autorisé. Utilisez JPEG, PNG, WEBP ou GIF');
            }

            // Créer le dossier s'il n'existe pas
            $uploadDir = 'uploads/profile_photos';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            // Générer un nom de fichier unique
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = 'profile_' . $user['id'] . '_' . time() . '.' . $ext;
            $filepath = $uploadDir . '/' . $filename;

            // Déplacer le fichier
            if (!move_uploaded_file($file['tmp_name'], $filepath)) {
                throw new \Exception('Impossible de sauvegarder la photo');
            }

            // Mettre à jour la base de données
            $sql = "UPDATE Utilisateur SET photo_profil = :photo_profil WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            
            $result = $stmt->execute([
                'photo_profil' => $filepath,
                'id' => $user['id']
            ]);

            if ($result) {
                // Mettre à jour la session
                $_SESSION['user']['photo_profil'] = $filepath;

                echo json_encode([
                    'success' => true,
                    'message' => 'Photo de profil mise à jour avec succès',
                    'photo_path' => $filepath
                ]);
            } else {
                // Supprimer le fichier en cas d'erreur DB
                if (file_exists($filepath)) {
                    unlink($filepath);
                }
                throw new \Exception('Erreur lors de la mise à jour de la base de données');
            }

        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }

        exit;
    }
}
