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
            <?= $this->Form->postLink(
                __('Eliminar'),
                ['action' => 'delete', $usuarioEntity->id_usuario],
                ['confirm' => __('Esta seguro que desea eliminar? Esta accion no se puede revertir', $usuarioEntity->id_usuario), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Usuario'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="usuario form content">
            <?= $this->Form->create($usuarioEntity) ?>
            <fieldset>
                <legend><?= __('Edit Usuario') ?></legend>
                <?php
                    echo $this->Form->control('nombre_usuario');
                    echo $this->Form->control('contrasena');
                    echo $this->Form->control('rol');
                    echo $this->Form->control('fecha_creacion');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Enviar')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
