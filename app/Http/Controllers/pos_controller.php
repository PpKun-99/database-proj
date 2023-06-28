<?php

namespace App\Http\Controllers;

use App\Models\pos_model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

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
        $staff->password = $password;
        $staff->save();
        $this->logIn($request);

        return response()->json(['success' => ['message' => 'Sign up successfully']], 200);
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
                if ($staff->status == 0) {
                    return response()->json(['errors' => ['message' => 'Your account is banned']], 403); // 403: Forbidden
                }
                $token = $staff->createToken(time())->plainTextToken;
                $staff->api_token = $token;
                $staff->save();
                $request->session()->regenerate();
                return response()->json(['success' => ['message' => 'Login successfully'], 'token' => $token], 200);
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
}
