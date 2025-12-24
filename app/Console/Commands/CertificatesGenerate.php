<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Student;
use App\Services\S3StorageService;
use PDF;

class CertificatesGenerate extends Command
{
    protected $signature = 'certificates:generate {semester}';
    protected $description = 'Generate certificates for students for a given semester';

    protected $s3StorageService;

    public function __construct(S3StorageService $s3StorageService)
    {
        parent::__construct();
        $this->s3StorageService = $s3StorageService;
    }

    public function handle()
    {
        $semester = $this->argument('semester');
        $students = Student::where('semester', $semester)->get();

        foreach ($students as $student) {
            $this->generateCertificate($student);
        }

        $this->info('Certificates generated successfully.');
    }

    protected function generateCertificate($student)
    {
        $pdf = PDF::loadView('certificates.template', compact('student'));
        $fileName = "certificates/{$student->id}_certificate.pdf";

        $this->s3StorageService->upload($fileName, $pdf->output());
    }
}