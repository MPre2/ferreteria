<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Modelo Venta.
 *
 * @method \App\Model\Entity\Ventum newEmptyEntity()
 * @method \App\Model\Entity\Ventum newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Ventum> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Ventum get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Ventum findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Ventum patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Ventum> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Ventum|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Ventum saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Ventum>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Ventum>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Ventum>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Ventum> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Ventum>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Ventum>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Ventum>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Ventum> deleteManyOrFail(iterable $entities, array $options = [])
 */
class VentaTable extends Table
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

        // Indicamos el nombre exacto de la tabla en la BD en minúscula
        $this->setTable('venta');
        $this->setDisplayField('numero_factura');
        $this->setPrimaryKey('id_venta');

        // Relación con cliente (nombre de la asociación en minúscula y apuntando al alias/tabla correcto)
        $this->belongsTo('Cliente', [
            'foreignKey' => 'id_cliente',
            'joinType' => 'LEFT',
        ]);

        // Relación con detalle_venta
        $this->hasMany('DetalleVenta', [
            'foreignKey' => 'id_venta',
            'dependent' => true,
            'cascadeCallbacks' => true,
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
            ->scalar('numero_factura')
            ->maxLength('numero_factura', 20)
            ->requirePresence('numero_factura', 'create')
            ->notEmptyString('numero_factura');

        $validator
            ->dateTime('fecha_hora')
            ->requirePresence('fecha_hora', 'create')
            ->notEmptyDateTime('fecha_hora');

        $validator
            ->integer('id_cliente')
            ->allowEmptyString('id_cliente');

        $validator
            ->scalar('forma_pago')
            ->maxLength('forma_pago', 20)
            ->requirePresence('forma_pago', 'create')
            ->notEmptyString('forma_pago');

        $validator
            ->decimal('monto_total')
            ->requirePresence('monto_total', 'create')
            ->notEmptyString('monto_total');

        $validator
            ->scalar('cae_afip')
            ->maxLength('cae_afip', 14)
            ->allowEmptyString('cae_afip');

        $validator
            ->scalar('referencia_interna')
            ->maxLength('referencia_interna', 20)
            ->allowEmptyString('referencia_interna');

        return $validator;
    }
}
