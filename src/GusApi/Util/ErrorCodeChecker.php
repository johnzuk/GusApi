<?php

declare(strict_types=1);

namespace GusApi\Util;

use GusApi\Exception\InvalidServerResponseException;
use GusApi\Exception\InvalidSessionException;
use GusApi\Exception\NotFoundException;
use GusApi\RegonConstantsInterface;
use SimpleXMLElement;

class ErrorCodeChecker
{
    /**
     * @throws InvalidServerResponseException
     * @throws InvalidSessionException
     * @throws NotFoundException
     */
    public static function check(SimpleXMLElement $response): void
    {
        foreach ($response->dane as $element) {
            self::checkElement($element);
        }
    }

    /**
     * @throws InvalidServerResponseException
     * @throws InvalidSessionException
     * @throws NotFoundException
     */
    public static function checkElement(SimpleXMLElement $element): void
    {
        $errorCode = (int) $element->ErrorCode;

        if (RegonConstantsInterface::NOT_FOUND === $errorCode) {
            throw new NotFoundException('No data found');
        }

        if (RegonConstantsInterface::SESSION_ERROR === $errorCode) {
            throw new InvalidSessionException((string) $element->ErrorMessageEn, $errorCode);
        }

        if (0 !== $errorCode) {
            throw new InvalidServerResponseException((string) $element->ErrorMessageEn, $errorCode);
        }
    }
}
