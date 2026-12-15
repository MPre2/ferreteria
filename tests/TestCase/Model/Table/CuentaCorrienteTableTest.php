<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\CuentaCorrienteTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\CuentaCorrienteTable Test Case
 */
class CuentaCorrienteTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\CuentaCorrienteTable
     */
    protected $CuentaCorriente;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.CuentaCorriente',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('CuentaCorriente') ? [] : ['className' => CuentaCorrienteTable::class];
        $this->CuentaCorriente = $this->getTableLocator()->get('CuentaCorriente', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->CuentaCorriente);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\CuentaCorrienteTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
