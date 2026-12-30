<?php

namespace App\Data\Project;

use App\Data\BaseData;

final readonly class StoreProjectData extends BaseData
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public readonly string $title,
        public readonly string $description,
    ) {}
}
