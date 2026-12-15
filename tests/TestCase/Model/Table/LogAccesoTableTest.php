<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\LogAccesoTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\LogAccesoTable Test Case
 */
class LogAccesoTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\LogAccesoTable
     */
    protected $LogAcceso;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.LogAcceso',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('LogAcceso') ? [] : ['className' => LogAccesoTable::class];
        $this->LogAcceso = $this->getTableLocator()->get('LogAcceso', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->LogAcceso);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\LogAccesoTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
