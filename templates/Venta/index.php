<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Ventum> $venta
 * @var string|null $currentRole
 */

use App\Security\AccessControl;

$canAdd = AccessControl::canAccess($currentRole ?? null, 'Venta', 'add');
$canEdit = AccessControl::canAccess($currentRole ?? null, 'Venta', 'edit');
$canDelete = AccessControl::canAccess($currentRole ?? null, 'Venta', 'delete');
?>
<div class="venta index content">
    <?php if ($canAdd) : ?>
        <?= $this->Html->link(__('Nueva Venta'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <?php endif; ?>
    <h3><?= __('Venta') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <!-- <th><?= $this->Paginator->sort('id_venta') ?></th> -->
                    <th><?= $this->Paginator->sort('numero_factura') ?></th>
                    <th><?= $this->Paginator->sort('fecha_hora') ?></th>
                    <th><?= __('Cliente') ?></th>
                    <th><?= $this->Paginator->sort('forma_pago') ?></th>
                    <th><?= $this->Paginator->sort('monto_total') ?></th>
                    <th><?= $this->Paginator->sort('cae_afip') ?></th>
                    <th class="actions"><?= __('Menu') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($venta as $ventum) : ?>
                <tr>
                    <!-- <td><?= $this->Number->format($ventum->id_venta) ?></td> -->
                    <td><?= h($ventum->numero_factura) ?></td>
                    <td><?= h($ventum->fecha_hora) ?></td>
                    <td><?= h($ventum->cliente?->razon_social ?? 'Consumidor final') ?></td>
                    <td><?= h($ventum->forma_pago) ?></td>
                    <td><?= $this->Number->format($ventum->monto_total) ?></td>
                    <td><?= h($ventum->cae_afip) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('Ver'), ['action' => 'view', $ventum->id_venta]) ?>
                        <?php if ($canEdit) : ?>
                            <?= $this->Html->link(__('Editar'), ['action' => 'edit', $ventum->id_venta]) ?>
                        <?php endif; ?>
                        <?php if ($canDelete) : ?>
                            <?= $this->Form->postLink(
                                __('Eliminar'),
                                ['action' => 'delete', $ventum->id_venta],
                                [
                                    'method' => 'delete',
                                    'confirm' => __('Esta seguro que desea eliminar? Esta accion no se puede revertir', $ventum->id_venta),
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