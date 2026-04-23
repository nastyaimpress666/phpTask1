<?php
namespace Model;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'Roles';
    protected $primaryKey = 'role_id';
    public $timestamps = false;
    protected $fillable = ['role'];

    public function users()
    {
        return $this->hasMany(User::class, 'role_id', 'role_id');
    }
}