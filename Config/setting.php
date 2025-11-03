<?php

return [
    'BcApp' => [
        'adminNavigation' => [
            'Plugins' => [
                'menus' => [
                    'BcTurnstile' => [
                        'title' => __d('baser', 'Cloudflare Turnstile設定'),
                        'url' => [
                            'admin' => true,
                            'plugin' => 'BcTurnstile',
                            'controller' => 'Turnstile',
                            'action' => 'config',
                        ],
                    ],
                ],
            ],
        ],
    ],
];
