<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class AddDepositoAndRrhhRoles extends BaseMigration
{
    /**
     * Extends usuario.rol ENUM with DEPOSITO and RRHH on MySQL.
     */
    public function up(): void
    {
        if ($this->getAdapter()->getAdapterType() === 'mysql') {
            $this->execute(
                "ALTER TABLE usuario MODIFY rol ENUM('ADMIN', 'VENDEDOR', 'DEPOSITO', 'RRHH') NOT NULL",
            );
        }
    }

    /**
     * Reverts usuario.rol ENUM back to ADMIN and VENDEDOR on MySQL.
     */
    public function down(): void
    {
        if ($this->getAdapter()->getAdapterType() === 'mysql') {
            $this->execute(
                "ALTER TABLE usuario MODIFY rol ENUM('ADMIN', 'VENDEDOR') NOT NULL",
            );
        }
    }
}
