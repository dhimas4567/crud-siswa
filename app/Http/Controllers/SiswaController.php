<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;

class SiswaController extends Controller
{
    // READ
    public function index()
    {
        $siswas = Siswa::all();
        return view('siswa.index', compact('siswas'));
    }

    // FORM CREATE
    public function create()
    {
        return view('siswa.create');
    }

    // SIMPAN DATA
    public function store(Request $request)
    {
        Siswa::create([
            'nama' => $request->nama,
            'umur' => $request->umur,
            'nilai' => $request->nilai
        ]);

        return redirect('/siswa');
    }

    // FORM EDIT
    public function edit($id)
    {
        $siswa = Siswa::find($id);
        return view('siswa.edit', compact('siswa'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $siswa = Siswa::find($id);

        $siswa->update([
            'nama' => $request->nama,
            'umur' => $request->umur,
            'nilai' => $request->nilai
        ]);

        return redirect('/siswa');
    }

    // DELETE
    public function destroy($id)
    {
        Siswa::destroy($id);
        return redirect('/siswa');
    }
}