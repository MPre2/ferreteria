<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * DetalleVentaFixture
 */
class DetalleVentaFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'detalle_venta';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id_detalle_venta' => 1,
                'id_venta' => 1,
                'id_producto' => 1,
                'cantidad' => 1,
                'precio_unitario' => 1.5,
                'subtotal' => 1.5,
            ],
        ];
        parent::init();
    }
}
