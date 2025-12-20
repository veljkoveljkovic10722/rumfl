<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CategoriesModel extends Model
{
<<<<<<< HEAD
=======
    protected $table = 'categories';

>>>>>>> 4bf729b (Drugi commit)
    public function get(){
        return DB::table("categories")->orderBy("name","asc")->get();
    }

}
