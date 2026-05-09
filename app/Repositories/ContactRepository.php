<?php

namespace App\Repositories;

use App\Models\Contact;
use App\Repositories\Contracts\ContactRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ContactRepository extends BaseRepository implements ContactRepositoryInterface
{
    public function __construct(Contact $model)
    {
        parent::__construct($model);
    }

    public function getUnread(): Collection
    {
        return $this->model->where('status', 'new')->get();
    }

    public function markAsRead(int $id): bool
    {
        $contact = $this->find($id);
        return $contact->update(['status' => 'read']);
    }
}
