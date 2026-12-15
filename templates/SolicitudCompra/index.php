<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\SolicitudCompra> $solicitudes
 */
?>
<div class="solicitud-compra index content">
    <h3>Solicitudes de compra</h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Stock actual</th>
                    <th>Stock mínimo</th>
                    <th>Cantidad solicitada</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($solicitudes as $solicitud) : ?>
                    <tr>
                        <td><?= h($solicitud->producto->descripcion) ?></td>
                        <td><?= $this->Number->format($solicitud->stock_actual) ?></td>
                        <td><?= $this->Number->format($solicitud->stock_minimo) ?></td>
                        <td>
                            <?= $solicitud->cantidad_solicitada === null
                                ? 'A definir'
                                : $this->Number->format($solicitud->cantidad_solicitada) ?>
                        </td>
                        <td><?= h($solicitud->fecha_hora) ?></td>
                        <td><?= h($solicitud->estado) ?></td>
                        <td>
                            <?= $this->Html->link(
                                'Completar',
                                ['action' => 'edit', $solicitud->id_solicitud_compra],
                            ) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
