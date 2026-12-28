<?php

declare(strict_types=1);

namespace GusApi\Tests\Util;

use GusApi\Exception\InvalidServerResponseException;
use GusApi\Exception\InvalidSessionException;
use GusApi\Exception\NotFoundException;
use GusApi\Tests\GetContentTrait;
use GusApi\Type\Response\SearchDataResponse;
use GusApi\Type\Response\SearchResponseCompanyData;
use GusApi\Type\Response\SearchResponseRaw;
use GusApi\Util\DataSearchDecoder;
use PHPUnit\Framework\TestCase;

class DataSearchDecoderTest extends TestCase
{
    use GetContentTrait;

    public function testDecode(): void
    {
        $content = self::getContent(__DIR__ . '/../resources/response/searchDataResponseResultSingle.xsd');
        $rawResponse = new SearchResponseRaw($content);
        $decodedResponse = DataSearchDecoder::decode($rawResponse);

        $companyData = new SearchResponseCompanyData();
        $companyData->Regon = '02092251199990';
        $companyData->Nip = '0099112233';
        $companyData->StatusNip = '';
        $companyData->Nazwa = 'ZAKŁAD MALARSKI TEST';
        $companyData->Wojewodztwo = 'DOLNOŚLĄSKIE';
        $companyData->Powiat = 'm. Wrocław';
        $companyData->Gmina = 'Wrocław-Stare Miasto';
        $companyData->Miejscowosc = 'Wrocław';
        $companyData->KodPocztowy = '50-038';
        $companyData->Ulica = 'ul. Test-Krucza';
        $companyData->NrNieruchomosci = '208';
        $companyData->NrLokalu = '';
        $companyData->Typ = 'P';
        $companyData->SilosID = '6';
        $companyData->DataZakonczeniaDzialalnosci = '';

        $expected = new SearchDataResponse([
            $companyData,
        ]);

        $this->assertEquals($expected, $decodedResponse);
    }

    public function testDecodeWithInvalidStringStructure(): void
    {
        $this->expectException(InvalidServerResponseException::class);
        $content = 'Invalid XML structure';
        $rawResponse = new SearchResponseRaw($content);
        DataSearchDecoder::decode($rawResponse);
    }

    public function testDecodeEmptyServerResponse(): void
    {
        $rawResponse = new SearchResponseRaw('');
        $decodedResponse = DataSearchDecoder::decode($rawResponse);
        $expected = new SearchDataResponse([]);

        $this->assertEquals($expected, $decodedResponse);
    }

    public function testDecodeNotFoundError(): void
    {
        $rawResponse = new SearchResponseRaw('<root><dane><ErrorCode>4</ErrorCode><ErrorMessagePl>Nie znaleziono podmiotów.</ErrorMessagePl><ErrorMessageEn>No data found for the specified search criteria.</ErrorMessageEn></dane></root>');

        $this->expectException(NotFoundException::class);
        $this->expectExceptionMessage('No data found');
        DataSearchDecoder::decode($rawResponse);
    }

    public function testDecodeOtherError(): void
    {
        $rawResponse = new SearchResponseRaw('<root><dane><ErrorCode>5</ErrorCode><ErrorMessagePl>Brak dostępu do raportu.</ErrorMessagePl><ErrorMessageEn>No access to the report.</ErrorMessageEn></dane></root>');

        $this->expectException(InvalidServerResponseException::class);
        $this->expectExceptionCode(5);
        $this->expectExceptionMessage('No access to the report.');
        DataSearchDecoder::decode($rawResponse);
    }

    public function testDecodeSessionError(): void
    {
        $rawResponse = new SearchResponseRaw('<root><dane><ErrorCode>7</ErrorCode><ErrorMessageEn>Session error.</ErrorMessageEn></dane></root>');

        $this->expectException(InvalidSessionException::class);
        $this->expectExceptionCode(7);
        $this->expectExceptionMessage('Session error.');
        DataSearchDecoder::decode($rawResponse);
    }

    public function testDecodeSkipsNotFoundEntries(): void
    {
        $rawResponse = new SearchResponseRaw('<root><dane><ErrorCode>4</ErrorCode></dane><dane><Regon>123456789</Regon></dane><dane><ErrorCode>4</ErrorCode></dane></root>');
        $company = new SearchResponseCompanyData();
        $company->Regon = '123456789';

        $this->assertEquals(new SearchDataResponse([$company]), DataSearchDecoder::decode($rawResponse));
    }

    public function testDecodeOnlyNotFoundEntries(): void
    {
        $rawResponse = new SearchResponseRaw('<root><dane><ErrorCode>4</ErrorCode></dane><dane><ErrorCode>4</ErrorCode></dane></root>');

        $this->expectException(NotFoundException::class);
        DataSearchDecoder::decode($rawResponse);
    }

    public function testDecodeOtherErrorNextToFoundAndNotFoundEntries(): void
    {
        $rawResponse = new SearchResponseRaw('<root><dane><ErrorCode>4</ErrorCode></dane><dane><Regon>123456789</Regon></dane><dane><ErrorCode>5</ErrorCode></dane></root>');

        $this->expectException(InvalidServerResponseException::class);
        $this->expectExceptionCode(5);
        DataSearchDecoder::decode($rawResponse);
    }
}
