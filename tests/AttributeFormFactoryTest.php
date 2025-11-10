<?php

declare(strict_types=1);

namespace Kenny1911\Tests\SymfonyAttributeForm;

use Kenny1911\SymfonyAttributeForm\AttributeFormFactory;
use Kenny1911\SymfonyAttributeForm\Form;
use Kenny1911\SymfonyAttributeForm\FormBuildError;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\Form\Forms;

/**
 * @internal
 * @psalm-internal Kenny1911\Tests\SymfonyAttributeForm
 */
final class AttributeFormFactoryTest extends TestCase
{
    private AttributeFormFactory $formFactory;

    #[\Override]
    protected function setUp(): void
    {
        $this->formFactory = new AttributeFormFactory(Forms::createFormFactory());
    }

    public function testCreateFormBuilder(): void
    {
        $formBuilder = $this->formFactory->createFormBuilder(CreatePost::class);

        self::assertSame(CreatePost::class, $formBuilder->getDataClass());
        self::assertSame('/posts/new', $formBuilder->getOption('action'));
        self::assertCount(3, $formBuilder);
        self::assertContainsOnlyInstancesOf(NothingDataTransformer::class, $formBuilder->getModelTransformers());
        self::assertContainsOnlyInstancesOf(NothingDataTransformer::class, $formBuilder->getViewTransformers());
        $formListeners = $formBuilder->getEventDispatcher()->getListeners(FormEvents::PRE_SUBMIT);
        self::assertContains([CreatePost::class, 'preSubmitForm'], $formListeners);
        self::assertSame(5, $formBuilder->getEventDispatcher()->getListenerPriority(FormEvents::PRE_SUBMIT, [CreatePost::class, 'preSubmitForm']));

        // Assert title field
        $titleField = $formBuilder->get('title');
        self::assertInstanceOf(TextType::class, $titleField->getType()->getInnerType());
        self::assertSame('Post title', $titleField->getOption('label'));
        self::assertTrue($titleField->getOption('required'));
        self::assertSame(['class' => 'input'], $titleField->getOption('attr'));

        // Assert description field
        $descriptionField = $formBuilder->get('description');
        self::assertInstanceOf(TextareaType::class, $descriptionField->getType()->getInnerType());
        self::assertSame('Post description', $descriptionField->getOption('label'));
        self::assertTrue($descriptionField->getOption('required'));
        self::assertSame(['class' => 'textarea'], $descriptionField->getOption('attr'));
        self::assertContainsInstanceOf(NothingDataTransformer::class, $descriptionField->getModelTransformers());
        self::assertContainsInstanceOf(NothingDataTransformer::class, $descriptionField->getViewTransformers());
        $descriptionFieldListeners = $descriptionField->getEventDispatcher()->getListeners(FormEvents::PRE_SET_DATA);
        self::assertContains([CreatePost::class, 'preSetDescriptionData'], $descriptionFieldListeners);
        self::assertSame(7, $descriptionField->getEventDispatcher()->getListenerPriority(FormEvents::PRE_SET_DATA, [CreatePost::class, 'preSetDescriptionData']));

        // Assert published field
        $publishedField = $formBuilder->get('published');
        self::assertInstanceOf(DateTimeType::class, $publishedField->getType()->getInnerType());
        self::assertSame('Published date', $publishedField->getOption('label'));
        self::assertFalse($publishedField->getOption('required'));
        self::assertSame(['class' => 'input'], $publishedField->getOption('attr'));
    }

    public function testCreateFormBuilderInvalidClass(): void
    {
        self::expectException(FormBuildError::class);
        self::expectExceptionMessage('Class "InvalidClass" does not exist');

        /** @psalm-suppress UndefinedClass,ArgumentTypeCoercion */
        $this->formFactory->createFormBuilder('InvalidClass');
    }

    public function testCreateFormBuilderNoFormAttribute(): void
    {
        self::expectException(FormBuildError::class);
        self::expectExceptionMessage(\sprintf('Class "%s" has not attribute "%s".', self::class, Form::class));

        $this->formFactory->createFormBuilder(self::class);
    }

    public function testCreateFormBuilderWithFormName(): void
    {
        $formBuilder = $this->formFactory->createFormBuilder(dataClass: CreatePost::class, name: 'new-post');

        self::assertSame('new-post', $formBuilder->getName());
    }

    public function testCreateFormBuilderWithInitData(): void
    {
        $data = new CreatePost();
        $form = $this->formFactory->createFormBuilder(dataClass: CreatePost::class, data: $data)->getForm();

        self::assertSame($data, $form->getData());
    }

    public function testCreateFormBuilderWithFormOption(): void
    {
        $formBuilder = $this->formFactory->createFormBuilder(CreatePost::class, options: ['method' => 'PUT']);

        self::assertSame('PUT', $formBuilder->getOption('method'));
    }

    public function testCreateFormBuilderWithOverrideFormOption(): void
    {
        $formBuilder = $this->formFactory->createFormBuilder(CreatePost::class, options: ['action' => '/posts/create']);

        self::assertSame('/posts/create', $formBuilder->getOption('action'));
    }

    public function testCreateFormBuilderWithFieldOption(): void
    {
        $formBuilder = $this->formFactory->createFormBuilder(CreatePost::class, fieldsOptions: ['published' => ['widget' => 'text']]);

        self::assertSame('text', $formBuilder->get('published')->getOption('widget'));
    }

    public function testCreateFormBuilderWithOverrideFieldOption(): void
    {
        $formBuilder = $this->formFactory->createFormBuilder(CreatePost::class, fieldsOptions: ['published' => ['attr' => ['class' => 'input datetime']]]);

        self::assertSame(['class' => 'input datetime'], $formBuilder->get('published')->getOption('attr'));
    }

    /**
     * @param class-string $className
     */
    private static function assertContainsInstanceOf(string $className, iterable $haystack, string $message = ''): void
    {
        /** @psalm-suppress MixedAssignment */
        foreach ($haystack as $item) {
            if (is_a($item, $className)) {
                return;
            }
        }

        self::fail($message);
    }
}
