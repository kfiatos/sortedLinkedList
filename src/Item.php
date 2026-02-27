<?php

declare(strict_types=1);

namespace ShipMonk\SortedLinkedList;

class Item
{
    private int|string $value;

    private ?Item $next = null;

    public function __construct(int|string $value)
    {
        $this->value = $value;
    }

    public function getValue(): int|string
    {
        return $this->value;
    }

    public function getNext(): ?Item
    {
        return $this->next;
    }

    public function setNext(?Item $next): void
    {
        $this->next = $next;
    }
}
