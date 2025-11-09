<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kontak;

class KontakController extends Controller
{
    //

    public function index(){
        $kontaks = Kontak::latest()->paginate(5);
        return view('kontaks.index', compact('kontaks'));
    }

    public function create(){
        return view('kontaks.create');// memanggil views
    }

    public function store(Request $request){
        $request->validate([
            'nama' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
        ]);

        Kontak::create($request->all());

        return redirect()->route('kontaks.index')
            ->with('success', 'Kontak berhasil ditambahkan.');
    }

    public function show(Kontak $kontak){
        return view('kontaks.show', compact('kontak'));
    }

    public function edit(Kontak $kontak){
        return view('kontaks.edit', compact('kontak'));
    }
    
    public function update(Request $request, Kontak $kontak){
        $request->validate([
            'nama' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
        ]);

        $kontak->update($request->all());
        return redirect()->route('kontaks.index')
            ->with('success', 'Kontak berhasil diperbarui.');

    }
    public function destroy(Kontak $kontak){
        $kontak->delete();
        return redirect()->route('kontaks.index')
            ->with('success', 'Kontak berhasil dihapus.');
    }

}