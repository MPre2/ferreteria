<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Modelo Proveedor.
 *
 * @method \App\Model\Entity\Proveedor newEmptyEntity()
 * @method \App\Model\Entity\Proveedor newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Proveedor> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Proveedor get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Proveedor findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Proveedor patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Proveedor> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Proveedor|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Proveedor saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Proveedor>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Proveedor>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Proveedor>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Proveedor> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Proveedor>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Proveedor>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Proveedor>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Proveedor> deleteManyOrFail(iterable $entities, array $options = [])
 */
class ProveedorTable extends Table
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

        $this->setTable('proveedor');
        $this->setDisplayField('razon_social');
        $this->setPrimaryKey('id_proveedor');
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
            ->scalar('razon_social')
            ->maxLength('razon_social', 100)
            ->requirePresence('razon_social', 'create')
            ->notEmptyString('razon_social');

        $validator
            ->scalar('cuit')
            ->maxLength('cuit', 13)
            ->requirePresence('cuit', 'create')
            ->notEmptyString('cuit');

        $validator
            ->scalar('telefono')
            ->maxLength('telefono', 20)
            ->allowEmptyString('telefono');

        return $validator;
    }
}
