<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\CompraTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\CompraTable Test Case
 */
class CompraTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\CompraTable
     */
    protected $Compra;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.Compra',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Compra') ? [] : ['className' => CompraTable::class];
        $this->Compra = $this->getTableLocator()->get('Compra', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->Compra);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\CompraTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
