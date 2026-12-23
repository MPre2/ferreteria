<?php
declare(strict_types=1);

namespace App\Controller;

use App\Security\AccessControl;
use Cake\Http\Exception\BadRequestException;
use DateTimeImmutable;

class ReporteController extends AppController
{
    private const REPORT_TYPES = [
        'caja' => 'Arqueo de caja',
        'ventas' => 'Reporte de ventas',
        'articulos' => 'Reporte de artículos vendidos',
        'compras' => 'Reporte de compras',
    ];

    /**
     * Muestro el formulario de arqueo o reportes según el perfil autenticado.
     *
     * @return void
     */
    public function index()
    {
        $this->set('isAdmin', AccessControl::isAdmin($this->currentUser['rol'] ?? null));
        $this->set('today', (new DateTimeImmutable('today'))->format('Y-m-d'));
        $this->set('reportTypes', self::REPORT_TYPES);
    }

    /**
     * Genero un reporte imprimible para el período permitido al perfil.
     *
     * @return void
     */
    public function generar()
    {
        $isAdmin = AccessControl::isAdmin($this->currentUser['rol'] ?? null);
        $today = new DateTimeImmutable('today');

        if ($isAdmin) {
            $type = $this->request->getQuery('tipo');
            if (!is_string($type) || !isset(self::REPORT_TYPES[$type])) {
                throw new BadRequestException('Seleccioná un tipo de reporte válido.');
            }
            $from = $this->parseDate($this->request->getQuery('desde'), 'desde');
            $to = $this->parseDate($this->request->getQuery('hasta'), 'hasta');
            if ($from > $to) {
                throw new BadRequestException('La fecha inicial no puede ser posterior a la fecha final.');
            }
        } else {
            $type = 'caja';
            $from = $today;
            $to = $today;
        }

        $toExclusive = $to->modify('+1 day');
        $dateField = $type === 'compras' ? 'fecha_emision' : 'fecha_hora';
        $dateRange = [
            $dateField . ' >=' => $from->format('Y-m-d') . ' 00:00:00',
            $dateField . ' <' => $toExclusive->format('Y-m-d') . ' 00:00:00',
        ];

        $reportData = [
            'title' => self::REPORT_TYPES[$type],
            'from' => $from,
            'to' => $to,
            'type' => $type,
            'isAdmin' => $isAdmin,
            'sales' => [],
            'purchases' => [],
            'paymentTotals' => [],
            'items' => [],
            'grandTotal' => 0.0,
            'recordCount' => 0,
            'itemQuantity' => 0,
        ];

        if ($type === 'caja' || $type === 'ventas' || $type === 'articulos') {
            $sales = $this->fetchTable('Venta')->find()
                ->contain(['Cliente', 'DetalleVenta' => ['Producto']])
                ->where($dateRange)
                ->orderBy(['fecha_hora' => 'ASC', 'id_venta' => 'ASC'])
                ->all()
                ->toList();
            $paymentTotals = [];
            $items = [];
            $grandTotal = 0.0;
            $itemQuantity = 0;

            foreach ($sales as $sale) {
                $saleTotal = (float)$sale->monto_total;
                $grandTotal += $saleTotal;
                $paymentMethod = strtoupper((string)$sale->forma_pago);
                $paymentTotals[$paymentMethod] = ($paymentTotals[$paymentMethod] ?? 0.0) + $saleTotal;

                foreach ($sale->detalle_venta as $detail) {
                    $productId = (int)$detail->id_producto;
                    $itemQuantity += (int)$detail->cantidad;
                    if ($type === 'articulos') {
                        $items[$productId] ??= [
                            'description' => $detail->producto?->descripcion ?? 'Artículo #' . $productId,
                            'quantity' => 0,
                            'total' => 0.0,
                        ];
                        $items[$productId]['quantity'] += (int)$detail->cantidad;
                        $items[$productId]['total'] += (float)$detail->subtotal;
                    }
                }
            }

            $reportData['sales'] = $sales;
            $reportData['paymentTotals'] = $paymentTotals;
            $reportData['items'] = $items;
            $reportData['grandTotal'] = $grandTotal;
            $reportData['recordCount'] = count($sales);
            $reportData['itemQuantity'] = $itemQuantity;
        } else {
            $purchases = $this->fetchTable('Compra')->find()
                ->contain(['Proveedor', 'DetalleCompra' => ['Producto']])
                ->where($dateRange)
                ->orderBy(['fecha_emision' => 'ASC', 'id_compra' => 'ASC'])
                ->all()
                ->toList();
            $grandTotal = 0.0;
            $itemQuantity = 0;
            foreach ($purchases as $purchase) {
                $grandTotal += (float)$purchase->monto_total;
                foreach ($purchase->detalle_compra as $detail) {
                    $itemQuantity += (int)$detail->cantidad;
                }
            }
            $reportData['purchases'] = $purchases;
            $reportData['grandTotal'] = $grandTotal;
            $reportData['recordCount'] = count($purchases);
            $reportData['itemQuantity'] = $itemQuantity;
        }

        $this->viewBuilder()->disableAutoLayout();
        $this->set(compact('reportData'));
    }

    /**
     * Valido una fecha ISO que recibo desde el formulario.
     *
     * @param mixed $value Fecha que recibo.
     * @param string $field Nombre del campo que uso para informar errores.
     * @return \DateTimeImmutable
     * @throws \Cake\Http\Exception\BadRequestException Si recibo una fecha no válida.
     */
    private function parseDate(mixed $value, string $field): DateTimeImmutable
    {
        if (!is_string($value) || $value === '') {
            throw new BadRequestException(sprintf('La fecha "%s" es obligatoria.', $field));
        }

        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        $errors = DateTimeImmutable::getLastErrors();
        if (
            $date === false
            || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))
            || $date->format('Y-m-d') !== $value
        ) {
            throw new BadRequestException(sprintf('La fecha "%s" no es válida.', $field));
        }

        return $date;
    }
}
