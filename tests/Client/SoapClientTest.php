<?php

declare(strict_types=1);

namespace GusApi\Tests\Client;

use GusApi\Client\SoapClient;
use PHPUnit\Framework\TestCase;

final class SoapClientTest extends TestCase
{
    public function testSocketTimeoutLimitsWaitForResponse(): void
    {
        // Connections are accepted by the system, but nothing ever answers.
        $server = stream_socket_server('tcp://127.0.0.1:0');
        self::assertIsResource($server);
        $iniTimeout = ini_get('default_socket_timeout');
        $soap = new SoapClient(null, [
            'location' => 'http://' . stream_socket_get_name($server, false),
            'uri' => 'test',
        ], 1);
        self::assertSame($iniTimeout, ini_get('default_socket_timeout'));

        // Without the client's own timeout the call fails after this many seconds.
        ini_set('default_socket_timeout', '3');
        $start = microtime(true);

        try {
            $soap->__soapCall('test', []);
            self::fail('Expected the call to time out.');
        } catch (\SoapFault $e) {
            self::assertSame('Error Fetching http headers', $e->getMessage());
            self::assertEqualsWithDelta(1, microtime(true) - $start, 0.9);
            self::assertSame('3', ini_get('default_socket_timeout'));
        } finally {
            ini_set('default_socket_timeout', (string) $iniTimeout);
            fclose($server);
        }
    }
}
