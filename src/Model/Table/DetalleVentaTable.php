<?php

declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Modelo DetalleVenta.
 *
 * @method \App\Model\Entity\DetalleVentum newEmptyEntity()
 * @method \App\Model\Entity\DetalleVentum newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\DetalleVentum> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\DetalleVentum get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\DetalleVentum findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\DetalleVentum patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\DetalleVentum> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\DetalleVentum|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\DetalleVentum saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\DetalleVentum>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DetalleVentum>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\DetalleVentum>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DetalleVentum> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\DetalleVentum>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DetalleVentum>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\DetalleVentum>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DetalleVentum> deleteManyOrFail(iterable $entities, array $options = [])
 */
class DetalleVentaTable extends Table
{
    /**
     * Inicialización de la tabla.
     *
     * @param array<string, mixed> $config Configuración de la tabla.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('detalle_venta');
        $this->setPrimaryKey('id_detalle_venta');
        $this->belongsTo('Venta', ['foreignKey' => 'id_venta']);
        $this->belongsTo('Producto', ['foreignKey' => 'id_producto']);
    }

    /**
     * Reglas de validación por defecto.
     *
     * @param \Cake\Validation\Validator $validator Instancia del validador.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('id_venta')
            ->requirePresence('id_venta', 'create')
            ->notEmptyString('id_venta');

        $validator
            ->integer('id_producto')
            ->requirePresence('id_producto', 'create')
            ->notEmptyString('id_producto');

        $validator
            ->integer('cantidad')
            ->requirePresence('cantidad', 'create')
            ->notEmptyString('cantidad');

        $validator
            ->decimal('precio_unitario')
            ->requirePresence('precio_unitario', 'create')
            ->notEmptyString('precio_unitario');

        $validator
            ->decimal('subtotal')
            ->requirePresence('subtotal', 'create')
            ->notEmptyString('subtotal');

        return $validator;
    }
}
