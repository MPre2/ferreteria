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
            <?= $this->Form->postLink(
                __('Eliminar'),
                ['action' => 'delete', $clienteEntity->id_cliente],
                ['confirm' => __('Esta seguro que desea eliminar? Esta accion no se puede revertir', $clienteEntity->id_cliente), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('Listar clientes'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="cliente form content">
            <?= $this->Form->create($clienteEntity) ?>
            <fieldset>
                <legend><?= __('Editar cliente') ?></legend>
                <?php
                    echo $this->Form->control('razon_social');
                    echo $this->Form->control('cuit_cuil');
                    echo $this->Form->control('limite_credito');
                    echo $this->Form->control('estado');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Enviar')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
