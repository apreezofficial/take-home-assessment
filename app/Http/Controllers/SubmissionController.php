<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use App\Repositories\SubmissionRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SubmissionController extends Controller
{
    protected $submissionRepository;

    public function __construct(SubmissionRepositoryInterface $submissionRepository)
    {
        $this->submissionRepository = $submissionRepository;
    }

    public function index($assignmentId)
    {
        $submissions = $this->submissionRepository->findByAssignment($assignmentId);
        return view('assignments.submissions', compact('submissions'));
    }

    public function show($id)
    {
        $submission = $this->submissionRepository->find($id);
        return view('submissions.show', compact('submission'));
    }

    public function store(Request $request, $assignmentId)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,docx,zip|max:20480', // 20MB max
        ]);

        $submission = $this->submissionRepository->create($request->file('file'), $assignmentId);
        return redirect()->route('assignments.submissions', $assignmentId)->with('success', 'Submission successful!');
    }

    public function download($id)
    {
        $submission = $this->submissionRepository->find($id);
        return Storage::disk('s3')->download($submission->file_path);
    }

    public function destroy($id)
    {
        $this->submissionRepository->delete($id);
        return redirect()->back()->with('success', 'Submission deleted successfully.');
    }
}