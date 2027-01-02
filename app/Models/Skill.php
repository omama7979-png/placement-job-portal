<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Skill extends Model
{
    protected $fillable = ['name'];

    /** @return BelongsToMany<CandidateProfile, $this> */
    public function candidates(): BelongsToMany
    {
        return $this->belongsToMany(CandidateProfile::class, 'candidate_skill')
            ->withTimestamps();
    }

    /** @return BelongsToMany<Opportunity, $this> */
    public function opportunities(): BelongsToMany
    {
        return $this->belongsToMany(Opportunity::class, 'opportunity_skill')
            ->withTimestamps();
    }
}
