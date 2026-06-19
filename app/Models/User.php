<?php
namespace App\Models;

use App\Config\Config;
use PDO;

/**
 * Modèle Utilisateur
 */
class User extends BaseModel {
    
    protected $table = 'Utilisateur';
    
    /**
     * Vérifier les identifiants d'un utilisateur.
     * Si un rôle est fourni, on le vérifie strictement ; sinon on le détecte automatiquement.
     */
    public function checkLogin($email, $password, $role = null) {
        // Comptes de démonstration
        if ($email === 'tassimoachille@gmail.com' && $password === '963852741') {
            return [
                'id' => 999,
                'nom' => 'Tassimo',
                'prenom' => 'Achille',
                'email' => $email,
                'role' => 'admin'
            ];
        }

        if ($email === 'tallaachille@gmail.com' && $password === '963852741') {
            return [
                'id' => 888,
                'nom' => 'Talla',
                'prenom' => 'Achille',
                'email' => $email,
                'role' => 'employe'
            ];
        }

        $sql = "SELECT * FROM Utilisateur WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if (!$user) {
            return false;
        }

        $storedPassword = $user['password'] ?? '';
        $isValidPassword = ($password === $storedPassword) || password_verify($password, $storedPassword);

        if (!$isValidPassword) {
            return false;
        }

        $detectedRole = $this->detectRole($user['id']);
        if (!$detectedRole) {
            return false;
        }

        if ($role && $detectedRole !== $role) {
            return false;
        }

        $user['role'] = $detectedRole;
        return $user;
    }

    /**
     * Détecte automatiquement le rôle d'un utilisateur à partir de la colonne Role
     * OU des tables de rôle si la colonne n'existe pas.
     */
    private function detectRole($userId) {
        // D'abord, essayer de récupérer le rôle depuis la colonne 'Role' dans Utilisateur
        $sql = "SELECT Role FROM Utilisateur WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $userId]);
        $result = $stmt->fetch();
        
        if ($result && !empty($result['Role'])) {
            $role = strtolower($result['Role']);
            // Normaliser les noms de rôles
            if (in_array($role, ['admin', 'administrateur'])) {
                return 'admin';
            } elseif (in_array($role, ['employe', 'employee', 'employer'])) {
                return 'employe';
            } elseif ($role === 'client') {
                return 'client';
            }
        }
        
        // Fallback: vérifier les tables de rôle (pour la rétrocompatibilité)
        $checks = [
            'admin' => 'administrateur',  // Noms corrects des tables (minuscules)
            'employe' => 'employer',
            'client' => 'client',
        ];

        foreach ($checks as $role => $table) {
            $sql = "SELECT id_utilisateur FROM $table WHERE id_utilisateur = :id LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $userId]);
            if ($stmt->fetch()) {
                return $role;
            }
        }

        return null;
    }
    
    /**
     * Inscrire un nouvel utilisateur et son profil client
     */
    public function registerClient($nom, $prenom, $email, $password, $adresse, $quartier) {
        try {
            // Vérifier si l'email existe déjà
            if ($this->emailExists($email)) {
                return ['error' => 'Email existe déjà'];
            }
            
            $this->db->beginTransaction();
            
            // 1. Insérer l'utilisateur
            $sqlUser = "INSERT INTO Utilisateur (nom, prenom, email, password) 
                       VALUES (:nom, :prenom, :email, :password)";
            $stmtUser = $this->db->prepare($sqlUser);
            $hashedPassword = password_hash($password, Config::PASSWORD_ALGORITHM);
            
            $stmtUser->execute([
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'password' => $hashedPassword
            ]);
            
            $id_utilisateur = $this->db->lastInsertId();
            
            if (!$id_utilisateur) {
                throw new \Exception("Impossible de récupérer l'ID utilisateur");
            }
            
            // 2. Insérer le profil client
            $sqlClient = "INSERT INTO Client (id_utilisateur, adresse, passeword, quartier, dateInscription) 
                         VALUES (:id, :adresse, '', :quartier, NOW())";
            $stmtClient = $this->db->prepare($sqlClient);
            $stmtClient->execute([
                'id' => $id_utilisateur,
                'adresse' => $adresse,
                'quartier' => $quartier
            ]);
            
            $this->db->commit();
            return $id_utilisateur;
            
        } catch (\Exception $e) {
            try {
                $this->db->rollBack();
            } catch (\Exception $rollbackError) {
                // Transaction déjà fermée
            }
            error_log("Erreur lors de l'inscription: " . $e->getMessage() . " | Ligne: " . $e->getLine());
            return ['error' => $e->getMessage()];
        }
    }
    
    /**
     * Chercher un utilisateur par email
     */
    public function findByEmail($email) {
        $sql = "SELECT * FROM Utilisateur WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }
    
    /**
     * Vérifier si un email existe déjà
     */
    public function emailExists($email) {
        return $this->findByEmail($email) !== false;
    }
    
    /**
     * Ajouter un nouvel administrateur
     */
    public function registerAdmin($nom, $prenom, $email, $password) {
        try {
            // Vérifier si l'email existe déjà
            if ($this->emailExists($email)) {
                return false;
            }
            
            $this->db->beginTransaction();
            
            // 1. Insérer l'utilisateur
            $sqlUser = "INSERT INTO Utilisateur (nom, prenom, email, password) 
                       VALUES (:nom, :prenom, :email, :password)";
            $stmtUser = $this->db->prepare($sqlUser);
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            
            $stmtUser->execute([
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'password' => $hashedPassword
            ]);
            
            $id_utilisateur = $this->db->lastInsertId();
            
            // 2. Insérer le profil administrateur
            $sqlAdmin = "INSERT INTO Administrateur (id_utilisateur, dateNomination) 
                        VALUES (:id, NOW())";
            $stmtAdmin = $this->db->prepare($sqlAdmin);
            $stmtAdmin->execute(['id' => $id_utilisateur]);
            
            $this->db->commit();
            return $id_utilisateur;
            
        } catch (\Exception $e) {
            $this->db->rollBack();
            error_log("Erreur lors de l'ajout d'un admin: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Ajouter un nouvel employé
     */
    public function registerEmploye($nom, $prenom, $email, $password, $poste = null) {
        try {
            // Vérifier si l'email existe déjà
            if ($this->emailExists($email)) {
                return false;
            }
            
            $this->db->beginTransaction();
            
            // 1. Insérer l'utilisateur
            $sqlUser = "INSERT INTO Utilisateur (nom, prenom, email, password) 
                       VALUES (:nom, :prenom, :email, :password)";
            $stmtUser = $this->db->prepare($sqlUser);
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            
            $stmtUser->execute([
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'password' => $hashedPassword
            ]);
            
            $id_utilisateur = $this->db->lastInsertId();
            
            // 2. Insérer le profil employé
            $sqlEmploye = "INSERT INTO Employer (id_utilisateur, poste, dateEmbauche) 
                          VALUES (:id, :poste, NOW())";
            $stmtEmploye = $this->db->prepare($sqlEmploye);
            $stmtEmploye->execute([
                'id' => $id_utilisateur,
                'poste' => $poste ?? 'Employé'
            ]);
            
            $this->db->commit();
            return $id_utilisateur;
            
        } catch (\Exception $e) {
            $this->db->rollBack();
            error_log("Erreur lors de l'ajout d'un employé: " . $e->getMessage());
            return false;
        }
    }
}
