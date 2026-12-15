<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\DetalleVentaTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\DetalleVentaTable Test Case
 */
class DetalleVentaTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\DetalleVentaTable
     */
    protected $DetalleVenta;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.DetalleVenta',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('DetalleVenta') ? [] : ['className' => DetalleVentaTable::class];
        $this->DetalleVenta = $this->getTableLocator()->get('DetalleVenta', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->DetalleVenta);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\DetalleVentaTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
