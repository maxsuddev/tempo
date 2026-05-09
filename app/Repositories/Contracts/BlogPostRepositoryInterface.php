<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface BlogPostRepositoryInterface extends BaseRepositoryInterface
{
    public function getPublished(int $limit = 3): Collection;
    public function getByCategory(int $categoryId): Collection;
}
