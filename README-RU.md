# Symfony Attribute Form

\[[English](./README.md)\]\[Русский\]

## Описание

Библиотека для создания Symfony форм с использованием PHP атрибутов. Позволяет определять форму, ее поля, трансформеры и
слушатели событий непосредственно в классе DTO через атрибуты.

## Установка

```bash
composer require kenny1911/symfony-attribute-form
```

## Использование

### Определение класса формы

```php
<?php

declare(strict_types=1);

use Kenny1911\SymfonyAttributeForm\EventListener;
use Kenny1911\SymfonyAttributeForm\Field;
use Kenny1911\SymfonyAttributeForm\Form;
use Kenny1911\SymfonyAttributeForm\ModelTransformer;
use Kenny1911\SymfonyAttributeForm\ViewTransformer;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormEvents;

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
        // Код для обработки события PRE_SUBMIT
    }

    public static function preSetDescriptionData(): void
    {
        // Код для обработки события PRE_SET_DATA для поля description
    }
}
```

### Создание формы

```php
$form = $this->attributeFormFactory->createFormBuilder(CreatePost::class);
```

### Интеграция с Symfony Framework

```yaml
# config/services.yaml
services:
    Kenny1911\SymfonyAttributeForm\AttributeFormFactory:
        arguments:
            - '@form.factory'
```

## Доступные атрибуты

### `#[Form]`
Определяет основную форму:
- `name` - имя формы
- `options` - опции формы

### `#[Field]`
Определяет поле формы. Может применяться к свойствам класса:
- `type` - тип поля (по умолчанию `TextType`)
- `label` - метка поля
- `required` - обязательное поле (по умолчанию `true`)
- `options` - дополнительные опции поля

### `#[ModelTransformer]` и `#[ViewTransformer]`
Добавляют трансформеры данных к форме или полю.

### `#[EventListener]`
Добавляет слушатель событий к форме или полю:
- `eventName` - имя события
- `listener` - callable слушатель
- `priority` - приоритет

## Требования

- PHP 8.1+
- Symfony Form 6.4+

## Лицензия

MIT
