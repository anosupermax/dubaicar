<?php

namespace App\Services;

use App\Models\LoanApplication;
use Barryvdh\DomPDF\Facade\Pdf;

class LoanApplicationPdf
{
    public function render(LoanApplication $application): string
    {
        return Pdf::loadView('loan-applications.pdf', [
            'application' => $application,
            'logoUrl' => $this->localFileUrl(public_path('images/dcc-logo.png')),
        ])
            ->setPaper('a4')
            ->setOption([
                'chroot' => base_path(),
                'isRemoteEnabled' => false,
            ])
            ->output();
    }

    private function localFileUrl(string $path): ?string
    {
        $realPath = realpath($path);
        if (! $realPath) {
            return null;
        }

        $normalizedPath = str_replace('\\', '/', $realPath);

        return 'file://'.$normalizedPath;
    }
}
