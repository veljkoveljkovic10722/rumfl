<?php

namespace App\Http\Controllers;

use App\Models\BrandModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AdminBrandsController extends Controller
{
    private $brandsModel;

    function __construct()
    {
        $this->brandsModel = new BrandModel();
    }

    public function index()
    {
        $brands = $this->brandsModel->get();

        return view('admin.pages.brands',[
            'brands' => $brands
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

    public function destroy($id)
    {
        try{
            \DB::table("products")->where("brand_id",$id)->update(["brand_id"=>null]);
            $this->brandsModel->destroy($id);
            return redirect()->route("brands.index");
        }
        catch (\Exception $exception){
            Log::error($exception->getMessage());
            return redirect()->route("error")->withErrors([$exception->getMessage()]);
        }

    }
}
