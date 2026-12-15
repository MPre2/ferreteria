<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ProveedorFixture
 */
class ProveedorFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'proveedor';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id_proveedor' => 1,
                'razon_social' => 'Lorem ipsum dolor sit amet',
                'cuit' => 'Lorem ipsum',
                'telefono' => 'Lorem ipsum dolor ',
            ],
        ];
        parent::init();
    }
}
