<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Ventum $ventum
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Menu') ?></h4>
            <?= $this->Html->link(__('Listar'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="venta form content">
            <?= $this->Form->create($ventum) ?>
            <fieldset>
                <legend><?= __('Venta') ?></legend>
                <p>
                    La factura, fecha y hora, total y referencia interna se generan automáticamente.
                    La referencia interna no reemplaza el CAE autorizado por AFIP.
                </p>
                <?= $this->Form->control('id_cliente', [
                    'type' => 'select',
                    'options' => $clientes,
                    'empty' => 'Consumidor final / sin cliente registrado',
                    'label' => 'Cliente registrado',
                    'value' => $this->request->getData('id_cliente'),
                ]) ?>
                <?= $this->Form->control('cliente_nuevo', [
                    'label' => 'O ingresar nombre de un cliente nuevo',
                    'value' => $this->request->getData('cliente_nuevo'),
                    'maxlength' => 100,
                ]) ?>
                <?= $this->Form->control('forma_pago', [
                    'type' => 'select',
                    'options' => $formasPago,
                    'empty' => 'Seleccione una forma de pago',
                    'value' => $this->request->getData('forma_pago'),
                    'required' => true,
                ]) ?>
            </fieldset>

            <fieldset>
                <legend>Detalle de la venta</legend>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="venta-items">
                            <?php foreach ($items as $index => $item) : ?>
                                <?php
                                $productoSeleccionado = (string)($item['id_producto'] ?? '');
                                ?>
                                <tr class="venta-item">
                                    <td>
                                        <select
                                            name="items[<?= (int)$index ?>][id_producto]"
                                            class="producto-select"
                                            required>
                                            <option value="">Seleccione un producto</option>
                                            <?php foreach ($productos as $producto) : ?>
                                                <?php
                                                $productoEstaSeleccionado = $productoSeleccionado
                                                    === (string)$producto->id_producto;
                                                ?>
                                                <option
                                                    value="<?= h($producto->id_producto) ?>"
                                                    data-precio="<?= h($producto->precio_venta) ?>"
                                                    data-stock="<?= h($producto->stock_actual) ?>"
                                                    data-descripcion="<?= h($producto->descripcion) ?>"
                                                    <?= $productoEstaSeleccionado ? 'selected' : '' ?>>
                                                    <?= h($producto->descripcion) ?> —
                                                    $<?= $this->Number->format($producto->precio_venta) ?>
                                                    (stock: <?= h($producto->stock_actual) ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td>
                                        <input
                                            type="number"
                                            name="items[<?= (int)$index ?>][cantidad]"
                                            class="cantidad-input"
                                            min="1"
                                            value="<?= h($item['cantidad'] ?? 1) ?>"
                                            required>
                                    </td>
                                    <td class="subtotal">$0.00</td>
                                    <td><button type="button" class="quitar-item">Quitar</button></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="2">Total</th>
                                <th id="venta-total">$0.00</th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <p id="stock-error" role="alert" hidden></p>
            </fieldset>
            <p></p>
            <button type="button" id="agregar-item">Agregar producto</button>
            <?= $this->Form->button(__('Enviar')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<template id="venta-item-template">
    <tr class="venta-item">
        <td>
            <select name="items[__INDEX__][id_producto]" class="producto-select" required>
                <option value="">Seleccione un producto</option>
                <?php foreach ($productos as $producto) : ?>
                    <option
                        value="<?= h($producto->id_producto) ?>"
                        data-precio="<?= h($producto->precio_venta) ?>"
                        data-stock="<?= h($producto->stock_actual) ?>"
                        data-descripcion="<?= h($producto->descripcion) ?>">
                        <?= h($producto->descripcion) ?> —
                        $<?= $this->Number->format($producto->precio_venta) ?>
                        (stock: <?= h($producto->stock_actual) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </td>
        <td>
            <input
                type="number"
                name="items[__INDEX__][cantidad]"
                class="cantidad-input"
                min="1"
                value="1"
                required>
        </td>
        <td class="subtotal">$0.00</td>
        <td><button type="button" class="quitar-item">Quitar</button></td>
    </tr>
</template>

<script>
    (() => {
        const items = document.getElementById('venta-items');
        const template = document.getElementById('venta-item-template');
        const form = items.closest('form');
        const stockError = document.getElementById('stock-error');
        let nextIndex = items.querySelectorAll('.venta-item').length;

        const actualizarTotalYStock = () => {
            let total = 0;
            const cantidades = new Map();
            const filasPorProducto = new Map();

            items.querySelectorAll('.venta-item').forEach((fila) => {
                const opcion = fila.querySelector('.producto-select').selectedOptions[0];
                const precio = Number(opcion?.dataset.precio || 0);
                const cantidadInput = fila.querySelector('.cantidad-input');
                const cantidad = Number(cantidadInput.value || 0);
                cantidadInput.setCustomValidity('');
                const subtotal = precio * cantidad;
                fila.querySelector('.subtotal').textContent = `$${subtotal.toFixed(2)}`;
                total += subtotal;

                const productoId = fila.querySelector('.producto-select').value;
                if (productoId) {
                    cantidades.set(productoId, (cantidades.get(productoId) || 0) + cantidad);
                    filasPorProducto.set(productoId, [
                        ...(filasPorProducto.get(productoId) || []),
                        {
                            fila,
                            opcion
                        },
                    ]);
                }
            });
            document.getElementById('venta-total').textContent = `$${total.toFixed(2)}`;

            const mensajes = [];
            filasPorProducto.forEach((filas, productoId) => {
                const stock = Number(filas[0].opcion.dataset.stock || 0);
                if (cantidades.get(productoId) > stock) {
                    const descripcion = filas[0].opcion.dataset.descripcion;
                    const mensaje = [
                        `No hay stock suficiente para ${descripcion}.`,
                        `Disponible: ${stock}; solicitado: ${cantidades.get(productoId)}.`,
                    ].join(' ');
                    mensajes.push(mensaje);
                    filas.forEach(({
                        fila
                    }) => {
                        fila.querySelector('.cantidad-input').setCustomValidity(mensaje);
                    });
                } else {
                    filas.forEach(({
                        fila
                    }) => {
                        fila.querySelector('.cantidad-input').setCustomValidity('');
                    });
                }
            });

            stockError.textContent = mensajes.join(' ');
            stockError.hidden = mensajes.length === 0;
        };

        document.getElementById('agregar-item').addEventListener('click', () => {
            const fila = template.content.cloneNode(true);
            fila.querySelectorAll('[name]').forEach((campo) => {
                campo.name = campo.name.replace('__INDEX__', String(nextIndex));
            });
            nextIndex += 1;
            items.appendChild(fila);
            actualizarTotalYStock();
        });

        items.addEventListener('input', actualizarTotalYStock);
        items.addEventListener('change', actualizarTotalYStock);
        items.addEventListener('click', (evento) => {
            if (evento.target.classList.contains('quitar-item')) {
                const filas = items.querySelectorAll('.venta-item');
                if (filas.length > 1) {
                    evento.target.closest('.venta-item').remove();
                    actualizarTotalYStock();
                }
            }
        });

        form.addEventListener('submit', (evento) => {
            actualizarTotalYStock();
            if (!form.checkValidity()) {
                evento.preventDefault();
                form.reportValidity();
            }
        });

        actualizarTotalYStock();
    })();
</script>