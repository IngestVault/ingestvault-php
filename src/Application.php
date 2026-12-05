<?php

declare(strict_types=1);

namespace IngestVault;

final readonly class Application
{
    /**
     * @param string $state 'active', or 'over_limit' when the application is beyond the organization's included and paid applications; its ingest, source URLs and replays are then refused.
     */
    public function __construct(
        public string $id,
        public string $name,
        public \DateTimeImmutable $createdAt,
        public string $state,
        public ?string $requestId,
    ) {}

    /**
     * @internal
     *
     * @param array<mixed> $item
     */
    public static function fromArray(array $item, ?string $requestId): ?self
    {
        $id = $item['id'] ?? null;
        $name = $item['name'] ?? null;
        $createdAt = Timestamp::parse($item['created_at'] ?? null);
        $state = $item['state'] ?? null;

        if (! is_string($id) || ! is_string($name) || $createdAt === null || ! is_string($state)) {
            return null;
        }

        return new self($id, $name, $createdAt, $state, $requestId);
    }
}
