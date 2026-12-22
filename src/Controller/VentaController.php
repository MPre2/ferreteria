<?php

declare(strict_types=1);

namespace App\Controller;

use App\Exception\CreditLimitExceededException;
use Cake\Database\Driver\Mysql;
use Cake\Datasource\ConnectionManager;
use Cake\Http\Exception\BadRequestException;

class VentaController extends AppController
{
    private const FORMAS_PAGO = [
        'EFECTIVO' => 'Efectivo',
        'TARJETA' => 'Tarjeta',
        'TRANSFERENCIA' => 'Transferencia',
        'CUENTA_CORRIENTE' => 'Cuenta corriente',
    ];

    public function index()
    {
        $query = $this->Venta->find()->contain(['Cliente']);
        $venta = $this->paginate($query);

        $this->set(compact('venta'));
    }

    public function view($id = null)
    {
        $ventum = $this->Venta->get($id, contain: ['Cliente', 'DetalleVenta.Producto']);
        $this->set(compact('ventum'));
    }

    public function add()
    {
        $ventum = $this->Venta->newEmptyEntity();
        $items = [['id_producto' => '', 'cantidad' => 1]];

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $items = is_array($data['items'] ?? null) ? array_values($data['items']) : [];
            $connection = ConnectionManager::get('default');

            try {
                $productosBajoMinimo = $connection->transactional(function () use ($data, $items): array {
                    $productosTable = $this->fetchTable('Producto');
                    $clientesTable = $this->fetchTable('Cliente');
                    $detalleVentaTable = $this->fetchTable('DetalleVenta');
                    $cuentaCorrienteTable = $this->fetchTable('CuentaCorriente');
                    $solicitudesTable = $this->fetchTable('SolicitudCompra');

                    $formaPagoDato = $data['forma_pago'] ?? null;
                    if (!is_string($formaPagoDato)) {
                        throw new BadRequestException('Seleccione una forma de pago válida.');
                    }
                    $formaPago = strtoupper(trim($formaPagoDato));
                    if (!isset(self::FORMAS_PAGO[$formaPago])) {
                        throw new BadRequestException('Seleccione una forma de pago válida.');
                    }

                    $clienteNombreDato = $data['cliente_nuevo'] ?? '';
                    if (!is_string($clienteNombreDato)) {
                        throw new BadRequestException('El nombre del cliente no es válido.');
                    }
                    $clienteNombre = trim($clienteNombreDato);
                    $idCliente = $data['id_cliente'] ?? null;
                    if ($clienteNombre !== '') {
                        $cliente = $clientesTable->find()
                            ->where(['razon_social' => $clienteNombre])
                            ->first();
                        if (!$cliente) {
                            $cliente = $clientesTable->newEntity([
                                'razon_social' => $clienteNombre,
                                'cuit_cuil' => null,
                                'limite_credito' => 0,
                                'estado' => 1,
                            ]);
                            $cliente = $clientesTable->saveOrFail($cliente);
                        }
                        $idCliente = $cliente->id_cliente;
                    } elseif ($idCliente === '' || $idCliente === null) {
                        $idCliente = null;
                    } else {
                        $idCliente = filter_var(
                            $idCliente,
                            FILTER_VALIDATE_INT,
                            ['options' => ['min_range' => 1]],
                        );
                        if ($idCliente === false) {
                            throw new BadRequestException('Seleccione un cliente válido.');
                        }
                        $clientesTable->get($idCliente);
                    }

                    if ($formaPago === 'CUENTA_CORRIENTE' && !$idCliente) {
                        throw new BadRequestException(
                            'Debe seleccionar o ingresar un cliente para ventas en cuenta corriente.',
                        );
                    }

                    $items = array_values(array_filter(
                        $items,
                        static fn($item): bool => is_array($item) && !empty($item['id_producto']),
                    ));
                    if ($items === []) {
                        throw new BadRequestException('La venta debe incluir al menos un producto.');
                    }

                    $lineas = [];
                    $cantidadesPorProducto = [];
                    $productosParaSolicitud = [];

                    foreach ($items as $item) {
                        $productoId = filter_var(
                            $item['id_producto'],
                            FILTER_VALIDATE_INT,
                            ['options' => ['min_range' => 1]],
                        );
                        if ($productoId === false) {
                            throw new BadRequestException('Seleccione un producto válido.');
                        }

                        $cantidad = filter_var(
                            $item['cantidad'] ?? null,
                            FILTER_VALIDATE_INT,
                            ['options' => ['min_range' => 1]],
                        );
                        if ($cantidad === false) {
                            throw new BadRequestException(
                                'La cantidad de cada producto debe ser un entero mayor a cero.',
                            );
                        }

                        $cantidadesPorProducto[$productoId] = ($cantidadesPorProducto[$productoId] ?? 0) + $cantidad;
                        $lineas[] = [
                            'id_producto' => $productoId,
                            'cantidad' => $cantidad,
                        ];
                    }

                    $idsProducto = array_keys($cantidadesPorProducto);
                    sort($idsProducto);
                    $productosPorId = [];
                    foreach ($idsProducto as $productoId) {
                        $productoQuery = $productosTable->find()
                            ->where(['id_producto' => $productoId]);
                        if ($productosTable->getConnection()->getDriver() instanceof Mysql) {
                            $productoQuery->epilog('FOR UPDATE');
                        }
                        $producto = $productoQuery->first();
                        if (!$producto) {
                            throw new BadRequestException('Producto no encontrado.');
                        }
                        $productosPorId[$productoId] = $producto;
                    }

                    $montoTotal = 0.0;
                    $detallesData = [];
                    foreach ($lineas as $linea) {
                        $producto = $productosPorId[$linea['id_producto']];
                        $subtotal = (float)$producto->precio_venta * $linea['cantidad'];
                        $montoTotal += $subtotal;
                        $detallesData[] = [
                            'id_producto' => $linea['id_producto'],
                            'cantidad' => $linea['cantidad'],
                            'precio_unitario' => $producto->precio_venta,
                            'subtotal' => $subtotal,
                        ];
                    }

                    foreach ($cantidadesPorProducto as $productoId => $cantidad) {
                        $producto = $productosPorId[$productoId];
                        if ($producto->stock_actual < $cantidad) {
                            $mensajeStock = sprintf(
                                'No hay stock suficiente para %s. Stock disponible: %s; solicitado: %s.',
                                $producto->descripcion,
                                $producto->stock_actual,
                                $cantidad,
                            );
                            throw new BadRequestException($mensajeStock);
                        }
                        $producto->stock_actual -= $cantidad;
                        $productosTable->saveOrFail($producto);
                        if ($producto->stock_actual <= $producto->stock_minimo) {
                            $productosParaSolicitud[] = $producto;
                        }
                    }

                    $nuevoSaldo = 0.0;
                    if ($formaPago === 'CUENTA_CORRIENTE') {
                        $clienteQuery = $clientesTable->find()
                            ->where(['id_cliente' => $idCliente]);
                        if ($clientesTable->getConnection()->getDriver() instanceof Mysql) {
                            $clienteQuery->epilog('FOR UPDATE');
                        }
                        $cliente = $clienteQuery->first();
                        if (!$cliente) {
                            throw new BadRequestException('Seleccione un cliente válido.');
                        }

                        $ultimoMovimientoQuery = $cuentaCorrienteTable->find()
                            ->where(['id_cliente' => $idCliente])
                            ->order([
                                'fecha_hora' => 'DESC',
                                'id_movimiento_cc' => 'DESC',
                            ]);
                        if ($cuentaCorrienteTable->getConnection()->getDriver() instanceof Mysql) {
                            $ultimoMovimientoQuery->epilog('FOR UPDATE');
                        }
                        $ultimoMovimiento = $ultimoMovimientoQuery->first();

                        $saldoActual = $ultimoMovimiento ? (float)$ultimoMovimiento->saldo_resultante : 0.0;
                        $limiteCredito = (float)$cliente->limite_credito;
                        $creditoDisponible = round($limiteCredito - $saldoActual, 2);
                        $montoTotal = round($montoTotal, 2);
                        $nuevoSaldo = round($saldoActual + $montoTotal, 2);
                        if ($montoTotal > $creditoDisponible) {
                            throw new CreditLimitExceededException(sprintf(
                                'No se puede efectuar la venta. Límite de crédito superado. Límite: $%s',
                                $cliente->limite_credito,
                            ));
                        }
                    }

                    $fechaHora = date('Y-m-d H:i:s');
                    $venta = $this->Venta->newEntity([
                        'numero_factura' => $this->nextInvoiceNumber(),
                        'fecha_hora' => $fechaHora,
                        'id_cliente' => $idCliente,
                        'forma_pago' => $formaPago,
                        'monto_total' => $montoTotal,
                        'cae_afip' => null,
                        'referencia_interna' => $this->newInternalReference(),
                    ]);
                    $venta = $this->Venta->saveOrFail($venta);

                    foreach ($detallesData as $detalle) {
                        $detalle['id_venta'] = $venta->id_venta;
                        $detalleVentaTable->saveOrFail($detalleVentaTable->newEntity($detalle));
                    }

                    if ($formaPago === 'CUENTA_CORRIENTE') {
                        $cuentaCorrienteTable->saveOrFail($cuentaCorrienteTable->newEntity([
                            'id_cliente' => $idCliente,
                            'fecha_hora' => $fechaHora,
                            'tipo_movimiento' => 'DEBITO',
                            'monto' => $montoTotal,
                            'saldo_resultante' => $nuevoSaldo,
                            'id_venta' => $venta->id_venta,
                        ]));
                    }

                    $productosBajoMinimo = [];
                    foreach ($productosParaSolicitud as $producto) {
                        $solicitud = $solicitudesTable->find()
                            ->where([
                                'id_producto' => $producto->id_producto,
                                'estado' => 'PENDIENTE',
                            ])
                            ->first();

                        if ($solicitud) {
                            $solicitud->stock_actual = $producto->stock_actual;
                            $solicitud->stock_minimo = $producto->stock_minimo;
                            $solicitudesTable->saveOrFail($solicitud);
                        } else {
                            $solicitudesTable->saveOrFail($solicitudesTable->newEntity([
                                'id_producto' => $producto->id_producto,
                                'id_venta' => $venta->id_venta,
                                'fecha_hora' => $fechaHora,
                                'stock_actual' => $producto->stock_actual,
                                'stock_minimo' => $producto->stock_minimo,
                                'cantidad_solicitada' => null,
                                'estado' => 'PENDIENTE',
                            ]));
                        }
                        $productosBajoMinimo[] = $producto->descripcion;
                    }

                    return $productosBajoMinimo;
                });

                $this->Flash->success(__('La venta se ha registrado con éxito.'));
                if ($productosBajoMinimo !== []) {
                    $this->Flash->warning(__(
                        'Stock en el mínimo o por debajo para: {0}. Se creó o actualizó una solicitud pendiente.',
                        implode(', ', $productosBajoMinimo),
                    ));
                }

                return $this->redirect(['action' => 'index']);
            } catch (CreditLimitExceededException $e) {
                $this->Flash->error(__($e->getMessage()));
            } catch (\Exception $e) {
                $this->Flash->error(
                    __('Error al procesar la venta: {0}', $e->getMessage()),
                );
            }
        }

        $clientes = $this->fetchTable('Cliente')->find(
            'list',
            keyField: 'id_cliente',
            valueField: 'razon_social',
        )
            ->where(['estado' => 1])
            ->orderBy(['razon_social' => 'ASC'])
            ->all()
            ->toArray();
        $productos = $this->fetchTable('Producto')->find()
            ->where(['stock_actual >' => 0])
            ->orderBy(['descripcion' => 'ASC'])
            ->all()
            ->toList();
        $this->set(compact('ventum', 'clientes', 'productos', 'items'));
        $this->set('formasPago', self::FORMAS_PAGO);
    }

    /**
     * Genera la próxima numeración de factura basada en la última venta guardada.
     *
     * @return string
     */
    private function nextInvoiceNumber(): string
    {
        $ultimaVenta = $this->Venta->find()
            ->select(['id_venta', 'numero_factura'])
            ->orderBy(['id_venta' => 'DESC'])
            ->first();

        if ($ultimaVenta && preg_match('/^(.*?)(\d+)$/', (string)$ultimaVenta->numero_factura, $coincidencias)) {
            $prefijo = $coincidencias[1];
            $siguiente = (int)$coincidencias[2] + 1;
            $longitud = strlen($coincidencias[2]);
        } else {
            $prefijo = 'FAC-';
            $siguiente = ($ultimaVenta->id_venta ?? 0) + 1;
            $longitud = 6;
        }

        do {
            $numeroFactura = $prefijo . str_pad((string)$siguiente, $longitud, '0', STR_PAD_LEFT);
            $siguiente++;
        } while ($this->Venta->exists(['numero_factura' => $numeroFactura]));

        return $numeroFactura;
    }

    /**
     * Genera una referencia interna única que no sea un CAE de AFIP.
     *
     * @return string
     */
    private function newInternalReference(): string
    {
        do {
            $reference = 'INT-' . strtoupper(bin2hex(random_bytes(8)));
        } while ($this->Venta->exists(['referencia_interna' => $reference]));

        return $reference;
    }

    /**
     * Método para editar una venta (Adaptado para transacciones, stock y cuenta corriente)
     *
     * @param string|null $id ID de la venta.
     * @return \Cake\Http\Response|null|void Redirige al guardar correctamente o muestra el formulario.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Cuando no se encuentra el registro.
     */
    public function edit($id = null)
    {
        // Cargamos la venta junto con sus detalles existentes
        $ventum = $this->Venta->get($id, contain: ['DetalleVenta']);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            $connection = ConnectionManager::get('default');

            try {
                $result = $connection->transactional(function ($connection) use ($data, $ventum) {
                    $productosTable = $this->fetchTable('Producto');
                    $clientesTable = $this->fetchTable('Cliente');
                    $cuentaCorrienteTable = $this->fetchTable('CuentaCorriente');
                    $detalleVentaTable = $this->fetchTable('DetalleVenta');

                    // 1. Opcional: Si se edita una venta, lo más seguro a nivel de stock/contabilidad
                    // es devolver el stock anterior antes de aplicar los nuevos cambios (o manejar ajustes).
                    // Para simplificar la edición, eliminamos los detalles anteriores y recalculamos. 
                    // Aquí realizaremos la reposición de stock previa:
                    foreach ($ventum->detalle_venta as $detAnterior) {
                        $prodAnterior = $productosTable->get($detAnterior->id_producto);
                        $prodAnterior->stock_actual += $detAnterior->cantidad;
                        $productosTable->save($prodAnterior);
                    }

                    // Eliminar los detalles viejos para recrearlos con los datos nuevos enviados
                    $detalleVentaTable->deleteAll(['id_venta' => $ventum->id_venta]);

                    $idCliente = !empty($data['id_cliente']) ? $data['id_cliente'] : null;
                    $formaPago = $data['forma_pago'] ?? 'efectivo';
                    $items = $data['items'] ?? [];

                    if (empty($items)) {
                        throw new BadRequestException('La venta editada no contiene productos.');
                    }

                    $montoTotal = 0;
                    $detallesData = [];

                    // Procesar ítems nuevos y validar stock (RF-02)
                    foreach ($items as $item) {
                        $producto = empty($item['id_producto'])
                            ? $productosTable->find()->where(['codigo_barras' => $item['codigo_barras']])->first()
                            : $productosTable->get($item['id_producto']);

                        if (!$producto) {
                            throw new BadRequestException("Producto no encontrado.");
                        }

                        $cantidad = (int)$item['cantidad'];

                        if ($producto->stock_actual < $cantidad) {
                            throw new BadRequestException("Stock insuficiente para el producto: {$producto->descripcion}. Stock actual: {$producto->stock_actual}");
                        }

                        $subtotal = (float)$producto->precio_venta * $cantidad;
                        $montoTotal += $subtotal;

                        $detallesData[] = [
                            'id_venta' => $ventum->id_venta,
                            'id_producto' => $producto->id_producto,
                            'cantidad' => $cantidad,
                            'precio_unitario' => $producto->precio_venta,
                            'subtotal' => $subtotal
                        ];

                        // Descontar stock actualizado
                        $producto->stock_actual -= $cantidad;
                        if (!$productosTable->save($producto)) {
                            throw new \Exception("Error al actualizar el stock del producto {$producto->descripcion}");
                        }
                    }

                    // Validación de límite de crédito si es cuenta corriente (RF-04)
                    $nuevoSaldo = 0.00;
                    if (strtoupper($formaPago) === 'CUENTA_CORRIENTE') {
                        if (!$idCliente) {
                            throw new BadRequestException('Debe seleccionar un cliente registrado para ventas en cuenta corriente.');
                        }

                        $cliente = $clientesTable->get($idCliente);

                        // Opcional: Revertir el movimiento anterior en cuenta corriente si existía, 
                        // o calcular el saldo actual excluyendo esta venta. 
                        // Para simplificar, buscamos el último saldo:
                        $ultimoMovimiento = $cuentaCorrienteTable->find()
                            ->where(['id_cliente' => $idCliente])
                            ->order(['fecha_hora' => 'DESC', 'id_movimiento_cc' => 'DESC'])
                            ->first();

                        $saldoActual = $ultimoMovimiento ? (float)$ultimoMovimiento->saldo_resultante : 0.00;
                        $nuevoSaldo = $saldoActual + $montoTotal;

                        if ($nuevoSaldo > (float)$cliente->limite_credito) {
                            throw new BadRequestException("Límite de crédito superado al editar. Límite: \${$cliente->limite_credito}, Saldo proyectado: \${$nuevoSaldo}");
                        }
                    }

                    // Actualizar datos principales de la venta
                    $ventum = $this->Venta->patchEntity($ventum, [
                        'id_cliente' => $idCliente,
                        'forma_pago' => $formaPago,
                        'monto_total' => $montoTotal,
                        'detalle_venta' => $detallesData
                    ], ['associated' => ['DetalleVenta']]);

                    if (!$this->Venta->save($ventum)) {
                        throw new \Exception('No se pudo actualizar la venta.');
                    }

                    // Si maneja cuenta corriente, registrar o actualizar el movimiento financiero
                    if (strtoupper($formaPago) === 'CUENTA_CORRIENTE') {
                        $movimientoCC = $cuentaCorrienteTable->newEntity([
                            'id_cliente' => $idCliente,
                            'fecha_hora' => date('Y-m-d H:i:s'),
                            'tipo_movimiento' => 'DEBITO',
                            'monto' => $montoTotal,
                            'saldo_resultante' => $nuevoSaldo,
                            'id_venta' => $ventum->id_venta
                        ]);
                        $cuentaCorrienteTable->save($movimientoCC);
                    }

                    return true;
                });

                if ($result) {
                    $this->Flash->success(__('La venta ha sido modificada y el stock actualizado correctamente.'));
                    return $this->redirect(['action' => 'index']);
                }
            } catch (\Exception $e) {
                $this->Flash->error(__('Error al editar la venta: {0}', $e->getMessage()));
            }
        }

        $clientes = $this->Venta->Cliente->find('list', limit: 200)->all();
        $this->set(compact('ventum', 'clientes'));
    }

    /**
     * Elimina una venta revirtiendo el stock y la cuenta corriente cuando corresponde.
     *
     * @param string|null $id ID de la venta.
     * @return \Cake\Http\Response|null Redirige al listado.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Cuando no se encuentra el registro.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);

        // Obtenemos la venta con sus detalles y cliente asociado
        $ventum = $this->Venta->get($id, contain: ['DetalleVenta']);
        $connection = ConnectionManager::get('default');

        try {
            $result = $connection->transactional(function ($connection) use ($ventum) {
                $productosTable = $this->fetchTable('Producto');
                $cuentaCorrienteTable = $this->fetchTable('CuentaCorriente');

                // 1. RF-02: Revertir y devolver el stock de cada producto de la venta eliminada
                foreach ($ventum->detalle_venta as $detalle) {
                    $producto = $productosTable->get($detalle->id_producto);
                    $producto->stock_actual += $detalle->cantidad;

                    if (!$productosTable->save($producto)) {
                        throw new \Exception("No se pudo devolver el stock del producto: {$producto->descripcion}");
                    }
                }

                // 2. RF-04: Si la venta era en cuenta corriente, registrar un movimiento compensatorio (CREDITO)
                if (strtoupper($ventum->forma_pago) === 'CUENTA_CORRIENTE' && !empty($ventum->id_cliente)) {
                    // Buscar el último saldo del cliente
                    $ultimoMovimiento = $cuentaCorrienteTable->find()
                        ->where(['id_cliente' => $ventum->id_cliente])
                        ->order(['fecha_hora' => 'DESC', 'id_movimiento_cc' => 'DESC'])
                        ->first();

                    $saldoActual = $ultimoMovimiento ? (float)$ultimoMovimiento->saldo_resultante : 0.00;

                    // Al anular una venta con débito, se genera un crédito que disminuye la deuda del cliente
                    $nuevoSaldo = $saldoActual - (float)$ventum->monto_total;

                    $movimientoCC = $cuentaCorrienteTable->newEntity([
                        'id_cliente' => $ventum->id_cliente,
                        'fecha_hora' => date('Y-m-d H:i:s'),
                        'tipo_movimiento' => 'CREDITO', // Anula o reduce el débito anterior
                        'monto' => $ventum->monto_total,
                        'saldo_resultante' => $nuevoSaldo,
                        'id_venta' => $ventum->id_venta
                    ]);

                    if (!$cuentaCorrienteTable->save($movimientoCC)) {
                        throw new \Exception('Error al registrar la compensación en la cuenta corriente.');
                    }
                }

                // Preserva cantidad de movimientos como registros históricos sin referencia a una venta eliminada.
                $cuentaCorrienteTable->updateAll(
                    ['id_venta' => null],
                    ['id_venta' => $ventum->id_venta],
                );

                // 3. Eliminar la venta (la base de datos se encarga de los detalles si tiene onDelete Cascade, 
                // o CakePHP los maneja si está configurado como dependent)
                if (!$this->Venta->delete($ventum)) {
                    throw new \Exception('No se pudo eliminar el registro de la venta.');
                }

                return true;
            });

            if ($result) {
                $this->Flash->success(__('La venta ha sido eliminada correctamente, el stock fue devuelto y la cuenta corriente actualizada si corresponde.'));
            }
        } catch (\Exception $e) {
            $this->Flash->error(__('Error al eliminar la venta: {0}', $e->getMessage()));
        }

        return $this->redirect(['action' => 'index']);
    }
}
