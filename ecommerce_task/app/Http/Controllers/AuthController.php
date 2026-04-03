<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendOtpMail;
use Carbon\Carbon;

class AuthController extends Controller
{
    
public function showLogin()
{
    return view('login');
}


public function showRegister()
{
    return view('register');
}

public function register(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'mobile' => 'required',
        'password' => 'required|min:6',
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'mobile' => $request->mobile,
        'password' => Hash::make($request->password),
        'role' => 'user',
        'is_verified' => 0
    ]);

    return redirect('/')->with('success', 'Registered! Wait for admin verify.');
}


public function login(Request $request)
{
    $credentials = $request->only('email', 'password', 'role');

    $user = User::where('email', $request->email)
                ->where('role', $request->role)
                ->first();
   
    if (!$user) {
        return back()->with('error', 'Invalid user');
    }

  
    if ($user->role == 'user' && !$user->is_verified) {
        return back()->with('error', 'User not approved by admin');
    }

    if (Auth::attempt($credentials)) {

        if ($user->role == 'admin') {
            return redirect('/admin/dashboard');
        } else {
            return redirect('/products');
        }
    }

   
    $otp = rand(100000, 999999);

    $user->otp = $otp;
    $user->otp_expires_at = Carbon::now()->addMinute();
    $user->save();

    Mail::to($user->email)->send(new SendOtpMail($otp));

    session(['otp_user_id' => $user->id]);

    return redirect('/otp');
    return back()->with('error', 'Invalid credentials');
}

public function dashboard()
{
    return "dashboard";
}

public function showChangePassword()
{
    $user = User::find(Session::get('user_id'));
    return view('changepassword',compact('user'));
}

public function changePassword(Request $request)
{
 
    $request->validate([
        'current_password' => 'required',
        'new_password' => 'required|string|min:6|confirmed',
    ]);

    $user = User::find(Session::get('user_id'));

    if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Current password is incorrect.');
    }

    $user->password = Hash::make($request->new_password);
    $user->save();

    return back()->with('success', 'Password changed successfully.');
}

public function logout()
{
    Auth::logout();
    return redirect('/');
}

public function showOtp()
{
    return view('otp');
}

public function verifyOtp(Request $request)
{
    $user = User::find(session('otp_user_id'));
    
    if (!$user) {
        return redirect('/')->with('error', 'Session expired');
    }

    if ($user->otp != $request->otp) {
        return back()->with('error', 'Invalid OTP');
    }

    if (Carbon::now()->gt($user->otp_expires_at)) {
        return back()->with('error', 'OTP expired');
    }

    Auth::login($user);

    $user->otp = null;
    $user->otp_expires_at = null;
    $user->save();

    if ($user->role == 'admin') {
        return redirect('/admin/dashboard');
    } else {
        return redirect('/products');
    }
    session()->forget('otp_user_id');
}

public function resendOtp()
{
    $user = User::find(session('otp_user_id'));

    if (!$user) {
        return redirect('/')->with('error', 'Session expired');
    }

    $otp = rand(100000, 999999);

    $user->otp = $otp;
    $user->otp_expires_at = Carbon::now()->addMinute();
    $user->save();

    Mail::to($user->email)->send(new SendOtpMail($otp));

    return back()->with('success', 'OTP resent successfully');
}


public function forgotForm()
    {
        return view('auth.forgot');
    }



public function sendOtp(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->with('error', 'Email not found');
        }

        $otp = rand(100000, 999999);

        $user->update([
            'otp' => $otp,
            'otp_expires_at' => now()->addMinute()
        ]);

        Mail::raw("Your Reset OTP is: $otp", function ($msg) use ($user) {
            $msg->to($user->email)->subject('Reset Password OTP');
        });

        session(['reset_user' => $user->id]);

        return redirect('/reset-password');
    }

    public function resetForm()
    {
        return view('auth.reset');
    }

    public function resetPassword(Request $request)
    {
        $user = User::find(session('reset_user'));

        if (!$user) {
            return redirect('/login');
        }

        if ($user->otp != $request->otp || now()->gt($user->otp_expires_at)) {
            return back()->with('error', 'Invalid or expired OTP');
        }

        $user->update([
            'password' => Hash::make($request->password),
            'otp' => null
        ]);

        return redirect('/login')->with('success', 'Password reset successful');
    }
}






