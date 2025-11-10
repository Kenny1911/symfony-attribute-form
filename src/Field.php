<?php

declare(strict_types=1);

namespace Kenny1911\SymfonyAttributeForm;

use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormTypeInterface;

/**
 * @api
 */
#[\Attribute(\Attribute::TARGET_PROPERTY)]
final class Field
{
    /**
     * @param class-string<FormTypeInterface> $type
     * @param array<string, mixed> $options
     */
    public function __construct(
        public readonly string $type = TextType::class,
        public readonly ?string $label = null,
        public readonly ?bool $required = null,
        public readonly array $options = [],
    ) {}
}
