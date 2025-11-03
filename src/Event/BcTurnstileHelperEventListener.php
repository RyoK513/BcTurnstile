<?php

namespace BcTurnstile\Event;

use BaserCore\Utility\BcUtil;
use Cake\ORM\TableRegistry;
use Cake\Event\Event;

class BcTurnstileHelperEventListener extends \BaserCore\Event\BcHelperEventListener
{
    /**
     * 登録イベント
     *
     * @var array
     */
    public $events = [
        'Form.beforeEnd',
        'Form.afterEnd',
    ];

    /**
     * 処理対象とするコントローラー
     *
     * @var array
     */
    private $targetController = [
        'Mail',
    ];

    /**
     * 処理対象とするアクション
     *
     * @var array
     */
    private $targetAction = [
        'index',
        'submit',
    ];

    /**
     * Form.beforeEnd イベント
     * フォーム終了前にTurnstileのフィールドをunlock
     *
     * @param Event $event
     * @return void
     */
    public function formBeforeEnd(Event $event)
    {
        // コントローラー、アクションのチェック
        $helper = $event->getSubject();
        if (!in_array($helper->getRequest()->getParam('controller'), $this->targetController)) return;
        if (!in_array($helper->getRequest()->getParam('action'), $this->targetAction)) return;

        // DB設定を取得
        $TurnstileConfigs = TableRegistry::getTableLocator()->get('BcTurnstile.TurnstileConfigs');
        $config = $TurnstileConfigs->getKeyValue();


        $helper->BcBaser->unlockMailFormField('cf-turnstile-response');
    }

    /**
     * Form.afterEnd イベント
     * フォーム終了後にTurnstileウィジェットを挿入
     *
     * @param Event $event
     * @return void
     */
    public function formAfterEnd(Event $event)
    {

        $helper = $event->getSubject();
        if (!in_array($helper->getRequest()->getParam('controller'), $this->targetController)) return;
        if (!in_array($helper->getRequest()->getParam('action'), $this->targetAction)) return;

        $TurnstileConfigs = TableRegistry::getTableLocator()->get('BcTurnstile.TurnstileConfigs');
        $config = $TurnstileConfigs->getKeyValue();


        // サイトキーを文字列として取得
        $siteKey = $config['site_key'] ?? '';

        $formHtml = $event->getData('out');

        $turnstileElement = $helper->BcBaser->element('BcTurnstile.turnstile', [
            'siteKey' => $siteKey,
        ]);

        // </form> の直前に差し込む
        $formHtml = str_replace('</form>', $turnstileElement . '</form>', $formHtml);

        $event->setData('out', $formHtml);
    }
}
