<?php

declare(strict_types=1);

namespace Kenny1911\SymfonyAttributeForm;

/**
 * @api
 */
#[\Attribute(\Attribute::TARGET_CLASS)]
final class Form
{
    /**
     * @param non-empty-string|null $name
     * @param array<string, mixed> $options
     */
    public function __construct(
        public readonly ?string $name = null,
        public readonly array $options = [],
    ) {}
}
