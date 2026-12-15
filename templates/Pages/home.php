<?php
/**
 * @var \App\View\AppView $this
 */

$this->assign('title', 'Inicio');
$saleIndexUrl = h($this->Url->build(['controller' => 'Venta', 'action' => 'index']));
$productIndexUrl = h($this->Url->build(['controller' => 'Producto', 'action' => 'index']));
$purchaseIndexUrl = h($this->Url->build(['controller' => 'Compra', 'action' => 'index']));
$purchaseRequestUrl = h($this->Url->build(['controller' => 'SolicitudCompra', 'action' => 'index']));
$customerIndexUrl = h($this->Url->build(['controller' => 'Cliente', 'action' => 'index']));
?>
<section class="dashboard">
    <header class="page-heading dashboard-heading">
        <div>
            <p class="eyebrow">PANEL DE GESTIÓN</p>
            <h1>Hola, bienvenido a Sandra Bulon</h1>
            <p class="page-intro">Todo lo que necesitás para llevar tu ferretería, en un solo lugar.</p>
        </div>
        <?= $this->Html->link(
            '＋ Registrar una venta',
            ['controller' => 'Venta', 'action' => 'add'],
            ['class' => 'button button-primary'],
        ) ?>
    </header>

    <section class="welcome-card" aria-labelledby="welcome-title">
        <div class="welcome-copy">
            <p class="eyebrow">TU NEGOCIO, MÁS SIMPLE</p>
            <h2 id="welcome-title">Administrá cada detalle de tu ferretería</h2>
            <p>Consultá el catálogo, registrá ventas y mantené al día las compras, los clientes y
                las cuentas corrientes.</p>
            <?= $this->Html->link(
                'Explorar productos <span aria-hidden="true">→</span>',
                ['controller' => 'Producto', 'action' => 'index'],
                ['class' => 'welcome-link', 'escape' => false],
            ) ?>
        </div>
        <div class="welcome-art" aria-hidden="true">
            <span class="art-sun"></span>
            <span class="art-tool art-tool-one">⌁</span>
            <span class="art-tool art-tool-two">＋</span>
            <span class="art-box"></span>
        </div>
    </section>

    <div class="section-heading">
        <div>
            <p class="eyebrow">ACCESOS DIRECTOS</p>
            <h2>¿Qué necesitás hacer?</h2>
        </div>
        <span class="section-note">Elegí un módulo para comenzar</span>
    </div>

    <section class="shortcut-grid" aria-label="Accesos directos a los módulos">
        <a class="shortcut-card shortcut-sales" href="<?= $saleIndexUrl ?>">
            <span class="shortcut-icon" aria-hidden="true">↗</span>
            <span class="shortcut-title">Ventas</span>
            <span class="shortcut-description">Registrá y consultá las ventas del negocio.</span>
            <span class="shortcut-arrow" aria-hidden="true">→</span>
        </a>
        <a class="shortcut-card shortcut-products" href="<?= $productIndexUrl ?>">
            <span class="shortcut-icon" aria-hidden="true">▦</span>
            <span class="shortcut-title">Productos y stock</span>
            <span class="shortcut-description">Administrá artículos, precios y existencias.</span>
            <span class="shortcut-arrow" aria-hidden="true">→</span>
        </a>
        <a class="shortcut-card shortcut-purchases" href="<?= $purchaseIndexUrl ?>">
            <span class="shortcut-icon" aria-hidden="true">↓</span>
            <span class="shortcut-title">Compras</span>
            <span class="shortcut-description">Cargá remitos y mantené tus compras al día.</span>
            <span class="shortcut-arrow" aria-hidden="true">→</span>
        </a>
        <a class="shortcut-card shortcut-purchases" href="<?= $purchaseRequestUrl ?>">
            <span class="shortcut-icon" aria-hidden="true">!</span>
            <span class="shortcut-title">Solicitudes de compra</span>
            <span class="shortcut-description">Revisá los productos que llegaron al stock mínimo.</span>
            <span class="shortcut-arrow" aria-hidden="true">→</span>
        </a>
        <a class="shortcut-card shortcut-customers" href="<?= $customerIndexUrl ?>">
            <span class="shortcut-icon" aria-hidden="true">♧</span>
            <span class="shortcut-title">Clientes</span>
            <span class="shortcut-description">Consultá clientes y sus límites de crédito.</span>
            <span class="shortcut-arrow" aria-hidden="true">→</span>
        </a>
    </section>

    <section class="dashboard-bottom">
        <div class="info-panel">
            <div class="info-panel-icon" aria-hidden="true">✓</div>
            <div>
                <h2>Un espacio para cada parte del negocio</h2>
                <p>Usá el menú lateral para acceder también a proveedores, cuentas corrientes y
                    administración de usuarios.</p>
            </div>
        </div>
        <div class="dashboard-links">
            <?= $this->Html->link('View proveedores', ['controller' => 'Proveedor', 'action' => 'index']) ?>
            <?= $this->Html->link('Cuentas corrientes', ['controller' => 'CuentaCorriente', 'action' => 'index']) ?>
        </div>
    </section>
</section>
