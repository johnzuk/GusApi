<?php

declare(strict_types=1);

namespace GusApi\Type\Response;

class GetValueResponse
{
    // Not promoted: ext-soap skips the constructor, so the property needs its own default.
    public ?string $GetValueResult = null;

    public function __construct(?string $GetValueResult = null)
    {
        $this->GetValueResult = $GetValueResult;
    }

    public function getGetValueResult(): string
    {
        return $this->GetValueResult ?? '';
    }
}
