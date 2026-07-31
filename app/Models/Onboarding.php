<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Onboarding extends Model
{
    protected $fillable = [
        'member_id', 'full_name', 'phone', 'status',
        'email', 'dob',
        'bank_name', 'account_number',
        'ifsc_code', 'address_line1','address_line2','city','state','postal_code','country','status','rejection_reason',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function hrApprover()
    {
        return $this->belongsTo(User::class, 'hr_approved_by');
    }

    public function managerApprover()
    {
        return $this->belongsTo(User::class, 'manager_approved_by');
    }

    public function directorApprover()
    {
        return $this->belongsTo(User::class, 'director_approved_by');
    }
}
