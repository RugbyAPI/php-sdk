<?php

declare(strict_types=1);

namespace RugbyApi;

/**
 * One answer. It reads like an array: $answer['name'], count($answer), and foreach goes through this page.
 * items() goes through every page.
 *
 * @implements \ArrayAccess<int|string, mixed>
 * @implements \IteratorAggregate<int|string, mixed>
 */
final class Response implements \ArrayAccess, \Countable, \IteratorAggregate, \JsonSerializable
{
    /**
     * @param mixed                 $data    what was asked for
     * @param array<string, mixed>  $meta    what came beside it: counts, paging and notes
     * @param array<string, string> $headers with lower case names
     * @param array<string, mixed>  $params
     */
    public function __construct(
        public readonly mixed $data,
        public readonly array $meta,
        public readonly array $headers,
        private readonly ?Client $client,
        private readonly string $path,
        private readonly array $params,
    ) {
    }

    /**
     * The rows of this page, or none when the answer is one record.
     *
     * @return list<mixed>
     */
    public function rows(): array
    {
        return is_array($this->data) && array_is_list($this->data) ? $this->data : [];
    }

    /** The page after this one, or null when this is the last. */
    public function next(): ?self
    {
        ['page' => $page, 'pages' => $pages] = $this->meta + ['page' => null, 'pages' => null];
        if ($this->client === null || !is_int($page) || !is_int($pages) || $page >= $pages) {
            return null;
        }
        $next = $this->client->get($this->path, ['page' => $page + 1] + $this->params);
        // An empty page is the end, whatever the count says.
        return $next->rows() === [] ? null : $next;
    }

    /**
     * This page and every one after it, each asked for as it is reached.
     *
     * @return \Generator<int, self>
     */
    public function pages(): \Generator
    {
        for ($page = $this; $page !== null; $page = $page->next()) {
            yield $page;
        }
    }

    /**
     * The rows of every page, or the first so many.
     *
     * @return \Generator<int, mixed>
     */
    public function items(?int $max = null): \Generator
    {
        $n = 0;
        if ($max !== null && $max < 1) {
            return;
        }
        foreach ($this->pages() as $page) {
            foreach ($page->rows() as $row) {
                yield $n => $row;
                if (++$n === $max) {
                    return;
                }
            }
        }
    }

    /** @return \ArrayIterator<int|string, mixed> */
    public function getIterator(): \ArrayIterator
    {
        return new \ArrayIterator((array) $this->data);
    }

    public function count(): int
    {
        return count((array) $this->data);
    }

    public function offsetExists(mixed $offset): bool
    {
        return is_array($this->data) && isset($this->data[$offset]);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return is_array($this->data) ? $this->data[$offset] : null;
    }

    public function offsetSet(mixed $offset, mixed $value): never
    {
        throw new \LogicException('An answer cannot be changed. Copy its data first.');
    }

    public function offsetUnset(mixed $offset): never
    {
        throw new \LogicException('An answer cannot be changed. Copy its data first.');
    }

    public function jsonSerialize(): mixed
    {
        return $this->data;
    }
}
