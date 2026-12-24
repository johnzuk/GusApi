<?php

declare(strict_types=1);

namespace GusApi\Tests\Client;

// phpcs:disable PSR1.Methods.CamelCapsMethodName.NotCamelCaps -- names required by PHP

/**
 * Serves the local WSDL for every URL, so that no test downloads it from GUS.
 */
final class LocalWsdlStreamWrapper
{
    /**
     * @var resource|null
     */
    public $context;

    /**
     * @var resource
     */
    private $file;

    public function stream_open(): bool
    {
        $file = fopen(__DIR__ . '/../UslugaBIRzewnPubl.xsd', 'r');

        if (false === $file) {
            return false;
        }

        $this->file = $file;

        return true;
    }

    public function stream_read(int $count): string|false
    {
        return fread($this->file, max(1, $count));
    }

    public function stream_eof(): bool
    {
        return feof($this->file);
    }

    /**
     * @return array<int|string, int>|false
     */
    public function stream_stat(): array|false
    {
        return fstat($this->file);
    }

    /**
     * @return array<int|string, int>|false
     */
    public function url_stat(): array|false
    {
        return stat(__DIR__ . '/../UslugaBIRzewnPubl.xsd');
    }

    public function stream_close(): void
    {
        fclose($this->file);
    }
}
