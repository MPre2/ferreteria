<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Modelo DetalleCompra.
 *
 * @method \App\Model\Entity\DetalleCompra newEmptyEntity()
 * @method \App\Model\Entity\DetalleCompra newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\DetalleCompra> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\DetalleCompra get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\DetalleCompra findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\DetalleCompra patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\DetalleCompra> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\DetalleCompra|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\DetalleCompra saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\DetalleCompra>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DetalleCompra>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\DetalleCompra>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DetalleCompra> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\DetalleCompra>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DetalleCompra>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\DetalleCompra>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DetalleCompra> deleteManyOrFail(iterable $entities, array $options = [])
 */
class DetalleCompraTable extends Table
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

        $this->setTable('detalle_compra');
        $this->setPrimaryKey('id_detalle_compra'); // Clave primaria de la tabla

        $this->belongsTo('Compra', [
            'foreignKey' => 'id_compra',
            'joinType' => 'INNER',
        ]);

        $this->belongsTo('Producto', [
            'foreignKey' => 'id_producto',
            'joinType' => 'LEFT',
        ]);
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
            ->integer('id_compra')
            ->requirePresence('id_compra', 'create')
            ->notEmptyString('id_compra');

        $validator
            ->integer('id_producto')
            ->requirePresence('id_producto', 'create')
            ->notEmptyString('id_producto');

        $validator
            ->integer('cantidad')
            ->requirePresence('cantidad', 'create')
            ->notEmptyString('cantidad');

        $validator
            ->decimal('precio_costo_unitario')
            ->requirePresence('precio_costo_unitario', 'create')
            ->notEmptyString('precio_costo_unitario');

        $validator
            ->decimal('subtotal')
            ->requirePresence('subtotal', 'create')
            ->notEmptyString('subtotal');

        return $validator;
    }
}
