<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Modelo SolicitudCompra.
 *
 * @method \App\Model\Entity\SolicitudCompra newEmptyEntity()
 * @method \App\Model\Entity\SolicitudCompra newEntity(array $data, array $options = [])
 */
class SolicitudCompraTable extends Table
{
    /**
     * Configura la tabla y sus asociaciones.
     *
     * @param array<string, mixed> $config Configuración de la tabla.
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
     * Valida los campos editables de una solicitud.
     *
     * @param \Cake\Validation\Validator $validator Instancia del validador.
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
