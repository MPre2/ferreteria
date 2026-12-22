<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Compra> $compra
 * @var string|null $currentRole
 */

use App\Security\AccessControl;

$canDelete = AccessControl::canAccess($currentRole ?? null, 'Compra', 'delete');
?>
<div class="compra index content">
    <?= $this->Html->link(__('Nueva Compra'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Compra') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <!-- <th><?= $this->Paginator->sort('id_compra') ?></th> -->
                    <th><?= $this->Paginator->sort('id_proveedor') ?></th>
                    <th><?= $this->Paginator->sort('numero_remito') ?></th>
                    <th><?= $this->Paginator->sort('fecha_emision') ?></th>
                    <th><?= $this->Paginator->sort('monto_total') ?></th>
                    <th class="actions"><?= __('Menu') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($compra as $compraEntity): ?>
                <tr>
                    <!-- td><?= $this->Number->format($compraEntity->id_compra) ?></td> -->
                    <td><?= h($compraEntity->proveedor->razon_social ?? '') ?></td>
                    <td><?= h($compraEntity->numero_remito) ?></td>
                    <td><?= h($compraEntity->fecha_emision) ?></td>
                    <td><?= $this->Number->format($compraEntity->monto_total) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('Ver'), ['action' => 'view', $compraEntity->id_compra]) ?>
                        <?= $this->Html->link(__('Editar'), ['action' => 'edit', $compraEntity->id_compra]) ?>
                        <?php if ($canDelete) : ?>
                            <?= $this->Form->postLink(
                                __('Eliminar'),
                                ['action' => 'delete', $compraEntity->id_compra],
                                [
                                    'method' => 'delete',
                                    'confirm' => __('Esta seguro que desea eliminar? Esta accion no se puede revertir', $compraEntity->id_compra),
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