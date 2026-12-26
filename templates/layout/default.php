<?php
/**
 * @var \App\View\AppView $this
 * @var array{id_usuario: int, nombre_usuario: string, rol: string}|null $currentUser
 * @var string|null $currentRole
 * @var string $currentRoleLabel
 */

use App\Security\AccessControl;

$currentController = (string)$this->getRequest()->getParam('controller');
$currentRole = $currentRole ?? ($currentUser['rol'] ?? null);
$currentRoleLabel = $currentRoleLabel ?? AccessControl::roleLabel($currentRole);
$navigation = [
    [
        'label' => 'Inicio',
        'controller' => 'Pages',
        'action' => 'display',
        'params' => ['home'],
        'icon' => '⌂',
        'group' => 'GENERAL',
    ],
    [
        'label' => 'Ventas',
        'controller' => 'Venta',
        'action' => 'index',
        'icon' => '↗',
        'group' => 'MOVIMIENTOS',
    ],
    [
        'label' => 'Arqueo y reportes',
        'controller' => 'Reporte',
        'action' => 'index',
        'icon' => '▤',
        'group' => 'MOVIMIENTOS',
    ],
    [
        'label' => 'Productos y stock',
        'controller' => 'Producto',
        'action' => 'index',
        'icon' => '▦',
        'group' => 'MOVIMIENTOS',
    ],
    [
        'label' => 'Compras',
        'controller' => 'Compra',
        'action' => 'index',
        'icon' => '↓',
        'group' => 'MOVIMIENTOS',
    ],
    [
        'label' => 'Solicitudes de compra',
        'controller' => 'SolicitudCompra',
        'action' => 'index',
        'icon' => '!',
        'group' => 'MOVIMIENTOS',
    ],
    [
        'label' => 'Clientes',
        'controller' => 'Cliente',
        'action' => 'index',
        'icon' => '♧',
        'group' => 'CONTACTOS',
    ],
    [
        'label' => 'Proveedores',
        'controller' => 'Proveedor',
        'action' => 'index',
        'icon' => '◈',
        'group' => 'CONTACTOS',
    ],
    [
        'label' => 'Cuentas corrientes',
        'controller' => 'CuentaCorriente',
        'action' => 'index',
        'icon' => '≡',
        'group' => 'CONTACTOS',
    ],
    [
        'label' => 'Usuarios',
        'controller' => 'Usuario',
        'action' => 'index',
        'icon' => '◎',
        'group' => 'ADMINISTRACIÓN',
    ],
    [
        'label' => 'Registro de accesos',
        'controller' => 'LogAcceso',
        'action' => 'index',
        'icon' => '◉',
        'group' => 'ADMINISTRACIÓN',
    ],
];

$visibleNavigation = array_values(array_filter(
    $navigation,
    static fn(array $item): bool => AccessControl::canAccess($currentRole, $item['controller'], $item['action']),
));

$cakeDescription = 'Sandra Bulon | Gestión de ferretería';
$userName = $currentUser['nombre_usuario'] ?? null;
$userInitial = $userName !== null && $userName !== '' ? mb_strtoupper(mb_substr($userName, 0, 1)) : 'U';
$roleClass = strtolower((string)$currentRole);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f6f2">
    <title><?= h($cakeDescription) ?><?= $this->fetch('title') ? ' | ' . $this->fetch('title') : '' ?></title>
    <?= $this->Html->meta('icon', 'favicon.svg', ['type' => 'image/svg+xml']) ?>
    <?= $this->Html->css(['normalize.min', 'sandra-bulon']) ?>
    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar" aria-label="Navegación principal">
            <a class="brand" href="<?= h($this->Url->build('/')) ?>">
                <span class="brand-mark" aria-hidden="true"><span></span><span></span><span></span></span>
                <span class="brand-copy">
                    <strong>Sandra <span>Bulon</span></strong>
                    <small>FERRETERÍA · GESTIÓN</small>
                </span>
            </a>

            <nav class="side-navigation">
                <?php $lastGroup = null; ?>
                <?php foreach ($visibleNavigation as $item) : ?>
                    <?php if ($item['group'] !== $lastGroup) : ?>
                        <p class="nav-group"><?= h($item['group']) ?></p>
                        <?php $lastGroup = $item['group']; ?>
                    <?php endif; ?>
                    <?php
                    $isActive = $currentController === $item['controller'];
                    $url = ['controller' => $item['controller'], 'action' => $item['action']];
                    if (isset($item['params'])) {
                        $url[] = $item['params'][0];
                    }
                    ?>
                    <a
                        class="nav-link<?= $isActive ? ' is-active' : '' ?>"
                        href="<?= h($this->Url->build($url)) ?>"
                        <?= $isActive ? 'aria-current="page"' : '' ?>
                    >
                        <span class="nav-icon" aria-hidden="true"><?= h($item['icon']) ?></span>
                        <span><?= h($item['label']) ?></span>
                    </a>
                <?php endforeach; ?>
            </nav>

            <div class="sidebar-note">
                <span class="sidebar-note-mark" aria-hidden="true">✦</span>
                <p><strong>Crece cada día</strong><br>Tu negocio, siempre en orden.</p>
            </div>
        </aside>

        <main class="main-area">
            <header class="topbar">
                <div>
                    <p class="topbar-kicker">SANDRA BULON</p>
                    <p class="topbar-context">
                        <?= h(match (strtoupper((string)$currentRole)) {
                            AccessControl::ROLE_ADMIN => 'Panel de administración',
                            AccessControl::ROLE_VENDEDOR => 'Panel de ventas y consultas',
                            AccessControl::ROLE_DEPOSITO => 'Panel de depósito y stock',
                            AccessControl::ROLE_RRHH => 'Panel de recursos humanos',
                            default => 'Gestión de ferretería',
                        }) ?>
                    </p>
                </div>
                <div class="topbar-right">
                    <?php if ($currentUser !== null) : ?>
                        <div class="topbar-user" aria-label="Usuario con sesión iniciada">
                            <span class="user-avatar" aria-hidden="true"><?= h($userInitial) ?></span>
                            <div class="user-meta">
                                <strong><?= h($userName) ?></strong>
                                <span class="role-pill role-pill-<?= h($roleClass) ?>"><?= h($currentRoleLabel) ?></span>
                            </div>
                        </div>
                        <?= $this->Form->postLink(
                            'Cerrar sesión',
                            ['controller' => 'Usuario', 'action' => 'logout'],
                            [
                                'class' => 'logout-button',
                                'confirm' => '¿Querés cerrar tu sesión actual?',
                            ],
                        ) ?>
                    <?php endif; ?>
                </div>
            </header>
            <div class="main-content">
                <?= $this->Flash->render() ?>
                <?= $this->fetch('content') ?>
            </div>
            <footer class="app-footer">
                <span>Sandra Bulon</span>
                <span>Gestión simple para el día a día - BGP Group</span>
            </footer>
        </main>
    </div>
</body>
</html>
