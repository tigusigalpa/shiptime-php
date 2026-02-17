<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\DTOs;

/**
 * Represents a paginated response
 *
 * @template T
 */
class PagedResponse
{
    /**
     * @param array<T> $content Array of items
     * @param int $page Current page number
     * @param int $size Items per page
     * @param int $totalElements Total number of elements
     * @param int $totalPages Total number of pages
     * @param bool $last Is this the last page
     */
    public function __construct(
        public readonly array $content,
        public readonly int $page,
        public readonly int $size,
        public readonly int $totalElements,
        public readonly int $totalPages,
        public readonly bool $last
    ) {
    }

    /**
     * Create from array
     *
     * @param array<string, mixed> $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            content: $data['content'] ?? [],
            page: $data['page'] ?? 0,
            size: $data['size'] ?? 0,
            totalElements: $data['totalElements'] ?? 0,
            totalPages: $data['totalPages'] ?? 0,
            last: $data['last'] ?? false
        );
    }
}
