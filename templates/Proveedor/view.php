<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Proveedor $proveedorEntity
 * @var string|null $currentRole
 */

use App\Security\AccessControl;

$canDelete = AccessControl::canAccess($currentRole ?? null, 'Proveedor', 'delete');
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Menu') ?></h4>
            <?= $this->Html->link(__('Edit Proveedor'), ['action' => 'edit', $proveedorEntity->id_proveedor], ['class' => 'side-nav-item']) ?>
            <?php if ($canDelete) : ?>
                <?= $this->Form->postLink(__('Delete Proveedor'), ['action' => 'delete', $proveedorEntity->id_proveedor], ['confirm' => __('Esta seguro que desea eliminar? Esta accion no se puede revertir', $proveedorEntity->id_proveedor), 'class' => 'side-nav-item']) ?>
            <?php endif; ?>
            <?= $this->Html->link(__('List Proveedor'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('Nuevo Proveedor'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="proveedor view content">
            <h3><?= h($proveedorEntity->razon_social) ?></h3>
            <table>
                <tr>
                    <th><?= __('Razon Social') ?></th>
                    <td><?= h($proveedorEntity->razon_social) ?></td>
                </tr>
                <tr>
                    <th><?= __('Cuit') ?></th>
                    <td><?= h($proveedorEntity->cuit) ?></td>
                </tr>
                <tr>
                    <th><?= __('Telefono') ?></th>
                    <td><?= h($proveedorEntity->telefono) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>