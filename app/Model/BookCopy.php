<?php
namespace Model;

use Illuminate\Database\Eloquent\Model;

class BookCopy extends Model
{
    protected $table = 'BookCopy';
    public $timestamps = false;
    protected $primaryKey = 'book_id';
    protected $fillable = [
        'title', 'author', 'storage_location',
        'inventory_number', 'status', 'electronic_version', 'qr_code'
    ];

    public function getHasElectronicAttribute()
    {
        return !empty($this->electronic_version) || !empty($this->electronic_file);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'book_id', 'book_id');
    }

    public function activeReservation()
    {
        return $this->hasOne(Reservation::class, 'book_id', 'book_id')
            ->where('status', 'Создана')
            ->where('expiry_date', '>', date('Y-m-d H:i:s'));
    }

    public function isAvailable(): bool
    {
        if ($this->status !== 'В зале') {
            return false;
        }
        return !$this->activeReservation()->exists();
    }

    public function generateQrCode()
    {
        $this->qr_code = 'BOOK_' . $this->inventory_number;
        $this->save();
    }
}