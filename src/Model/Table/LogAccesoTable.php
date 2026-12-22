<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Modelo LogAcceso.
 *
 * @method \App\Model\Entity\LogAcceso newEmptyEntity()
 * @method \App\Model\Entity\LogAcceso newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\LogAcceso> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\LogAcceso get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\LogAcceso findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\LogAcceso patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\LogAcceso> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\LogAcceso|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\LogAcceso saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\LogAcceso>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\LogAcceso>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\LogAcceso>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\LogAcceso> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\LogAcceso>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\LogAcceso>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\LogAcceso>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\LogAcceso> deleteManyOrFail(iterable $entities, array $options = [])
 */
class LogAccesoTable extends Table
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

        $this->setTable('log_acceso');
        $this->setDisplayField('accion');
        $this->setPrimaryKey('id_log');

        $this->belongsTo('Usuario', [
            'foreignKey' => 'id_usuario',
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
            ->integer('id_usuario')
            ->requirePresence('id_usuario', 'create')
            ->notEmptyString('id_usuario');

        $validator
            ->dateTime('fecha_hora')
            ->requirePresence('fecha_hora', 'create')
            ->notEmptyDateTime('fecha_hora');

        $validator
            ->scalar('accion')
            ->maxLength('accion', 100)
            ->requirePresence('accion', 'create')
            ->notEmptyString('accion');

        return $validator;
    }
}
