<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Faculty;

class FacultyController extends Controller
{
    public function index()
    {
        $faculties = Faculty::all();
        return view('admin.faculties.index', compact('faculties'));
    }

    public function create()
    {
        return view('admin.faculties.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:faculties,code',
            'short_name' => 'required',
            'name' => 'required'
        ]);

        Faculty::create($request->all());

        return redirect()->route('admin.faculties.index')->with('success', 'Fakultas berhasil ditambahkan');
    }

    public function edit(Faculty $faculty)
    {
        return view('admin.faculties.edit', compact('faculty'));
    }

    public function update(Request $request, Faculty $faculty)
    {
        $request->validate([
            'code' => 'required|unique:faculties,code,' . $faculty->id,
            'short_name' => 'required',
            'name' => 'required'
        ]);

        $faculty->update($request->all());

        return redirect()->route('admin.faculties.index')->with('success', 'Fakultas berhasil diperbarui');
    }

    public function destroy(Faculty $faculty)
    {
        $faculty->delete();

        return redirect()->route('admin.faculties.index')->with('success', 'Fakultas berhasil dihapus');
    }
}
