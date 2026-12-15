<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Cliente $clienteEntity
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Menu') ?></h4>
            <?= $this->Html->link(__('Edit Cliente'), ['action' => 'edit', $clienteEntity->id_cliente], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Cliente'), ['action' => 'delete', $clienteEntity->id_cliente], ['confirm' => __('Esta seguro que desea eliminar? Esta accion no se puede revertir', $clienteEntity->id_cliente), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Cliente'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('Nuevo Cliente'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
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