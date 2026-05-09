<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface ProjectRepositoryInterface extends BaseRepositoryInterface
{
    public function getCompleted(int $limit = 3): Collection;
    public function getByStatus(string $status): Collection;
}
