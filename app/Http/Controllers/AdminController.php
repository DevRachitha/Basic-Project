<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use App\Mail\VerificationCodeMail;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function adminLogout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
    public function adminLogin(Request $request)
    {
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $verificationCode = random_int(100000, 999999);

            session(['verification_code' => $verificationCode, 'user_id' => $user->id]);
            Mail::to($user->email)->send(new VerificationCodeMail($verificationCode));

            Auth::logout();

            return redirect()->route('custom.verification.form')->with('status', 'Verification code send to your mail');
        }
        return redirect()->back()->withErrors(['email' => 'Invalid Credentials Provided']);
    }
    public function showVerification()
    {
        return view('auth.verify');
    }
    public function verificationVerify(Request $request)
    {
        $request->validate(['code' => 'required|numeric']);
        if ($request->code == session('verification_code')) {
            Auth::loginUsingId(session('user_id'));
            session()->forget(['verification_code', 'user_id']);
            return redirect()->intended('/dashboard');
        }
        return back()->withErrors(['code' => 'Invalid Verification Code']);
    }

    public function adminProfile()
    {
        $id = Auth::user()->id;
        // $userDetails = DB::table('users')->where('id', $id)->get();
        $profileData = User::findOrFail($id);
        return view('admin.admin_profile', compact('profileData'));
    }
    public function saveProfileData(Request $request)
    {
        $id = Auth::user()->id;
        $data = User::findOrFail($id);
        $data->name = $request->name;
        $data->email = $request->email;
        $data->address = $request->address;
        $data->phone = $request->phone;

        $oldPhotoPath = $data->photo;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('upload/user_images/'), $fileName);
            $data->photo = $fileName;

            if ($oldPhotoPath && $oldPhotoPath !== $fileName) {
                $this->deleteOldImage($oldPhotoPath);
            }
        }
        $data->save();

        $notification = array('message' => 'Profile Updated Successfully!!', 'alert-type' => 'success');

        return redirect()->back()->with($notification);
    }
    private function deleteOldImage(string $oldPhotoPath): void
    {
        $fullPath = public_path('upload/user_images/' . $oldPhotoPath);
        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }
    public function passwordUpdate(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|confirmed'
        ]);

        if (!Hash::check($request->old_password, $user->password)) {
            $notification = array('message' => 'Old Password doesnot match ', 'alert-type' => 'error');

            return redirect()->back()->with($notification);
        }
        User::whereId($user->id)->update([
            'password' => Hash::make($request->new_password)
        ]);
        Auth::logout();

        $notification = array('message' => 'Profile Password Updated ', 'alert-type' => 'success');

        return redirect()->route('login')->with($notification);
    }
}
