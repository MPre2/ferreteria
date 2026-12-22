<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class AddSaleReferenceAndPurchaseRequests extends BaseMigration
{
    /**
     * Agrega referencias internas a ventas y la tabla de solicitudes de compra.
     *
     * @return void
     */
    public function change(): void
    {
        $this->table('venta')
            ->addColumn('referencia_interna', 'string', ['limit' => 20, 'null' => true])
            ->addIndex(['referencia_interna'], ['unique' => true])
            ->update();

        $this->table('solicitud_compra', ['id' => 'id_solicitud_compra'])
            ->addColumn('id_producto', 'integer')
            ->addColumn('id_venta', 'integer', ['null' => true])
            ->addColumn('fecha_hora', 'datetime')
            ->addColumn('stock_actual', 'integer')
            ->addColumn('stock_minimo', 'integer')
            ->addColumn('cantidad_solicitada', 'integer', ['null' => true])
            ->addColumn('estado', 'string', ['limit' => 20, 'default' => 'PENDIENTE'])
            ->addIndex(['id_producto', 'estado'])
            ->addForeignKey('id_producto', 'producto', 'id_producto', ['delete' => 'RESTRICT'])
            ->addForeignKey('id_venta', 'venta', 'id_venta', ['delete' => 'SET_NULL'])
            ->create();
    }
}
