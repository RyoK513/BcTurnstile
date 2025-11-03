<?php

namespace BcTurnstile\Controller\Admin;

use Cake\ORM\TableRegistry;

/**
 * TurnstileController
 *
 * @property  TurnstileConfigsTable $TurnstileConfigs
 */
class TurnstileController extends \BaserCore\Controller\Admin\BcAdminAppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->TurnstileConfigs = TableRegistry::getTableLocator()->get('BcTurnstile.TurnstileConfigs');
    }

    public function config()
    {
        if ($this->request->is(['post', 'put'])) {
            $entity = $this->TurnstileConfigs->newEntity($this->request->getData());
            $arrayEntity = $entity->toArray();

            if (isset($arrayEntity['target_form'])) {
                $arrayEntity['target_form'] = implode(',', $arrayEntity['target_form']);
            }

            $result = $this->TurnstileConfigs->saveKeyValue($arrayEntity);
            if ($result) {
                $this->BcMessage->setSuccess(__d('baser_core', '設定を保存しました。'));
                return $this->redirect(['action' => 'config']);
            } else {
                $this->BcMessage->setError(__d('baser_core', '設定の保存に失敗しました。入力内容を確認してください。'));
            }
        }

        $bcTurnstileConfigs = $this->TurnstileConfigs->newEntity($this->TurnstileConfigs->getKeyValue());

        $this->set('BcTurnstileConfigs', $bcTurnstileConfigs);
    }
}
