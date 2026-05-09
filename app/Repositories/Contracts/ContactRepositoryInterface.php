<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface ContactRepositoryInterface extends BaseRepositoryInterface
{
    public function getUnread(): Collection;
    public function markAsRead(int $id): bool;
}
