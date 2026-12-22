<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Compra $compraEntity
 * @var string|null $currentRole
 */

use App\Security\AccessControl;

$canDelete = AccessControl::canAccess($currentRole ?? null, 'Compra', 'delete');
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Menu') ?></h4>
            <?= $this->Html->link(__('Editar compra'), ['action' => 'edit', $compraEntity->id_compra], ['class' => 'side-nav-item']) ?>
            <?php if ($canDelete) : ?>
                <?= $this->Form->postLink(__('Eliminar compra'), ['action' => 'delete', $compraEntity->id_compra], ['confirm' => __('Esta seguro que desea eliminar? Esta accion no se puede revertir', $compraEntity->id_compra), 'class' => 'side-nav-item']) ?>
            <?php endif; ?>
            <?= $this->Html->link(__('Listar compras'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('Nueva Compra'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
    <div class="compra view content">
        <h3><?= h($compraEntity->numero_remito) ?></h3>
        <table>
            <tr>
                <th><?= __('Proveedor') ?></th>
                <td><?= h($compraEntity->proveedor->razon_social ?? '') ?></td>
            </tr>
            <tr>
                <th><?= __('Monto Total') ?></th>
                <td><?= $this->Number->format($compraEntity->monto_total) ?></td>
            </tr>
            <tr>
                <th><?= __('Fecha Emision') ?></th>
                <td><?= h($compraEntity->fecha_emision) ?></td>
            </tr>
        </table>
    </div>
        <div class="compra-detail content">
            <h3>Detalle de la Compra</h3>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Precio unitario</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $detalles = $compraEntity->detalle_compra ?? []; ?>
                        <?php foreach ($detalles as $detalleCompra) : ?>
                            <?php
                            $productoDescripcion = $detalleCompra->producto?->descripcion;
                            if ($productoDescripcion === null) {
                                $productoDescripcion = 'Producto #' . $detalleCompra->id_producto;
                            }
                            ?>
                            <tr>
                                <td><?= h($productoDescripcion) ?></td>
                                <td><?= $this->Number->format($detalleCompra->cantidad) ?></td>
                                <td>$<?= $this->Number->format($detalleCompra->precio_costo_unitario) ?></td>
                                <td>$<?= $this->Number->format($detalleCompra->subtotal) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (count($detalles) === 0) : ?>
                            <tr>
                                <td colspan="4">Esta compra no tiene productos asociados.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3">Total de la compra</th>
                            <th>$<?= $this->Number->format($compraEntity->monto_total) ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>