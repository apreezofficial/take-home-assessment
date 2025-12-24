<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Submission;
use App\Repositories\AssignmentRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AssignmentController extends Controller
{
    protected $assignmentRepository;

    public function __construct(AssignmentRepositoryInterface $assignmentRepository)
    {
        $this->assignmentRepository = $assignmentRepository;
    }

    public function submit(Request $request, $assignmentId)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,docx,zip|max:20480', // Max 20MB
        ]);

        $submission = $this->assignmentRepository->submitAssignment($assignmentId, $request->file('file'));

        return response()->json(['message' => 'Assignment submitted successfully', 'submission' => $submission], 201);
    }

    public function submissions($assignmentId)
    {
        $submissions = $this->assignmentRepository->getSubmissions($assignmentId);

        return view('assignments.submissions', compact('submissions'));
    }

    public function download($submissionId)
    {
        $submission = $this->assignmentRepository->findSubmission($submissionId);

        if (!$submission) {
            return response()->json(['message' => 'Submission not found'], 404);
        }

        return Storage::download($submission->file_path);
    }

    public function grade(Request $request, $submissionId)
    {
        $request->validate([
            'grade' => 'required|numeric|min:0|max:100',
        ]);

        $this->assignmentRepository->gradeSubmission($submissionId, $request->input('grade'));

        return response()->json(['message' => 'Submission graded successfully']);
    }

    public function delete($submissionId)
    {
        $this->assignmentRepository->deleteSubmission($submissionId);

        return response()->json(['message' => 'Submission deleted successfully']);
    }
}