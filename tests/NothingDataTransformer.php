<?php

declare(strict_types=1);

namespace Kenny1911\Tests\SymfonyAttributeForm;

use Symfony\Component\Form\DataTransformerInterface;

/**
 * DataTransformer that do nothing and used only for detect, that it was applied to form.
 *
 * @internal
 * @psalm-internal Kenny1911\Tests\SymfonyAttributeForm
 *
 * @implements DataTransformerInterface<mixed, mixed>
 */
final class NothingDataTransformer implements DataTransformerInterface
{
    #[\Override]
    public function transform(mixed $value): mixed
    {
        return $value;
    }

    #[\Override]
    public function reverseTransform(mixed $value): mixed
    {
        return $value;
    }
}
