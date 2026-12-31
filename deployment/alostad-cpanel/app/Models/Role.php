<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    protected $fillable = ['name', 'label', 'description', 'guard_name'];

    public function defaultForJobTitles(): BelongsToMany
    {
        return $this->belongsToMany(JobTitle::class, 'job_title_role');
    }
}
