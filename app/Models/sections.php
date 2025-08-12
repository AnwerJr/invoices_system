<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sections extends Model
{
   use HasFactory;

   //هنا عشان يسمحلي بدخول علي هذه الاشياء )(عند مثلا الضغط علي اضافة منتج واعمل insert للداتا كل شي يبقي طبيعي ويسجلها في الdatabase)
protected $fillable = [
    'section_name',
    'description',
    'created_by',
];


//protected $guarded;--> تُستخدم داخل الموديل في Laravel لتحديد الحقول التي لا يُسمح بتعبئتها تلقائيًا (Mass Assignment)
    }
