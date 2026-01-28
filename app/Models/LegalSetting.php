<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LegalSetting extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'business_name',
        'trade_registry',
        'legal_address',
        'phone',
        'email',
        'tax_id',
        'additional_info',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'additional_info' => 'array',
        ];
    }

    /**
     * Get the singleton instance.
     */
    public static function getInstance(): self
    {
        $instance = self::first();
        if (! $instance) {
            $instance = self::create([
                'business_name' => '',
                'legal_address' => '',
                'phone' => '',
                'email' => '',
            ]);
        }

        return $instance;
    }

    /**
     * Update settings.
     */
    public function updateSettings(array $data): void
    {
        $this->update($data);
    }
}
