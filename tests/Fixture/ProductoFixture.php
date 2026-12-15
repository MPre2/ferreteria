<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ProductoFixture
 */
class ProductoFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'producto';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id_producto' => 1,
                'codigo_barras' => 'Lorem ipsum',
                'descripcion' => 'Lorem ipsum dolor sit amet',
                'precio_costo' => 1.5,
                'precio_venta' => 1.5,
                'stock_actual' => 1,
                'stock_minimo' => 1,
            ],
        ];
        parent::init();
    }
}
