<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\ContactResource;
use App\Repositories\Contracts\ContactRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function __construct(
        private readonly ContactRepositoryInterface $contactRepo
    ) {}

    public function index(): View
    {
        $contacts = $this->contactRepo->paginate(15);
        return view('admin.contacts.index', compact('contacts'));
    }

    public function show(int $id): View
    {
        $contact = $this->contactRepo->find($id);
        $this->contactRepo->markAsRead($id);
        return view('admin.contacts.show', compact('contact'));
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->contactRepo->delete($id);

        return redirect()->route('admin.contacts.index')
            ->with('success', 'Message deleted successfully.');
    }
}
