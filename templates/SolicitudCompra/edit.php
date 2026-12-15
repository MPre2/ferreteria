<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\SolicitudCompra $solicitud
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <?= $this->Html->link(
                'Volver a solicitudes',
                ['action' => 'index'],
                ['class' => 'side-nav-item'],
            ) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="solicitud-compra form content">
            <?= $this->Form->create($solicitud) ?>
            <fieldset>
                <legend>Completar solicitud de compra</legend>
                <p>Producto: <strong><?= h($solicitud->producto->descripcion) ?></strong></p>
                <p>
                    Stock al detectar el mínimo:
                    <?= $this->Number->format($solicitud->stock_actual) ?>
                    / mínimo <?= $this->Number->format($solicitud->stock_minimo) ?>
                </p>
                <?= $this->Form->control('cantidad_solicitada', [
                    'type' => 'number',
                    'min' => 1,
                    'label' => 'Cantidad a solicitar',
                ]) ?>
                <?= $this->Form->control('estado', [
                    'type' => 'select',
                    'options' => [
                        'PENDIENTE' => 'Pendiente',
                        'ATENDIDA' => 'Atendida',
                    ],
                    'label' => 'Estado',
                ]) ?>
                <fieldset>
                    <legend>Datos de la compra (al marcar como atendida)</legend>
                    <?= $this->Form->control('compra.id_proveedor', [
                        'type' => 'select',
                        'options' => $proveedores,
                        'empty' => 'Seleccione un proveedor',
                        'label' => 'Proveedor',
                    ]) ?>
                    <?= $this->Form->control('compra.numero_remito', [
                        'maxlength' => 20,
                        'label' => 'Número de remito',
                    ]) ?>
                    <?= $this->Form->control('compra.cantidad', [
                        'type' => 'number',
                        'min' => 1,
                        'value' => $solicitud->cantidad_solicitada,
                        'label' => 'Cantidad recibida',
                    ]) ?>
                    <?= $this->Form->control('compra.precio_costo_unitario', [
                        'type' => 'number',
                        'min' => '0.01',
                        'step' => '0.01',
                        'value' => $solicitud->producto->precio_costo,
                        'label' => 'Costo unitario',
                    ]) ?>
                    <?= $this->Form->control('compra.fecha_emision', [
                        'type' => 'datetime-local',
                        'value' => date('Y-m-d\TH:i'),
                        'label' => 'Fecha de emisión',
                    ]) ?>
                </fieldset>
            </fieldset>
            <?= $this->Form->button('Guardar') ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
