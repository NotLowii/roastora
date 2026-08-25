<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $status = $request->string('status')->toString();

        $projects = Project::query()
            ->with('owner')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when(
                $status,
                fn ($query) => $query->where('status', $status)
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.projects.index', [
            'projects' => $projects,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function updateStatus(Request $request, Project $project): RedirectResponse
    {
        $data = $request->validate([
            'status' => [
                'required',
                'string',
                'max:50',
            ],
        ]);

        $project->update([
            'status' => $data['status'],
        ]);

        return back()->with('success', 'Project status updated.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        try {
            $project->delete();

            return back()->with('success', 'Project deleted successfully.');
        } catch (Throwable $e) {
            return back()->with(
                'error',
                'This project cannot be deleted because related records still exist.'
            );
        }
    }
}