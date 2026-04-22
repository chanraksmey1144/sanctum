<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class UserController extends Controller
{
    public function register(Request $request)
    {
        try{
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:4',
        ]);
        $data['password'] = Hash::make($data['password']);
        User::create($data);
        return apiResponse($data, 200, 'User Registered Successfully');
       }  catch (\Exception $e) {
            return apiResponse(null, 500, 'Error occurred while registering user');
        }
    }
    public function login(Request $request)
    {
        try {
            $data['email'] = $request->email;
            $data['password'] = $request->password;
            if(Auth::attempt(['email' => $data['email'], 'password' => $data['password']])) {
                $data['token'] = Auth::user()->createToken('authToken')->plainTextToken;
                return apiResponse($data, 200, 'Login Successful');
            } else {
                return apiResponse(null, 401, 'Invalid Credentials');
            }
        } catch (\Exception $e) {
            return apiResponse(null, 500, 'Error occurred while logging in');
        }
    }
    public function getUser(){
      $data = User::all();
      return apiResponse($data, 200, 'User Data Retrieved Successfully');
    }
    public function getUserById($id){
        $data = User::find($id);
        if($data){
            return apiResponse($data, 200, 'User Data Retrieved Successfully');
        } else {
            return apiResponse(null, 404, 'User Not Found');
        }
    }
}
