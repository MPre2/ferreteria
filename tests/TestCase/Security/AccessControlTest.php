<?php
declare(strict_types=1);

namespace App\Test\TestCase\Security;

use App\Security\AccessControl;
use Cake\TestSuite\TestCase;

class AccessControlTest extends TestCase
{
    public function testReportAccessIsLimitedToAdminAndSeller(): void
    {
        $this->assertTrue(AccessControl::canAccess(AccessControl::ROLE_ADMIN, 'Reporte', 'index'));
        $this->assertTrue(AccessControl::canAccess(AccessControl::ROLE_ADMIN, 'Reporte', 'generar'));
        $this->assertTrue(AccessControl::canAccess(AccessControl::ROLE_VENDEDOR, 'Reporte', 'index'));
        $this->assertTrue(AccessControl::canAccess(AccessControl::ROLE_VENDEDOR, 'Reporte', 'generar'));
        $this->assertFalse(AccessControl::canAccess(AccessControl::ROLE_DEPOSITO, 'Reporte', 'index'));
        $this->assertFalse(AccessControl::canAccess(null, 'Reporte', 'generar'));
    }

    public function testModuleMatrixIncludesReportAccessByRole(): void
    {
        $modules = array_column(AccessControl::MODULE_SUMMARY, null, 'controller');

        $this->assertSame(
            'Arqueo por rango y reportes de ventas, artículos y compras',
            $modules['Reporte']['admin'],
        );
        $this->assertSame('Arqueo del día en curso', $modules['Reporte']['vendedor']);
        $this->assertSame('Sin acceso', $modules['Reporte']['deposito']);
        $this->assertSame('Sin acceso', $modules['Reporte']['rrhh']);
    }
}
