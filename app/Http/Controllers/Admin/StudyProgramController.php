<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\StudyProgram;
use App\Models\Faculty;

class StudyProgramController extends Controller
{
    public function index()
    {
        $studyPrograms = StudyProgram::with('faculty')->get();
        return view('admin.study_programs.index', compact('studyPrograms'));
    }

    public function create()
    {
        $faculties = Faculty::all();
        return view('admin.study_programs.create', compact('faculties'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'faculty_id' => 'required|exists:faculties,id',
            'short_name' => 'required',
            'code' => 'required|unique:study_programs,code',
            'name' => 'required'
        ]);

        StudyProgram::create($request->all());

        return redirect()->route('admin.study-programs.index')->with('success', 'Program Studi berhasil ditambahkan');
    }

    public function edit(StudyProgram $studyProgram)
    {
        $faculties = Faculty::all();
        return view('admin.study_programs.edit', compact('studyProgram', 'faculties'));
    }

    public function update(Request $request, StudyProgram $studyProgram)
    {
        $request->validate([
            'faculty_id' => 'required|exists:faculties,id',
            'short_name' => 'required',
            'code' => 'required|unique:study_programs,code,' . $studyProgram->id,
            'name' => 'required'
        ]);

        $studyProgram->update($request->all());

        return redirect()->route('admin.study-programs.index')->with('success', 'Program Studi berhasil diperbarui');
    }

    public function destroy(StudyProgram $studyProgram)
    {
        $studyProgram->delete();

        return redirect()->route('admin.study-programs.index')->with('success', 'Program Studi berhasil dihapus');
    }
}
