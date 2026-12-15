<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * LogAcceso Entity
 *
 * @property int $id_log
 * @property int $id_usuario
 * @property \Cake\I18n\DateTime $fecha_hora
 * @property string $accion
 */
class LogAcceso extends Entity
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
        'id_usuario' => true,
        'fecha_hora' => true,
        'accion' => true,
    ];
}
