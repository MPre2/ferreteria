<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Database\Driver\Mysql;
use Cake\Database\Exception\QueryException;
use Cake\Datasource\ConnectionManager;
use Cake\Http\Exception\BadRequestException;
use Cake\Log\Log;
use Cake\ORM\Exception\PersistenceFailedException;
use DateTimeImmutable;

class SolicitudCompraController extends AppController
{
    /**
     * Lista las solicitudes de compra pendientes generadas por stock mínimo.
     *
     * @return \Cake\Http\Response|null|void
     */
    public function index()
    {
        $solicitudes = $this->fetchTable('SolicitudCompra')->find()
            ->contain(['Producto'])
            ->where(['estado' => 'PENDIENTE'])
            ->orderBy(['estado' => 'ASC', 'fecha_hora' => 'DESC']);

        $solicitudes = $this->paginate($solicitudes);
        $this->set(compact('solicitudes'));
    }

    /**
     * Actualiza la cantidad de una solicitud o la marca como atendida registrando la compra.
     *
     * @param string|null $id Identificador de la solicitud.
     * @return \Cake\Http\Response|null|void
     */
    public function edit(?string $id = null)
    {
        $solicitudesTable = $this->fetchTable('SolicitudCompra');
        $solicitud = $solicitudesTable->get($id, contain: ['Producto']);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            if (($data['estado'] ?? null) === 'ATENDIDA') {
                try {
                    $connection = ConnectionManager::get('default');
                    $connection->transactional(function () use ($data, $id): void {
                        $solicitudesTable = $this->fetchTable('SolicitudCompra');
                        $compraTable = $this->fetchTable('Compra');
                        $detalleCompraTable = $this->fetchTable('DetalleCompra');
                        $productosTable = $this->fetchTable('Producto');
                        $proveedoresTable = $this->fetchTable('Proveedor');

                        $requestSnapshot = $solicitudesTable->get($id);
                        $productoQuery = $productosTable->find()
                            ->where(['id_producto' => $requestSnapshot->id_producto]);
                        if ($productosTable->getConnection()->getDriver() instanceof Mysql) {
                            $productoQuery->epilog('FOR UPDATE');
                        }
                        $producto = $productoQuery->first();
                        if (!$producto) {
                            throw new BadRequestException('No se encontró el producto solicitado.');
                        }

                        $requestQuery = $solicitudesTable->find()
                            ->where(['id_solicitud_compra' => $id]);
                        if ($solicitudesTable->getConnection()->getDriver() instanceof Mysql) {
                            $requestQuery->epilog('FOR UPDATE');
                        }
                        $solicitud = $requestQuery->first();
                        if (!$solicitud || $solicitud->estado !== 'PENDIENTE') {
                            throw new BadRequestException('La solicitud ya no está pendiente.');
                        }

                        $compraData = $data['compra'] ?? null;
                        if (!is_array($compraData)) {
                            throw new BadRequestException('Complete los datos de la compra.');
                        }

                        $idProveedor = filter_var(
                            $compraData['id_proveedor'] ?? null,
                            FILTER_VALIDATE_INT,
                            ['options' => ['min_range' => 1]],
                        );
                        if ($idProveedor === false || !$proveedoresTable->exists(['id_proveedor' => $idProveedor])) {
                            throw new BadRequestException('Seleccione un proveedor válido.');
                        }

                        $numeroRemitoInput = $compraData['numero_remito'] ?? null;
                        if (!is_scalar($numeroRemitoInput)) {
                            throw new BadRequestException('Ingrese un número de remito válido.');
                        }
                        $numeroRemito = trim((string)$numeroRemitoInput);
                        if ($numeroRemito === '' || strlen($numeroRemito) > 20) {
                            throw new BadRequestException('Ingrese un número de remito de hasta 20 caracteres.');
                        }

                        $cantidad = filter_var(
                            $compraData['cantidad'] ?? null,
                            FILTER_VALIDATE_INT,
                            ['options' => ['min_range' => 1]],
                        );
                        if ($cantidad === false) {
                            throw new BadRequestException('La cantidad recibida debe ser mayor a cero.');
                        }

                        $costoUnitario = $compraData['precio_costo_unitario'] ?? null;
                        if (
                            !is_scalar($costoUnitario)
                            || !is_numeric($costoUnitario)
                            || (float)$costoUnitario <= 0
                            || (float)$costoUnitario > 99_999_999.99
                        ) {
                            throw new BadRequestException('Ingrese un costo unitario válido.');
                        }
                        $costoUnitario = round((float)$costoUnitario, 2);
                        if ($costoUnitario <= 0) {
                            throw new BadRequestException('Ingrese un costo unitario válido.');
                        }

                        $fechaEmision = $this->parseFechaEmision($compraData['fecha_emision'] ?? null);
                        $subtotal = round($cantidad * $costoUnitario, 2);
                        if ($subtotal > 99_999_999.99) {
                            throw new BadRequestException('El total de la compra supera el máximo permitido.');
                        }
                        $compra = $compraTable->saveOrFail($compraTable->newEntity([
                            'id_proveedor' => $idProveedor,
                            'numero_remito' => $numeroRemito,
                            'fecha_emision' => $fechaEmision,
                            'monto_total' => $subtotal,
                        ]));

                        $detalleCompraTable->saveOrFail($detalleCompraTable->newEntity([
                            'id_compra' => $compra->id_compra,
                            'id_producto' => $solicitud->id_producto,
                            'cantidad' => $cantidad,
                            'precio_costo_unitario' => $costoUnitario,
                            'subtotal' => $subtotal,
                        ]));

                        if ($cantidad > 2_147_483_647 - $producto->stock_actual) {
                            throw new BadRequestException('La cantidad supera la capacidad de stock del producto.');
                        }
                        $producto->stock_actual += $cantidad;
                        $productosTable->saveOrFail($producto);

                        $solicitud->cantidad_solicitada = $cantidad;
                        $solicitud->estado = 'ATENDIDA';
                        $solicitudesTable->saveOrFail($solicitud);
                    });

                    $this->Flash->success(__('Solicitud atendida y compra registrada.'));

                    return $this->redirect(['controller' => 'DetalleCompra', 'action' => 'index']);
                } catch (BadRequestException $e) {
                    $this->Flash->error(
                        __('No se pudo atender la solicitud: {0}', $e->getMessage()),
                    );
                } catch (PersistenceFailedException | QueryException $e) {
                    Log::error('No se pudo registrar la compra de una solicitud: ' . $e->getMessage());
                    $this->Flash->error(__('No se pudo registrar la compra. Revise los datos e inténtelo nuevamente.'));
                }
            } else {
                $solicitud = $solicitudesTable->patchEntity(
                    $solicitud,
                    $data,
                    ['fields' => ['cantidad_solicitada', 'estado']],
                );
                if ($solicitudesTable->save($solicitud)) {
                    $this->Flash->success(__('La solicitud de compra se actualizó correctamente.'));

                    return $this->redirect(['action' => 'index']);
                }
                $this->Flash->error(__('No se pudo actualizar la solicitud de compra.'));
            }
        }

        $proveedores = $this->fetchTable('Proveedor')->find(
            'list',
            keyField: 'id_proveedor',
            valueField: 'razon_social',
        )->all()->toArray();
        $this->set(compact('solicitud'));
        $this->set('proveedores', $proveedores);
    }

    /**
     * Convierte la fecha y hora local enviada desde el formulario de compra.
     *
     * @param mixed $fecha Valor de fecha enviado.
     * @return string
     */
    private function parseFechaEmision(mixed $fecha): string
    {
        if ($fecha === null || $fecha === '') {
            return date('Y-m-d H:i:s');
        }
        if (!is_string($fecha)) {
            throw new BadRequestException('La fecha de emisión no es válida.');
        }

        $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $fecha);
        $errors = DateTimeImmutable::getLastErrors();
        if (!$date || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))) {
            throw new BadRequestException('La fecha de emisión no es válida.');
        }

        return $date->format('Y-m-d H:i:s');
    }
}
