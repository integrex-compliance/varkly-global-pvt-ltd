<?php

function aitf_get_recaptcha_config()
{
    $path = __DIR__ . '/../config/recaptcha_config.php';
    $cfg = [];
    if (file_exists($path)) {
        $loaded = include $path;
        if (is_array($loaded)) {
            $cfg = $loaded;
        }
    }

    $defaults = [
        'site_key' => '',
        'secret_key' => '',
        'enabled' => false,
        'version' => 'v2_checkbox',
        'action' => 'submit',
        'minimum_score' => 0.5,
        'bypass_on_localhost' => false,
        'localhost_hosts' => ['localhost', '127.0.0.1', '::1'],
        'theme' => 'light',
        'use_test_keys_on_localhost' => false,
        'local_test_site_key' => '',
        'local_test_secret_key' => '',
        'local_test_version' => 'v2_checkbox'
    ];

    $cfg = array_merge($defaults, $cfg);

    $host = isset($_SERVER['HTTP_HOST']) ? (string)$_SERVER['HTTP_HOST'] : '';
    $host = preg_replace('/:\d+$/', '', $host);
    $isLocal = in_array($host, (array)$cfg['localhost_hosts'], true);

    if ($isLocal && !empty($cfg['use_test_keys_on_localhost'])) {
        $cfg['site_key'] = (string)$cfg['local_test_site_key'];
        $cfg['secret_key'] = (string)$cfg['local_test_secret_key'];
        $cfg['version'] = (string)$cfg['local_test_version'];
    }

    return $cfg;
}

function aitf_is_recaptcha_ready()
{
    $cfg = aitf_get_recaptcha_config();
    if (empty($cfg['enabled'])) {
        return false;
    }
    if (!in_array($cfg['version'], ['v2_checkbox', 'v3'], true)) {
        return false;
    }
    if (trim((string)$cfg['site_key']) === '' || trim((string)$cfg['secret_key']) === '') {
        return false;
    }
    return true;
}

function aitf_should_bypass_recaptcha()
{
    $cfg = aitf_get_recaptcha_config();
    if (empty($cfg['enabled'])) {
        return true;
    }
    if (empty($cfg['bypass_on_localhost'])) {
        return false;
    }
    $host = isset($_SERVER['HTTP_HOST']) ? (string)$_SERVER['HTTP_HOST'] : '';
    $host = preg_replace('/:\d+$/', '', $host);
    return in_array($host, (array)$cfg['localhost_hosts'], true);
}

function aitf_get_recaptcha_frontend_config()
{
    $cfg = aitf_get_recaptcha_config();
    return [
        'enabled' => !empty($cfg['enabled']),
        'version' => (string)$cfg['version'],
        'site_key' => (string)$cfg['site_key'],
        'action' => (string)$cfg['action'],
        'theme' => (string)$cfg['theme']
    ];
}

function aitf_verify_recaptcha($token, $remoteIp = '')
{
    $cfg = aitf_get_recaptcha_config();
    $result = [
        'success' => false,
        'error' => 'captcha_not_configured'
    ];

    if (empty($cfg['enabled'])) {
        return ['success' => true];
    }

    $token = is_string($token) ? trim($token) : '';
    if ($token === '') {
        return [
            'success' => false,
            'error' => 'captcha_missing'
        ];
    }

    $secret = trim((string)$cfg['secret_key']);
    if ($secret === '') {
        return $result;
    }

    $postFields = http_build_query([
        'secret' => $secret,
        'response' => $token,
        'remoteip' => is_string($remoteIp) ? $remoteIp : ''
    ]);

    $raw = '';
    if (function_exists('curl_init')) {
        $ch = curl_init('https://www.google.com/recaptcha/api/siteverify');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
        curl_setopt($ch, CURLOPT_TIMEOUT, 8);
        $raw = (string)curl_exec($ch);
        curl_close($ch);
    } else {
        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Content-type: application/x-www-form-urlencoded\r\n",
                'content' => $postFields,
                'timeout' => 8
            ]
        ]);
        $raw = (string)@file_get_contents('https://www.google.com/recaptcha/api/siteverify', false, $context);
    }

    $data = json_decode($raw, true);
    if (!is_array($data)) {
        return [
            'success' => false,
            'error' => 'captcha_verify_failed'
        ];
    }

    if (empty($data['success'])) {
        return [
            'success' => false,
            'error' => 'captcha_invalid'
        ];
    }

    if ($cfg['version'] === 'v3') {
        $score = isset($data['score']) ? (float)$data['score'] : 0.0;
        $action = isset($data['action']) ? (string)$data['action'] : '';
        $minScore = isset($cfg['minimum_score']) ? (float)$cfg['minimum_score'] : 0.5;
        $expectedAction = (string)$cfg['action'];

        if ($expectedAction !== '' && $action !== '' && $action !== $expectedAction) {
            return [
                'success' => false,
                'error' => 'captcha_action_mismatch'
            ];
        }
        if ($score < $minScore) {
            return [
                'success' => false,
                'error' => 'captcha_low_score'
            ];
        }
    }

    return ['success' => true];
}

