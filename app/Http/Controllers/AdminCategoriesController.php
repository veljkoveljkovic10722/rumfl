<?php

namespace App\Http\Controllers;

<<<<<<< HEAD
=======
use App\Http\Requests\CategoryStoreReqsuest;
>>>>>>> 4bf729b (Drugi commit)
use App\Models\CategoriesModel;
use Illuminate\Http\Request;

class AdminCategoriesController extends Controller
{
    private $categoryModel;

    function __construct()
    {
        $this->categoryModel = new CategoriesModel();
    }
    public function index()
    {
        $categories = $this->categoryModel->get();

        return view('admin.pages.categories',[
            'categories' => $categories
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

<<<<<<< HEAD
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
=======
    public function store(CategoryStoreReqsuest $request)
    {
        //dodaj posle za error

        try {
            $name = $request->get("category");
            $category = new $this->categoryModel();
            $category->name = $name;
            $category->save();
            return redirect()->route('admin.categories.index');
        }
        catch (\Exception $e) {
            \Log::error($e->getMessage());
            return redirect()->route("error")->withErrors([$e->getMessage()]);
        }
>>>>>>> 4bf729b (Drugi commit)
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

<<<<<<< HEAD
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
=======

    public function destroy($id)
    {
        try{
            \DB::table("products")->where("category_id",$id)->update(["category_id"=>null]);
            $this->categoryModel->destroy($id);
            return redirect()->route('categories.index');
        }
        catch (\Exception $exception){
            \Log::error($exception->getMessage());
            return redirect()->route("error")->withErrors([$exception->getMessage()]);
        }
>>>>>>> 4bf729b (Drugi commit)
    }
}
