<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Events\CommentCreated;
use App\Events\CommentApproved;
use App\Events\CommentRejected;

class Comment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'post_id',
        'user_id',
        'content',
        'status',
        'moderated_at',
        'moderated_by',
    ];

    protected $casts = [
        'moderated_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::created(function ($comment) {
            event(new CommentCreated($comment));
        });
    }

    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function moderator()
    {
        return $this->belongsTo(User::class, 'moderated_by');
    }

    public function approve($moderatorId)
    {
        $this->status = 'approved';
        $this->moderated_at = now();
        $this->moderated_by = $moderatorId;
        $this->save();

        event(new CommentApproved($this));

        return $this;
    }

    public function reject($moderatorId)
    {
        $this->status = 'rejected';
        $this->moderated_at = now();
        $this->moderated_by = $moderatorId;
        $this->save();

        event(new CommentRejected($this));

        return $this;
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isApproved()
    {
        return $this->status === 'approved';
    }

    public function isRejected()
    {
        return $this->status === 'rejected';
    }
}
