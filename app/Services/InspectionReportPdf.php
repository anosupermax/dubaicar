<?php

namespace App\Services;

use App\Models\InspectionReport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class InspectionReportPdf
{
    public function render(InspectionReport $inspectionReport): string
    {
        $inspectionReport->loadMissing(['vehicle', 'customer', 'inspector']);
        $photos = $this->photos($inspectionReport->photos ?? []);
        $issuePhotos = $this->photos($inspectionReport->key_issue_photos ?? []);
        $coverPhotoPath = $this->privatePhotoUrl($inspectionReport->cover_photo_path);

        return Pdf::loadView('inspection-reports.pdf', [
            'inspectionReport' => $inspectionReport,
            'logoUrl' => $this->localFileUrl(public_path('images/dcc-logo.png')),
            'coverPhotoPath' => $coverPhotoPath,
            'photos' => $photos,
            'issuePhotos' => $issuePhotos,
        ])
            ->setPaper('a4')
            ->setOption([
                'chroot' => base_path(),
                'isRemoteEnabled' => false,
            ])
            ->output();
    }

    private function photos(array $photos): array
    {
        $result = [];
        foreach ($photos as $photo) {
            $path = is_array($photo) ? ($photo['path'] ?? null) : $photo;
            $result[] = [
                'path' => $this->privatePhotoUrl($path),
                'caption' => is_array($photo) ? ($photo['caption'] ?? null) : null,
            ];
        }

        return $result;
    }

    private function privatePhotoUrl(?string $path): ?string
    {
        if (! $path || ! Storage::disk('private')->exists($path)) {
            return null;
        }

        return $this->localFileUrl(Storage::disk('private')->path($path));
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
