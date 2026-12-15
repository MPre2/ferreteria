<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ClienteFixture
 */
class ClienteFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'cliente';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id_cliente' => 1,
                'razon_social' => 'Lorem ipsum dolor sit amet',
                'cuit_cuil' => 'Lorem ipsum',
                'limite_credito' => 1.5,
                'estado' => 1,
            ],
        ];
        parent::init();
    }
}
