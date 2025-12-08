<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'subdomain',
        'color',
        'logo',
        'payment_status',
        'subscription_expiry',
        'razorpay_customer_id',
        'razorpay_subscription_id',
        'plan_id',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function siteTransactions()
    {
        return $this->hasMany(SiteTransaction::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }
}
