<?php

declare(strict_types=1);

namespace ShipMonk\SortedLinkedList\Tests;

use PHPUnit\Framework\TestCase;
use ShipMonk\SortedLinkedList\SortedLinkedList;
use ShipMonk\SortedLinkedList\ValueType;
use InvalidArgumentException;

class SortedLinkedListTest extends TestCase
{
    public function testSortedInts(): void
    {
        $list = new SortedLinkedList();
        $list->insert(10);
        $list->insert(5);
        $list->insert(20);
        $list->insert(15);

        $this->assertEquals([5, 10, 15, 20], $list->toArray());
        $this->assertCount(4, $list);
    }

    public function testSortedStrings(): void
    {
        $list = new SortedLinkedList();
        $list->insert('banana');
        $list->insert('apple');
        $list->insert('cherry');

        $this->assertEquals(['apple', 'banana', 'cherry'], $list->toArray());
    }

    public function testIteration(): void
    {
        $list = new SortedLinkedList();
        $list->insert(3);
        $list->insert(1);
        $list->insert(2);

        $result = [];
        foreach ($list as $value) {
            $result[] = $value;
        }

        $this->assertEquals([1, 2, 3], $result);
    }

    public function testTypeConsistencyIntFirst(): void
    {
        $list = new SortedLinkedList();
        $list->insert(1);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Type mismatch. This list only accepts int, but string was provided.");
        $list->insert('string');
    }

    public function testTypeConsistencyStringFirst(): void
    {
        $list = new SortedLinkedList();
        $list->insert('string');

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Type mismatch. This list only accepts string, but int was provided.");
        $list->insert(1);
    }

    public function testEmptyList(): void
    {
        $list = new SortedLinkedList();
        $this->assertEquals([], $list->toArray());
        $this->assertCount(0, $list);
        $this->assertNull($list->getType());
    }

    public function testGetTypeAfterInsert(): void
    {
        $intList = new SortedLinkedList();
        $intList->insert(1);
        $this->assertSame(ValueType::INTEGER, $intList->getType());

        $stringList = new SortedLinkedList();
        $stringList->insert('a');
        $this->assertSame(ValueType::STRING, $stringList->getType());
    }

    public function testDescendingOrder(): void
    {
        $list = new SortedLinkedList(false);
        $list->insert(10);
        $list->insert(5);
        $list->insert(20);
        $list->insert(15);

        $this->assertEquals([20, 15, 10, 5], $list->toArray());
    }

    public function testContains(): void
    {
        $list = new SortedLinkedList();
        $list->insert(10);
        $list->insert(20);

        $this->assertTrue($list->contains(10));
        $this->assertTrue($list->contains(20));
        $this->assertFalse($list->contains(15));
        $this->assertFalse($list->contains(5));
        $this->assertFalse($list->contains(25));
    }

    public function testRemove(): void
    {
        $list = new SortedLinkedList();
        $list->insert(10);
        $list->insert(5);
        $list->insert(15);

        $this->assertTrue($list->remove(10)); // Middle (or rather new head after 5 is inserted)
        $this->assertEquals([5, 15], $list->toArray());
        $this->assertCount(2, $list);

        $this->assertTrue($list->remove(5)); // Head
        $this->assertEquals([15], $list->toArray());

        $this->assertTrue($list->remove(15)); // Last
        $this->assertEquals([], $list->toArray());
        $this->assertCount(0, $list);

        $this->assertFalse($list->remove(100)); // Not found
    }

    public function testTypeResetAfterClear(): void
    {
        $list = new SortedLinkedList();
        $list->insert(1);
        $this->assertSame(ValueType::INTEGER, $list->getType());

        $list->remove(1);
        $this->assertNull($list->getType());

        $list->insert('string'); // Should not throw exception now
        $this->assertSame(ValueType::STRING, $list->getType());
    }

    public function testFirstAndLast(): void
    {
        $list = new SortedLinkedList();
        $this->assertNull($list->first());
        $this->assertNull($list->last());

        $list->insert(10);
        $this->assertEquals(10, $list->first());
        $this->assertEquals(10, $list->last());

        $list->insert(5);
        $list->insert(15);
        $this->assertEquals(5, $list->first());
        $this->assertEquals(15, $list->last());
    }

    public function testFirstAndLastDescending(): void
    {
        $list = new SortedLinkedList(false);
        $list->insert(10);
        $list->insert(5);
        $list->insert(15);

        $this->assertEquals(15, $list->first());
        $this->assertEquals(5, $list->last());
    }

    public function testClear(): void
    {
        $list = new SortedLinkedList();
        $list->insert(1);
        $list->insert(2);

        $list->clear();
        $this->assertCount(0, $list);
        $this->assertNull($list->first());
        $this->assertNull($list->last());
        $this->assertNull($list->getType());
        $this->assertEquals([], $list->toArray());
    }
}
