# 🐱 MichiRefugio

Sistema web integral para la gestión de adopciones de gatos, evaluación de hogares y control de catálogo de mascotas.

## 📁 Estructura del Proyecto

El repositorio está dividido en dos partes independientes:

| Carpeta | Capa | Tecnologías | Descripción |
| :--- | :--- | :--- | :--- |
| **`michirefugio-api/`** | **Backend (API REST)** | PHP, Laravel, MySQL, Sanctum | Lógica de negocio bajo arquitectura limpia (Controladores, Contratos, Servicios y Requests), autenticación por tokens y control de transacciones. |
| **`michirefugio-web/`** | **Frontend (Cliente Web)** | HTML5, CSS3, JavaScript (ES6+) | Interfaz de usuario responsiva con catálogo público, solicitud de adopción para usuarios y panel de administración. |

---

## ⚙️ Funcionalidades Principales

* **Catálogo de Michis (`michirefugio-web`):** Visualización y filtrado de gatitos disponibles, en proceso o adoptados.
* **Autenticación y Roles (`michirefugio-api`):** Acceso diferenciado entre **Adoptantes** (ven únicamente sus propias solicitudes) y **Administradores** (gestión total de gatos, adoptantes, evaluaciones y entregas).
* **Evaluación de Hogar:** Validación previa obligatoria antes de permitir registrar una solicitud de adopción.
* **Control de Concurrencia:** Uso de transacciones (`DB::transaction`) y bloqueo pesimista (`lockForUpdate`) para evitar que dos personas adopten al mismo gato simultáneamente.

---

## 🚀 Instalación y Ejecución Local

### 1. Backend (`michirefugio-api`)
```bash
cd michirefugio-api
composer install
cp .env.example .env
php artisan key:generate
# Configura tu base de datos MySQL en el archivo .env
php artisan migrate
php artisan storage:link
php artisan serve
