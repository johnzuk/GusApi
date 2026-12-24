<?php

declare(strict_types=1);

namespace GusApi\Client;

use GusApi\Context\Context;
use GusApi\Environment\EnvironmentFactory;
use GusApi\Type\Response\GetBulkReportResponseRaw;
use GusApi\Type\Response\GetFullReportResponseRaw;
use GusApi\Type\Response\GetValueResponse;
use GusApi\Type\Response\LoginResponse;
use GusApi\Type\Response\LogoutResponse;
use GusApi\Type\Response\SearchResponseRaw;
use SoapFault;

final class Builder implements BuilderInterface
{
    /**
     * @param array{stream_context?: resource, classmap?: array<string, class-string>, ...} $soapOptions   options merged over the default ones
     * @param int|null                                                                      $socketTimeout seconds to wait for data from the server, null to use default_socket_timeout
     */
    public function __construct(
        private string $environment,
        private ?GusApiClient $gusApiClient = null,
        private array $soapOptions = [],
        private ?int $socketTimeout = null
    ) {
    }

    /**
     * @throws SoapFault
     */
    public function build(): GusApiClient
    {
        if (null !== $this->gusApiClient) {
            return $this->gusApiClient;
        }

        $env = EnvironmentFactory::create($this->environment);
        $context = new Context();

        if (isset($this->soapOptions['stream_context'])) {
            // GusApiClient sends the session ID through its own context, so only the settings are copied.
            $context->setParameters(stream_context_get_params($this->soapOptions['stream_context']));
        }

        $options = [
            'stream_context' => $context->getContext(),
            'classmap' => [
                'ZalogujResponse' => LoginResponse::class,
                'WylogujResponse' => LogoutResponse::class,
                'GetValueResponse' => GetValueResponse::class,
                'DaneSzukajPodmiotyResponse' => SearchResponseRaw::class,
                'DanePobierzPelnyRaportResponse' => GetFullReportResponseRaw::class,
                'DanePobierzRaportZbiorczyResponse' => GetBulkReportResponseRaw::class,
            ] + ($this->soapOptions['classmap'] ?? []),
        ] + $this->soapOptions + [
            'soap_version' => \SOAP_1_2,
            'trace' => true,
            'style' => \SOAP_DOCUMENT,
        ];

        $soap = new SoapClient(
            $env->getWSDLUrl(),
            $options,
            $this->socketTimeout
        );

        return new GusApiClient($soap, $env->getServerLocationUrl(), $context);
    }
}
