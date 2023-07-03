<?php

namespace App\Http\Controllers;

use App\Models\pos_model;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
class pos_controller extends Controller
{
    //
    public function signUp(Request $request){
        $username = $request->input('username');
        $email = $request->input('email');
        $password = $request->input('password');
        $validation = Validator::make($request->all(), [
            'username' => 'required',
            'email' => 'required|email|unique:staff,email',
            'password' => 'required',
    
        ]);
        if ($validation->fails()) {
            return response()->json(['errors' => $validation->errors()], 422);
        }

        $staff = new pos_model();
        $staff->username = trim($username);
        $staff->email = strtolower(trim($email));
        $staff->password = Hash::make($password);
        $staff->user_token = Str::random(32);
        $staff->save();
        $this->logIn($request);

        return view('login');
    }

    public function logIn(Request $request){
        $validation = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validation->fails()) {
            return response()->json(['errors' => $validation->errors()], 422);
        }

        $email = trim($request->input('email'));
        $password = $request->input('password');

        $staff = pos_model::where('email', $email)->first();
            if (!isset($staff)) {
                return response()->json(['errors' => ['message' => 'User Not Found']], 404);
            }
            if (Auth::guard('staff') -> attempt(['email' => $email, 'password' => $password])) {
                $staff = pos_model::where('email', $email)->first();
                // if ($staff->status == 0) {
                //     return response()->json(['errors' => ['message' => 'Your account is banned']], 403); // 403: Forbidden
                // }
            
                $request->session()->regenerate();
                return view('home');
            } else {
                return response()->json(['errors' => ['unmatched' => 'Email and password were not matched']], 401);
            }
    }

    public function home(){
        if (auth()->guard('staff')->check()) {
            return view('home');
        }
        else{
            return response()->json(['errors' => ['unmatched' => 'Email and password were not matched']], 401);
        }
    }

    function getCategory(){
        $category = DB::select('select * from productcategory');
        return view('home', ["v_category" => $category]);
    }
    function addCategory(Request $request){
        // input validation
        $request->validate([
            'product_category' => 'required'  
        ]);

        // inserting data
        $query = DB::table('productcategory')->insert([
            'category_name'=>$request->input('product_category'),
        ]);

        if($query){
            return redirect('/home')->with('success', 'Data have been successfully inserted.');
        }
        else{
            return redirect('/home')->with('fail', 'Something is wrong!');
        }

    }

    function addProduct(Request $request){
        // input validation
        $request->validate([

            'product_name' => 'required',
            'purchasing_price' => 'required',
            'category' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        // move picture file to public folder
        $imagename = $request->file('image')->getClientOriginalName();
        $request->file('image')->move(public_path('images/product'), $imagename);
       
        // inserting data
        $query = DB::table('product')->insert([
            'product_name'=>$request->input('product_name'),
            'product_purchased_price' => $request->input('purchasing_price'),
            'product_image'=> $imagename,
            'category_id'=> $request->input('category')

        ]);

        // return dd($query);
        if($query){
            return redirect('/home')->with('success', 'Data have been successfully inserted.');
        }
        else{
            return redirect('/home')->with('fail', 'Something went wrong!');
        }

    }
}
