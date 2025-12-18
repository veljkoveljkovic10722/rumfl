<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ProductModel extends Model
{
    public function get(Request $request)
    {
        $query = \DB::table("products")
            ->join("brands","products.brand_id","=","brands.id")
            ->join("categories","products.category_id","=","categories.id")
            ->join("prices","prices.product_id","=","products.id");
            //->join("product_images","product_images.product_id","=","products.id");


        if($request->get("categories_id")){
            $query = $query->whereIn("products.category_id",$request->get("categories_id"));
        }

        if($request->get("brand_id")){
            $query = $query->whereIn("products.brand_id",$request->get("brand_id"));
        }

        if($request->get("keyword")){
            $query = $query->where("products.name",'LIKE','%'.$request->get('keyword').'%')
                ->orWhere("categories.name",'LIKE','%'.$request->get('keyword').'%')
                ->orWhere("brands.name",'LIKE','%'.$request->get('keyword').'%');
        }

        if($request->get("sort")){
            $sortMap = [
                'price_asc' => ['prices.price', 'asc'],
                'price_desc' => ['prices.price', 'desc'],
                'name_asc' => ['products.name', 'asc'],
                'name_desc' => ['products.name', 'desc']
            ];

            $sortValue = $request->get("sort");
            if(isset($sortMap[$sortValue])){
                $query = $query->orderBy($sortMap[$sortValue][0], $sortMap[$sortValue][1]);
            }
        }

        if($request->get("paginate")){

            $perPage = $request->get("perPage") ? $request->get("perPage") : 12;
            $page = $request->get("page") ? $request->get("page") : 1;

            $count = $query->count();
            $query->take($perPage);

            $offset = ((int)$page - 1) * $perPage;
            $query->skip($offset);

            $pageResponse = new \stdClass();
            $pageResponse->items = $query->select(
                "products.*",
                "brands.name as brand_name",
                "categories.name as category_name",
                "products.name as product_name",
                "prices.price as price"
            )->get();
            $pageResponse->pagesCount = ceil($count / $perPage);

            return $pageResponse;
        }

        return  $query->select(
                "products.*",
                "brands.name as brand_name",
                "categories.name as category_name",
                "products.name as product_name",
                "prices.price as price"
            )
            ->get();
    }
}
