<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\CuentaCorriente $cuentaCorrienteEntity
 * @var string|null $currentRole
 */

use App\Security\AccessControl;

$canAdd = AccessControl::canAccess($currentRole ?? null, 'CuentaCorriente', 'add');
$canEdit = AccessControl::canAccess($currentRole ?? null, 'CuentaCorriente', 'edit');
$canDelete = AccessControl::canAccess($currentRole ?? null, 'CuentaCorriente', 'delete');
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Menu') ?></h4>
            <?php if ($canEdit) : ?>
                <?= $this->Html->link(__('Editar cuenta corriente'), ['action' => 'edit', $cuentaCorrienteEntity->id_movimiento_cc], ['class' => 'side-nav-item']) ?>
            <?php endif; ?>
            <?php if ($canDelete) : ?>
                <?= $this->Form->postLink(__('Eliminar cuenta corriente'), ['action' => 'delete', $cuentaCorrienteEntity->id_movimiento_cc], ['confirm' => __('Esta seguro que desea eliminar? Esta accion no se puede revertir', $cuentaCorrienteEntity->id_movimiento_cc), 'class' => 'side-nav-item']) ?>
            <?php endif; ?>
            <?= $this->Html->link(__('Listar cuentas corrientes'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?php if ($canAdd) : ?>
                <?= $this->Html->link(__('Nueva Cuenta Corriente'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
            <?php endif; ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="cuentaCorriente view content">
            <h3><?= h($cuentaCorrienteEntity->tipo_movimiento) ?></h3>
            <table>
                <tr>
                    <th><?= __('Tipo Movimiento') ?></th>
                    <td><?= h($cuentaCorrienteEntity->tipo_movimiento) ?></td>
                </tr>
                <tr>
                    <th><?= __('Cliente') ?></th>
                    <td><?= h($cuentaCorrienteEntity->cliente->razon_social ?? '') ?></td>
                <tr>
                    <th><?= __('Monto') ?></th>
                    <td><?= $this->Number->format($cuentaCorrienteEntity->monto) ?></td>
                </tr>
                <tr>
                    <th><?= __('Saldo Resultante') ?></th>
                    <td><?= $this->Number->format($cuentaCorrienteEntity->saldo_resultante) ?></td>
                </tr>
                <tr>
                    <th><?= __('Numero Factura') ?></th>
                    <td><?= ($cuentaCorrienteEntity->venta->numero_factura !== null && $cuentaCorrienteEntity->venta->numero_factura !== '') ? h($cuentaCorrienteEntity->venta->numero_factura) : h('Factura no encontrada') ?></td>
                </tr>
                <tr>
                    <th><?= __('Fecha Hora') ?></th>
                    <td><?= h($cuentaCorrienteEntity->fecha_hora) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>