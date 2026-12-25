<?php

namespace App\Data;

use BackedEnum;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection;

/**
 * @implements Arrayable<string, mixed>
 */
abstract readonly class BaseData implements Arrayable
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return array_map(
            static function (mixed $value): mixed {
                if ($value instanceof Arrayable) {
                    return $value->toArray();
                }

                if ($value instanceof BackedEnum) {
                    return $value->value;
                }

                return $value;
            },
            get_object_vars($this),
        );
    }

    /**
     * @return Collection<string, mixed>
     */
    public function toCollection(): Collection
    {
        return collect($this->toArray());
    }
}
