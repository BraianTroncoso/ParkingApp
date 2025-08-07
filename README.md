# SmartPark API

<img width="1564" height="942" alt="brave_screenshot_localhost" src="https://github.com/user-attachments/assets/8dc3ed6e-5a95-4f25-be92-15f12b195e39" />


API REST para gestión de parkings y búsqueda del más cercano según coordenadas geográficas.

## Requisitos previos

- Docker Desktop instalado
- Git
- Mínimo 4GB RAM disponible

## Instalación

1. Clonar el repositorio
```bash
git clone [url-del-repositorio]
cd smartpark-api
```

2. Configurar variables de entorno
```bash
cp .env.example .env
```

3. Levantar los contenedores con Laravel Sail
```bash
./vendor/bin/sail up -d
```

4. Ejecutar migraciones
```bash
./vendor/bin/sail artisan migrate
```

5. Poblar base de datos con datos de prueba
```bash
./vendor/bin/sail artisan db:seed
```

6. Crear usuario administrador
```bash
./vendor/bin/sail artisan make:filament-user
```

## Configuración de puertos

Por defecto la aplicación corre en el puerto 3333. Si necesitas cambiar el puerto, edita el archivo `.env`:

```
APP_PORT=3333
```

Otros servicios:
- MySQL: 3308
- Redis: 6381
- Mailpit: 8026

## Panel de administración

El proyecto incluye un completo panel de administración desarrollado con Laravel Filament.

### Acceso al panel

URL: http://localhost:3333/admin

### Funcionalidades del panel

#### Gestión de Parkings
- **Listado completo**: Vista de todos los parkings con búsqueda y ordenamiento
- **Crear parking**: Formulario con validación de coordenadas
- **Editar parking**: Modificación de todos los campos
- **Eliminar parking**: Con confirmación
- **Ver detalles**: Vista detallada de cada parking
- **Búsqueda global**: Buscar por nombre o dirección
- **Exportación de datos**: Disponible en múltiples formatos

#### Monitor de logs de distancia
- **Vista de logs**: Todos los registros de búsquedas que superaron 500m
- **Filtros avanzados**: Por fecha, distancia mínima
- **Información técnica**: IP del cliente, User-Agent, timestamp exacto
- **Solo lectura**: Los logs no son editables para mantener integridad

### Sistema de autenticación

El panel cuenta con un sistema completo de autenticación:
- Login seguro con email y contraseña
- Sesiones persistentes
- Logout desde el panel
- Gestión de usuarios administradores

Para crear usuarios adicionales:
```bash
./vendor/bin/sail artisan make:filament-user
```

## API REST

Base URL: `http://localhost:3333/api`

### Endpoints disponibles

#### Listar todos los parkings
```
GET /api/parkings
```

Respuesta:
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "nombre": "Parking Obelisco",
            "direccion": "Av. 9 de Julio 1065, Buenos Aires",
            "latitud": "-34.6037000",
            "longitud": "-58.3816000",
            "created_at": "2025-08-07T01:18:44.000000Z",
            "updated_at": "2025-08-07T01:18:44.000000Z"
        }
    ],
    "message": "Parkings retrieved successfully"
}
```

#### Obtener un parking específico
```
GET /api/parkings/{id}
```

Respuesta:
```json
{
    "success": true,
    "data": {
        "id": 1,
        "nombre": "Parking Obelisco",
        "direccion": "Av. 9 de Julio 1065, Buenos Aires",
        "latitud": "-34.6037000",
        "longitud": "-58.3816000",
        "created_at": "2025-08-07T01:18:44.000000Z",
        "updated_at": "2025-08-07T01:18:44.000000Z"
    },
    "message": "Parking retrieved successfully"
}
```

#### Crear un nuevo parking
```
POST /api/parkings
```

Headers:
```
Content-Type: application/json
```

Body (JSON):
```json
{
    "nombre": "Parking Plaza de Mayo",
    "direccion": "Av. Rivadavia 100, Buenos Aires",
    "latitud": -34.6083,
    "longitud": -58.3712
}
```

Respuesta exitosa (201):
```json
{
    "success": true,
    "data": {
        "id": 29,
        "nombre": "Parking Plaza de Mayo",
        "direccion": "Av. Rivadavia 100, Buenos Aires",
        "latitud": "-34.6083000",
        "longitud": "-58.3712000",
        "created_at": "2025-08-07T14:30:00.000000Z",
        "updated_at": "2025-08-07T14:30:00.000000Z"
    },
    "message": "Parking created successfully"
}
```

#### Actualizar un parking
```
PUT /api/parkings/{id}
```

Headers:
```
Content-Type: application/json
```

Body: Mismos campos que crear (todos opcionales)

#### Eliminar un parking
```
DELETE /api/parkings/{id}
```

Respuesta exitosa:
```json
{
    "success": true,
    "message": "Parking deleted successfully"
}
```

#### Buscar parking más cercano
```
GET /api/nearest-parking?lat={latitud}&lng={longitud}
```

Parámetros requeridos:
- `lat`: Latitud del punto de búsqueda (-90 a 90)
- `lng`: Longitud del punto de búsqueda (-180 a 180)

Ejemplo:
```
GET /api/nearest-parking?lat=-34.6037&lng=-58.3816
```

Respuesta:
```json
{
    "success": true,
    "data": {
        "parking": {
            "id": 2,
            "nombre": "Parking Obelisco",
            "direccion": "Av. 9 de Julio 1065, Buenos Aires",
            "latitud": "-34.6037000",
            "longitud": "-58.3816000",
            "created_at": "2025-08-07T01:18:44.000000Z",
            "updated_at": "2025-08-07T01:18:44.000000Z"
        },
        "distance_meters": 0.09,
        "distance_km": 0
    },
    "message": "Nearest parking found"
}
```

### Sistema de notificaciones

Cuando la distancia al parking más cercano supera los 500 metros, el sistema automáticamente:

1. **Registra en base de datos**: Tabla `parking_distance_logs` con:
   - Coordenadas de búsqueda (latitud, longitud)
   - Distancia calculada al parking más cercano
   - IP del cliente
   - User-Agent del navegador/cliente
   - Timestamp exacto

2. **Genera log del sistema**: En `storage/logs/laravel.log` con nivel INFO

3. **Visualización en panel admin**: Sección "Logs de Distancia" con:
   - Listado completo de registros
   - Filtros por distancia y fecha
   - Estadísticas de uso

### Manejo de errores

La API retorna respuestas consistentes en formato JSON:

Error de validación (422):
```json
{
    "message": "The given data was invalid.",
    "errors": {
        "latitud": [
            "La latitud debe estar entre -90 y 90"
        ]
    }
}
```

Recurso no encontrado (404):
```json
{
    "success": false,
    "message": "No parkings found"
}
```

### Validaciones

Todos los endpoints validan:
- `latitud`: Número decimal entre -90 y 90
- `longitud`: Número decimal entre -180 y 180
- `nombre`: String requerido, máximo 255 caracteres
- `direccion`: String requerido, máximo 500 caracteres

## Arquitectura del proyecto

### Estructura de directorios
```
app/
├── Http/
│   ├── Controllers/
│   │   └── Api/
│   │       └── ParkingController.php
│   └── Requests/
│       ├── StoreParkingRequest.php
│       ├── UpdateParkingRequest.php
│       └── NearestParkingRequest.php
├── Models/
│   ├── Parking.php
│   └── ParkingDistanceLog.php
├── Services/
│   └── ParkingLocatorService.php
├── Filament/
│   └── Resources/
│       ├── ParkingResource.php
│       └── ParkingDistanceLogResource.php
```

### Patrones implementados

- **MVC**: Separación clara entre modelos, vistas y controladores
- **Service Layer**: Lógica de negocio en servicios reutilizables
- **Form Requests**: Validación separada del controlador
- **Repository Pattern**: A través de Eloquent ORM
- **Single Responsibility**: Cada clase con una única responsabilidad

### Algoritmo de distancia

Se utiliza la fórmula de Haversine para calcular distancias entre coordenadas geográficas:
- Implementado en `ParkingLocatorService`
- Cálculo directo en consulta SQL para optimización
- Precisión en metros con radio terrestre de 6371km

## Base de datos

### Tabla: parkings
```sql
CREATE TABLE parkings (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(255) NOT NULL,
    direccion VARCHAR(255) NOT NULL,
    latitud DECIMAL(10,7) NOT NULL,
    longitud DECIMAL(10,7) NOT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    INDEX idx_parking_coordinates (latitud, longitud)
);
```

### Tabla: parking_distance_logs
```sql
CREATE TABLE parking_distance_logs (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    latitud DECIMAL(10,7) NOT NULL,
    longitud DECIMAL(10,7) NOT NULL,
    distancia_mas_cercana DECIMAL(8,2) NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    INDEX idx_created_at (created_at)
);
```

## Testing

### Ejecutar suite completa
```bash
./vendor/bin/sail artisan test
```

### Tests específicos
```bash
# Solo tests de features
./vendor/bin/sail artisan test --filter Feature

# Solo tests unitarios
./vendor/bin/sail artisan test --filter Unit
```

## Herramientas de desarrollo

### Laravel Sail (Docker)
Entorno de desarrollo completo con:
- PHP 8.3
- MySQL 8.0
- Redis
- Mailpit (para pruebas de email)
- Selenium (para tests de browser)

### Filament
Framework para panel de administración con:
- Interfaz moderna y responsiva
- CRUD automático
- Sistema de autenticación integrado
- Exportación de datos
- Filtros y búsquedas avanzadas

## Comandos útiles

```bash
# Ver logs en tiempo real
./vendor/bin/sail logs -f

# Limpiar todos los cachés
./vendor/bin/sail artisan optimize:clear

# Ver rutas disponibles
./vendor/bin/sail artisan route:list

# Ejecutar migraciones fresh con seed
./vendor/bin/sail artisan migrate:fresh --seed

# Acceder a MySQL
./vendor/bin/sail mysql

# Acceder a Redis
./vendor/bin/sail redis-cli

# Detener todos los contenedores
./vendor/bin/sail down

# Reconstruir contenedores
./vendor/bin/sail build --no-cache
```

## Monitoreo y logs

### Logs de aplicación
```bash
# Ver últimas líneas
tail -f storage/logs/laravel.log

# Buscar errores específicos
grep "ERROR" storage/logs/laravel.log
```

### Logs de Docker
```bash
# Ver logs de todos los servicios
./vendor/bin/sail logs

# Ver logs de un servicio específico
./vendor/bin/sail logs mysql
```

## Solución de problemas

### Contenedores no levantan
```bash
./vendor/bin/sail down --volumes
./vendor/bin/sail build --no-cache
./vendor/bin/sail up -d
```

### Problemas de permisos
```bash
sudo chmod -R 777 storage bootstrap/cache
```

### Puerto ocupado
Editar `.env` y cambiar `APP_PORT` a otro puerto disponible

### Base de datos corrupta
```bash
./vendor/bin/sail artisan migrate:fresh --seed
```

## Despliegue a producción

### Requisitos
- PHP 8.3+
- MySQL 8.0+
- Composer
- Nginx/Apache

### Pasos básicos
1. Clonar repositorio
2. Instalar dependencias: `composer install --optimize-autoloader --no-dev`
3. Copiar `.env.example` a `.env` y configurar
4. Generar key: `php artisan key:generate`
5. Ejecutar migraciones: `php artisan migrate`
6. Optimizar: `php artisan optimize`

## Tecnologías utilizadas

- **Laravel 11**: Framework PHP moderno
- **PHP 8.3**: Última versión estable
- **MySQL 8.0**: Base de datos relacional
- **Laravel Sail**: Entorno Docker preconfigurado
- **Laravel Filament**: Panel de administración
- **Redis**: Cache y gestión de sesiones
- **Composer**: Gestión de dependencias
- **PHPUnit**: Framework de testing

## Contribuciones

Para contribuir al proyecto:
1. Fork del repositorio
2. Crear branch para feature
3. Commit con mensajes descriptivos
4. Push al branch
5. Crear Pull Request

## Licencia

Proyecto privado. Todos los derechos reservados.


## Caputuras de pantalla del proyecto

<img width="1390" height="958" alt="brave_screenshot_localhost (8)" src="https://github.com/user-attachments/assets/eeaf834b-7011-4147-9528-9cb6dff57abc" />
<img width="1373" height="879" alt="brave_screenshot_localhost (7)" src="https://github.com/user-attachments/assets/18aa399d-cf3f-4190-8a78-37cf6b820840" />
<img width="1362" height="560" alt="brave_screenshot_localhost (6)" src="https://github.com/user-attachments/assets/b93f58d2-8df8-4bc2-909c-13895e7400e3" />
<img width="1374" height="762" alt="brave_screenshot_localhost (5)" src="https://github.com/user-attachments/assets/5bb394d1-fd3e-4ca9-b10f-6c3ba12fb002" />
<img width="1871" height="842" alt="brave_screenshot_localhost (4)" src="https://github.com/user-attachments/assets/3fbdd3b5-f8e2-42d0-953e-17bd64fff421" />
<img width="1879" height="798" alt="brave_screenshot_localhost (3)" src="https://github.com/user-attachments/assets/d7a104db-600b-4c6a-8c1a-34c1c08a3894" />
<img width="1863" height="859" alt="brave_screenshot_localhost (2)" src="https://github.com/user-attachments/assets/3179e8f3-add2-437b-9e3a-3cf77d5455d1" />
<img width="1851" height="974" alt="brave_screenshot_localhost (1)" src="https://github.com/user-attachments/assets/7d22c901-103a-4c48-8099-08229439e8f9" />


## Capturas funcionando
 1. Listar todos los parkings (debe mostrar 28 parkings)
http://localhost:3333/api/parkings

<img width="1917" height="485" alt="1" src="https://github.com/user-attachments/assets/8e9d7069-a69c-4803-b594-5d4f73624e41" />

2. Ver un parking específico
http://localhost:3333/api/parkings/1
<img width="1855" height="183" alt="2" src="https://github.com/user-attachments/assets/ff4f212a-8a9f-4f6f-b26c-59d4091959db" />

3. Eliminar un parking
http://localhost:3333/api/parkings/22
<img width="1757" height="133" alt="3" src="https://github.com/user-attachments/assets/72370df9-22c9-4c0b-9a9a-bafbfa196757" />

4. Buscar parking más cercano - Caso CERCA (< 500m)
http://localhost:3333/api/nearest-parking?lat=-34.6037&lng=-58.3816
<img width="1727" height="63" alt="4" src="https://github.com/user-attachments/assets/203f1a44-ccc6-4420-aae7-3289f99073e1" />

5. Buscar parking más cercano - Caso LEJOS (> 500m)
http://localhost:3333/api/nearest-parking?lat=-34.7500&lng=-58.2500
<img width="1840" height="123" alt="5" src="https://github.com/user-attachments/assets/b2fa7037-0cad-46c1-8348-db2bd3d34c98" />
http://localhost:3333/api/nearest-parking?lat=-34.7500&lng=-58.2500


