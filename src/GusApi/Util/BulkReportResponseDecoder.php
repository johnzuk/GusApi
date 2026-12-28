<?php

declare(strict_types=1);

namespace GusApi\Util;

use GusApi\Exception\InvalidServerResponseException;
use GusApi\Exception\InvalidSessionException;
use GusApi\Exception\NotFoundException;
use GusApi\Type\Response\GetBulkReportResponseRaw;
use SimpleXMLElement;

class BulkReportResponseDecoder
{
    /**
     * @throws InvalidServerResponseException
     * @throws InvalidSessionException
     * @throws NotFoundException
     *
     * @return list<string>
     */
    public static function decode(GetBulkReportResponseRaw $bulkReportResponseRaw): array
    {
        $regons = [];

        if ('' === $bulkReportResponseRaw->getDanePobierzRaportZbiorczyResult()) {
            return $regons;
        }

        try {
            $xmlElementsResponse = new SimpleXMLElement($bulkReportResponseRaw->getDanePobierzRaportZbiorczyResult());
        } catch (\Exception $e) {
            throw new InvalidServerResponseException('Invalid server response', 0, $e);
        }

        ErrorCodeChecker::check($xmlElementsResponse);

        foreach ($xmlElementsResponse->dane as $regon) {
            $regons[] = (string) $regon->regon;
        }

        return $regons;
    }
}
