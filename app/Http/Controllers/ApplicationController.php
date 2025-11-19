<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Request $request, Job $job)
    {
        $request->validate([
            'cover_letter' => 'required|string|min:50|max:2000',
        ]);

        // Check if user already applied
        if (Application::where('user_id', Auth::id())->where('job_id', $job->id)->exists()) {
            return back()->with('error', 'You have already applied to this job.');
        }

        // Check if user is the job owner
        if ($job->user_id === Auth::id()) {
            return back()->with('error', 'You cannot apply to your own job.');
        }

        Application::create([
            'user_id' => Auth::id(),
            'job_id' => $job->id,
            'cover_letter' => $request->cover_letter,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Your application has been submitted successfully!');
    }

    public function index()
    {
        $applications = Application::where('user_id', Auth::id())
            ->with('job')
            ->latest()
            ->get();

        return view('applications.index', compact('applications'));
    }

    public function show(Application $application)
    {
        // Ensure user owns this application
        if ($application->user_id !== Auth::id()) {
            abort(403);
        }

        $application->load('job');

        return view('applications.show', compact('application'));
    }

    public function update(Request $request, Application $application)
    {
        $request->validate([
            'status' => 'required|in:pending,accepted,rejected',
        ]);

        // Ensure only job owner can update application status
        if ($application->job->user_id !== Auth::id()) {
            abort(403, 'You can only update applications for your own jobs.');
        }

        $application->update([
            'status' => $request->status,
        ]);

        $statusMessage = $request->status === 'accepted' ? 'accepted' : 'rejected';

        return back()->with('success', "Application has been {$statusMessage} successfully!");
    }
}
