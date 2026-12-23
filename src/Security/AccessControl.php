<?php
declare(strict_types=1);

namespace App\Security;

/**
 * Centralizo los roles de usuario y los permisos por controlador y acción.
 */
final class AccessControl
{
    public const ROLE_ADMIN = 'ADMIN';
    public const ROLE_VENDEDOR = 'VENDEDOR';
    public const ROLE_DEPOSITO = 'DEPOSITO';
    public const ROLE_RRHH = 'RRHH';

    /**
     * Defino las etiquetas legibles que muestro para cada rol.
     *
     * @var array<string, string>
     */
    public const ROLE_LABELS = [
        self::ROLE_ADMIN => 'Administrador',
        self::ROLE_VENDEDOR => 'Vendedor',
        self::ROLE_DEPOSITO => 'Depósito',
        self::ROLE_RRHH => 'RRHH',
    ];

    /**
     * Describo brevemente el alcance de cada rol.
     *
     * @var array<string, string>
     */
    public const ROLE_DESCRIPTIONS = [
        self::ROLE_ADMIN => 'Acceso total al sistema: ventas, reportes, productos, costos, compras, proveedores, '
            . 'clientes, cuentas corrientes, usuarios y auditoría.',
        self::ROLE_VENDEDOR => 'Operación comercial diaria: registrar y consultar ventas, realizar el arqueo del día,'
            . ' ver precios de venta y stock, dar de alta clientes, consultar cuentas corrientes y ver solicitudes '
            . 'pendientes.',
        self::ROLE_DEPOSITO => 'Gestión de stock y abastecimiento: consultar, crear y editar productos (con costos), '
            . 'solicitudes de compra, compras y proveedores, sin permisos de eliminación.',
        self::ROLE_RRHH => 'Recursos humanos: destinado a la gestión de empleados de la ferretería '
            . '(módulo actualmente en desarrollo).',
    ];

    /**
     * Defino las acciones que permito sin iniciar sesión.
     *
     * @var array<string, list<string>>
     */
    private const PUBLIC_ACTIONS = [
        'Usuario' => ['login'],
    ];

    /**
     * Defino las acciones que permito a cualquier usuario autenticado, sin importar su rol.
     *
     * @var array<string, list<string>>
     */
    private const AUTHENTICATED_ACTIONS = [
        'Pages' => ['display'],
        'Usuario' => ['logout'],
    ];

    /**
     * Defino explícitamente los permisos de cada rol.
     * Uso ['*'] para habilitar todas las acciones de un controlador.
     *
     * @var array<string, array<string, list<string>>>
     */
    private const ROLE_PERMISSIONS = [
        self::ROLE_ADMIN => [
            'Reporte' => ['index', 'generar'],
            'Venta' => ['index', 'view', 'add', 'edit', 'delete'],
            'DetalleVenta' => ['index', 'view', 'add', 'edit', 'delete'],
            'Producto' => ['index', 'view', 'add', 'edit', 'delete'],
            'Compra' => ['index', 'view', 'add', 'edit', 'delete'],
            'DetalleCompra' => ['index', 'view', 'add', 'edit', 'delete'],
            'SolicitudCompra' => ['index', 'edit'],
            'Cliente' => ['index', 'view', 'add', 'edit', 'delete'],
            'Proveedor' => ['index', 'view', 'add', 'edit', 'delete'],
            'CuentaCorriente' => ['index', 'view', 'add', 'edit', 'delete'],
            'Usuario' => ['index', 'view', 'add', 'edit', 'delete', 'logout'],
            'LogAcceso' => ['index', 'view'],
        ],
        self::ROLE_VENDEDOR => [
            'Reporte' => ['index', 'generar'],
            'Venta' => ['index', 'view', 'add'],
            'DetalleVenta' => ['index', 'view'],
            'Producto' => ['index', 'view'],
            'SolicitudCompra' => ['index'],
            'Cliente' => ['index', 'view', 'add'],
            'CuentaCorriente' => ['index', 'view'],
        ],
        self::ROLE_DEPOSITO => [
            'Producto' => ['index', 'view', 'add', 'edit'],
            'SolicitudCompra' => ['index', 'edit'],
            'Compra' => ['index', 'view', 'add', 'edit'],
            'DetalleCompra' => ['index', 'view', 'add', 'edit'],
            'Proveedor' => ['index', 'view', 'add', 'edit'],
        ],
        self::ROLE_RRHH => [
            // Habilitaré el módulo de empleados en una próxima etapa.
        ],
    ];

    /**
     * Resumo los módulos y permisos que muestro en el panel principal.
     *
     * @var list<array{module: string, controller: string, admin: string, vendedor: string, deposito: string, rrhh: string}>
     */
    public const MODULE_SUMMARY = [
        [
            'module' => 'Ventas',
            'controller' => 'Venta',
            'admin' => 'Total (crear, ver, editar y eliminar)',
            'vendedor' => 'Registrar nuevas ventas y consultar',
            'deposito' => 'Sin acceso',
            'rrhh' => 'Sin acceso',
        ],
        [
            'module' => 'Productos y stock',
            'controller' => 'Producto',
            'admin' => 'Total (incluye precios de costo)',
            'vendedor' => 'Solo lectura (sin precios de costo)',
            'deposito' => 'Ver, crear y editar (sin eliminar)',
            'rrhh' => 'Sin acceso',
        ],
        [
            'module' => 'Arqueo y reportes',
            'controller' => 'Reporte',
            'admin' => 'Arqueo por rango y reportes de ventas, artículos y compras',
            'vendedor' => 'Arqueo del día en curso',
            'deposito' => 'Sin acceso',
            'rrhh' => 'Sin acceso',
        ],
        [
            'module' => 'Solicitudes de compra',
            'controller' => 'SolicitudCompra',
            'admin' => 'Ver y atender solicitudes',
            'vendedor' => 'Solo consulta de pendientes',
            'deposito' => 'Ver y atender solicitudes',
            'rrhh' => 'Sin acceso',
        ],
        [
            'module' => 'Compras y remitos',
            'controller' => 'Compra',
            'admin' => 'Total',
            'vendedor' => 'Sin acceso',
            'deposito' => 'Ver, crear y editar (sin eliminar)',
            'rrhh' => 'Sin acceso',
        ],
        [
            'module' => 'Proveedores',
            'controller' => 'Proveedor',
            'admin' => 'Total',
            'vendedor' => 'Sin acceso',
            'deposito' => 'Ver, crear y editar (sin eliminar)',
            'rrhh' => 'Sin acceso',
        ],
        [
            'module' => 'Clientes',
            'controller' => 'Cliente',
            'admin' => 'Total (gestiona límites de crédito)',
            'vendedor' => 'Consultar y dar de alta clientes',
            'deposito' => 'Sin acceso',
            'rrhh' => 'Sin acceso',
        ],
        [
            'module' => 'Cuentas corrientes',
            'controller' => 'CuentaCorriente',
            'admin' => 'Total (movimientos y ajustes)',
            'vendedor' => 'Solo consulta de saldos',
            'deposito' => 'Sin acceso',
            'rrhh' => 'Sin acceso',
        ],
        [
            'module' => 'Empleados (RRHH)',
            'controller' => 'Empleado',
            'admin' => 'En desarrollo',
            'vendedor' => 'Sin acceso',
            'deposito' => 'Sin acceso',
            'rrhh' => 'En desarrollo (próximamente)',
        ],
        [
            'module' => 'Usuarios',
            'controller' => 'Usuario',
            'admin' => 'Total',
            'vendedor' => 'Sin acceso',
            'deposito' => 'Sin acceso',
            'rrhh' => 'Sin acceso',
        ],
        [
            'module' => 'Registro de accesos',
            'controller' => 'LogAcceso',
            'admin' => 'Solo lectura (auditoría)',
            'vendedor' => 'Sin acceso',
            'deposito' => 'Sin acceso',
            'rrhh' => 'Sin acceso',
        ],
    ];

    /**
     * Indico si permito acceder a una acción sin autenticación.
     */
    public static function isPublic(string $controller, string $action): bool
    {
        $allowed = self::PUBLIC_ACTIONS[$controller] ?? [];

        return in_array(strtolower($action), array_map('strtolower', $allowed), true);
    }

    /**
     * Indico si un rol puede ejecutar una acción en un controlador.
     */
    public static function canAccess(?string $role, string $controller, string $action = 'index'): bool
    {
        if (self::isPublic($controller, $action)) {
            return true;
        }

        if ($role === null || $role === '') {
            return false;
        }

        $roleKey = strtoupper($role);
        $actionKey = strtolower($action);

        $common = self::AUTHENTICATED_ACTIONS[$controller] ?? [];
        if (in_array($actionKey, array_map('strtolower', $common), true)) {
            return true;
        }

        $permissions = self::ROLE_PERMISSIONS[$roleKey][$controller] ?? [];
        if (in_array('*', $permissions, true)) {
            return true;
        }

        return in_array($actionKey, array_map('strtolower', $permissions), true);
    }

    /**
     * Indico si el rol puede ver los precios de costo de los productos.
     */
    public static function canViewCosts(?string $role): bool
    {
        return in_array(strtoupper((string)$role), [self::ROLE_ADMIN, self::ROLE_DEPOSITO], true);
    }

    /**
     * Indico si el rol corresponde a un administrador.
     */
    public static function isAdmin(?string $role): bool
    {
        return strtoupper((string)$role) === self::ROLE_ADMIN;
    }

    /**
     * Devuelvo la etiqueta legible asociada a un rol.
     */
    public static function roleLabel(?string $role): string
    {
        $key = strtoupper((string)$role);

        return self::ROLE_LABELS[$key] ?? ($role ?: 'Usuario');
    }

    /**
     * Devuelvo todos los roles válidos como pares clave => etiqueta.
     *
     * @return array<string, string>
     */
    public static function roleOptions(): array
    {
        return self::ROLE_LABELS;
    }

    /**
     * Devuelvo todas las claves de rol válidas.
     *
     * @return list<string>
     */
    public static function roleKeys(): array
    {
        return array_keys(self::ROLE_LABELS);
    }
}
