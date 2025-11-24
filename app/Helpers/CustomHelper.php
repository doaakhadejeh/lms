<?php

namespace App\Helpers;

use App\Mail\VerifyEmail;
use Illuminate\Support\Facades\Mail;

class CustomHelper
{
    public static function sendVerificationCode($user)
    {
        $code = rand(100000, 999999);

        $user->update(['verification_code' => $code]);

        Mail::to($user->email)->send(new VerifyEmail($user));


    }

    public static function success($message, $data = [])
    {
        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => $data
        ]);
    }

    public static function error($message, $status = 400)
    {
        return response()->json([
            'status' => false,
            'message' => $message
        ], $status);
    }
}
