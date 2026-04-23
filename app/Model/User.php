<?php
namespace Model;

use Illuminate\Database\Eloquent\Model;
use Src\Auth\IdentityInterface;

class User extends Model implements IdentityInterface
{
    protected $table = 'Users';
    protected $primaryKey = 'user_id';
    public $timestamps = false;
    protected $fillable = ['role_id', 'name', 'surname', 'login', 'password'];

    public function getRoleName()
    {
        if ($this->role_id == 1) {
            return 'admin';
        } elseif ($this->role_id == 2) {
            return 'librarian';
        } elseif ($this->role_id == 3) {
            return 'reader';
        }
        return 'reader';
    }


    public function isAdmin(): bool
    {
        return $this->role_id == 1;
    }

    public function isLibrarian(): bool
    {
        return $this->role_id == 1 || $this->role_id == 2;
    }

    public function isReader(): bool
    {
        return $this->role_id == 3;
    }

    protected static function booted()
    {
        static::creating(function ($user) {
            $user->password = md5($user->password);
            if (empty($user->role_id)) {
                $user->role_id = 3;
            }
        });
    }

    public function findIdentity(int $id)
    {
        return self::where('user_id', $id)->first();
    }

    public function getId(): int
    {
        return $this->user_id;
    }

    public function attemptIdentity(array $credentials)
    {
        return self::where([
            'login' => $credentials['login'],
            'password' => md5($credentials['password'])
        ])->first();
    }
}