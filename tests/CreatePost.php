<?php

declare(strict_types=1);

namespace Kenny1911\Tests\SymfonyAttributeForm;

use Kenny1911\SymfonyAttributeForm\EventListener;
use Kenny1911\SymfonyAttributeForm\Field;
use Kenny1911\SymfonyAttributeForm\Form;
use Kenny1911\SymfonyAttributeForm\ModelTransformer;
use Kenny1911\SymfonyAttributeForm\ViewTransformer;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormEvents;

/**
 * @internal
 * @psalm-internal Kenny1911\Tests\SymfonyAttributeForm
 */
#[Form(name: 'create-post', options: ['action' => '/posts/new'])]
#[ModelTransformer(new NothingDataTransformer())]
#[ViewTransformer(new NothingDataTransformer())]
#[EventListener(eventName: FormEvents::PRE_SUBMIT, listener: [self::class, 'preSubmitForm'], priority: 5)]
final class CreatePost
{
    public function __construct(
        #[Field(label: 'Post title', options: ['attr' => ['class' => 'input']])]
        public ?string $title = null,
        #[Field(type: TextareaType::class, label: 'Post description', required: true, options: ['attr' => ['class' => 'textarea']])]
        #[ModelTransformer(new NothingDataTransformer())]
        #[ViewTransformer(new NothingDataTransformer())]
        #[EventListener(eventName: FormEvents::PRE_SET_DATA, listener: [self::class, 'preSetDescriptionData'], priority: 7)]
        public ?string $description = null,
        #[Field(type: DateTimeType::class, label: 'Published date', required: false, options: ['attr' => ['class' => 'input']])]
        public ?\DateTimeImmutable $published = null,
    ) {}

    public static function preSubmitForm(): void
    {
        // Do Nothing
    }

    public static function preSetDescriptionData(): void
    {
        // Do Nothing
    }
}
