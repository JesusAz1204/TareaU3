<?php

namespace App\Http\Controllers;

use App\Models\Career;
use Illuminate\Http\Request;

class CareerController extends Controller
{
    public function index() {
        $careers = Career::orderBy('nombre')->paginate(10);
        return view('careers.index', compact('careers'));
    }

    public function create() {
        return view('careers.create');
    }

    public function store(Request $request) {
        $request->validate(['nombre' => 'required|string|max:100|unique:careers,nombre']);
        Career::create($request->only('nombre'));
        return redirect()->route('careers.index')->with('success','Carrera creada correctamente.');
    }

    public function edit(Career $career) {
        return view('careers.edit', compact('career'));
    }

    public function update(Request $request, Career $career) {
        $request->validate(['nombre' => "required|string|max:100|unique:careers,nombre,{$career->id}"]);
        $career->update($request->only('nombre'));
        return redirect()->route('careers.index')->with('success','Carrera actualizada.');
    }

    public function destroy(Career $career) {
        if ($career->students()->exists()) {
            return back()->with('error','No puedes eliminar una carrera con estudiantes relacionados.');
        }
        $career->delete();
        return redirect()->route('careers.index')->with('success','Carrera eliminada.');
    }
}
