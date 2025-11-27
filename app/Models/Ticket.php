<?php

namespace App\Models;

use App\Models\Document;
use App\Models\DocumentRequest;
use App\Models\TicketNotification;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    use HasFactory;

    public const STATUSES = ['new', 'in_progress', 'completed'];
    public const TYPES = ['1', '2', '3'];
    public const TRANSPORTS = ['air', 'land', 'sea'];

    protected $fillable = [
        'user_id',
        'agent_id',
        'title',
        'ticket_type',
        'transport_mode',
        'product',
        'country_origin',
        'country_destination',
        'status',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'agent_id' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function documentRequests(): HasMany
    {
        return $this->hasMany(DocumentRequest::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(TicketNotification::class);
    }
}
