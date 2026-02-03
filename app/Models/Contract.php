<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'amount',
        'file_path',
        'status',
        'start_date',
        'end_date',
        'client_name',
        'contractor_name',
        'payment_terms',
        'terms_conditions',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
