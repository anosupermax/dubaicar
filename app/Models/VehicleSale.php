<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleSale extends Model
{
    protected $fillable = [
        'stock_number', 'make', 'model', 'year', 'vin', 'plate_number', 'color',
        'mileage', 'description', 'image_path', 'image_paths', 'price_kobo', 'deposit_kobo', 'balance_kobo',
        'owner_full_name', 'owner_phone', 'owner_address',
        'buyer_customer_id', 'buyer_name', 'buyer_phone', 'sale_price_kobo',
        'payment_status', 'sale_status', 'sale_date', 'sales_officer_id', 'documents',
    ];

    protected $casts = ['sale_date' => 'date', 'documents' => 'array', 'image_paths' => 'array'];

    public function buyer() { return $this->belongsTo(Customer::class, 'buyer_customer_id'); }
    public function payments() { return $this->hasMany(Payment::class); }

    /** Public URL for the listing photo, with a gallery fallback. */
    public function getDisplayImageAttribute(): string
    {
        if ($this->image_path) {
            if (str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://')) {
                return $this->image_path;
            }

            $path = str_starts_with($this->image_path, 'storage/')
                ? substr($this->image_path, 8)
                : $this->image_path;
            if (str_starts_with($path, 'images/')) {
                return asset($path);
            }

            $index = array_search($path, $this->stored_image_paths, true);

            return $this->carPhotoUrl($path, $index === false ? 0 : $index);
        }
        $pool = ['images/car-bmw.jpg', 'images/car-red.jpg', 'images/car-porsche.jpg', 'images/car-mustang.jpg', 'images/car-audi.jpg', 'images/car-white.jpg'];
        return asset($pool[((int) $this->id) % count($pool)]);
    }

    public function getStoredImagePathsAttribute(): array
    {
        $paths = $this->image_paths ?? [];
        if ($paths === [] && $this->image_path) {
            $paths = [$this->image_path];
        }

        return collect($paths)
            ->filter(fn ($path) => is_string($path) && $path !== '')
            ->map(fn (string $path) => str_starts_with($path, 'storage/') ? substr($path, 8) : $path)
            ->unique()
            ->values()
            ->all();
    }

    public function getDisplayImagesAttribute(): array
    {
        $images = collect($this->stored_image_paths)
            ->map(function (string $path) {
                if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                    return $path;
                }

                if (str_starts_with($path, 'images/')) {
                    return asset($path);
                }

                $index = array_search($path, $this->stored_image_paths, true);

                return $this->carPhotoUrl($path, $index === false ? 0 : $index);
            })
            ->all();

        return $images !== [] ? $images : [$this->display_image];
    }

    private function carPhotoUrl(string $path, int $index): string
    {
        return route('public.car-photo', [
            'car' => $this->getKey(),
            'index' => $index,
            'v' => substr(md5($path), 0, 12),
        ]);
    }
}
