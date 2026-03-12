<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserClient extends Model
{
    use HasFactory;

    protected $table = 'users_clients';

    protected $fillable = [
        'user_id',
        'client_id',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
