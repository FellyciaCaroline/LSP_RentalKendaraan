<?php

namespace App\Http\Controllers;

use App\Models\Renter;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function proses_login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            if (Auth::user()->role == 'admin') {
                return redirect()->route('admin.home')
                    ->with('success', 'Selamat datang Admin');
            }

            $renter = Auth::user()->renter;

            if (!$renter) {
                Auth::logout();
                return back()->with('error', 'Data renter tidak ditemukan.');
            }

            if ($renter->verification_status == 'pending') {

                Auth::logout();

                return back()->with(
                    'error',
                    'Akun Anda masih menunggu verifikasi admin.'
                );
            }

            if ($renter->verification_status == 'rejected') {

                Auth::logout();

                return back()->with(
                    'error',
                    'Akun Anda ditolak. Silakan hubungi admin.'
                );
            }

            return redirect()->route('renter.dashboard')
                ->with('success', 'Login berhasil');
        }

        return back()
            ->withErrors([
                'email' => 'Email atau Password salah.',
            ])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
    public function register()
    {
        return view("auth.register");
    }
    public function proses_register(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:8',

            'full_name' => 'required',
            'nik' => 'required|digits:16|unique:renters,nik',
            'phone' => 'required',
            'address' => 'required',

            'ktp_photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Upload foto KTP
        $ktp = null;

        if ($request->hasFile('ktp_photo')) {

            $ktp = time() . '_' . $request->file('ktp_photo')->getClientOriginalName();

            $request->file('ktp_photo')->move(public_path('uploads/ktp'), $ktp);
        }

        // Simpan user
        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'renter',
        ]);

        // Simpan data renter
        Renter::create([
            'user_id' => $user->id,
            'full_name' => $request->full_name,
            'nik' => $request->nik,
            'phone' => $request->phone,
            'address' => $request->address,
            'ktp_photo' => $ktp,
            'verification_status' => 'pending',
        ]);

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil. Silakan tunggu verifikasi admin.');
    }
}
