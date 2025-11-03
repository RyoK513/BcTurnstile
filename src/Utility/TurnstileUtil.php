<?php

namespace BcTurnstile\Utility;

use Cake\ORM\TableRegistry;

/**
 * Class TurnstileUtil
 */
class TurnstileUtil
{

    /**
     * 公開中のフォームを取得する
     * @return mixed|string
     */
    public static function getPublishForm()
    {
        $contentsTable = TableRegistry::getTableLocator()->get('BaserCore.Contents');
        $conditions = [
            'Contents.status' => 1,
            'Contents.type' => 'MailContent',
        ];
        $content = $contentsTable->find()->where($conditions)->all()->toArray();
        if ($content) {
            return array_column($content, 'title', 'entity_id');
        }
        return '';
    }
}
