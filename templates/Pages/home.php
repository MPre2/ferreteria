<?php
/**
 * @var \App\View\AppView $this
 * @var array{id_usuario: int, nombre_usuario: string, rol: string}|null $currentUser
 * @var string|null $currentRole
 * @var string $currentRoleLabel
 */

use App\Security\AccessControl;

$this->assign('title', 'Inicio');
$currentRole = $currentRole ?? ($currentUser['rol'] ?? null);
$roleKey = strtoupper((string)$currentRole);
$currentRoleLabel = $currentRoleLabel ?? AccessControl::roleLabel($currentRole);
$isAdmin = AccessControl::isAdmin($currentRole);
$isDeposito = $roleKey === AccessControl::ROLE_DEPOSITO;
$isRrhh = $roleKey === AccessControl::ROLE_RRHH;
$userName = $currentUser['nombre_usuario'] ?? 'usuario';

$shortcuts = [
    [
        'controller' => 'Venta',
        'action' => 'index',
        'class' => 'shortcut-sales',
        'icon' => '↗',
        'title' => 'Ventas',
        'description' => $isAdmin
            ? 'Registrá, editá y consultá las ventas del negocio.'
            : 'Registrá nuevas ventas y consultá el historial.',
    ],
    [
        'controller' => 'Producto',
        'action' => 'index',
        'class' => 'shortcut-products',
        'icon' => '▦',
        'title' => 'Productos y stock',
        'description' => match ($roleKey) {
            AccessControl::ROLE_ADMIN => 'Administrá artículos, costos, precios y existencias.',
            AccessControl::ROLE_DEPOSITO => 'Consultá, creá y editá artículos, costos y existencias.',
            default => 'Consultá precios de venta, códigos y existencias.',
        },
    ],
    [
        'controller' => 'Compra',
        'action' => 'index',
        'class' => 'shortcut-purchases',
        'icon' => '↓',
        'title' => 'Compras',
        'description' => $isAdmin
            ? 'Cargá remitos y mantené tus compras al día.'
            : 'Cargá y editá remitos de compra (sin eliminar).',
    ],
    [
        'controller' => 'SolicitudCompra',
        'action' => 'index',
        'class' => 'shortcut-purchases',
        'icon' => '!',
        'title' => 'Solicitudes de compra',
        'description' => ($isAdmin || $isDeposito)
            ? 'Revisá y atendé productos que llegaron al stock mínimo.'
            : 'Consultá productos con reposición pendiente.',
    ],
    [
        'controller' => 'Cliente',
        'action' => 'index',
        'class' => 'shortcut-customers',
        'icon' => '♧',
        'title' => 'Clientes',
        'description' => $isAdmin
            ? 'Gestioná clientes, estado y límites de crédito.'
            : 'Consultá clientes y registrá altas rápidas.',
    ],
    [
        'controller' => 'CuentaCorriente',
        'action' => 'index',
        'class' => 'shortcut-customers',
        'icon' => '≡',
        'title' => 'Cuentas corrientes',
        'description' => $isAdmin
            ? 'Administrá débitos, créditos y saldos.'
            : 'Consultá movimientos y saldo de clientes.',
    ],
    [
        'controller' => 'Proveedor',
        'action' => 'index',
        'class' => 'shortcut-purchases',
        'icon' => '◈',
        'title' => 'Proveedores',
        'description' => $isAdmin
            ? 'Administrá contactos y CUIT de proveedores.'
            : 'Consultá, creá y editá proveedores (sin eliminar).',
    ],
    [
        'controller' => 'Usuario',
        'action' => 'index',
        'class' => 'shortcut-sales',
        'icon' => '◎',
        'title' => 'Usuarios y roles',
        'description' => 'Gestioná cuentas de acceso y perfiles.',
    ],
];

$visibleShortcuts = array_values(array_filter(
    $shortcuts,
    static fn(array $item): bool => AccessControl::canAccess($currentRole, $item['controller'], $item['action']),
));

$welcomeHeadline = match ($roleKey) {
    AccessControl::ROLE_ADMIN => 'Administrá cada detalle de tu ferretería',
    AccessControl::ROLE_DEPOSITO => 'Controlá el stock y las reposiciones del depósito',
    AccessControl::ROLE_RRHH => 'Espacio de Recursos Humanos',
    default => 'Todo listo para atender en mostrador',
};

$welcomeBody = match ($roleKey) {
    AccessControl::ROLE_ADMIN => 'Tenés acceso completo a ventas, stock, costos, compras, proveedores, clientes, usuarios y auditoría.',
    AccessControl::ROLE_DEPOSITO => 'Podés consultar, cargar y editar productos (con costos), solicitudes de compra, compras y proveedores. La eliminación queda reservada a Administración.',
    AccessControl::ROLE_RRHH => 'El módulo para administrar los empleados de la ferretería se encuentra en desarrollo y estará disponible próximamente.',
    default => 'Podés registrar ventas, dar de alta clientes, consultar precios de venta, stock, cuentas corrientes y solicitudes pendientes.',
};

$roleColumnKey = match ($roleKey) {
    AccessControl::ROLE_DEPOSITO => 'deposito',
    AccessControl::ROLE_RRHH => 'rrhh',
    default => 'vendedor',
};

$chipClassFor = static function (string $text): string {
    return match (true) {
        $text === 'Sin acceso' => 'access-chip-none',
        str_contains($text, 'Solo') || str_contains($text, 'En desarrollo') || str_contains($text, 'sin eliminar') => 'access-chip-limited',
        default => 'access-chip-full',
    };
};
?>
<section class="dashboard">
    <header class="page-heading dashboard-heading">
        <div>
            <p class="eyebrow">PANEL DE GESTIÓN · <?= h(mb_strtoupper($currentRoleLabel)) ?></p>
            <h1>Hola, <?= h($userName) ?></h1>
            <p class="page-intro">
                <?= h(AccessControl::ROLE_DESCRIPTIONS[$roleKey] ?? 'Todo lo que necesitás para llevar tu ferretería, en un solo lugar.') ?>
            </p>
        </div>
        <?php if (AccessControl::canAccess($currentRole, 'Venta', 'add')) : ?>
            <?= $this->Html->link(
                '＋ Registrar una venta',
                ['controller' => 'Venta', 'action' => 'add'],
                ['class' => 'button button-primary'],
            ) ?>
        <?php elseif (AccessControl::canAccess($currentRole, 'Producto', 'add')) : ?>
            <?= $this->Html->link(
                '＋ Nuevo producto',
                ['controller' => 'Producto', 'action' => 'add'],
                ['class' => 'button button-primary'],
            ) ?>
        <?php endif; ?>
    </header>

    <?php if ($isRrhh) : ?>
        <section class="coming-soon-card" role="status" aria-labelledby="rrhh-dev-title">
            <span class="coming-soon-icon" aria-hidden="true">◷</span>
            <div>
                <p class="eyebrow">MÓDULO EN DESARROLLO</p>
                <h2 id="rrhh-dev-title">Gestión de empleados próximamente disponible</h2>
                <p>
                    Tu cuenta de <strong>RRHH</strong> ya está activa y protegida. El módulo para
                    administrar el personal de la ferretería (legajos, datos y novedades) se
                    implementará en una próxima etapa. Por el momento no tenés módulos operativos
                    habilitados para consultar o modificar.
                </p>
            </div>
        </section>
    <?php endif; ?>

    <section class="welcome-card" aria-labelledby="welcome-title">
        <div class="welcome-copy">
            <p class="eyebrow">TU NEGOCIO, MÁS SIMPLE</p>
            <h2 id="welcome-title"><?= h($welcomeHeadline) ?></h2>
            <p><?= h($welcomeBody) ?></p>
            <?php if (AccessControl::canAccess($currentRole, 'Producto', 'index')) : ?>
                <?= $this->Html->link(
                    'Explorar productos <span aria-hidden="true">→</span>',
                    ['controller' => 'Producto', 'action' => 'index'],
                    ['class' => 'welcome-link', 'escape' => false],
                ) ?>
            <?php endif; ?>
        </div>
        <div class="welcome-art" aria-hidden="true">
            <span class="art-sun"></span>
            <span class="art-tool art-tool-one">⌁</span>
            <span class="art-tool art-tool-two">＋</span>
            <span class="art-box"></span>
        </div>
    </section>

    <?php if ($visibleShortcuts !== []) : ?>
        <div class="section-heading">
            <div>
                <p class="eyebrow">ACCESOS DIRECTOS</p>
                <h2>¿Qué necesitás hacer?</h2>
            </div>
            <span class="section-note">Módulos habilitados para tu perfil</span>
        </div>

        <section class="shortcut-grid" aria-label="Accesos directos a los módulos">
            <?php foreach ($visibleShortcuts as $card) : ?>
                <?php $cardUrl = h($this->Url->build(['controller' => $card['controller'], 'action' => $card['action']])); ?>
                <a class="shortcut-card <?= h($card['class']) ?>" href="<?= $cardUrl ?>">
                    <span class="shortcut-icon" aria-hidden="true"><?= h($card['icon']) ?></span>
                    <span class="shortcut-title"><?= h($card['title']) ?></span>
                    <span class="shortcut-description"><?= h($card['description']) ?></span>
                    <span class="shortcut-arrow" aria-hidden="true">→</span>
                </a>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>

    <section class="role-summary-card" aria-labelledby="permissions-title">
        <div class="role-summary-header">
            <div>
                <p class="eyebrow">PERMISOS POR TIPO DE USUARIO</p>
                <h2 id="permissions-title">
                    <?= $isAdmin ? 'Matriz de acceso del sistema' : 'Alcance de tu perfil de ' . h($currentRoleLabel) ?>
                </h2>
                <p>
                    <?= $isAdmin
                        ? 'Resumen de lo que puede ver y utilizar cada rol dentro de Sandra Bulon.'
                        : 'Si necesitás habilitar una acción adicional, consultá con un Administrador.' ?>
                </p>
            </div>
            <span class="role-pill role-pill-<?= h(strtolower($roleKey)) ?>">
                Tu rol: <?= h($currentRoleLabel) ?>
            </span>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Módulo</th>
                        <?php if ($isAdmin) : ?>
                            <th>Administrador</th>
                            <th>Vendedor</th>
                            <th>Depósito</th>
                            <th>RRHH</th>
                        <?php else : ?>
                            <th>Tu acceso</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (AccessControl::MODULE_SUMMARY as $row) : ?>
                        <tr>
                            <td><strong><?= h($row['module']) ?></strong></td>
                            <?php if ($isAdmin) : ?>
                                <td><span class="access-chip <?= h($chipClassFor($row['admin'])) ?>"><?= h($row['admin']) ?></span></td>
                                <td><span class="access-chip <?= h($chipClassFor($row['vendedor'])) ?>"><?= h($row['vendedor']) ?></span></td>
                                <td><span class="access-chip <?= h($chipClassFor($row['deposito'])) ?>"><?= h($row['deposito']) ?></span></td>
                                <td><span class="access-chip <?= h($chipClassFor($row['rrhh'])) ?>"><?= h($row['rrhh']) ?></span></td>
                            <?php else : ?>
                                <?php $ownText = $row[$roleColumnKey]; ?>
                                <td><span class="access-chip <?= h($chipClassFor($ownText)) ?>"><?= h($ownText) ?></span></td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="dashboard-bottom">
        <div class="info-panel">
            <div class="info-panel-icon" aria-hidden="true">✓</div>
            <div>
                <h2>Un espacio para cada parte del negocio</h2>
                <p>
                    <?= $isAdmin
                        ? 'Usá el menú lateral para acceder también a proveedores, cuentas corrientes, administración de usuarios y registro de accesos.'
                        : 'Tu sesión solo muestra los módulos y acciones autorizados para tu rol.' ?>
                </p>
            </div>
        </div>
        <div class="dashboard-links">
            <?php if (AccessControl::canAccess($currentRole, 'Proveedor', 'index')) : ?>
                <?= $this->Html->link('Ver proveedores', ['controller' => 'Proveedor', 'action' => 'index']) ?>
            <?php endif; ?>
            <?php if (AccessControl::canAccess($currentRole, 'CuentaCorriente', 'index')) : ?>
                <?= $this->Html->link('Cuentas corrientes', ['controller' => 'CuentaCorriente', 'action' => 'index']) ?>
            <?php endif; ?>
            <?php if (AccessControl::canAccess($currentRole, 'LogAcceso', 'index')) : ?>
                <?= $this->Html->link('Registro de accesos', ['controller' => 'LogAcceso', 'action' => 'index']) ?>
            <?php endif; ?>
        </div>
    </section>
</section>
