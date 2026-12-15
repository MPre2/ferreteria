<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * VentaFixture
 */
class VentaFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'venta';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id_venta' => 1,
                'numero_factura' => 'Lorem ipsum dolor ',
                'fecha_hora' => '2026-11-12 22:38:47',
                'id_cliente' => 1,
                'forma_pago' => 'Lorem ipsum dolor ',
                'monto_total' => 1.5,
                'cae_afip' => 'Lorem ipsum ',
            ],
        ];
        parent::init();
    }
}
