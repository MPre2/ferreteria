<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\DetalleCompra $detalleCompraEntity
 * @var string|null $currentRole
 */

use App\Security\AccessControl;

$canDelete = AccessControl::canAccess($currentRole ?? null, 'DetalleCompra', 'delete');
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Menu') ?></h4>
            <?= $this->Html->link(
                __('Edit Detalle Compra'),
                ['action' => 'edit', $detalleCompraEntity->id_detalle_compra],
                ['class' => 'side-nav-item'],
            ) ?>
            <?php if ($canDelete) : ?>
                <?= $this->Form->postLink(
                    __('Delete Detalle Compra'),
                    ['action' => 'delete', $detalleCompraEntity->id_detalle_compra],
                    [
                        'confirm' => __(
                            'Esta seguro que desea eliminar? Esta accion no se puede revertir',
                            $detalleCompraEntity->id_detalle_compra,
                        ),
                        'class' => 'side-nav-item',
                    ],
                ) ?>
            <?php endif; ?>
            <?= $this->Html->link(
                __('List Detalle Compra'),
                ['action' => 'index'],
                ['class' => 'side-nav-item'],
            ) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="detalleCompra view content">
            <h3><?= h($detalleCompraEntity->id_detalle_compra) ?></h3>
            <table>
                <tr>
                    <th><?= __('Id Detalle Compra') ?></th>
                    <td><?= $this->Number->format($detalleCompraEntity->id_detalle_compra) ?></td>
                </tr>
                <tr>
                    <th><?= __('Número de remito') ?></th>
                    <td><?= h($detalleCompraEntity->compra->numero_remito) ?></td>
                </tr>
                <tr>
                    <th><?= __('Producto') ?></th>
                    <td><?= h($detalleCompraEntity->producto->descripcion) ?></td>
                </tr>
                <tr>
                    <th><?= __('Cantidad') ?></th>
                    <td><?= $this->Number->format($detalleCompraEntity->cantidad) ?></td>
                </tr>
                <tr>
                    <th><?= __('Precio Costo Unitario') ?></th>
                    <td><?= $this->Number->format($detalleCompraEntity->precio_costo_unitario) ?></td>
                </tr>
                <tr>
                    <th><?= __('Subtotal') ?></th>
                    <td><?= $this->Number->format($detalleCompraEntity->subtotal) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>