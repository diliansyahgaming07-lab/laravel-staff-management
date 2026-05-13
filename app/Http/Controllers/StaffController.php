<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    // Menampilkan semua data staff
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        if ($search) {
            $ar_staff = Staff::where('name', 'like', "%{$search}%")
                             ->orWhere('nip', 'like', "%{$search}%")
                             ->orWhere('email', 'like', "%{$search}%")
                             ->paginate(5);
        } else {
            $ar_staff = Staff::paginate(5);
        }
        
        return view('staff/index', compact('ar_staff', 'search'));
    }

    // Menampilkan form tambah data
    public function create()
    {
        return view('staff.create');
    }

    // Menyimpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|unique:staff|max:3',
            'name' => 'required|max:50',
            'gender' => 'required',
            'alamat' => 'required',
            'email' => 'required|email|unique:staff',
        ]);

        Staff::create([
            'nip' => $request->nip,
            'name' => $request->name,
            'gender' => $request->gender,
            'alamat' => $request->alamat,
            'email' => $request->email,
            'foto' => '',
        ]);

        return redirect('/staff')->with('success', 'Data staff berhasil ditambahkan!');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $staff = Staff::find($id);
        return view('staff.edit', compact('staff'));
    }

    // Mengupdate data
    public function update(Request $request, $id)
    {
        $request->validate([
            'nip' => 'required|max:3|unique:staff,nip,'.$id,
            'name' => 'required|max:50',
            'gender' => 'required',
            'alamat' => 'required',
            'email' => 'required|email|unique:staff,email,'.$id,
        ]);

        $staff = Staff::find($id);
        $staff->update([
            'nip' => $request->nip,
            'name' => $request->name,
            'gender' => $request->gender,
            'alamat' => $request->alamat,
            'email' => $request->email,
        ]);

        return redirect('/staff')->with('success', 'Data staff berhasil diupdate!');
    }

    // Menghapus data
    public function destroy($id)
    {
        $staff = Staff::find($id);
        $staff->delete();

        return redirect('/staff')->with('success', 'Data staff berhasil dihapus!');
    }
}