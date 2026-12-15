<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\DetalleCompraTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\DetalleCompraTable Test Case
 */
class DetalleCompraTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\DetalleCompraTable
     */
    protected $DetalleCompra;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.DetalleCompra',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('DetalleCompra') ? [] : ['className' => DetalleCompraTable::class];
        $this->DetalleCompra = $this->getTableLocator()->get('DetalleCompra', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->DetalleCompra);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\DetalleCompraTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
