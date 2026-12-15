<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Usuario $usuarioEntity
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Menu') ?></h4>
            <?= $this->Html->link(__('Edit Usuario'), ['action' => 'edit', $usuarioEntity->id_usuario], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Usuario'), ['action' => 'delete', $usuarioEntity->id_usuario], ['confirm' => __('Esta seguro que desea eliminar? Esta accion no se puede revertir', $usuarioEntity->id_usuario), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Usuario'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('Nuevo Usuario'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="usuario view content">
            <h3><?= h($usuarioEntity->nombre_usuario) ?></h3>
            <table>
                <tr>
                    <th><?= __('Rol') ?></th>
                    <td><?= h($usuarioEntity->rol) ?></td>
                </tr>
                <tr>
                    <th><?= __('Fecha Creacion') ?></th>
                    <td><?= h($usuarioEntity->fecha_creacion) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>