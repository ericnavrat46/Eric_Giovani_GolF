<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index()
    {
        $dosens = Dosen::all();
        return view('dosen.index', compact('dosens'));
    }

    public function create()
    {
        return view('dosen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nip' => 'required|unique:dosen,nip',
            'tanggal_lahir' => 'required|date',
            'jabatan' => 'required',
        ]);

        Dosen::create($request->all());

        return redirect()->route('dosen.index');
    }
}
