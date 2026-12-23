<?php

namespace App\Modules\Category\DTOs;

class CreateCategoryWaveDTO
{
    public function __construct(
        public readonly string $title,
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
            title: $data['title'],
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
            'title' => $this->title,
        ];
    }
}
