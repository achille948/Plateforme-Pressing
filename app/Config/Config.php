<?php
namespace App\Config;

/**
 * Configuration globale de l'application
 */
class Config {
    
    // Informations de l'application
    const APP_NAME = 'PressNet';
    const APP_VERSION = '1.0.0';
    const APP_ENV = 'development';
    const APP_DEBUG = true;
    
    // Base de données
    const DB_HOST = 'localhost';
    const DB_NAME = 'pressing_db';
    const DB_USER = 'root';
    const DB_PASSWORD = '';
    const DB_CHARSET = 'utf8mb4';
    
    // Session
    const SESSION_TIMEOUT = 3600;
    const SESSION_NAME = 'PRESSNET_SESSION';
    
    // Sécurité
    const PASSWORD_ALGORITHM = PASSWORD_BCRYPT;
    
    // Chemins
    public static $paths = [];
    
    public static function init() {
        self::$paths = [
            'root' => dirname(dirname(dirname(__FILE__))),
            'app' => dirname(__FILE__) . '/..',
            'public' => dirname(dirname(dirname(__FILE__))) . '/public',
            'views' => dirname(dirname(dirname(__FILE__))) . '/Views',
            'storage' => dirname(dirname(dirname(__FILE__))) . '/storage',
        ];
    }
}

Config::init();
