<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\QuestionSegment;

class QuestionSegmentController extends Controller
{
    public function index(Request $request)
    {
        $questionnaireId = $request->query('questionnaire_id');

        $questionnaire = \App\Models\Questionnaire::findOrFail($questionnaireId);
        $segments = QuestionSegment::where('questionnaire_id', $questionnaireId)->orderBy('order', 'asc')->get();

        return view('admin.question_segments.index', compact('segments', 'questionnaire'));
    }

    public function create(Request $request)
    {
        $questionnaireId = $request->query('questionnaire_id');
        $questionnaire = \App\Models\Questionnaire::findOrFail($questionnaireId);
        return view('admin.question_segments.create', compact('questionnaire'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'questionnaire_id' => 'required|exists:questionnaires,id',
            'name' => 'required',
            'order' => 'required|integer',
        ]);

        QuestionSegment::create($request->all());

        return redirect()->route('admin.question-segments.index', ['questionnaire_id' => $request->questionnaire_id])->with('success', 'Segmen berhasil ditambahkan');
    }

    public function edit(QuestionSegment $questionSegment)
    {
        $questionnaire = $questionSegment->questionnaire;
        return view('admin.question_segments.edit', compact('questionSegment', 'questionnaire'));
    }

    public function update(Request $request, QuestionSegment $questionSegment)
    {
        $request->validate([
            'name' => 'required',
            'order' => 'required|integer',
        ]);

        $questionSegment->update($request->all());

        return redirect()->route('admin.question-segments.index', ['questionnaire_id' => $questionSegment->questionnaire_id])->with('success', 'Segmen berhasil diperbarui');
    }

    public function destroy(QuestionSegment $questionSegment)
    {
        $qId = $questionSegment->questionnaire_id;
        $questionSegment->delete();
        return redirect()->route('admin.question-segments.index', ['questionnaire_id' => $qId])->with('success', 'Segmen berhasil dihapus');
    }
}
