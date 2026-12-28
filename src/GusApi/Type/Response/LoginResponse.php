<?php

declare(strict_types=1);

namespace GusApi\Type\Response;

class LoginResponse
{
    // Not promoted: ext-soap skips the constructor, so the property needs its own default.
    public ?string $ZalogujResult = null;

    public function __construct(?string $ZalogujResult = null)
    {
        $this->ZalogujResult = $ZalogujResult;
    }

    public function getZalogujResult(): string
    {
        return $this->ZalogujResult ?? '';
    }
}
