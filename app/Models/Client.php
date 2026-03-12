<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $table = 'm_clients';

    protected $fillable = [
        'code',
        'name',
        'channel_integration_id',
        'channel_api_token',
        'channel_pa_customer_id',
        'channel_sender_name',
        'channel_sender_email',
        'channel_account_name',
        'channel_phone_number',
        'balance',
        'balance_updated',
        'email',
        'address',
        'pic',
        'pic_phone',
        'status',
        'non_inactive_date',
        'delete_flag',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by'
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function modificator()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $lastCode = static::selectRaw("code")
                ->where('delete_flag', '0')
                ->where('code', 'like', 'CLN%')
                ->orderByRaw("CAST(SUBSTRING(code FROM 4) AS INTEGER) DESC")
                ->value('code');

            $lastNumber = $lastCode ? intval(substr($lastCode, 4)) : 0;

            $newNumber = $lastNumber + 1;

            $model->code = 'CLN' . str_pad($newNumber, 4, '0', STR_PAD_LEFT); 
        });
    }
}
