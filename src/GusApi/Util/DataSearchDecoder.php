<?php

declare(strict_types=1);

namespace GusApi\Util;

use GusApi\Exception\InvalidServerResponseException;
use GusApi\Exception\InvalidSessionException;
use GusApi\Exception\NotFoundException;
use GusApi\Type\Response\SearchDataResponse;
use GusApi\Type\Response\SearchResponseCompanyData;
use GusApi\Type\Response\SearchResponseRaw;
use SimpleXMLElement;

class DataSearchDecoder
{
    /**
     * @throws InvalidServerResponseException
     * @throws InvalidSessionException
     * @throws NotFoundException
     */
    public static function decode(SearchResponseRaw $searchResponseRaw): SearchDataResponse
    {
        if ('' === $searchResponseRaw->getDaneSzukajPodmiotyResult()) {
            return new SearchDataResponse();
        }

        try {
            $xmlElementsResponse = new SimpleXMLElement($searchResponseRaw->getDaneSzukajPodmiotyResult());
        } catch (\Exception $e) {
            throw new InvalidServerResponseException('Invalid server response', 0, $e);
        }

        $elements = [];
        $notFound = null;

        foreach ($xmlElementsResponse->dane as $resultData) {
            try {
                ErrorCodeChecker::checkElement($resultData);
                $elements[] = self::decodeSingleResult($resultData);
            } catch (NotFoundException $e) {
                $notFound = $e;
            }
        }

        if ([] === $elements && null !== $notFound) {
            throw $notFound;
        }

        return new SearchDataResponse($elements);
    }

    private static function decodeSingleResult(SimpleXMLElement $element): SearchResponseCompanyData
    {
        $result = new SearchResponseCompanyData();

        foreach ($element as $key => $item) {
            $result->$key = (string) $item;
        }

        return $result;
    }
}
