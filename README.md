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

## Referencias y recursos del esqueleto

- **Aplicación de demostración:** consulté la rama [5.x-demo](https://github.com/cakephp/app/tree/5.x-demo) y su [README](https://github.com/cakephp/app/blob/5.x-demo/README.md) como referencia para migraciones de ejemplo y *seeders*.
- **Layout:** mantuve el framework CSS minimalista [Milligram](https://milligram.io/) (**v1.3**) incluido por defecto en el esqueleto, con posibilidad de adaptarlo o reemplazarlo según las necesidades de la interfaz.
- **Actualizaciones:** dado que este repositorio partió de un esqueleto base y se modificaron archivos propios del trabajo integrador, las actualizaciones del *core* o dependencias se gestionan de forma manual.