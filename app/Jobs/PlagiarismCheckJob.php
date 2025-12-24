<?php

namespace App\Jobs;

use App\Models\Submission;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class PlagiarismCheckJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $submission;

    public function __construct(Submission $submission)
    {
        $this->submission = $submission;
    }

    public function handle()
    {
        // Simulate plagiarism check with a delay
        sleep(5);

        // Simulate a random similarity percentage
        $similarityPercentage = rand(0, 100);

        // Log the result for demonstration purposes
        Log::info('Plagiarism check completed for submission ID: ' . $this->submission->id . ' with similarity: ' . $similarityPercentage . '%');

        // Here you would typically update the submission record with the plagiarism result
        // $this->submission->update(['similarity_percentage' => $similarityPercentage]);
    }
}