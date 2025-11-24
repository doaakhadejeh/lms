<?php

namespace App\Http\Controllers;

use App\Helpers\CustomHelper;
use App\Mail\VerifyEmail;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{

    //register
    public function register(Request $r){
        $validate=Validator::make($r->all(),[
            "name"=>"required|string",
            "email"=>"required|email|string|unique:users",
            "password"=>"required|confirmed|min:6|string",
            "role"=>"required|in:admin,instructor,student",
        ]);

        if ($validate->fails()) {
            return CustomHelper::error($validate->errors(),422);
        }

        $code = rand(100000, 999999);

        $user=User::create([
            'name'=>$r->name,
            'email'=>$r->email,
            'password'=>Hash::make($r->password),
            'role'=>$r->role,
            'verification_code'=>$code
        ]);
        Mail::to($user->email)->send(new VerifyEmail($user));
        return CustomHelper::success('Registered successfully. Please verify your email.',$user);
    }


    //verify email
    public function verifyEmail(Request $r){
            $r->validate([
                'email'=>'required|email|exists:users,email',
                'code'=>'required|string'
            ]);

            $user=User::where('email',$r->email)->firstOrFail();

            if($user->verification_code === $r->code){

                $user->update([
                    'is_verified' => true,
                    'verification_code' => null
                ]);

                return CustomHelper::success("email verify succsses",$user);

            }

            return CustomHelper::error("verify code not correct");
    }


        //login
    public function  login(Request $r){
        $r->validate([
            'email'=>'required|email',
            'password'=>'required|string',
            'role'=>'in:admin,instructor,student'
        ]);
        $user=User::where("email",$r->email)->first();

        if (!$user) {
            return CustomHelper::error('Email not found.',404);
        }

        if ($user->role !== $r->role) {
            return CustomHelper::error('Access denied for this role.',403);
        }

        if (!Hash::check($r->password, $user->password)) {
            return CustomHelper::error('Password not correct',401);

        }


            if(!$user->is_verified){
            return CustomHelper::error("the email not verified",403);
            }
            $token = $user->createToken('authToken')->plainTextToken;
            return response()->json(['status' => true,"message"=>"succsess","data"=>$user,"token"=>$token]);

    }


    //resend verify code
    public function resendVerificationCode(Request $r){
            $validate=$r->validate(["email"=>"required|email|exists:users,email"]);
            $user=User::where("email",$r->email)->first();
            if($user->is_verified){
                return CustomHelper::error('User already verified.');
            }
            CustomHelper::sendVerificationCode($user);
            return CustomHelper::success('resend verify code success.');
    }

    //forget password
    public function sendResetPasswordCode(Request $r){
            $validate=$r->validate([
                'email'=>'required|email|exists:users,email'
            ]);
            $user=User::where('email',$r->email)->first();
            $code = rand(100000, 999999);
            CustomHelper::sendVerificationCode($user);
            return CustomHelper::success('Password reset code sent.');
    }

    //reset password

    public function resetPassword(Request $r){
        $validate=$r->validate([
            'email' => 'required|email|exists:users,email',
            'code' => 'required|string',
            'password' => 'required|string|confirmed|min:6',
        ]);

        $user = User::where('email', $r->email)
                    ->where('verification_code', $r->code)
                    ->first();

        if (!$user) {
            return CustomHelper::error('Invalid code or email.');
        }

        $user->update([
            'password'=>Hash::make($r->password),
            'verification_code'=>null
        ]);
        return CustomHelper::success('Password reset successful.');
    }

}
