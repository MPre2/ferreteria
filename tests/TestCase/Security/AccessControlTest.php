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
}
