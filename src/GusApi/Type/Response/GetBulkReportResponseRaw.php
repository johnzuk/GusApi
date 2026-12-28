<?php

declare(strict_types=1);

namespace GusApi\Type\Response;

class GetBulkReportResponseRaw
{
    // Not promoted: ext-soap skips the constructor, so the property needs its own default.
    public ?string $DanePobierzRaportZbiorczyResult = null;

    public function __construct(?string $DanePobierzRaportZbiorczyResult = null)
    {
        $this->DanePobierzRaportZbiorczyResult = $DanePobierzRaportZbiorczyResult;
    }

    public function getDanePobierzRaportZbiorczyResult(): string
    {
        return $this->DanePobierzRaportZbiorczyResult ?? '';
    }
}
