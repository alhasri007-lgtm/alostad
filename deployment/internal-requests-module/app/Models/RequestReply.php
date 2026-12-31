<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RequestReply extends Model
{
    use HasFactory;

    protected $fillable = ['branch_request_id', 'user_id', 'body'];

    public function branchRequest(): BelongsTo
    {
        return $this->belongsTo(BranchRequest::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
