<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Role extends Model
{
    use  HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $table = 'role';
    protected $fillable = [
        'user_type','user_role','access_menu','status'
    ];
    
    public static function fetchRole($id)
    {
        $val=self::where('id', $id)->value('user_type');
       return $val;
    }
}
