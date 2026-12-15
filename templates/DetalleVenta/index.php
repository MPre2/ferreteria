<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\DetalleVentum> $detalleVenta
 */
?>
<div class="detalleVenta index content">
    <!-- <?= $this->Html->link(__('New Detalle Venta'), ['action' => 'add'], ['class' => 'button float-right']) ?> -->
    <h3><?= __('Detalle Venta') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id_detalle_venta') ?></th>
                    <th><?= $this->Paginator->sort('id_venta') ?></th>
                    <th><?= $this->Paginator->sort('id_producto') ?></th>
                    <th><?= $this->Paginator->sort('cantidad') ?></th>
                    <th><?= $this->Paginator->sort('precio_unitario') ?></th>
                    <th><?= $this->Paginator->sort('subtotal') ?></th>
                    <th class="actions"><?= __('Menu') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($detalleVenta as $detalleVentum): ?>
                <tr>
                    <td><?= $this->Number->format($detalleVentum->id_detalle_venta) ?></td>
                    <td><?= $this->Number->format($detalleVentum->id_venta) ?></td>
                    <td><?= $this->Number->format($detalleVentum->id_producto) ?></td>
                    <td><?= $this->Number->format($detalleVentum->cantidad) ?></td>
                    <td><?= $this->Number->format($detalleVentum->precio_unitario) ?></td>
                    <td><?= $this->Number->format($detalleVentum->subtotal) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('Ver'), ['action' => 'view', $detalleVentum->id_detalle_venta]) ?>
                        <?= $this->Html->link(__('Editar'), ['action' => 'edit', $detalleVentum->id_detalle_venta]) ?>
                        <?= $this->Form->postLink(
                            __('Eliminar'),
                            ['action' => 'delete', $detalleVentum->id_detalle_venta],
                            [
                                'method' => 'delete',
                                'confirm' => __('Esta seguro que desea eliminar? Esta accion no se puede revertir', $detalleVentum->id_detalle_venta),
                            ]
                        ) ?>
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
        <p><?= $this->Paginator->counter(__('Pagina {{page}} de {{pages}}, mostrando {{current}} registro(s) de {{count}} total')) ?></p>
    </div>
</div>