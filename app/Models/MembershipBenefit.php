<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MembershipBenefit extends Model
{
    use HasFactory;

    protected $fillable = [
        'membership_plan_id',
        'benefit',
        'order'
    ];

    // Relasi dengan membership plan
    public function membershipPlan()
    {
        return $this->belongsTo(MembershipPlan::class);
    }
}
