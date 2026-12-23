# Trabajo Integrador Final — Práctica Profesionalizante III

Este repositorio contiene el desarrollo realizado para el **Trabajo Integrador Final (TIF)** de la asignatura **Práctica Profesionalizante III**, en el marco de la **Tecnicatura Superior en Soporte de Infraestructura de Tecnologías de la Información**.

El proyecto está construido sobre el esqueleto base de [CakePHP](https://cakephp.org) **5.x**. El código fuente oficial del framework se encuentra en [cakephp/cakephp](https://github.com/cakephp/cakephp).

![Build Status](https://github.com/cakephp/app/actions/workflows/ci.yml/badge.svg?branch=5.x)
[![Total Downloads](https://img.shields.io/packagist/dt/cakephp/app.svg?style=flat-square)](https://packagist.org/packages/cakephp/app)
[![PHPStan](https://img.shields.io/badge/PHPStan-level%208-brightgreen.svg?style=flat-square)](https://github.com/phpstan/phpstan)

---

## Instalación y puesta en marcha

1. Descargué e instalé [Composer](https://getcomposer.org/doc/00-intro.md) (o lo actualicé con `composer self-update`).
2. Creé el proyecto a partir del esqueleto base con:

```bash
php composer.phar create-project --prefer-dist cakephp/app [app_name]
```

Con Composer instalado de forma global:

```bash
composer create-project --prefer-dist cakephp/app
```

O bien utilizando un nombre de directorio personalizado (por ejemplo, `myapp`):

```bash
composer create-project --prefer-dist cakephp/app myapp
```

### Levantar el servidor de desarrollo

Para probar la aplicación, utilicé el servidor web local o inicié el servidor integrado de CakePHP:

```bash
bin/cake server -p 8765
```

Luego accedí a `http://localhost:8765` desde el navegador para verificar el funcionamiento.

---

## Configuración del entorno

- **Configuración local:** configuré `config/app_local.php` con los parámetros de `Datasources` y demás ajustes específicos de mi entorno de trabajo.
- **Configuración general:** utilicé `config/app.php` para los ajustes compartidos entre entornos.

---

## Base de datos, migraciones y datos de prueba

### Actualizar el esquema de ventas y compras

Para permitir clientes nuevos sin CUIT/CUIL e incorporar referencias internas y solicitudes de compra por stock mínimo, apliqué las migraciones pendientes sobre la base de datos configurada:

```bash
bin/cake migrations migrate
```

### Poblar la base con datos de prueba

Implementé y ejecuté un *seeder* con Faker para generar registros de prueba (10 por entidad por defecto), incluyendo ventas, compras y sus tablas relacionadas, conservando los datos ya existentes.

> **Nota:** ejecuté este comando únicamente sobre entornos locales o de prueba para no alterar información real.

```bash
bin/cake seed_test_data --count 10 --confirm
```

- `--count`: acepta valores entre `1` y `1000`.
- Los usuarios generados reciben la contraseña `Prueba1234!`.

---

## Autenticación, pantalla de bienvenida y control de roles

Implementé una pantalla de bienvenida con inicio de sesión en `/login` y un esquema de autorización centralizado en `src/Security/AccessControl.php` para proteger el acceso al sistema y adaptar la interfaz según el perfil del usuario autenticado.

### Seguridad y flujo de acceso

- **Ingreso y cierre de sesión:** conecté `/login` (`Usuario::login`) como única ruta pública y `/logout` (`Usuario::logout`) exclusivamente por `POST` con protección CSRF. Al acceder a `/` sin sesión se redirige a `/login`, y si se intenta ingresar a un módulo protegido se redirige con el parámetro `redirect` validado como ruta interna relativa.
- **Gestión de contraseñas y sesiones:** verifiqué credenciales con `password_verify()` (con soporte de `password_needs_rehash()`), cifré contraseñas automáticamente en la entidad `Usuario` evitando doble hash y oculté el campo `contrasena` en la serialización (`$_hidden`). Al iniciar sesión regenero el ID de sesión (`renew()`) y al salir la destruyo (`destroy()`).
- **Auditoría en `log_acceso`:** registré automáticamente inicios de sesión exitosos, intentos fallidos (para usuarios existentes), cierres de sesión, accesos denegados y altas, ediciones o bajas de usuarios. Además vinculé `LogAcceso` con `Usuario` para mostrar el nombre y el rol en el historial.
- **Interfaz adaptada:** creé un layout público dedicado (`templates/layout/auth.php`), mostré el usuario y rol en la barra superior del panel autenticado, filtré la navegación lateral y el dashboard por permisos y oculté las acciones y datos sensibles (como `precio_costo` o el botón **Eliminar**) cuando el rol no los tiene permitidos.
- **Gestión de usuarios:** actualicé las vistas de `Usuario` para seleccionar el rol desde una lista desplegable, dejar la contraseña opcional al editar y evitar la auto-eliminación de la cuenta con sesión activa.

### Permisos por tipo de usuario

Amplié el campo `usuario.rol` mediante la migración `addDepositoAndRrhhRoles.php` (y actualicé `config/schema/schemaFerreteria.sql`) para contemplar cuatro perfiles:

| Rol | Alcance y permisos principales |
| --- | --- |
| **`ADMIN`** (Administrador) | Acceso total a ventas, detalle de ventas, productos (incluido `precio_costo`), compras, detalle de compras, solicitudes de compra, clientes, proveedores, cuentas corrientes y usuarios. Puede generar arqueos y reportes de ventas, artículos y compras por rango de fechas. En `LogAcceso` cuenta con acceso de solo lectura para preservar la auditoría. |
| **`VENDEDOR`** (Vendedor) | Puede registrar y consultar ventas, ver detalle de ventas, consultar productos y stock (sin `precio_costo`), consultar y dar de alta clientes, ver cuentas corrientes y consultar solicitudes de compra pendientes. Puede generar el arqueo de caja del día en curso. Sin acceso a compras, proveedores, usuarios ni logs. |
| **`DEPOSITO`** (Depósito) | Puede ver, crear y editar productos (incluido `precio_costo`), solicitudes de compra, compras, detalle de compras y proveedores, **sin permisos de eliminación**. Sin acceso a ventas, clientes, cuentas corrientes, usuarios ni logs. |
| **`RRHH`** (Recursos Humanos) | Destinado a la gestión de empleados de la ferretería. Por el momento accede solo al panel de inicio con un aviso de módulo en desarrollo y a la opción de cerrar sesión. |

### Crear usuarios desde consola

Incorporé el comando `create_user` para dar de alta cuentas iniciales con contraseña cifrada desde la terminal:

```bash
bin/cake create_user admin ADMIN
bin/cake create_user vendedor1 VENDEDOR
bin/cake create_user deposito1 DEPOSITO
bin/cake create_user rrhh1 RRHH
```

> **Nota:** cuando la base ya estaba creada antes de incorporar `DEPOSITO` y `RRHH`, ejecuté primero `bin/cake migrations migrate` para actualizar el `ENUM` de la columna `usuario.rol`.

---

## Referencias y recursos del esqueleto

- **Aplicación de demostración:** consulté la rama [5.x-demo](https://github.com/cakephp/app/tree/5.x-demo) y su [README](https://github.com/cakephp/app/blob/5.x-demo/README.md) como referencia para migraciones de ejemplo y *seeders*.
- **Layout:** mantuve el framework CSS minimalista [Milligram](https://milligram.io/) (**v1.3**) incluido por defecto en el esqueleto, con posibilidad de adaptarlo o reemplazarlo según las necesidades de la interfaz.
- **Actualizaciones:** dado que este repositorio partió de un esqueleto base y se modificaron archivos propios del trabajo integrador, las actualizaciones del *core* o dependencias se gestionan de forma manual.