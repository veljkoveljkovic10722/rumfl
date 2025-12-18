<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BrandModel extends Model
{
    protected $table = 'brands';

    public function get()
    {
        return \DB::table("brands")->orderBy("name","ASC")->get();
    }


}
