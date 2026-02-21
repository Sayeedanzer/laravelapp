<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\lead;
use Auth;
use Validator;
use Illuminate\Support\Facades\Hash;
use DB;
use carbon\carbon;
use App\Mail\OtpMail;
use Illuminate\Support\Facades\Mail;


class AuthController extends Controller
{
    //

    public function updatePassword(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:6',  // OTP should be a 6-digit number
        ], [
            'email.exists' => 'The following email is not registered'
        ]);

        // If validation fails, return errors
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        $update_password = user::where('email', $req->email)->update([
            'password' => Hash::make($req->password)

        ]);

        if ($update_password == 1) {

            return response()->json([
                'status' => true,
                'message' => 'Password updated successfully.'
            ], 200);
        } else {

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong,please try again later'
            ], 500);
        }
    }




    public function verifyOtp(Request $req)
    {
        // Validate the request data
        $validator = Validator::make($req->all(), [
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|numeric|digits:6',  // OTP should be a 6-digit number
            //'password' => 'required|min:6',  // OTP should be a 6-digit number
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        // Get the OTP details from the database based on email
        $otpDetails = DB::table('otp')
            ->where('email', $req->email)
            ->where('otp', $req->otp)  // Check if OTP matches
            ->where('expires_at', '>', Carbon::now())  // Check if OTP has not expired
            ->first();

        if ($otpDetails) {
            // OTP is valid and not expired
            // You can now proceed to mark the user as verified or proceed with the next steps

            DB::table('otp')
                ->where('email', $req->email)
                ->where('otp', $req->otp)
                ->delete();

            // $update_password=user::where('email',$req->email)->update([
            //     'password'=>Hash::make($req->password)

            //     ]);





            return response()->json([
                'status' => true,
                'message' => 'OTP verified successfully'
            ], 200);
        } else {
            // OTP is either incorrect or expired
            return response()->json([
                'status' => false,
                'message' => 'Invalid or expired OTP.'
            ], 400);
        }
    }



    public function forgetpassword(Request $req)
    {

        //  dd($req->all());
        // Validate the incoming request
        $validator = Validator::make($req->all(), [
            'email' => 'required|email|string|exists:users,email',
        ]);

        // If validation fails, return errors
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }


        // Check if an OTP already exists and is still valid
        $existingOtp = DB::table('otp')
            ->where('email', $req->email)
            ->where('expires_at', '>', Carbon::now()) // Check if OTP is not expired
            ->first();



        //dd($existingOtp);
        if ($existingOtp) {


            // OTP exists and is still valid, handle accordingly
            Mail::to($req->email)->send(new OtpMail($existingOtp->otp));
            return response()->json([
                'status' => false,
                'message' => 'OTP already sent and is still valid.'
            ], 400);
        } else {
            // No valid OTP found, insert a new OTP

            // Generate a new OTP
            $otp = rand(100000, 999999);

            // Set the expiration time for the OTP (5 minutes from now)
            $expiresAt = Carbon::now()->addMinutes(5);

            // Insert the new OTP into the database
            DB::table('otp')->insert([
                'email' => $req->email,
                'otp' => $otp,
                'expires_at' => $expiresAt,
            ]);
            Mail::to($req->email)->send(new OtpMail($otp));
            // Proceed with sending OTP or any other action
            return response()->json([
                'status' => true,
                'message' => 'OTP sent successfully.'
            ], 200);
        }
    }


    public function refresh()
    {
        // return $this->resondedJwtToken(auth()->refresh());

        try {
            // Refresh the token
            $newToken = auth()->refresh();

            // Return the refreshed token
            return response()->json([
                'success' => true,
                'message' => 'Token refreshed successfully',
                'access_token' => $newToken,
                'token_type' => 'Bearer',
                'expires_in' => auth()->factory()->getTTL() * 60,
            ]);
        } catch (\Tymon\JWTAuth\Exceptions\JWTException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Token could not be refreshed',
                'error' => $e->getMessage(),
            ], 401);
        }


        //     try {
        //     $user = auth()->user();


        //     if($user==null){
        //          return response()->json([
        //         'success' => false,
        //         'message' => 'Your pack expired, please contact your admin.',

        //     ]);
        //     }

        // //dd($user);
        //     // Check if the user's role is not 3
        //     // if ($user->role_id !== 3) {
        //     //     return response()->json([
        //     //         'success' => false,
        //     //         'message' => 'Unauthorized: Incorrect user type'
        //     //     ], 403);
        //     // }

        //     // Check if the user's expiry_date is still valid
        //     $expiryDate = Carbon::parse($user->expiry_date);  // Parse the expiry_date from the database

        //     // Compare the expiry date with the current date
        //     if ($expiryDate->isPast()) {
        //         return response()->json([
        //             'success' => false,
        //             'message' => 'Your pack expired, please contact your admin.'
        //         ], 403);
        //     }

        //     // If the expiry date is valid, refresh the token
        //     $newToken = auth()->refresh();

        //     // Return the refreshed token
        //     return response()->json([
        //         'success' => true,
        //         'message' => 'Token refreshed successfully',
        //         'access_token' => $newToken,
        //         'token_type' => 'Bearer',
        //         'expires_in' => auth()->factory()->getTTL() * 60,
        //     ]);
        // } catch (\Tymon\JWTAuth\Exceptions\JWTException $e) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'Token could not be refreshed',
        //         'error' => $e->getMessage(),
        //     ], 401);
        // }



    }


    public function login(Request $req)
    {

        
        $validator = Validator::make($req->all(), [
            'email' => 'required|email|string',
            'password' => 'required'
        ]);

        

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        if (!$token = auth()->attempt($validator->validated())) {

            return response()->json([
                'status' => false,
                'message' => 'Incorrect Credentails',
            ]);
        }


        $user = auth()->user();
        

        if ($user->role !== 'Staff') {
            return response()->json([
                'status' => false,
                'error' => 'Unauthorized: Incorrect user type'
            ], 403);
        }

        $expiryDate = Carbon::parse($user->expTime);  // Parse the expiry_date from the database

        // Compare the expiry date with the current date
        if ($expiryDate->isPast()) {
            return response()->json([
                'status' => false,
                'message' => 'Your pack expired, please contact your admin.'
            ], 403);
        }

        // If the expiry date is valid, proceed to issue the token
        //return $this->respondedJwtToken($token);


        return $this->resondedJwtToken($token,  $user);
    }


    protected function resondedJwtToken($token, $user)
    {

        return response()->json([
            'status' => true,
            'message' => 'Loged In Successfully.',
            'user' => $user,
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth()->factory()->getTTL() * 60

        ]);
    }




    public function register(Request $req)
    {

        $validator = Validator::make($req->all(), [
            'name' => 'required|string|min:2|max:100',
            'email' => 'required|string|email|max:100|unique:users',
            'password' => 'required|min:6'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $userresult = User::create([
            'name' => $req->name,
            'email' => $req->email,
            'password' => Hash::make($req->password)
        ]);

        return response()->json([
            'message' => 'user registered successfully',
            'user' => $userresult

        ]);
    }
}
