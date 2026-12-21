<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\CuentaCorriente> $cuentaCorriente
 * @var string|null $currentRole
 */

use App\Security\AccessControl;

$canAdd = AccessControl::canAccess($currentRole ?? null, 'CuentaCorriente', 'add');
$canEdit = AccessControl::canAccess($currentRole ?? null, 'CuentaCorriente', 'edit');
$canDelete = AccessControl::canAccess($currentRole ?? null, 'CuentaCorriente', 'delete');
?>
<div class="cuentaCorriente index content">
    <?php if ($canAdd) : ?>
        <?= $this->Html->link(__('Nueva Cuenta Corriente'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <?php endif; ?>
    <h3><?= __('Cuenta Corriente') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id_cliente', __('Cliente')) ?></th>
                    <th><?= $this->Paginator->sort('fecha_hora') ?></th>
                    <th><?= $this->Paginator->sort('tipo_movimiento') ?></th>
                    <th><?= $this->Paginator->sort('monto') ?></th>
                    <th><?= $this->Paginator->sort('saldo_resultante') ?></th>
                    <th><?= $this->Paginator->sort('id_venta', __('N° de Factura')) ?></th>
                    <th class="actions"><?= __('Menu') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cuentaCorriente as $cuentaCorrienteEntity): ?>
                <?php
                    $nombreCliente = $cuentaCorrienteEntity->cliente->razon_social
                    ?? 'Cliente #' . $cuentaCorrienteEntity->id_cliente;

                    $venta = $cuentaCorrienteEntity->venta
                    ?? $cuentaCorrienteEntity->ventum
                    ?? null;

                    $numeroFactura = $venta->numero_factura ?? null;
                ?>
                <tr>
                    <td><?= h($nombreCliente) ?></td>
                    <td><?= h($cuentaCorrienteEntity->fecha_hora) ?></td>
                    <td><?= h($cuentaCorrienteEntity->tipo_movimiento) ?></td>
                    <td><?= $this->Number->format($cuentaCorrienteEntity->monto) ?></td>
                    <td><?= $this->Number->format($cuentaCorrienteEntity->saldo_resultante) ?></td>
                    <td><?= ($numeroFactura !== null && $numeroFactura !== '') ? h($numeroFactura) : h('Factura no encontrada') ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('Ver'), ['action' => 'view', $cuentaCorrienteEntity->id_movimiento_cc]) ?>
                        <?php if ($canEdit) : ?>
                            <?= $this->Html->link(__('Editar'), ['action' => 'edit', $cuentaCorrienteEntity->id_movimiento_cc]) ?>
                        <?php endif; ?>
                        <?php if ($canDelete) : ?>
                            <?= $this->Form->postLink(
                                __('Eliminar'),
                                ['action' => 'delete', $cuentaCorrienteEntity->id_movimiento_cc],
                                [
                                    'method' => 'delete',
                                    'confirm' => __('Esta seguro que desea eliminar? Esta accion no se puede revertir', $cuentaCorrienteEntity->id_movimiento_cc),
                                ]
                            ) ?>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('Anterior')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('Siguiente') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Pagina {{page}} de {{pages}}, mostrando {{current}} registro(s) de {{count}} total')) ?></p>
    </div>
</div>