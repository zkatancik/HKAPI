<?php

error_reporting(E_ALL & ~E_DEPRECATED);

spl_autoload_register(function ($class) {
    $prefix = 'HKAPI\\';
    if (strpos($class, $prefix) !== 0) {
        return;
    }

    $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
    require __DIR__ . '/../lib/' . $relative . '.php';
});

$fixtures = [
    ['action' => 'volumeUp', 'command' => 'volume-up', 'zone' => 'Main Zone', 'param' => null],
    ['action' => 'volumeDown', 'command' => 'volume-down', 'zone' => 'Main Zone', 'param' => null],
    ['action' => 'selectSource', 'command' => 'source-selection', 'zone' => 'Main Zone', 'param' => 'Disc'],
    ['action' => 'on', 'command' => 'power-on', 'zone' => 'Main Zone', 'param' => null],
    ['action' => 'heartAlive', 'command' => 'heart-alive', 'zone' => 'Main Zone', 'param' => null],
];

$apiClass = new ReflectionClass(\HKAPI\API::class);
$api = $apiClass->newInstanceWithoutConstructor();
$device = new \HKAPI\Devices\AVR();

$output = array_map(function ($fixture) use ($api, $device) {
    $body = $api->generateRequest(
        $fixture['command'],
        $fixture['zone'],
        $fixture['param'],
        $device->getTemplate()
    );

    return [
        'action' => $fixture['action'],
        'zone' => $fixture['zone'],
        'param' => $fixture['param'],
        'body' => $body,
        'payload' => sprintf(
            "%s\r\nContent-Length: %d\r\n\r\n%s",
            $device->getHeader(),
            strlen($body),
            $body
        ),
    ];
}, $fixtures);

echo json_encode($output, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL;
