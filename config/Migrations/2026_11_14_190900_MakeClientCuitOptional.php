<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class MakeClientCuitOptional extends BaseMigration
{
    /**
     * Permite valores nulos en la columna cuit_cuil del cliente.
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
