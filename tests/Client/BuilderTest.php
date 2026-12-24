<?php

declare(strict_types=1);

namespace GusApi\Tests\Client;

use GusApi\Client\Builder;
use GusApi\Client\GusApiClient;
use GusApi\Client\SoapClient;
use GusApi\Context\Context;
use GusApi\Exception\InvalidEnvironmentNameException;
use GusApi\Type\Request\GetValue;
use GusApi\Type\Response\LoginResponse;
use PHPUnit\Framework\TestCase;

final class BuilderTest extends TestCase
{
    public function testBuildWithInvalidEnvironmentName(): void
    {
        $builder = new Builder('random');
        $this->expectException(InvalidEnvironmentNameException::class);
        $builder->build();
    }

    public function testBuildWithApiClient(): void
    {
        $options = [
            'soap_version' => \SOAP_1_1,
        ];
        $client = new GusApiClient(
            new SoapClient(__DIR__ . '/../UslugaBIRzewnPubl.xsd', $options),
            'Location',
            new Context()
        );
        $builder = new Builder('dev', $client);

        $this->assertSame($client, $builder->build());
    }

    public function testBuildMergesSoapOptions(): void
    {
        $context = stream_context_create(['ssl' => ['verify_depth' => 3]]);
        $soap = self::build([
            'trace' => false,
            'stream_context' => $context,
            'classmap' => ['Custom' => \stdClass::class, 'ZalogujResponse' => \stdClass::class],
        ])->getSoapClient();

        self::assertFalse(self::getOption($soap, 'trace'));
        self::assertSame(\SOAP_1_2, self::getOption($soap, '_soap_version'));

        $classMap = self::getOption($soap, '_classmap');
        self::assertIsArray($classMap);
        self::assertSame(\stdClass::class, $classMap['Custom']);
        self::assertSame(LoginResponse::class, $classMap['ZalogujResponse']);

        $usedContext = self::getOption($soap, '_stream_context');
        self::assertIsResource($usedContext);
        self::assertSame(['verify_depth' => 3], stream_context_get_options($usedContext)['ssl']);
    }

    public function testClientWithSoapOptionsSendsSessionIdAndTimesOut(): void
    {
        $server = stream_socket_server('tcp://127.0.0.1:0');
        self::assertIsResource($server);
        $client = self::build(['stream_context' => stream_context_create()], 1);
        self::setLocation($client, (string) stream_socket_get_name($server, false));
        $iniTimeout = ini_set('default_socket_timeout', '3');
        $start = microtime(true);

        try {
            $client->getValue(new GetValue('StatusSesji'), 'session123');
            self::fail('Expected the call to time out.');
        } catch (\SoapFault) {
            self::assertEqualsWithDelta(1, microtime(true) - $start, 0.9);
        } finally {
            ini_set('default_socket_timeout', $iniTimeout);
        }

        $connection = stream_socket_accept($server, 1);
        self::assertIsResource($connection);
        self::assertStringContainsString("\r\nsid: session123\r\n", (string) fread($connection, 8192));
    }

    /**
     * Builds a client from the local WSDL. The cache is off, so the copy isn't stored under the real URL.
     *
     * @param array{stream_context?: resource, classmap?: array<string, class-string>, ...} $soapOptions
     */
    private static function build(array $soapOptions, ?int $socketTimeout = null): GusApiClient
    {
        $cache = ini_set('soap.wsdl_cache_enabled', '0');
        stream_wrapper_unregister('https');
        stream_wrapper_register('https', LocalWsdlStreamWrapper::class);

        try {
            return (new Builder('dev', null, $soapOptions, $socketTimeout))->build();
        } finally {
            stream_wrapper_restore('https');
            ini_set('soap.wsdl_cache_enabled', $cache);
        }
    }

    private static function getOption(\SoapClient $soap, string $name): mixed
    {
        return (new \ReflectionProperty(\SoapClient::class, $name))->getValue($soap);
    }

    private static function setLocation(GusApiClient $client, string $address): void
    {
        (new \ReflectionProperty(GusApiClient::class, 'location'))->setValue($client, 'http://' . $address);
    }
}
