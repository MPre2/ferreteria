<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\CuentaCorriente $cuentaCorrienteEntity
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Menu') ?></h4>
            <?= $this->Html->link(__('Listar cuentas corrientes'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="cuentaCorriente form content">
            <?= $this->Form->create($cuentaCorrienteEntity) ?>
            <fieldset>
                <legend><?= __('Cuenta Corriente') ?></legend>
                <?php
                    echo $this->Form->control('id_cliente');
                    echo $this->Form->control('fecha_hora');
                    echo $this->Form->control('tipo_movimiento');
                    echo $this->Form->control('monto');
                    echo $this->Form->control('saldo_resultante');
                    echo $this->Form->control('id_venta');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Enviar')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
