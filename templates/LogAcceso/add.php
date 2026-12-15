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
            <?= $this->Html->link(__('List Log Acceso'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="logAcceso form content">
            <?= $this->Form->create($logAccesoEntity) ?>
            <fieldset>
                <legend><?= __('Log Acceso') ?></legend>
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
