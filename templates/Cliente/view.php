<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Cliente $clienteEntity
 * @var string|null $currentRole
 */

use App\Security\AccessControl;

$canAdd = AccessControl::canAccess($currentRole ?? null, 'Cliente', 'add');
$canEdit = AccessControl::canAccess($currentRole ?? null, 'Cliente', 'edit');
$canDelete = AccessControl::canAccess($currentRole ?? null, 'Cliente', 'delete');
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Menu') ?></h4>
            <?php if ($canEdit) : ?>
                <?= $this->Html->link(__('Editar cliente'), ['action' => 'edit', $clienteEntity->id_cliente], ['class' => 'side-nav-item']) ?>
            <?php endif; ?>
            <?php if ($canDelete) : ?>
                <?= $this->Form->postLink(__('Eliminar cliente'), ['action' => 'delete', $clienteEntity->id_cliente], ['confirm' => __('Esta seguro que desea eliminar? Esta accion no se puede revertir', $clienteEntity->id_cliente), 'class' => 'side-nav-item']) ?>
            <?php endif; ?>
            <?= $this->Html->link(__('Listar clientes'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?php if ($canAdd) : ?>
                <?= $this->Html->link(__('Nuevo Cliente'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
            <?php endif; ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="cliente view content">
            <h3><?= h($clienteEntity->razon_social) ?></h3>
            <table>
                <tr>
                    <th><?= __('Razon Social') ?></th>
                    <td><?= h($clienteEntity->razon_social) ?></td>
                </tr>
                <tr>
                    <th><?= __('Cuit Cuil') ?></th>
                    <td><?= h($clienteEntity->cuit_cuil) ?></td>
                </tr>
                <tr>
                    <th><?= __('Limite Credito') ?></th>
                    <td><?= $clienteEntity->limite_credito === null ? '' : $this->Number->format($clienteEntity->limite_credito) ?></td>
                </tr>
                <tr>
                    <th><?= __('Estado') ?></th>
                    <td><?= $clienteEntity->estado ? __('Activo') : __('Inactivo'); ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>