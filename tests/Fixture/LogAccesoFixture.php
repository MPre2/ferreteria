<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * LogAccesoFixture
 */
class LogAccesoFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'log_acceso';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id_log' => 1,
                'id_usuario' => 1,
                'fecha_hora' => '2026-11-12 22:38:47',
                'accion' => 'Lorem ipsum dolor sit amet',
            ],
        ];
        parent::init();
    }
}
