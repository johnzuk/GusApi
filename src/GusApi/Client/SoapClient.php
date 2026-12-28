<?php

declare(strict_types=1);

namespace GusApi\Client;

class SoapClient extends \SoapClient
{
    /**
     * @param array<string, mixed> $options
     * @param int|null             $socketTimeout seconds to wait for data from the server, null to use default_socket_timeout
     *
     * @throws \SoapFault
     */
    public function __construct(?string $wsdl, array $options = [], private ?int $socketTimeout = null)
    {
        $this->withSocketTimeout(fn () => parent::__construct($wsdl, $options));
    }

    public function __doRequest(
        string $request,
        string $location,
        string $action,
        int $version,
        bool $oneWay = false,
        ?string $uriParserClass = null
    ): string {
        $response = $this->withSocketTimeout(
            fn () => (\PHP_VERSION_ID >= 80500)
                ? parent::__doRequest($request, $location, $action, $version, $oneWay, $uriParserClass)
                : parent::__doRequest($request, $location, $action, $version, $oneWay)
        );

        return MultipartResponseDecoder::decode((string) $response);
    }

    /**
     * SOAP options only limit the connection time. The wait for a response is controlled by the ini setting.
     *
     * @template T
     *
     * @param callable(): T $call
     *
     * @return T
     */
    private function withSocketTimeout(callable $call): mixed
    {
        if (null === $this->socketTimeout) {
            return $call();
        }

        $previousTimeout = ini_set('default_socket_timeout', $this->socketTimeout);

        try {
            return $call();
        } finally {
            ini_set('default_socket_timeout', $previousTimeout);
        }
    }
}
