<?php
/**
 * @var \App\View\AppView $this
 * @var array{
 *     title: string,
 *     from: \DateTimeImmutable,
 *     to: \DateTimeImmutable,
 *     type: string,
 *     isAdmin: bool,
 *     sales: array,
 *     purchases: array,
 *     paymentTotals: array<string, float>,
 *     items: array<int, array{description: string, quantity: int, total: float}>,
 *     grandTotal: float,
 *     recordCount: int,
 *     itemQuantity: int
 * } $reportData
 */

$formatMoney = static fn(float $amount): string => '$ ' . number_format($amount, 2, ',', '.');
$formatDate = static function (\DateTimeImmutable $date): string {
    return $date->format('d/m/Y');
};
$paymentLabels = [
    'EFECTIVO' => 'Efectivo',
    'TARJETA' => 'Tarjeta',
    'TRANSFERENCIA' => 'Transferencia',
    'CUENTA_CORRIENTE' => 'Cuenta corriente',
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($reportData['title']) ?> | Sandra Bulon</title>
    <style>
        :root { color-scheme: light; font-family: "DM Sans", "Segoe UI", sans-serif; color: #202b27; }
        * { box-sizing: border-box; }
        body { margin: 0; padding: 32px; background: #f5f6f2; font-size: 13px; }
        .report { max-width: 1000px; margin: 0 auto; padding: 38px; border: 1px solid #e8ebe6; border-radius: 14px; background: #fff; }
        .brand { display: flex; align-items: center; gap: 12px; padding-bottom: 22px; border-bottom: 2px solid #277554; }
        .brand-mark { display: grid; width: 40px; height: 40px; place-items: center; border-radius: 12px; background: #277554; color: #fff; font-weight: 800; }
        .brand-name { font-size: 17px; font-weight: 800; letter-spacing: -.5px; }
        .brand-subtitle, .eyebrow { color: #78827c; font-size: 9px; font-weight: 700; letter-spacing: 1.1px; }
        h1 { margin: 25px 0 7px; color: #254533; font-size: 25px; }
        h2 { margin: 28px 0 10px; font-size: 15px; }
        .period, .muted { color: #78827c; }
        .summary { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin: 22px 0; }
        .metric { padding: 14px; border: 1px solid #e8ebe6; border-radius: 9px; background: #f9faf8; }
        .metric span { display: block; color: #78827c; font-size: 10px; }
        .metric strong { display: block; margin-top: 5px; color: #1c6043; font-size: 18px; }
        table { width: 100%; margin: 10px 0 20px; border-collapse: collapse; }
        th, td { padding: 9px 10px; border-bottom: 1px solid #e8ebe6; text-align: left; }
        th { background: #eaf3ed; color: #1c6043; font-size: 10px; text-transform: uppercase; }
        td.number, th.number { text-align: right; white-space: nowrap; }
        tfoot th { background: #f4f7f3; font-size: 12px; text-transform: none; }
        .toolbar { display: flex; justify-content: flex-end; max-width: 1000px; margin: 0 auto 14px; }
        .print-button { padding: 10px 16px; border: 0; border-radius: 8px; background: #277554; color: #fff; font: inherit; font-weight: 700; cursor: pointer; }
        .note { padding: 11px 13px; border-left: 3px solid #e4a34a; background: #fbf7f0; color: #68736c; font-size: 11px; }
        .empty { padding: 18px; border: 1px dashed #cbd4cc; border-radius: 8px; color: #78827c; text-align: center; }
        @media print {
            @page { margin: 14mm; }
            body { padding: 0; background: #fff; font-size: 10pt; }
            .report { max-width: none; padding: 0; border: 0; border-radius: 0; }
            .toolbar { display: none; }
            .summary { break-inside: avoid; }
            tr { break-inside: avoid; }
            th { print-color-adjust: exact; -webkit-print-color-adjust: exact; }
        }
        @media screen and (max-width: 640px) {
            body { padding: 12px; }
            .report { padding: 20px; }
            .summary { grid-template-columns: 1fr; }
            .table-scroll { overflow-x: auto; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <button class="print-button" type="button" onclick="window.print()">Imprimir / Guardar PDF</button>
    </div>
    <main class="report">
        <header class="brand">
            <span class="brand-mark" aria-hidden="true">SB</span>
            <div>
                <div class="brand-name">Sandra Bulon</div>
                <div class="brand-subtitle">FERRETERÍA · GESTIÓN</div>
            </div>
        </header>
        <p class="eyebrow">REPORTE DE GESTIÓN</p>
        <h1><?= h($reportData['title']) ?></h1>
        <p class="period">
            Período: <?= h($formatDate($reportData['from'])) ?>
            <?php if ($reportData['from']->format('Y-m-d') !== $reportData['to']->format('Y-m-d')) : ?>
                al <?= h($formatDate($reportData['to'])) ?>
            <?php endif; ?>
            <span> · Generado <?= h(date('d/m/Y H:i')) ?></span>
        </p>

        <section class="summary" aria-label="Resumen">
            <div class="metric">
                <span><?= $reportData['type'] === 'compras' ? 'Compras registradas' : 'Ventas registradas' ?></span>
                <strong><?= h((string)$reportData['recordCount']) ?></strong>
            </div>
            <div class="metric">
                <span>Artículos <?= $reportData['type'] === 'compras' ? 'comprados' : 'vendidos' ?></span>
                <strong><?= h((string)$reportData['itemQuantity']) ?></strong>
            </div>
            <div class="metric">
                <span><?= $reportData['type'] === 'compras' ? 'Total de compras' : 'Total de ventas' ?></span>
                <strong><?= h($formatMoney($reportData['grandTotal'])) ?></strong>
            </div>
        </section>

        <?php if ($reportData['type'] === 'caja' || $reportData['type'] === 'ventas') : ?>
            <h2>Totales por modalidad de pago</h2>
            <?php if ($reportData['paymentTotals'] === []) : ?>
                <p class="empty">No hay ventas registradas para este período.</p>
            <?php else : ?>
                <div class="table-scroll">
                    <table>
                        <thead><tr><th>Modalidad</th><th class="number">Total</th></tr></thead>
                        <tbody>
                            <?php foreach ($reportData['paymentTotals'] as $method => $total) : ?>
                                <tr>
                                    <td><?= h($paymentLabels[$method] ?? ucfirst(strtolower($method))) ?></td>
                                    <td class="number"><?= h($formatMoney($total)) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot><tr><th>Total de ventas</th><th class="number"><?= h($formatMoney($reportData['grandTotal'])) ?></th></tr></tfoot>
                    </table>
                </div>
                <p class="note">
                    El importe de cuenta corriente representa ventas registradas a crédito; no implica que ese monto haya sido cobrado en efectivo.
                </p>
            <?php endif; ?>
            <h2>Detalle de ventas</h2>
            <?php if ($reportData['sales'] === []) : ?>
                <p class="empty">No hay ventas para mostrar.</p>
            <?php else : ?>
                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr><th>Fecha y hora</th><th>Comprobante</th><th>Cliente</th><th>Modalidad</th><th>Artículo / detalle</th><th class="number">Cant.</th><th class="number">Subtotal</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reportData['sales'] as $sale) : ?>
                                <?php if ($sale->detalle_venta === []) : ?>
                                    <tr>
                                        <td><?= h((string)$sale->fecha_hora) ?></td>
                                        <td><?= h($sale->numero_factura) ?></td>
                                        <td><?= h($sale->cliente?->razon_social ?? 'Consumidor final') ?></td>
                                        <td><?= h($paymentLabels[strtoupper((string)$sale->forma_pago)] ?? $sale->forma_pago) ?></td>
                                        <td>Sin detalle de artículos</td><td class="number">—</td>
                                        <td class="number"><?= h($formatMoney((float)$sale->monto_total)) ?></td>
                                    </tr>
                                <?php else : ?>
                                    <?php foreach ($sale->detalle_venta as $detail) : ?>
                                        <tr>
                                            <td><?= h((string)$sale->fecha_hora) ?></td>
                                            <td><?= h($sale->numero_factura) ?></td>
                                            <td><?= h($sale->cliente?->razon_social ?? 'Consumidor final') ?></td>
                                            <td><?= h($paymentLabels[strtoupper((string)$sale->forma_pago)] ?? $sale->forma_pago) ?></td>
                                            <td><?= h($detail->producto?->descripcion ?? 'Artículo #' . $detail->id_producto) ?></td>
                                            <td class="number"><?= h((string)$detail->cantidad) ?></td>
                                            <td class="number"><?= h($formatMoney((float)$detail->subtotal)) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        <?php elseif ($reportData['type'] === 'articulos') : ?>
            <h2>Artículos vendidos</h2>
            <?php if ($reportData['items'] === []) : ?>
                <p class="empty">No hay artículos vendidos para este período.</p>
            <?php else : ?>
                <div class="table-scroll">
                    <table>
                        <thead><tr><th>Artículo</th><th class="number">Cantidad vendida</th><th class="number">Total vendido</th></tr></thead>
                        <tbody>
                            <?php foreach ($reportData['items'] as $item) : ?>
                                <tr>
                                    <td><?= h($item['description']) ?></td>
                                    <td class="number"><?= h((string)$item['quantity']) ?></td>
                                    <td class="number"><?= h($formatMoney($item['total'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot><tr><th>Total</th><th class="number"><?= h((string)$reportData['itemQuantity']) ?></th><th class="number"><?= h($formatMoney($reportData['grandTotal'])) ?></th></tr></tfoot>
                    </table>
                </div>
            <?php endif; ?>
        <?php else : ?>
            <h2>Detalle de compras</h2>
            <?php if ($reportData['purchases'] === []) : ?>
                <p class="empty">No hay compras registradas para este período.</p>
            <?php else : ?>
                <div class="table-scroll">
                    <table>
                        <thead><tr><th>Fecha</th><th>Remito</th><th>Proveedor</th><th>Artículo</th><th class="number">Cant.</th><th class="number">Costo unitario</th><th class="number">Subtotal</th></tr></thead>
                        <tbody>
                            <?php foreach ($reportData['purchases'] as $purchase) : ?>
                                <?php if ($purchase->detalle_compra === []) : ?>
                                    <tr>
                                        <td><?= h((string)$purchase->fecha_emision) ?></td><td><?= h($purchase->numero_remito) ?></td>
                                        <td><?= h($purchase->proveedor?->razon_social ?? '—') ?></td><td>Sin detalle de artículos</td>
                                        <td class="number">—</td><td class="number">—</td>
                                        <td class="number"><?= h($formatMoney((float)$purchase->monto_total)) ?></td>
                                    </tr>
                                <?php else : ?>
                                    <?php foreach ($purchase->detalle_compra as $detail) : ?>
                                        <tr>
                                            <td><?= h((string)$purchase->fecha_emision) ?></td>
                                            <td><?= h($purchase->numero_remito) ?></td>
                                            <td><?= h($purchase->proveedor?->razon_social ?? '—') ?></td>
                                            <td><?= h($detail->producto?->descripcion ?? 'Artículo #' . $detail->id_producto) ?></td>
                                            <td class="number"><?= h((string)$detail->cantidad) ?></td>
                                            <td class="number"><?= h($formatMoney((float)$detail->precio_costo_unitario)) ?></td>
                                            <td class="number"><?= h($formatMoney((float)$detail->subtotal)) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot><tr><th colspan="6">Total de compras</th><th class="number"><?= h($formatMoney($reportData['grandTotal'])) ?></th></tr></tfoot>
                    </table>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </main>
</body>
</html>
