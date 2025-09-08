
# Sistema de Gestión de Citas

Aplicación para prueba tecnica para empresa dorantes, desarrollada por Alan Fernando Baltazar Diaz Becario de TI

## Requisitos

* PHP 8.2+
* Composer
* SQL Server
* IIS (producción)
* XAMPP u otro servidor local (desarrollo)
*Laravel _ FROM
*.NET 8 _ Backend

## Instalación (desarrollo)

1. Clonar el repositorio:

   ```bash
   git clone <repository-url>
   cd doaprueba
   ```

2. Instalar dependencias:

   ```bash
   composer install
   ```

3. Configurar variables de entorno:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Editar `.env` con la base de datos:

   ```env
   DB_CONNECTION=sqlsrv
   DB_HOST=localhost
   DB_PORT=1433
   DB_DATABASE=doaprueba
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Crear base de datos en SQL Server:

   ```sql
   CREATE DATABASE doaprueba_db;
   ```

6. Ejecutar migraciones:

   ```bash
   php artisan migrate
   ```

7. Iniciar servidor local:

   ```bash
   php artisan serve
   ```

---

## Despliegue en IIS

1. **Crear Application Pool**

   * Nombre: `AppointmentsApp`
   * .NET CLR: `No Managed Code`
   * Pipeline: `Integrated`

2. **Crear sitio web**

   * Nombre: `Gestión de Citas`
   * Pool: `AppointmentsApp`
   * Ruta física: `C:\inetpub\wwwroot\doaprueba\public`
   * Puerto: `80` (o el que uses)

3. **Permisos**

   * El usuario del Application Pool debe tener permisos de lectura/escritura en:

     * `storage/`
     * `bootstrap/cache/`

4. **Configurar PHP**

   * Instalar PHP en IIS
   * Habilitar FastCGI
   * Revisar extensiones necesarias (pdo\_sqlsrv, sqlsrv, mbstring, etc.)


## Comandos útiles

```bash
php artisan migrate        # Migrar base de datos
php artisan config:cache   # Cachear configuración
php artisan route:cache    # Cachear rutas
php artisan view:cache     # Cachear vistas





