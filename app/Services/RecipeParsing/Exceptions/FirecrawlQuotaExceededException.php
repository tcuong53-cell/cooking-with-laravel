<?php
declare(strict_types=1);

namespace App\Services\RecipeParsing\Exceptions;

use App\Services\RecipeParsing\Exceptions\RecipeParsingException;

class FirecrawlQuotaExceededException extends RecipeParsingException
{
    public function __construct(
        string $message = 'Firecrawl credits exhausted',
        int $code = 402,
        ?\Exception $previous = null,
        ?string $url = null,
        ?string $parser = 'firecrawl',
        ?array $context = null
    ) {
        parent::__construct($message, $code, $previous, $url, $parser, $context);
    }
}
