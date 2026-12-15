<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * DetalleCompraFixture
 */
class DetalleCompraFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'detalle_compra';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id_detalle_compra' => 1,
                'id_compra' => 1,
                'id_producto' => 1,
                'cantidad' => 1,
                'precio_costo_unitario' => 1.5,
                'subtotal' => 1.5,
            ],
        ];
        parent::init();
    }
}
