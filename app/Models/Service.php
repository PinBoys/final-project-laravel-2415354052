<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    // Ini yang tadi membuat error 500 (Mass Assignment), sekarang sudah lengkap ada "price"
    protected $fillable = ["name", "price", "description", "status"];

    protected function casts(): array
    {
        return [
            "status" => "boolean",
            "price" => "integer",
        ];
    }

    public function subscriptions(): HasMany
    {
        // Model Subscription belum kita buat, jadi abaikan saja dulu
        return $this->hasMany(Subscription::class);
    }
}