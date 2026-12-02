<?php

declare(strict_types=1);

use Larafony\Framework\Config\Environment\EnvReader;

return [
    // Debug mode: detailed error pages, no route cache. Keep it off in production.
    'debug' => EnvReader::read('APP_DEBUG', 'false') === 'true',
    // Encryption key for cookies and sessions - generate with: php bin/larafony key:generate
    'key' => EnvReader::read('APP_KEY'),
];
