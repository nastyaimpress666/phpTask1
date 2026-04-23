<?php
namespace Model;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $table = 'Reservations';
    protected $primaryKey = 'reservation_id';
    public $timestamps = false;
    protected $fillable = ['user_id', 'book_id', 'reservation_date', 'expiry_date', 'status', 'reserved_by'];

    protected $casts = [
        'reservation_date' => 'datetime',
        'expiry_date' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function book()
    {
        return $this->belongsTo(BookCopy::class, 'book_id', 'book_id');
    }

    public function reservedBy()
    {
        return $this->belongsTo(User::class, 'reserved_by', 'user_id');
    }
}