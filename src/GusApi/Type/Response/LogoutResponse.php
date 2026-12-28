<?php

declare(strict_types=1);

namespace GusApi\Type\Response;

class LogoutResponse
{
    // Not promoted: ext-soap skips the constructor, so the property needs its own default.
    public ?bool $WylogujResult = null;

    public function __construct(?bool $WylogujResult = null)
    {
        $this->WylogujResult = $WylogujResult;
    }

    public function getWylogujResult(): bool
    {
        return $this->WylogujResult ?? false;
    }
}
