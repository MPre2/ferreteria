<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Modelo Compra.
 *
 * @method \App\Model\Entity\Compra newEmptyEntity()
 * @method \App\Model\Entity\Compra newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Compra> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Compra get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Compra findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Compra patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Compra> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Compra|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Compra saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Compra>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Compra>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Compra>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Compra> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Compra>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Compra>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Compra>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Compra> deleteManyOrFail(iterable $entities, array $options = [])
 */
class CompraTable extends Table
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

        $this->setTable('compra');
        $this->setDisplayField('numero_remito');
        $this->setPrimaryKey('id_compra');
        $this->belongsTo('Proveedor', [
            'foreignKey' => 'id_proveedor',
            'joinType' => 'INNER',
            ]);

        $this->hasMany('DetalleCompra', [
            'foreignKey' => 'id_compra',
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
            ->integer('id_proveedor')
            ->requirePresence('id_proveedor', 'create')
            ->notEmptyString('id_proveedor');

        $validator
            ->scalar('numero_remito')
            ->maxLength('numero_remito', 20)
            ->requirePresence('numero_remito', 'create')
            ->notEmptyString('numero_remito');

        $validator
            ->dateTime('fecha_emision')
            ->requirePresence('fecha_emision', 'create')
            ->notEmptyDateTime('fecha_emision');

        $validator
            ->decimal('monto_total')
            ->requirePresence('monto_total', 'create')
            ->notEmptyString('monto_total');

        return $validator;
    }
}
