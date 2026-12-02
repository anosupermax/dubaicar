<?php

namespace App\Services;

use App\Models\InspectionLetter;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class InspectionLetterPdf
{
    public function render(InspectionLetter $inspectionLetter): string
    {
        $photoPath = $inspectionLetter->car_photo_path;

        return Pdf::loadView('inspection-letters.pdf', [
            'inspectionLetter' => $inspectionLetter,
            'logoUrl' => $this->localFileUrl(public_path('images/dcc-logo.png')),
            'carPhotoPath' => $photoPath && Storage::disk('private')->exists($photoPath)
                ? $this->localFileUrl(Storage::disk('private')->path($photoPath))
                : null,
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
