<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    public function index()
    {
        $submissions = Submission::with(['assignment', 'user'])->latest()->paginate(10);
        return view('admin.submissions.index', compact('submissions'));
    }

    public function edit(Submission $submission)
    {
        return view('admin.submissions.edit', compact('submission'));
    }

    public function update(Request $request, Submission $submission)
    {
        $validated = $request->validate([
            'score' => 'required|integer|min:0',
        ]);

        $validated['graded_at'] = now();

        $submission->update($validated);

        return redirect()->route('admin.submissions.index')
            ->with('success', 'Submission graded successfully.');
    }

    public function destroy(Submission $submission)
    {
        $submission->delete();
        return redirect()->route('admin.submissions.index')
            ->with('success', 'Submission deleted successfully.');
    }
}