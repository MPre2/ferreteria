<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class MakeClientCuitOptional extends BaseMigration
{
    /**
     * Make the customer CUIT/CUIL column nullable.
     *
     * @return void
     */
    public function change(): void
    {
        $this->table('cliente')
            ->changeColumn('cuit_cuil', 'string', ['limit' => 13, 'null' => true])
            ->update();
    }
}
