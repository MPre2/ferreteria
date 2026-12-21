<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Cliente> $cliente
 * @var string|null $currentRole
 */

use App\Security\AccessControl;

$canAdd = AccessControl::canAccess($currentRole ?? null, 'Cliente', 'add');
$canEdit = AccessControl::canAccess($currentRole ?? null, 'Cliente', 'edit');
$canDelete = AccessControl::canAccess($currentRole ?? null, 'Cliente', 'delete');
?>
<div class="cliente index content">
    <?php if ($canAdd) : ?>
        <?= $this->Html->link(__('Nuevo Cliente'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <?php endif; ?>
    <h3><?= __('Cliente') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('razon_social') ?></th>
                    <th><?= $this->Paginator->sort('cuit / cuil') ?></th>
                    <th><?= $this->Paginator->sort('limite_credito') ?></th>
                    <th><?= $this->Paginator->sort('estado') ?></th>
                    <th class="actions"><?= __('Menu') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cliente as $clienteEntity): ?>
                <tr>
                    <td><?= h($clienteEntity->razon_social) ?></td>
                    <td><?= h($clienteEntity->cuit_cuil) ?></td>
                    <td><?= $clienteEntity->limite_credito === null ? '' : $this->Number->format($clienteEntity->limite_credito) ?></td>
                    <td><?= h($clienteEntity->estado == 1 ? 'Activo' : 'Inactivo') ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('Ver'), ['action' => 'view', $clienteEntity->id_cliente]) ?>
                        <?php if ($canEdit) : ?>
                            <?= $this->Html->link(__('Editar'), ['action' => 'edit', $clienteEntity->id_cliente]) ?>
                        <?php endif; ?>
                        <?php if ($canDelete) : ?>
                            <?= $this->Form->postLink(
                                __('Eliminar'),
                                ['action' => 'delete', $clienteEntity->id_cliente],
                                [
                                    'method' => 'delete',
                                    'confirm' => __('Esta seguro que desea eliminar? Esta accion no se puede revertir', $clienteEntity->id_cliente),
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