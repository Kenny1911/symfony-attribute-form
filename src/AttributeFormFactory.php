<?php

declare(strict_types=1);

namespace Kenny1911\SymfonyAttributeForm;

use Symfony\Component\Form\FormBuilderInterface;

/**
 * Form factory for create FormBuilder from DTO class. Based on PHP attributes.
 *
 * @api
 */
final class AttributeFormFactory
{
    /**
     * @param class-string $dataClass
     * @param non-empty-string|null $name
     * @param array<string, mixed> $options
     * @param array<non-empty-string, array<string, mixed>> $fieldsOptions
     *
     * @throws FormBuildError
     */
    public function createFormBuilder(
        string $dataClass,
        mixed $data = null,
        ?string $name = null,
        array $options = [],
        array $fieldsOptions = [],
    ): FormBuilderInterface {
        throw new \LogicException('Not implemented.');
    }
}
