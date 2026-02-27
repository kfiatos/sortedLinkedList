# Sorted Linked List Library

A PHP library providing a `SortedLinkedList` implementation that maintains elements in sorted order with type safety.

## Features 

- **Type Consistency**: A single list instance can hold either `int` or `string` values. The type is determined by the first inserted element.
- **Sorted Insertion**: Elements are automatically placed in their correct position (Ascending or Descending).
- **Search and Removal**: Support for checking existence via `contains()` and removing elements via `remove()`.
- **Finding last or first**: Quickly access the `first()` and `last()` elements.
- **Cleanup**: `clear()` the list to empty it and reset the allowed type.
- **Usability**: Implements `Countable` and `IteratorAggregate` for seamless integration with PHP's native functions and loops.
- **Static Analysis**: Configured with PHPStan at the maximum level.
- **Coding Standards**: Enforced with PHP-CS-Fixer.
- **Docker**: Easy to run and test using Docker.

## Requirements

- PHP 8.3 or higher (local environment)
- Docker (optional)

## Installation

```bash
composer install
```

## Usage

```php
use ShipMonk\SortedLinkedList\SortedLinkedList;

// Initialize an ascending list (default)
$list = new SortedLinkedList(ascending: true);
$list->insert(10);
$list->insert(5);
$list->insert(20);

echo count($list); // 3
echo $list->first(); // 5
echo $list->last(); // 20

foreach ($list as $value) {
    echo $value . ", "; // 5, 10, 20,
}

// Search and Removal
$list->contains(10); // true
$list->remove(10);   // true
$list->contains(10); // false

// Descending order support
$descList = new SortedLinkedList(ascending: false);
$descList->insert(10);
$descList->insert(20);
echo $descList->first(); // 20
```

### Type Consistency

The first inserted element decides the accepted `ValueType`. Attempting to insert a different type will throw an `InvalidArgumentException`. The type restriction is reset when the list becomes empty via `remove()` or `clear()`.

```php
$list = new SortedLinkedList();
$list->insert(1);
$list->insert('string'); // Throws InvalidArgumentException

$list->clear();
$list->insert('string'); // Now accepted
```

## Development and Testing (Docker)

### Build the environment

```bash
docker build -t shipmonk-lib .
```

### Run Tests

```bash
docker run --rm shipmonk-lib vendor/bin/phpunit
```

### Run Static Analysis (PHPStan)

```bash
docker run --rm shipmonk-lib vendor/bin/phpstan analyse
```

### Run Coding Style Fixer

```bash
docker run --rm -v $(pwd):/app shipmonk-lib vendor/bin/php-cs-fixer fix
```
