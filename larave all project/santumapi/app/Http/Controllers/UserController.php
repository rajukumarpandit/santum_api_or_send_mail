<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\facades\Hash;
use Illuminate\Support\facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\sendmail;
use App\Jobs\sendmailjob;

class UserController extends Controller
{
    /**
     * registerUser method is used for register new user.
     *
     */
    public function registerUser(Request $request){
        $validator=Validator::make($request->all(),[
            'name'=>'required|string',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|min:4'
        ]);
        if($validator->fails()){
            return response()->json([
                'success'=>false,
                'message'=>'Invalid credential!',
                'error'=>$validator->errors(),
            ],401);
        }
            $user=new User();
            $user->name=$request->name;
            $user->email=$request->email;
            $user->password=Hash::make($request->password);
            $user->save();
            
            try {
                dispatch(new sendmailjob($user));
            } catch (\Throwable $th) {
                
            }
            return response()->json([
                'success'=>true,
                'data'=>$user,
                'message'=>'User registered successfully!',
            ],200);
    }
    /**
     * loginUser method is used for login exitsing user.
     */
    public function loginUser(Request $request){
        $validator=Validator::make($request->all(),[
            'email'=>'required|email',
            'password'=>'required|min:4'
        ]);
        if($validator->fails()){
            return response()->json([
                'success'=>false,
                'message'=>'credentials are not correct!',
                'error'=>$validator->errors(),
            ],401);
        }
            if(Auth::attempt(['email'=>$request->email, 'password'=>$request->password])){
                return response()->json([
                    'success'=>true,
                    'data'=>Auth::User(),
                    'token'=>Auth::User()->createToken('Api Token')->plainTextToken,
                    'token_type'=>'bearer',
                    'message'=>'user logged in successfully!',
                ],200);
            }else{
                return response()->json([
                    'success'=>false,
                    'message'=>'Email and password not matched',
                ],401);
            }
    }
    
    public function logout(Request $request)
    {
        $user=$request->User();
        $user->tokens()->delete();
        return response()->json([
            'success'=>true,
            'message'=>'You are logged out successfully!',
        ],200);
    }
}
