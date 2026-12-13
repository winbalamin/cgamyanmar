<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembershipApplication extends Model
{
    protected $fillable = [
        'name', 'nrc', 'degree', 'graduation_year', 'university', 'email', 'phone',
        'occupation', 'organisation', 'address', 'message', 'status', 'admin_note',
    ];

    public const STATUSES = [
        'pending'  => ['my' => 'စိစစ်ဆဲ', 'en' => 'Pending'],
        'approved' => ['my' => 'အတည်ပြုပြီး', 'en' => 'Approved'],
        'rejected' => ['my' => 'ပယ်ချပြီး', 'en' => 'Rejected'],
    ];

    public function getStatusLabelAttribute(): string
    {
        $s = self::STATUSES[$this->status] ?? ['my' => $this->status, 'en' => $this->status];

        return $s[app()->getLocale()] ?? $s['en'];
    }
}
