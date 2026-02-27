<?php

declare(strict_types=1);

namespace ShipMonk\SortedLinkedList;

use Countable;
use InvalidArgumentException;
use IteratorAggregate;
use Traversable;

class SortedLinkedList implements Countable, IteratorAggregate
{
    private ?Item $head = null;
    private int $count = 0;

    /** @var ValueType|null */
    private ?ValueType $type = null;

    private bool $ascending;

    public function __construct(bool $ascending = true)
    {
        $this->ascending = $ascending;
    }

    /**
     * @return ValueType|null
     */
    public function getType(): ?ValueType
    {
        return $this->type;
    }


    public function insert(int|string $value): void
    {
        $this->ensureTypeConsistency($value);

        $newItem = new Item($value);

        if ($this->head === null || $this->shouldInsertAtHead($value)) {
            $newItem->setNext($this->head);
            $this->head = $newItem;
        } else {
            $current = $this->head;
            while ($current->getNext() !== null && $this->shouldContinueSearching($current->getNext(), $value)) {
                $current = $current->getNext();
            }
            $newItem->setNext($current->getNext());
            $current->setNext($newItem);
        }

        $this->count++;
    }

    private function shouldInsertAtHead(int|string $value): bool
    {
        if ($this->ascending) {
            return $this->head->getValue() >= $value;
        }

        return $this->head->getValue() <= $value;
    }

    private function shouldContinueSearching(Item $nextItem, int|string $value): bool
    {
        if ($this->ascending) {
            return $nextItem->getValue() < $value;
        }

        return $nextItem->getValue() > $value;
    }

    public function contains(int|string $value): bool
    {
        $current = $this->head;
        while ($current !== null) {
            if ($current->getValue() === $value) {
                return true;
            }

            if ($this->ascending && $current->getValue() > $value) {
                break;
            }

            if (!$this->ascending && $current->getValue() < $value) {
                break;
            }

            $current = $current->getNext();
        }

        return false;
    }

    public function remove(int|string $value): bool
    {
        if ($this->head === null) {
            return false;
        }

        if ($this->head->getValue() === $value) {
            $this->head = $this->head->getNext();
            $this->decrementCount();
            return true;
        }

        $current = $this->head;
        while ($current->getNext() !== null) {
            if ($current->getNext()->getValue() === $value) {
                $current->setNext($current->getNext()->getNext());
                $this->decrementCount();
                return true;
            }

            if ($this->ascending && $current->getNext()->getValue() > $value) {
                break;
            }

            if (!$this->ascending && $current->getNext()->getValue() < $value) {
                break;
            }

            $current = $current->getNext();
        }

        return false;
    }

    private function decrementCount(): void
    {
        $this->count--;
        if ($this->count === 0) {
            $this->type = null;
        }
    }

    public function toArray(): array
    {
        $array = [];
        $current = $this->head;
        while ($current !== null) {
            $array[] = $current->getValue();
            $current = $current->getNext();
        }

        return $array;
    }

    public function first(): int|string|null
    {
        return $this->head?->getValue();
    }

    public function last(): int|string|null
    {
        if ($this->head === null) {
            return null;
        }

        $current = $this->head;
        while ($current->getNext() !== null) {
            $current = $current->getNext();
        }

        return $current->getValue();
    }

    public function clear(): void
    {
        $this->head = null;
        $this->count = 0;
        $this->type = null;
    }

    public function count(): int
    {
        return $this->count;
    }

    public function getIterator(): Traversable
    {
        $current = $this->head;
        while ($current !== null) {
            yield $current->getValue();
            $current = $current->getNext();
        }
    }

    private function ensureTypeConsistency(int|string $value): void
    {
        $currentType = is_int($value) ? ValueType::INTEGER : ValueType::STRING;

        if ($this->type === null) {
            $this->type = $currentType;

            return;
        }

        if ($this->type !== $currentType) {
            throw new InvalidArgumentException(
                sprintf("Type mismatch. This list only accepts %s, but %s was provided.", $this->type->value, $currentType->value)
            );
        }
    }
}
