<?php

declare(strict_types=1);

namespace GusApi\Tests\Type\Response;

use GusApi\Type\Response\GetBulkReportResponseRaw;
use GusApi\Type\Response\GetFullReportResponseRaw;
use GusApi\Type\Response\GetValueResponse;
use GusApi\Type\Response\LoginResponse;
use GusApi\Type\Response\LogoutResponse;
use GusApi\Type\Response\SearchResponseRaw;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class AbsentResultTest extends TestCase
{
    private const PUBLIC_NAMESPACE = 'http://CIS/BIR/PUBL/2014/07';

    /**
     * @param class-string $class
     */
    #[DataProvider('responseProvider')]
    public function testMissingResultIsEmpty(string $operation, string $class, string $result, string|bool $expected, string $namespace = self::PUBLIC_NAMESPACE): void
    {
        self::assertResult($expected, $result, $this->decode($operation, $class, $namespace, ''));
    }

    /**
     * @param class-string $class
     */
    #[DataProvider('responseProvider')]
    public function testNilResultIsEmpty(string $operation, string $class, string $result, string|bool $expected, string $namespace = self::PUBLIC_NAMESPACE): void
    {
        $nil = sprintf('<%s xsi:nil="true"/>', $result);

        self::assertResult($expected, $result, $this->decode($operation, $class, $namespace, $nil));
    }

    /**
     * @return iterable<string, array{0: string, 1: class-string, 2: string, 3: string|bool, 4?: string}>
     */
    public static function responseProvider(): iterable
    {
        yield 'login' => ['Zaloguj', LoginResponse::class, 'ZalogujResult', ''];
        yield 'logout' => ['Wyloguj', LogoutResponse::class, 'WylogujResult', false];
        yield 'value' => ['GetValue', GetValueResponse::class, 'GetValueResult', '', 'http://CIS/BIR/2014/07'];
        yield 'search' => ['DaneSzukajPodmioty', SearchResponseRaw::class, 'DaneSzukajPodmiotyResult', ''];
        yield 'full report' => ['DanePobierzPelnyRaport', GetFullReportResponseRaw::class, 'DanePobierzPelnyRaportResult', ''];
        yield 'bulk report' => ['DanePobierzRaportZbiorczy', GetBulkReportResponseRaw::class, 'DanePobierzRaportZbiorczyResult', ''];
    }

    private static function assertResult(string|bool $expected, string $result, object $response): void
    {
        $getter = [$response, 'get' . $result];
        self::assertIsCallable($getter);
        self::assertSame($expected, $getter());
    }

    /**
     * Decodes a canned reply with ext-soap, which fills the response object without calling its constructor.
     *
     * @param class-string $class
     */
    private function decode(string $operation, string $class, string $namespace, string $content): object
    {
        $soap = $this->getMockBuilder(\SoapClient::class)
            ->setConstructorArgs([
                __DIR__ . '/../../UslugaBIRzewnPubl.xsd',
                [
                    'soap_version' => \SOAP_1_2,
                    'cache_wsdl' => \WSDL_CACHE_NONE,
                    'classmap' => [$operation . 'Response' => $class],
                ],
            ])
            ->onlyMethods(['__doRequest'])
            ->getMock();
        $soap->method('__doRequest')->willReturn(sprintf(
            '<s:Envelope xmlns:s="http://www.w3.org/2003/05/soap-envelope" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">'
            . '<s:Body><%1$sResponse xmlns="%2$s">%3$s</%1$sResponse></s:Body></s:Envelope>',
            $operation,
            $namespace,
            $content
        ));

        $response = $soap->__soapCall($operation, [[]]);
        self::assertInstanceOf($class, $response);

        return $response;
    }
}
