<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * SolicitudCompra Model
 *
 * @method \App\Model\Entity\SolicitudCompra newEmptyEntity()
 * @method \App\Model\Entity\SolicitudCompra newEntity(array $data, array $options = [])
 */
class SolicitudCompraTable extends Table
{
    /**
     * Configure table and associations.
     *
     * @param array<string, mixed> $config Table configuration.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('solicitud_compra');
        $this->setPrimaryKey('id_solicitud_compra');
        $this->belongsTo('Producto', ['foreignKey' => 'id_producto']);
        $this->belongsTo('Venta', ['foreignKey' => 'id_venta']);
    }

    /**
     * Validate editable request fields.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('cantidad_solicitada')
            ->greaterThan('cantidad_solicitada', 0)
            ->allowEmptyString('cantidad_solicitada');

        $validator
            ->scalar('estado')
            ->inList('estado', ['PENDIENTE', 'ATENDIDA'])
            ->requirePresence('estado', 'create')
            ->notEmptyString('estado');

        return $validator;
    }
}
