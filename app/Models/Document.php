<?php

namespace App\Models;

use App\Models\DocumentRequest;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'uploaded_by',
        'document_request_id',
        'original_name',
        'stored_name',
        'mime_type',
        'size',
        'disk',
    ];

    protected $casts = [
        'ticket_id' => 'integer',
        'uploaded_by' => 'integer',
        'document_request_id' => 'integer',
        'size' => 'integer',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function request(): BelongsTo
    {
        return $this->belongsTo(DocumentRequest::class, 'document_request_id');
    }

    public function storagePath(): string
    {
        return "tickets/{$this->ticket_id}/{$this->stored_name}";
    }
}
