<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class products extends Model
{
    use HasFactory;

    //هنا عشان يسمحلي بدخول علي هذه الاشياء )(عند مثلا الضغط علي اضافة منتج واعمل insert للداتا كل شي يبقي طبيعي ويسجلها في الdatabase)
protected $fillable = [
    'Product_name',
    'section_name',
    'section_id',
    'description',
];

//protected $guarded;--> تُستخدم داخل الموديل في Laravel لتحديد الحقول التي لا يُسمح بتعبئتها تلقائيًا (Mass Assignment)


// خاص بالعلاقات (relationship)
  public function section()
    {
        return $this->belongsTo(sections::class);
    }

}
