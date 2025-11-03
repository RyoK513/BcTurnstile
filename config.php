<?php

return [
    'type' => 'Plugin',
    'title' => __d('baser_core', 'Cloudflare Turnstile導入'),
    'description' => __d('baser_core', 'メールフォームに簡単にCloudflare Turnstileを導入できるプラグインです。'),
    'author' => 'Ryo',
    'url' => 'https://www.ryoblog.net',
    'adminLink' => [
        'plugin' => 'BcTurnstile',
        'controller' => 'Turnstile',
        'action' => 'config',
    ],
];
