<?php
declare(strict_types=1);

namespace BcTurnstile\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * TurnstileConfigs Model
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class TurnstileConfigsTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('turnstile_configs');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
        $this->addBehavior('BaserCore.BcKeyValue');
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        return $validator;
    }

    /**
     * Validation Key Value
     *
     * @param Validator $validator
     * @return Validator
     */
    public function validationKeyValue(Validator $validator): Validator
    {
        return $validator;
    }
}
