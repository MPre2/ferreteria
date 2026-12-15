<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\LogAcceso $logAccesoEntity
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Menu') ?></h4>
            <?= $this->Form->postLink(
                __('Eliminar'),
                ['action' => 'delete', $logAccesoEntity->id_log],
                ['confirm' => __('Esta seguro que desea eliminar? Esta accion no se puede revertir', $logAccesoEntity->id_log), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Log Acceso'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="logAcceso form content">
            <?= $this->Form->create($logAccesoEntity) ?>
            <fieldset>
                <legend><?= __('Edit Log Acceso') ?></legend>
                <?php
                    echo $this->Form->control('id_usuario');
                    echo $this->Form->control('fecha_hora');
                    echo $this->Form->control('accion');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Enviar')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
