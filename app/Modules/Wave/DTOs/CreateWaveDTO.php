<?php

namespace App\Modules\Wave\DTOs;

class CreateWaveDTO
{
    public function __construct(
        // Define your DTO properties here.
        // Example:
        // public readonly string $title,
        // public readonly ?string $description,
        // public readonly int $userId,
    ) {}

    /**
     * Create a DTO instance from an array.
     *
     * Example:
     * $dto = self::fromArray([
     *     'title' => 'Laravel Training',
     *     'description' => 'Laravel and React training',
     *     'userId' => 1,
     * ]);
     */
    public static function fromArray(array $data): self
    {
        return new self(
            // Map array values to constructor properties.
            // Example:
            // title: $data['title'],
            // description: $data['description'] ?? null,
            // userId: $data['userId'],
        );
    }

    /**
     * Convert the DTO into an array.
     *
     * Example:
     * $data = $dto->toArray();
     */
    public function toArray(): array
    {
        return [
            // Map constructor properties to array keys.
            // Example:
            // 'title' => $this->title,
            // 'description' => $this->description,
            // 'userId' => $this->userId,
        ];
    }
}
