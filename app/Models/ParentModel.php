<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ParentModel extends Model {
    protected $table = 'parents';
    protected $fillable = ['user_id','name','email','phone'];
}
