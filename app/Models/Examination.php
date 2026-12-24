<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Examination extends Model {
    protected $fillable = ['name','term','year','exam_date','description'];
}
