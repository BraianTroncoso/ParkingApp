#!/bin/bash

# Script para instalar y configurar Filament en smartpark-api

cd smartpark-api

# Instalar Filament
composer require filament/filament:"^3.0"

# Instalar el panel de administración
php artisan filament:install --panels

# Crear usuario admin
php artisan make:filament-user

# Publicar configuración de Filament (opcional)
php artisan vendor:publish --tag=filament-config

echo "Filament instalado correctamente!"
echo "Puedes acceder al panel en: http://localhost/admin"