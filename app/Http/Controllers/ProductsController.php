<?php

namespace App\Http\Controllers;

use App\Models\BrandModel;
use App\Models\CategoriesModel;
use App\Models\ProductModel;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    private $brandModel;
    private $categoriesModel;
    private $productModel;

    public function __construct()
    {
        $this->brandModel = new BrandModel();
        $this->categoriesModel = new CategoriesModel();
        $this->productModel = new ProductModel();
    }

    public function index(Request $request)
    {
        $categoriesChecked = $request->get('categories_id',[]);
        $brandsChecked = $request->get('brand_id',[]);
        $sort = $request->get('sort',[]);

        $request->merge(['paginate' => true]);
        $paginatedProducts = $this->productModel->get($request);
        $currentPage = $request->get('page', 1);

        return view("client.products",[
            "products" => $paginatedProducts->items,
            "brands" => $this->brandModel->get(),
            "categories" => $this->categoriesModel->get(),
            "categoriesChecked" => $categoriesChecked,
            "brandsChecked" => $brandsChecked,
            "pagesCount" => $paginatedProducts->pagesCount,
            "currentPage" => (int)$currentPage,
            "sort" => $request->get('sort')
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
