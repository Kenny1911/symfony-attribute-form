<?php

declare(strict_types=1);

namespace Kenny1911\SymfonyAttributeForm;

use Symfony\Component\Form\DataTransformerInterface;

/**
 * @api
 */
#[\Attribute(\Attribute::TARGET_CLASS | \Attribute::TARGET_PROPERTY | \Attribute::IS_REPEATABLE)]
final class ModelTransformer
{
    public function __construct(
        public readonly DataTransformerInterface $modelTransformer,
        public readonly bool $forceAppend = false,
    ) {}
}
