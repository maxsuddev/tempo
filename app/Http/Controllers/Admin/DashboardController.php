<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\ServiceRepositoryInterface;
use App\Repositories\Contracts\ProjectRepositoryInterface;
use App\Repositories\Contracts\BlogPostRepositoryInterface;
use App\Repositories\Contracts\ContactRepositoryInterface;

class DashboardController extends Controller
{
    public function __construct(
        private readonly ServiceRepositoryInterface $serviceRepo,
        private readonly ProjectRepositoryInterface $projectRepo,
        private readonly BlogPostRepositoryInterface $blogPostRepo,
        private readonly ContactRepositoryInterface $contactRepo,
    ) {}

    public function index()
    {
        $stats = [
            'services' => $this->serviceRepo->all()->count(),
            'projects' => $this->projectRepo->all()->count(),
            'posts' => $this->blogPostRepo->all()->count(),
            'messages' => $this->contactRepo->all()->count(),
            'unread_messages' => $this->contactRepo->getUnread()->count(),
        ];

        $recentMessages = $this->contactRepo->paginate(5);

        return view('admin.dashboard.index', compact('stats', 'recentMessages'));
    }
}
