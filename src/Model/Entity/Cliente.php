<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Cliente Entity
 *
 * @property int $id_cliente
 * @property string $razon_social
 * @property string|null $cuit_cuil
 * @property string|null $limite_credito
 * @property bool|null $estado
 */
class Cliente extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'razon_social' => true,
        'cuit_cuil' => true,
        'limite_credito' => true,
        'estado' => true,
    ];
}
