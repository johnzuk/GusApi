<?php

declare(strict_types=1);

namespace GusApi\Client;

interface BuilderInterface
{
    /**
     * @throws \SoapFault
     */
    public function build(): GusApiClient;
}
