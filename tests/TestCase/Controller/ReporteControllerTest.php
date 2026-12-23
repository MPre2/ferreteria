<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use DateTimeImmutable;

class ReporteControllerTest extends TestCase
{
    use IntegrationTestTrait;

    public function testSellerSeesOnlyCurrentDayCashReportForm(): void
    {
        $this->session([
            'Auth.User' => [
                'id_usuario' => 1,
                'nombre_usuario' => 'vendedor',
                'rol' => 'VENDEDOR',
            ],
        ]);

        $this->get('/reporte');

        $this->assertResponseOk();
        $this->assertResponseContains('Arqueo de caja');
        $this->assertResponseContains((new DateTimeImmutable('today'))->format('d/m/Y'));
        $this->assertResponseNotContains('name="desde"');
        $this->assertResponseContains('target="_blank"');
        $this->assertResponseContains('method="get"');
    }

    public function testAdminCanChooseReportAndDateRange(): void
    {
        $this->session([
            'Auth.User' => [
                'id_usuario' => 1,
                'nombre_usuario' => 'admin',
                'rol' => 'ADMIN',
            ],
        ]);

        $this->get('/reporte');

        $this->assertResponseOk();
        $this->assertResponseContains('Reporte de ventas');
        $this->assertResponseContains('Reporte de artículos vendidos');
        $this->assertResponseContains('Reporte de compras');
        $this->assertResponseContains('name="desde"');
        $this->assertResponseContains('name="hasta"');
        $this->assertResponseContains('target="_blank"');
        $this->assertResponseContains('method="get"');
    }
}
