<?php
declare(strict_types=1);

function check_server_requirements(): array
{
    $root = dirname(__DIR__);
    $checks = [
        [
            'label'    => 'PHP Version 8.1 or higher (Current: ' . PHP_VERSION . ')',
            'passed'   => version_compare(PHP_VERSION, '8.1.0', '>='),
            'required' => true,
        ],
        [
            'label'    => 'PDO Extension',
            'passed'   => extension_loaded('pdo'),
            'required' => true,
        ],
        [
            'label'    => 'PDO MySQL Driver (pdo_mysql)',
            'passed'   => extension_loaded('pdo_mysql'),
            'required' => true,
        ],
        [
            'label'    => 'Fileinfo Extension (Secure Upload MIME validation)',
            'passed'   => extension_loaded('fileinfo'),
            'required' => true,
        ],
        [
            'label'    => 'Multibyte String Extension (mbstring for English & Hindi)',
            'passed'   => extension_loaded('mbstring'),
            'required' => true,
        ],
        [
            'label'    => 'GD Image Extension (Optional – WebP auto-optimization)',
            'passed'   => extension_loaded('gd'),
            'required' => false,
        ],
        [
            'label'    => 'Required PHP Functions (password_hash, random_bytes, json_encode)',
            'passed'   => function_exists('password_hash') && function_exists('random_bytes') && function_exists('json_encode'),
            'required' => true,
        ],
        [
            'label'    => 'Writable config/ directory',
            'passed'   => is_writable($root . '/config'),
            'required' => true,
        ],
        [
            'label'    => 'Writable uploads/ directory',
            'passed'   => is_writable($root . '/uploads'),
            'required' => true,
        ],
        [
            'label'    => 'Writable cache/ and logs/ directories',
            'passed'   => is_writable($root . '/cache') && is_writable($root . '/logs'),
            'required' => true,
        ],
    ];

    $allRequiredPassed = true;
    foreach ($checks as $c) {
        if ($c['required'] && !$c['passed']) {
            $allRequiredPassed = false;
        }
    }
    return ['checks' => $checks, 'ok' => $allRequiredPassed];
}
