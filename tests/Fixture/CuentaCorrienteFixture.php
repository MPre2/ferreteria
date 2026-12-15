<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * CuentaCorrienteFixture
 */
class CuentaCorrienteFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'cuenta_corriente';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id_movimiento_cc' => 1,
                'id_cliente' => 1,
                'fecha_hora' => '2026-11-12 22:38:47',
                'tipo_movimiento' => 'Lorem ipsum dolor sit amet',
                'monto' => 1.5,
                'saldo_resultante' => 1.5,
                'id_venta' => 1,
            ],
        ];
        parent::init();
    }
}
