<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class AddDepositoAndRrhhRoles extends BaseMigration
{
    /**
     * Amplía el ENUM de usuario.rol con DEPOSITO y RRHH en MySQL.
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
     * Revierte el ENUM de usuario.rol a ADMIN y VENDEDOR en MySQL.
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
