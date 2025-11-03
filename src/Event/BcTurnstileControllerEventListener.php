<?php

namespace BcTurnstile\Event;

use Cake\ORM\TableRegistry;
use Cake\Event\Event;

class BcTurnstileControllerEventListener extends \BaserCore\Event\BcControllerEventListener
{
    /**
     * 登録イベント
     *
     * @var array
     */
    public $events = [
        'initialize',
    ];

    /**
     * initialize イベント
     *
     * @param Event $event
     * @return void
     */
    public function initialize(Event $event)
    {
        $controller = $event->getSubject();

        $data = $controller->getRequest()->getData();

        if (!array_key_exists('cf-turnstile-response', $data)) {
            return;
        }

        $TurnstileConfigs = TableRegistry::getTableLocator()->get('BcTurnstile.TurnstileConfigs');
        $config = $TurnstileConfigs->getKeyValue();

        $turnstileToken = $controller->getRequest()->getData('cf-turnstile-response');
        $secretKey = $config['secret_key'];
        $url = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';

        $http = new \Cake\Http\Client();
        $response = $http->post($url, [
            'secret' => $secretKey,
            'response' => $turnstileToken
        ]);

        $result = $response->getJson();

        if (!empty($result['success']) && $result['success'] === true) {
            return;
        }

        $controller->Flash->error('Turnstileの認証に失敗しました、もう一度お試しください。');
        return $controller->redirect($controller->getRequest()->referer());
    }
}
