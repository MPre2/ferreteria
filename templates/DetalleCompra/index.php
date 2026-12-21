<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\DetalleCompra> $detalleCompra
 * @var string|null $currentRole
 */

use App\Security\AccessControl;

$canDelete = AccessControl::canAccess($currentRole ?? null, 'DetalleCompra', 'delete');
?>
<div class="detalleCompra index content">
    <h3><?= __('Detalle Compra') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id_detalle_compra') ?></th>
                    <th><?= __('Número de remito') ?></th>
                    <th><?= __('Producto') ?></th>
                    <th><?= $this->Paginator->sort('cantidad') ?></th>
                    <th><?= $this->Paginator->sort('precio_costo_unitario') ?></th>
                    <th><?= $this->Paginator->sort('subtotal') ?></th>
                    <th class="actions"><?= __('Menu') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($detalleCompra as $detalleCompraEntity) : ?>
                <tr>
                    <td><?= $this->Number->format($detalleCompraEntity->id_detalle_compra) ?></td>
                    <td><?= h($detalleCompraEntity->compra->numero_remito) ?></td>
                    <td><?= h($detalleCompraEntity->producto->descripcion) ?></td>
                    <td><?= $this->Number->format($detalleCompraEntity->cantidad) ?></td>
                    <td><?= $this->Number->format($detalleCompraEntity->precio_costo_unitario) ?></td>
                    <td><?= $this->Number->format($detalleCompraEntity->subtotal) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(
                            __('Ver'),
                            ['action' => 'view', $detalleCompraEntity->id_detalle_compra],
                        ) ?>
                        <?= $this->Html->link(
                            __('Editar'),
                            ['action' => 'edit', $detalleCompraEntity->id_detalle_compra],
                        ) ?>
                        <?php if ($canDelete) : ?>
                            <?= $this->Form->postLink(
                                __('Eliminar'),
                                ['action' => 'delete', $detalleCompraEntity->id_detalle_compra],
                                [
                                    'method' => 'delete',
                                    'confirm' => __(
                                        'Esta seguro que desea eliminar? Esta accion no se puede revertir',
                                        $detalleCompraEntity->id_detalle_compra,
                                    ),
                                ],
                            ) ?>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('Anterior')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('Siguiente') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(
            __('Pagina {{page}} de {{pages}}, mostrando {{current}} registro(s) de {{count}} total'),
        ) ?></p>
    </div>
</div>