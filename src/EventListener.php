<?php

declare(strict_types=1);

namespace Kenny1911\SymfonyAttributeForm;

/**
 * @api
 */
#[\Attribute(\Attribute::TARGET_CLASS | \Attribute::TARGET_PROPERTY | \Attribute::IS_REPEATABLE)]
final class EventListener
{
    /**
     * @param callable $listener
     */
    public function __construct(
        public readonly string $eventName,
        public readonly mixed $listener,
        public readonly int $priority = 0,
    ) {}
}
