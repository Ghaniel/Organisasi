<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UserExport;

class UserController extends Controller
{
    // 🔹 Fungsi untuk registrasi user baru
    public function register(Request $request)
    {
        $request->validate([
            'first_name' => 'required|min:3',
            'last_name' => 'required|min:3',
            'email' => 'required|email|min:3|unique:users,email',
            'password' => 'required|min:5'
        ], [
            'first_name.required' => 'Nama depan wajib diisi',
            'first_name.min' => 'Nama depan minimal 3 karakter',
            'last_name.required' => 'Nama belakang wajib diisi',
            'last_name.min' => 'Nama belakang minimal 3 karakter',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Email harus valid',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 5 karakter'
        ]);

        $createData = User::create([
            'name' => $request->first_name . " " . $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user'
        ]);

        if ($createData) {
            return redirect()->route('login')->with('success', 'Register berhasil, silakan login');
        } else {
            return redirect()->back()->with('error', 'Register gagal, silakan coba lagi');
        }
    }

    // 🔹 Fungsi untuk autentikasi login
    public function loginAuth(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ], [
            'email.required' => 'Email wajib diisi',
            'password.required' => 'Password wajib diisi'
        ]);

        $data = $request->only(['email', 'password']);

        if (Auth::attempt($data)) {
            if (Auth::user()->role == 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Berhasil login sebagai Admin');
            } elseif (Auth::user()->role == 'staff') {
                return redirect()->route('staff.dashboard')->with('success', 'Berhasil login sebagai Staff');
            } else {
                return redirect()->route('home')->with('success', 'Berhasil login');
            }
        } else {
            return redirect()->back()->with('error', 'Login gagal, pastikan email dan password benar');
        }
    }

    // 🔹 Fungsi logout user
    public function logout()
    {
        Auth::logout();
        return redirect()->route('home')->with('logout', 'Logout berhasil, silakan login kembali');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = User::whereIN('role', ['admin', 'staff'])->get();
        return view('admin.user.index', compact('user'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'=> 'required',
            'email' => 'required',
            'password' => 'required'
        ], [
            'name.required' => 'Nama Petugas/Staff harus di isi',
            'email.required' => 'Email Petugas harus di isi',
            'password.required' => 'Password harus di isi',
        ]);
        $create = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'role' => 'staff'
        ]);
        if($create) {
            return redirect()->route('admin.users.index')->with('success', 'Data Berhasil di Simpan');
        } else {
            return redirect()->back()->with('error', 'Data Gagal di Simpan');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::find($id);
        return view('admin.user.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name'=> 'required',
            'email' => 'required',
        ], [
            'name.required' => 'Nama Petugas harus di isi',
            'email.required' => 'Email harus di isi dengan benar ',
        ]);
        $updateData = User::where('id', $id)->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);
        if($updateData) {
            return redirect()->route('admin.users.index')->with('success', 'Data Berhasil di Update');
        } else {
            return redirect()->back()->with('error', 'Data Gagal di Update');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        User::where('id', $id)->delete();
        return redirect()->route('admin.users.index')->with('success', 'Data Berhasil di Hapus');
    }

    public function trash()
    {
        $userTrash = User::onlyTrashed()->get();
        return view('admin.user.trash', compact('userTrash'));
    }

    public function restore($id){
        $user = User::onlyTrashed()->find($id);
        $user->restore();
        return redirect()->route('admin.users.index')->with('success', 'Data Berhasil Dikembalikan');
    }

    public function deletePermanent($id){
        $user = User::onlyTrashed()->find($id);
        $user->forceDelete();
        return redirect()->back()->with('success', 'Data Berhasil Dihapus Permanen');
    }

    public function exportExcel(){
        $namafile = 'Data-User.xlsx';
        return Excel::download(new UserExport, $namafile);
    }
}
