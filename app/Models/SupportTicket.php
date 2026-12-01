<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupportTicket extends Model
{
    use HasFactory;

    protected $table = 'support_tickets';

    protected $fillable = [
        'title',
        'description',
        'category',
        'priority',
    ];

    const CATEGORIES = [
        'hardware',
        'software',
        'red',
        'otros',
    ];

    const PRIORITIES = [
        'baja',
        'media',
        'alta',
    ];

    const STATUSES = [
        'pendiente',
        'en_proceso',
        'resuelto',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
