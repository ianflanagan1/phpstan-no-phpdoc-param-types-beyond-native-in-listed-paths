<?php

declare(strict_types=1);

// PHPStan's tests run with the phar as the working directory, so this config names the
// fixtures' directory by its absolute path
return [
    'parameters' => [
        'noPhpdocParamTypesBeyondNativeInDrivingAdapters' => [
            'paths' => [__DIR__ . '/data/http'],
        ],
    ],
];
