<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Ventum $ventum
 * @var string|null $currentRole
 */

use App\Security\AccessControl;

$canAdd = AccessControl::canAccess($currentRole ?? null, 'Venta', 'add');
$canEdit = AccessControl::canAccess($currentRole ?? null, 'Venta', 'edit');
$canDelete = AccessControl::canAccess($currentRole ?? null, 'Venta', 'delete');
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Menu') ?></h4>
            <?php if ($canEdit) : ?>
                <?= $this->Html->link(
                    __('Editar'),
                    ['action' => 'edit', $ventum->id_venta],
                    ['class' => 'side-nav-item'],
                ) ?>
            <?php endif; ?>
            <?php if ($canDelete) : ?>
                <?= $this->Form->postLink(
                    __('Eliminar'),
                    ['action' => 'delete', $ventum->id_venta],
                    [
                        'confirm' => __('Esta seguro que desea eliminar? Esta accion no se puede revertir', $ventum->id_venta),
                        'class' => 'side-nav-item',
                    ],
                ) ?>
            <?php endif; ?>
            <?= $this->Html->link(__('Listar'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?php if ($canAdd) : ?>
                <?= $this->Html->link(__('Nueva Venta'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
            <?php endif; ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="venta view content">
            <h3><?= h($ventum->numero_factura) ?></h3>
            <table>
                <tr>
                    <th><?= __('Cliente') ?></th>
                    <td><?= h($ventum->cliente?->razon_social ?? 'Consumidor final') ?></td>
                </tr>
                <tr>
                    <th><?= __('Fecha y hora') ?></th>
                    <td><?= h($ventum->fecha_hora) ?></td>
                </tr>
                <tr>
                    <th><?= __('Forma de pago') ?></th>
                    <td><?= h($ventum->forma_pago) ?></td>
                </tr>
                <tr>
                    <th><?= __('CAE AFIP') ?></th>
                    <td><?= h($ventum->cae_afip ?? '—') ?></td>
                </tr>
                <tr>
                    <th>Referencia interna</th>
                    <td><?= h($ventum->referencia_interna ?? '—') ?></td>
                </tr>
            </table>
        </div>

        <div class="venta-detail content">
            <h3>Detalle de la venta</h3>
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
                        <?php foreach ($ventum->detalle_venta as $detalleVenta) : ?>
                            <?php
                            $productoDescripcion = $detalleVenta->producto?->descripcion;
                            if ($productoDescripcion === null) {
                                $productoDescripcion = 'Producto #' . $detalleVenta->id_producto;
                            }
                            ?>
                            <tr>
                                <td><?= h($productoDescripcion) ?></td>
                                <td><?= $this->Number->format($detalleVenta->cantidad) ?></td>
                                <td>$<?= $this->Number->format($detalleVenta->precio_unitario) ?></td>
                                <td>$<?= $this->Number->format($detalleVenta->subtotal) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (count($ventum->detalle_venta) === 0) : ?>
                            <tr>
                                <td colspan="4">Esta venta no tiene productos asociados.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3">Total de la venta</th>
                            <th>$<?= $this->Number->format($ventum->monto_total) ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
