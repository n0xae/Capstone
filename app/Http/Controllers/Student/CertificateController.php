<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Certificate;

class CertificateController extends Controller
{
    public function index()
    {
        $certificates = Certificate::with('course')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('student.certificates', compact('certificates'));
    }

    public function show(Certificate $certificate)
    {
        $this->authorizeCertificate($certificate);

        $certificate->load(['course', 'user']);

        return view('student.certificate', compact('certificate'));
    }

    public function download(Certificate $certificate)
    {
        $this->authorizeCertificate($certificate);

        $certificate->load(['course', 'user']);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.certificate', compact('certificate'));

        return $pdf->download('certificate-' . $certificate->certificate_number . '.pdf');
    }

    private function authorizeCertificate(Certificate $certificate)
    {
        if ($certificate->user_id !== auth()->id()) {
            abort(403, 'Unauthorized access.');
        }
    }
}