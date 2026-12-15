<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Producto $productoEntity
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Menu') ?></h4>
            <?= $this->Html->link(__('Edit Producto'), ['action' => 'edit', $productoEntity->id_producto], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Producto'), ['action' => 'delete', $productoEntity->id_producto], ['confirm' => __('Esta seguro que desea eliminar? Esta accion no se puede revertir', $productoEntity->id_producto), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Producto'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('Nuevo Producto'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="producto view content">
            <h3><?= h($productoEntity->descripcion) ?></h3>
            <table>
                <tr>
                    <th><?= __('Codigo Barras') ?></th>
                    <td><?= h($productoEntity->codigo_barras) ?></td>
                </tr>
                <tr>
                    <th><?= __('Precio Costo') ?></th>
                    <td><?= $this->Number->format($productoEntity->precio_costo) ?></td>
                </tr>
                <tr>
                    <th><?= __('Precio Venta') ?></th>
                    <td><?= $this->Number->format($productoEntity->precio_venta) ?></td>
                </tr>
                <tr>
                    <th><?= __('Stock Actual') ?></th>
                    <td><?= $this->Number->format($productoEntity->stock_actual) ?></td>
                </tr>
                <tr>
                    <th><?= __('Stock Minimo') ?></th>
                    <td><?= $this->Number->format($productoEntity->stock_minimo) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>