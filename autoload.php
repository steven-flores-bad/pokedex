<?php
// Incluir archivo de configuración
require_once __DIR__ . '/config.php';

// Autoloader simple para las clases del proyecto
spl_autoload_register(function ($class) {
    // Verificar si la clase pertenece al namespace Pokedex
    if (strpos($class, 'Pokedex\\') === 0) {
        // Convertir el namespace en una ruta de archivo
        $className = str_replace('Pokedex\\', '', $class);
        $file = __DIR__ . DIRECTORY_SEPARATOR . str_replace('\\', DIRECTORY_SEPARATOR, $className) . '.php';
        
        // Si el archivo existe, incluirlo
        if (file_exists($file)) {
            require_once $file;
        }
    }
});