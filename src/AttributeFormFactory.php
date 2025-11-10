<?php

declare(strict_types=1);

namespace Kenny1911\SymfonyAttributeForm;

use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormFactoryInterface;

/**
 * Form factory for create FormBuilder from DTO class. Based on PHP attributes.
 *
 * @api
 */
final class AttributeFormFactory
{
    public function __construct(
        private FormFactoryInterface $formFactory,
    ) {}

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
        try {
            $refClass = new \ReflectionClass($dataClass);
        } catch (\ReflectionException $e) {
            throw new FormBuildError($e->getMessage(), $e->getCode(), $e);
        }

        $refFormAttr = $refClass->getAttributes(Form::class)[0]
            ?? throw new FormBuildError(\sprintf('Class "%s" has not attribute "%s".', $dataClass, Form::class));
        /** @var Form $formAttr */
        $formAttr = $refFormAttr->newInstance();
        $name ??= $formAttr->name;
        $options = array_merge($formAttr->options, $options, self::optionDataClass($dataClass));

        if (null === $name) {
            $formBuilder = $this->formFactory->createBuilder(data: $data, options: $options);
        } else {
            $formBuilder = $this->formFactory->createNamedBuilder(name: $name, data: $data, options: $options);
        }

        self::addModelTransformers($formBuilder, $refClass);
        self::addViewTransformers($formBuilder, $refClass);
        self::addEventListener($formBuilder, $refClass);

        foreach ($refClass->getProperties() as $refProp) {
            $refFieldAttr = $refProp->getAttributes(Field::class)[0] ?? null;

            if (null === $refFieldAttr) {
                continue;
            }

            /** @var Field $fieldAttr */
            $fieldAttr = $refFieldAttr->newInstance();
            $fieldOptions = $fieldAttr->options;

            if (null !== $fieldAttr->required) {
                $fieldOptions['required'] = $fieldAttr->required;
            }

            if (null !== $fieldAttr->label) {
                $fieldOptions['label'] = $fieldAttr->label;
            }

            $fieldOptions = array_merge($fieldOptions, $fieldsOptions[$refProp->name] ?? []);

            $formBuilder->add($refProp->name, $fieldAttr->type, $fieldOptions);

            self::addModelTransformers($formBuilder->get($refProp->name), $refProp);
            self::addViewTransformers($formBuilder->get($refProp->name), $refProp);
            self::addEventListener($formBuilder->get($refProp->name), $refProp);
        }

        return $formBuilder;
    }

    /**
     * @param class-string $class
     */
    private static function optionDataClass(string $class): array
    {
        return [
            'data_class' => $class,
            'empty_data' => static function () use ($class): object {
                $refClass = new \ReflectionClass($class);
                $object = $refClass->newInstanceWithoutConstructor();

                foreach ($refClass->getProperties() as $refProp) {
                    if (false === $refProp->isInitialized($object) && ($refProp->getType()?->allowsNull() ?? true)) {
                        $refProp->setValue($object, null);
                    }
                }

                return $object;
            },
        ];
    }

    private static function addModelTransformers(FormBuilderInterface $formBuilder, \ReflectionClass|\ReflectionProperty $ref): void
    {
        foreach ($ref->getAttributes(ModelTransformer::class) as $refAttr) {
            /** @var ModelTransformer $attr */
            $attr = $refAttr->newInstance();
            $formBuilder->addModelTransformer(
                modelTransformer: $attr->modelTransformer,
                forceAppend: $attr->forceAppend,
            );
        }
    }

    private static function addViewTransformers(FormBuilderInterface $formBuilder, \ReflectionClass|\ReflectionProperty $ref): void
    {
        foreach ($ref->getAttributes(ViewTransformer::class) as $refAttr) {
            /** @var ViewTransformer $attr */
            $attr = $refAttr->newInstance();
            $formBuilder->addViewTransformer(
                viewTransformer: $attr->modelTransformer,
                forcePrepend: $attr->forcePrepend,
            );
        }
    }

    private static function addEventListener(FormBuilderInterface $formBuilder, \ReflectionClass|\ReflectionProperty $ref): void
    {
        foreach ($ref->getAttributes(EventListener::class) as $refAttr) {
            /** @var EventListener $attr */
            $attr = $refAttr->newInstance();
            $formBuilder->addEventListener(
                eventName: $attr->eventName,
                listener: $attr->listener,
                priority: $attr->priority,
            );
        }
    }
}
