<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function create()
    {
        $categories = [
            'Web Development',
            'Mobile Development',
            'Design',
            'Design & Creative',
            'Writing',
            'Marketing',
            'Marketing & Sales',
            'Data Entry',
            'AI Services',
            'Translation',
            'Admin & Support',
            'Finance & Accounting',
            'Legal',
            'HR & Training',
            'Engineering & Architecture',
            'General',
        ];
        return view('jobs.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $categories = [
            'Web Development',
            'Mobile Development',
            'Design',
            'Design & Creative',
            'Writing',
            'Marketing',
            'Marketing & Sales',
            'Data Entry',
            'AI Services',
            'Translation',
            'Admin & Support',
            'Finance & Accounting',
            'Legal',
            'HR & Training',
            'Engineering & Architecture',
            'General',
        ];

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'budget' => 'nullable|numeric|min:0',
            'category' => 'nullable|string|in:' . implode(',', $categories),
        ]);

        $validated['user_id'] = Auth::id();

        Job::create($validated);

        return redirect()->route('jobs.my')->with('success', 'Job posted successfully!');
    }

    public function myJobs()
    {
        $jobs = Job::where('user_id', Auth::id())->latest()->get();
        return view('jobs.my', compact('jobs'));
    }

    public function show(Job $job)
    {
        $job->load('user');
        $hasApplied = $job->applications()->where('user_id', Auth::id())->exists();

        return view('jobs.show', compact('job', 'hasApplied'));
    }

    public function applications(Job $job)
    {
        // Ensure only job owner can view applications
        if ($job->user_id !== Auth::id()) {
            abort(403, 'You can only view applications for your own jobs.');
        }

        $applications = $job->applications()->with('user')->latest()->get();

        return view('jobs.applications', compact('job', 'applications'));
    }

    public function index(Request $request)
    {
        $query = Job::with('user')->whereDoesntHave('applications', function($q) {
            $q->where('status', 'accepted');
        })->latest();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('budget_min')) {
            $query->where('budget', '>=', $request->budget_min);
        }

        if ($request->filled('budget_max')) {
            $query->where('budget', '<=', $request->budget_max);
        }

        $jobs = $query->paginate(10);

        // Get available categories for filter options
        $categories = Job::distinct('category')->pluck('category')->filter()->values();

        return view('jobs.index', compact('jobs', 'categories'));
    }
}
