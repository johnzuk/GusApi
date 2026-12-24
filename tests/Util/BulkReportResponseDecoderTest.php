<?php

declare(strict_types=1);

namespace GusApi\Tests\Util;

use GusApi\Exception\InvalidServerResponseException;
use GusApi\Exception\InvalidSessionException;
use GusApi\Exception\NotFoundException;
use GusApi\Tests\GetContentTrait;
use GusApi\Type\Response\GetBulkReportResponseRaw;
use GusApi\Util\BulkReportResponseDecoder;
use PHPUnit\Framework\TestCase;

class BulkReportResponseDecoderTest extends TestCase
{
    use GetContentTrait;

    public function testDecode(): void
    {
        $content = self::getContent(__DIR__ . '/../resources/response/bulkReportResponse.xsd');
        $rawResponse = new GetBulkReportResponseRaw($content);
        $decodedResponse = BulkReportResponseDecoder::decode($rawResponse);

        $expected = [
            '022399999',
            '147210456',
            '243544401',
            '341568222',
        ];
        $this->assertEquals($expected, $decodedResponse);
    }

    public function testDecodeWithInvalidStringStructure(): void
    {
        $this->expectException(InvalidServerResponseException::class);
        $content = 'Invalid XML structure';
        $rawResponse = new GetBulkReportResponseRaw($content);
        BulkReportResponseDecoder::decode($rawResponse);
    }

    public function testDecodeEmptyServerResponse(): void
    {
        $rawResponse = new GetBulkReportResponseRaw('');
        $decodedResponse = BulkReportResponseDecoder::decode($rawResponse);

        $this->assertEquals([], $decodedResponse);
    }

    public function testDecodeNotFoundError(): void
    {
        $rawResponse = new GetBulkReportResponseRaw('<root><dane><ErrorCode>4</ErrorCode><ErrorMessagePl>Nie znaleziono podmiotów.</ErrorMessagePl><ErrorMessageEn>No data found for the specified search criteria.</ErrorMessageEn></dane></root>');

        $this->expectException(NotFoundException::class);
        $this->expectExceptionMessage('No data found');
        BulkReportResponseDecoder::decode($rawResponse);
    }

    public function testDecodeOtherError(): void
    {
        $rawResponse = new GetBulkReportResponseRaw('<root><dane><ErrorCode>5</ErrorCode><ErrorMessagePl>Brak dostępu do raportu.</ErrorMessagePl><ErrorMessageEn>No access to the report.</ErrorMessageEn></dane></root>');

        $this->expectException(InvalidServerResponseException::class);
        $this->expectExceptionCode(5);
        $this->expectExceptionMessage('No access to the report.');
        BulkReportResponseDecoder::decode($rawResponse);
    }

    public function testDecodeSessionError(): void
    {
        $rawResponse = new GetBulkReportResponseRaw('<root><dane><ErrorCode>7</ErrorCode><ErrorMessageEn>Session error.</ErrorMessageEn></dane></root>');

        $this->expectException(InvalidSessionException::class);
        $this->expectExceptionCode(7);
        $this->expectExceptionMessage('Session error.');
        BulkReportResponseDecoder::decode($rawResponse);
    }

    public function testDecodeNotFoundErrorNextToData(): void
    {
        $rawResponse = new GetBulkReportResponseRaw('<root><dane><regon>123456789</regon></dane><dane><ErrorCode>4</ErrorCode></dane></root>');

        $this->expectException(NotFoundException::class);
        BulkReportResponseDecoder::decode($rawResponse);
    }
}
