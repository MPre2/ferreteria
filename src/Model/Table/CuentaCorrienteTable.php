<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Modelo CuentaCorriente.
 *
 * @method \App\Model\Entity\CuentaCorriente newEmptyEntity()
 * @method \App\Model\Entity\CuentaCorriente newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\CuentaCorriente> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\CuentaCorriente get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\CuentaCorriente findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\CuentaCorriente patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\CuentaCorriente> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\CuentaCorriente|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\CuentaCorriente saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\CuentaCorriente>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\CuentaCorriente>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\CuentaCorriente>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\CuentaCorriente> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\CuentaCorriente>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\CuentaCorriente>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\CuentaCorriente>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\CuentaCorriente> deleteManyOrFail(iterable $entities, array $options = [])
 */
class CuentaCorrienteTable extends Table
{
    /**
     * Inicialización de la tabla.
     *
     * @param array<string, mixed> $config Configuración de la tabla.
     * @return void
     */
    // src/Model/Table/CuentaCorrienteTable.php
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('cuenta_corriente');
        $this->setDisplayField('id_movimiento_cc');
        $this->setPrimaryKey('id_movimiento_cc');

        $this->belongsTo('Cliente', [
            'foreignKey' => 'id_cliente',
            'joinType' => 'INNER',
        ]);

        $this->belongsTo('Venta', [
            'foreignKey' => 'id_venta',
            'bindingKey' => 'id_venta',
            'propertyName' => 'venta',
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
            ->integer('id_cliente')
            ->requirePresence('id_cliente', 'create')
            ->notEmptyString('id_cliente');

        $validator
            ->dateTime('fecha_hora')
            ->requirePresence('fecha_hora', 'create')
            ->notEmptyDateTime('fecha_hora');

        $validator
            ->scalar('tipo_movimiento')
            ->requirePresence('tipo_movimiento', 'create')
            ->notEmptyString('tipo_movimiento');

        $validator
            ->decimal('monto')
            ->requirePresence('monto', 'create')
            ->notEmptyString('monto');

        $validator
            ->decimal('saldo_resultante')
            ->requirePresence('saldo_resultante', 'create')
            ->notEmptyString('saldo_resultante');

        $validator
            ->integer('id_venta')
            ->allowEmptyString('id_venta');

        return $validator;
    }
}
