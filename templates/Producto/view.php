<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Producto $productoEntity
 * @var string|null $currentRole
 */

use App\Security\AccessControl;

$canAdd = AccessControl::canAccess($currentRole ?? null, 'Producto', 'add');
$canEdit = AccessControl::canAccess($currentRole ?? null, 'Producto', 'edit');
$canDelete = AccessControl::canAccess($currentRole ?? null, 'Producto', 'delete');
$canViewCosts = AccessControl::canViewCosts($currentRole ?? null);
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Menu') ?></h4>
            <?php if ($canEdit) : ?>
                <?= $this->Html->link(__('Edit Producto'), ['action' => 'edit', $productoEntity->id_producto], ['class' => 'side-nav-item']) ?>
            <?php endif; ?>
            <?php if ($canDelete) : ?>
                <?= $this->Form->postLink(__('Delete Producto'), ['action' => 'delete', $productoEntity->id_producto], ['confirm' => __('Esta seguro que desea eliminar? Esta accion no se puede revertir', $productoEntity->id_producto), 'class' => 'side-nav-item']) ?>
            <?php endif; ?>
            <?= $this->Html->link(__('List Producto'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?php if ($canAdd) : ?>
                <?= $this->Html->link(__('Nuevo Producto'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
            <?php endif; ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="producto view content">
            <h3><?= h($productoEntity->descripcion) ?></h3>
            <table>
                <tr>
                    <th><?= __('Codigo Barras') ?></th>
                    <td><?= h($productoEntity->codigo_barras) ?></td>
                </tr>
                <?php if ($canViewCosts) : ?>
                    <tr>
                        <th><?= __('Precio Costo') ?></th>
                        <td><?= $this->Number->format($productoEntity->precio_costo) ?></td>
                    </tr>
                <?php endif; ?>
                <tr>
                    <th><?= __('Precio Venta') ?></th>
                    <td><?= $this->Number->format($productoEntity->precio_venta) ?></td>
                </tr>
                <tr>
                    <th><?= __('Stock Actual') ?></th>
                    <td><?= $this->Number->format($productoEntity->stock_actual) ?></td>
                </tr>
                <tr>
                    <th><?= __('Stock Minimo') ?></th>
                    <td><?= $this->Number->format($productoEntity->stock_minimo) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>