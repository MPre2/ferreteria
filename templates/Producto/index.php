<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Producto> $producto
 * @var string|null $currentRole
 */

use App\Security\AccessControl;

$canAdd = AccessControl::canAccess($currentRole ?? null, 'Producto', 'add');
$canEdit = AccessControl::canAccess($currentRole ?? null, 'Producto', 'edit');
$canDelete = AccessControl::canAccess($currentRole ?? null, 'Producto', 'delete');
$canViewCosts = AccessControl::canViewCosts($currentRole ?? null);
?>
<div class="producto index content">
    <?php if ($canAdd) : ?>
        <?= $this->Html->link(__('Nuevo Producto'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <?php endif; ?>
    <h3><?= __('Producto') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <!-- <th><?= $this->Paginator->sort('id_producto') ?></th> -->
                    <th><?= $this->Paginator->sort('codigo_barras') ?></th>
                    <th><?= $this->Paginator->sort('descripcion') ?></th>
                    <?php if ($canViewCosts) : ?>
                        <th><?= $this->Paginator->sort('precio_costo') ?></th>
                    <?php endif; ?>
                    <th><?= $this->Paginator->sort('precio_venta') ?></th>
                    <th><?= $this->Paginator->sort('stock_actual') ?></th>
                    <th><?= $this->Paginator->sort('stock_minimo') ?></th>
                    <th class="actions"><?= __('Menu') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($producto as $productoEntity): ?>
                <tr>
                    <!-- <td><?= $this->Number->format($productoEntity->id_producto) ?></td> -->
                    <td><?= h($productoEntity->codigo_barras) ?></td>
                    <td><?= h($productoEntity->descripcion) ?></td>
                    <?php if ($canViewCosts) : ?>
                        <td><?= $this->Number->format($productoEntity->precio_costo) ?></td>
                    <?php endif; ?>
                    <td><?= $this->Number->format($productoEntity->precio_venta) ?></td>
                    <td><?= $this->Number->format($productoEntity->stock_actual) ?></td>
                    <td><?= $this->Number->format($productoEntity->stock_minimo) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('Ver'), ['action' => 'view', $productoEntity->id_producto]) ?>
                        <?php if ($canEdit) : ?>
                            <?= $this->Html->link(__('Editar'), ['action' => 'edit', $productoEntity->id_producto]) ?>
                        <?php endif; ?>
                        <?php if ($canDelete) : ?>
                            <?= $this->Form->postLink(
                                __('Eliminar'),
                                ['action' => 'delete', $productoEntity->id_producto],
                                [
                                    'method' => 'delete',
                                    'confirm' => __('Esta seguro que desea eliminar? Esta accion no se puede revertir', $productoEntity->id_producto),
                                ]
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
        <p><?= $this->Paginator->counter(__('Pagina {{page}} de {{pages}}, mostrando {{current}} registro(s) de {{count}} total')) ?></p>
    </div>
</div>