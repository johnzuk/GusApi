<?php

declare(strict_types=1);

namespace GusApi\Type\Response;

class GetFullReportResponseRaw
{
    // Not promoted: ext-soap skips the constructor, so the property needs its own default.
    public ?string $DanePobierzPelnyRaportResult = null;

    public function __construct(?string $DanePobierzPelnyRaportResult = null)
    {
        $this->DanePobierzPelnyRaportResult = $DanePobierzPelnyRaportResult;
    }

    public function getDanePobierzPelnyRaportResult(): string
    {
        return $this->DanePobierzPelnyRaportResult ?? '';
    }
}
