<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\DetalleVentum $detalleVentum
 * @var string|null $currentRole
 */

use App\Security\AccessControl;

$canEdit = AccessControl::canAccess($currentRole ?? null, 'DetalleVenta', 'edit');
$canDelete = AccessControl::canAccess($currentRole ?? null, 'DetalleVenta', 'delete');
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Menu') ?></h4>
            <?php if ($canEdit) : ?>
                <?= $this->Html->link(__('Edit Detalle Venta'), ['action' => 'edit', $detalleVentum->id_detalle_venta], ['class' => 'side-nav-item']) ?>
            <?php endif; ?>
            <?php if ($canDelete) : ?>
                <?= $this->Form->postLink(__('Delete Detalle Venta'), ['action' => 'delete', $detalleVentum->id_detalle_venta], ['confirm' => __('Esta seguro que desea eliminar? Esta accion no se puede revertir', $detalleVentum->id_detalle_venta), 'class' => 'side-nav-item']) ?>
            <?php endif; ?>
            <?= $this->Html->link(__('List Detalle Venta'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="detalleVenta view content">
            <h3><?= h($detalleVentum->id_detalle_venta) ?></h3>
            <table>
                <tr>
                    <th><?= __('Id Detalle Venta') ?></th>
                    <td><?= $this->Number->format($detalleVentum->id_detalle_venta) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id Venta') ?></th>
                    <td><?= $this->Number->format($detalleVentum->id_venta) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id Producto') ?></th>
                    <td><?= $this->Number->format($detalleVentum->id_producto) ?></td>
                </tr>
                <tr>
                    <th><?= __('Cantidad') ?></th>
                    <td><?= $this->Number->format($detalleVentum->cantidad) ?></td>
                </tr>
                <tr>
                    <th><?= __('Precio Unitario') ?></th>
                    <td><?= $this->Number->format($detalleVentum->precio_unitario) ?></td>
                </tr>
                <tr>
                    <th><?= __('Subtotal') ?></th>
                    <td><?= $this->Number->format($detalleVentum->subtotal) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>