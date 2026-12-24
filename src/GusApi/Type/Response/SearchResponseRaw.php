<?php

declare(strict_types=1);

namespace GusApi\Type\Response;

class SearchResponseRaw
{
    // Not promoted: ext-soap skips the constructor, so the property needs its own default.
    public ?string $DaneSzukajPodmiotyResult = null;

    public function __construct(?string $DaneSzukajPodmiotyResult = null)
    {
        $this->DaneSzukajPodmiotyResult = $DaneSzukajPodmiotyResult;
    }

    public function getDaneSzukajPodmiotyResult(): string
    {
        return $this->DaneSzukajPodmiotyResult ?? '';
    }
}
