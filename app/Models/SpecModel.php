<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpecModel extends Model
{
    public function get(){
        return \DB::table("specifications")
                ->join("categories", "categories.id", "=", "specifications.category_id")
                ->select("specifications.*", "categories.name as category_name")
                ->get();
    }
}
