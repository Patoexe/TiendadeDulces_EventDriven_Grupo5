# TiendaDulces_EventDriven_Corregido

Proyecto PHP con **Arquitectura Event-Driven (EDA)**, login unificado con diseño común (rol en selector), módulos con **Editar** y **Eliminar**, y compras solo para clientes (el administrador no puede comprar y no ve el carrito).

## Requisitos
- PHP 8+
- MySQL/MariaDB
- XAMPP/WAMP/LAMP

## Instalación
1. Importa `sql/database.sql` en MySQL.
2. Ajusta credenciales en `config/db.php` si es necesario.
3. Coloca la carpeta del proyecto en `htdocs`.
4. Abre `http://localhost/TiendaDulces_EventDriven_Corregido/public/`.

### Accesos
- **Admin demo**: `admin@example.com` / `123456`
- **Cliente**: regístrate desde el login.

### Notas
- El carrito y el proceso de compra están **deshabilitados** para administradores.
- Cada listado tiene botón **Eliminar** (confirmación) y **Editar**.
