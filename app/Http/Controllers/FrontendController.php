<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Models\BrandModel;
use App\Models\CategoriesModel;
use App\Models\ProductModel;
use App\Models\UserModel;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function home()
    {
        return view("client.home");
    }

    public function contact()
    {
        return view("client.contact");
    }


    public function autor()
    {
        return view("client.autor");
    }

    public function error()
    {
        return view("client.error");
    }

    public function registerForm(RegisterRequest $request)
    {
        $user = $request->except(['_token','password_confirmation']);
        $user['password'] = sha1($request->password);
        $model = new UserModel();
        $model->insert($user);

        return view("client.home");
    }


    public function register()
    {
        return view("client.register");
    }


    public function logout(Request $request){
        $request->session()->remove("user");
        return redirect()->route("login");
    }


    public function loginForm(Request $request)
    {
        $email = request("email");
        $password = request("password");
        $password = sha1($password);

        try{
            $user = \DB::table("users")
                ->join("roles","users.role_id","=","roles.id")
                ->where("users.email",$email)
                ->where("users.password",$password)->first();

            if($user){
                $user->isAdmin = $user->name == "admin";
                request()->session()->put("user",$user);
                return view("client.home");
            }
            else{
                return redirect()->back()->withErrors(['Wrong credentials']);
            }

        }
        catch (\Exception $exception){
            \Log::error($exception->getMessage());
            return redirect()->route("error")->withErrors([$exception->getMessage()]);
        }
    }

    public function login()
    {

        return view("client.login");
    }
}
