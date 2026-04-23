<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalFaculties = \App\Models\Faculty::count();
        $totalStudyPrograms = \App\Models\StudyProgram::count();
        $totalRespondents = \App\Models\Response::count();

        return view('admin.dashboard.index', compact('totalFaculties', 'totalStudyPrograms', 'totalRespondents'));
    }
}
