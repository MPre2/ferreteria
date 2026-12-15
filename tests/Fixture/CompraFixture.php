<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * CompraFixture
 */
class CompraFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'compra';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id_compra' => 1,
                'id_proveedor' => 1,
                'numero_remito' => 'Lorem ipsum dolor ',
                'fecha_emision' => '2026-11-12 22:38:47',
                'monto_total' => 1.5,
            ],
        ];
        parent::init();
    }
}
