<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Survey;
use App\Models\SurveyQuestion;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    /**
     * Display a listing of all 14 questionnaires' questions in the EDOM format.
     */
    public function index(Request $request)
    {
        $surveys = Survey::orderBy('order_num')
            ->withCount(['questions' => fn ($q) => $q->where('is_active', true)])
            ->get();
        $edomCount = Question::where('is_active', true)->count();

        $selectedSurveyId = $request->get('survey_id', 'edom');
        $selectedSurvey = null;

        if ($selectedSurveyId !== 'edom' && is_numeric($selectedSurveyId)) {
            $selectedSurvey = Survey::find($selectedSurveyId);
            if ($selectedSurvey) {
                $questions = $selectedSurvey->activeQuestions()->get();
            } else {
                $selectedSurveyId = 'edom';
                $questions = Question::where('is_active', true)->orderBy('order_num')->get();
            }
        } else {
            $selectedSurveyId = 'edom';
            $questions = Question::where('is_active', true)->orderBy('order_num')->get();
        }

        $groupedQuestions = $questions->groupBy('section');

        return view('admin.questions', compact(
            'surveys',
            'edomCount',
            'selectedSurvey',
            'selectedSurveyId',
            'questions',
            'groupedQuestions'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'survey_id' => 'nullable|string',
            'section' => 'required|string',
            'question_text' => 'required|string',
            'order_num' => 'required|integer',
            'is_active' => 'nullable',
        ]);

        $isActive = $request->has('is_active');
        $surveyId = $request->input('survey_id', 'edom');

        if ($surveyId !== 'edom' && is_numeric($surveyId)) {
            $survey = Survey::findOrFail($surveyId);
            $survey->questions()->create([
                'section' => $validated['section'],
                'question_text' => $validated['question_text'],
                'order_num' => $validated['order_num'],
                'is_active' => $isActive,
            ]);

            return redirect()->route('admin.questions.index', ['survey_id' => $survey->id])
                ->with('success', 'Pertanyaan berhasil ditambahkan.');
        }

        Question::create([
            'section' => $validated['section'],
            'question_text' => $validated['question_text'],
            'order_num' => $validated['order_num'],
            'is_active' => $isActive,
        ]);

        return redirect()->route('admin.questions.index', ['survey_id' => 'edom'])
            ->with('success', 'Pertanyaan berhasil ditambahkan.');
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'survey_id' => 'nullable|string',
            'section' => 'required|string',
            'question_text' => 'required|string',
            'order_num' => 'required|integer',
            'is_active' => 'nullable',
        ]);

        $isActive = $request->has('is_active');
        $surveyId = $request->input('survey_id', 'edom');

        if ($surveyId !== 'edom' && is_numeric($surveyId)) {
            $question = SurveyQuestion::findOrFail($id);
            $question->update([
                'section' => $validated['section'],
                'question_text' => $validated['question_text'],
                'order_num' => $validated['order_num'],
                'is_active' => $isActive,
            ]);

            return redirect()->route('admin.questions.index', ['survey_id' => $question->survey_id])
                ->with('success', 'Pertanyaan berhasil diperbarui.');
        }

        $question = Question::findOrFail($id);
        $question->update([
            'section' => $validated['section'],
            'question_text' => $validated['question_text'],
            'order_num' => $validated['order_num'],
            'is_active' => $isActive,
        ]);

        return redirect()->route('admin.questions.index', ['survey_id' => 'edom'])
            ->with('success', 'Pertanyaan berhasil diperbarui.');
    }

    public function destroy(Request $request, string $id)
    {
        $surveyId = $request->input('survey_id', 'edom');

        if ($surveyId !== 'edom' && is_numeric($surveyId)) {
            $question = SurveyQuestion::findOrFail($id);
            $redirectSurveyId = $question->survey_id;
            $question->delete();

            return redirect()->route('admin.questions.index', ['survey_id' => $redirectSurveyId])
                ->with('success', 'Pertanyaan berhasil dihapus.');
        }

        $question = Question::findOrFail($id);
        $question->delete();

        return redirect()->route('admin.questions.index', ['survey_id' => 'edom'])
            ->with('success', 'Pertanyaan berhasil dihapus.');
    }
}
