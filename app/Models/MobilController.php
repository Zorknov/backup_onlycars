<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MobilController extends Model
{
   protected $fillable = [
       'name',
       'price',
       'description',
       'image_mobil',
   ]; 
}
