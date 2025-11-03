<?php

declare(strict_types=1);

namespace BcTurnstile\Model\Entity;

use Cake\ORM\Entity;

/**
 * TurnstileConfig Entity
 *
 * @property int $id
 * @property string $name
 * @property string|null $value
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 */
class TurnstileConfig extends Entity
{
    /**
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        '*' => true,
        'id' => false
    ];
}
