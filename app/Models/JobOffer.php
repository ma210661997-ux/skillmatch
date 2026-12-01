<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobOffer extends Model
{
    protected $fillable = [
        'company_profile_id', 'title', 'description',
        'location', 'contract_type', 'salary', 'is_active',
    ];

    public function company()
    {
        return $this->belongsTo(CompanyProfile::class, 'company_profile_id');
    }

    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'job_offer_skill')->withTimestamps();
    }

    public function applications()
    {
        return $this->hasMany(JobApplication::class);
    }
}