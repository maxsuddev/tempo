<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProjectResource;
use App\Repositories\Contracts\ProjectRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function __construct(
        private readonly ProjectRepositoryInterface $projectRepo
    ) {}

    public function index(): View
    {
        $projects = $this->projectRepo->paginate(10);
        return view('admin.projects.index', compact('projects'));
    }

    public function create(): View
    {
        return view('admin.projects.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:projects,slug',
            'description' => 'required|string',
            'image' => 'nullable|string|max:255',
            'technologies' => 'nullable|array',
            'technologies.*' => 'string|max:100',
            'status' => 'required|in:completed,in_progress,planning',
        ]);

        $this->projectRepo->create($data);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project created successfully.');
    }

    public function edit(int $id): View
    {
        $project = $this->projectRepo->find($id);
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:projects,slug,' . $id,
            'description' => 'required|string',
            'image' => 'nullable|string|max:255',
            'technologies' => 'nullable|array',
            'technologies.*' => 'string|max:100',
            'status' => 'required|in:completed,in_progress,planning',
        ]);

        $this->projectRepo->update($id, $data);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->projectRepo->delete($id);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project deleted successfully.');
    }
}
