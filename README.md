# 📦 SmartStock Pro - Gestión de Inventario Moderna
Este proyecto es una implementación de un sistema de inventario desarrollado con Laravel 11, enfocado en la transición de entornos Legacy (PHP No Estructurado) hacia arquitecturas modernas y escalables.

## 🚀 Propósito del Proyecto
Demostrar el dominio de patrones de diseño MVC, seguridad en aplicaciones web y optimización de frontend asíncrono, utilizando un stack tecnológico actualizado.

## 🛠️ Stack Tecnológico
* Backend: PHP 8.3 + Laravel 11.
* Base de Datos: MySQL (Gestión mediante Migraciones y Eloquent ORM).
* Frontend: Blade Templates + Tailwind CSS para una interfaz reactiva.
* Interactividad: JavaScript Vanilla (Fetch API) para búsquedas en tiempo real.
* Entorno: Arquitectura basada en Composer y estándares PSR-4.

## 💡 Características Técnicas Implementadas

1. Arquitectura y Seguridad
    * Eloquent ORM: Implementación de modelos con Mass Assignment protection ($fillable) para prevenir vulnerabilidades.

    * Validación Robusta: Uso de Request Validation para asegurar la integridad de los datos (SKU únicos, tipos de datos, límites de caracteres).

    * Protección CSRF: Implementación de tokens de seguridad en peticiones síncronas y asíncronas (AJAX).

    * Patrón PRG (Post-Redirect-Get): Evita la duplicidad de datos al procesar formularios.

2. Optimización de Frontend (UX/Performance)
    * Buscador Asíncrono: Filtrado de productos mediante Fetch API sin recargar la página.

    * Debouncing Técnico: Implementación de un temporizador de 300ms en el buscador para reducir la carga en el servidor y evitar colisiones de consultas a la base de datos.

    * Manejo de Estados: Feedback visual mediante Loading Spinners y Empty States (mensajes de "No resultados").

3. Mantenibilidad
    * Database Migrations: Control de versiones de la estructura de la base de datos.

    * Model Factories & Faker: Generación de datos de prueba masivos para testing de rendimiento.

## 🔧 Instalación Local
1. Clonar el repositorio:
    ```bash
    git clone https://github.com/andres26av/smart-stock-pro.git
    ```

2. Instalar dependencias:
    ```bash
    composer install
    ```

3. Configurar entorno:
    * Copiar .env.example a .env.
    * Configurar credenciales de base de datos.

4. Ejecutar migraciones y seeders:
    ```bash
    php artisan migrate
    php artisan tinker --execute="App\Models\Product::factory(100)->create()"
    ```

5. Iniciar servidor:
    ```bash
    php artisan serve
    ```
