<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Question;
use App\Models\Option;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminQuizController extends Controller
{
    public function index()
    {
        $quizzes = Quiz::withCount('questions')->orderBy('created_at', 'desc')->get();
        return Inertia::render('admin/Quizzes', [
            'quizzes' => $quizzes,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'duration' => 'required|integer|min:1',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $validated['is_active'] ?? true;
        
        $quiz = Quiz::create($validated);
        
        return redirect()->route('admin.quizzes.edit', $quiz->id)->with('success', 'Quiz created. Now add questions.');
    }

    public function update(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'duration' => 'required|integer|min:1',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $validated['is_active'] ?? true;
        
        $quiz->update($validated);
        
        return redirect()->route('admin.quizzes.index')->with('success', 'Quiz updated successfully');
    }

    public function destroy(Quiz $quiz)
    {
        $quiz->delete();
        
        return redirect()->route('admin.quizzes.index')->with('success', 'Quiz deleted successfully');
    }

    public function edit(Quiz $quiz)
    {
        $quiz->load('questions.options');
        return Inertia::render('admin/QuizForm', [
            'quiz' => $quiz,
        ]);
    }

    public function storeQuestion(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'question_text' => 'required|string',
            'options' => 'required|array|min:2',
            'options.*.option_text' => 'required|string',
            'options.*.is_correct' => 'required|boolean',
        ]);

        $question = Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => $validated['question_text'],
            'order' => $quiz->questions()->count() + 1,
        ]);

        foreach ($validated['options'] as $option) {
            Option::create([
                'question_id' => $question->id,
                'option_text' => $option['option_text'],
                'is_correct' => $option['is_correct'],
            ]);
        }

        return redirect()->route('admin.quizzes.edit', $quiz->id)->with('success', 'Question added');
    }

    public function updateQuestion(Request $request, Question $question)
    {
        $validated = $request->validate([
            'question_text' => 'required|string',
            'options' => 'required|array|min:2',
            'options.*.id' => 'nullable|integer',
            'options.*.option_text' => 'required|string',
            'options.*.is_correct' => 'required|boolean',
        ]);

        $question->update(['question_text' => $validated['question_text']]);

        foreach ($validated['options'] as $optionData) {
            if (isset($optionData['id'])) {
                $option = Option::find($optionData['id']);
                $option->update([
                    'option_text' => $optionData['option_text'],
                    'is_correct' => $optionData['is_correct'],
                ]);
            } else {
                Option::create([
                    'question_id' => $question->id,
                    'option_text' => $optionData['option_text'],
                    'is_correct' => $optionData['is_correct'],
                ]);
            }
        }

        return redirect()->route('admin.quizzes.edit', $question->quiz_id)->with('success', 'Question updated');
    }

    public function destroyQuestion(Question $question)
    {
        $quizId = $question->quiz_id;
        $question->delete();
        
        return redirect()->route('admin.quizzes.edit', $quizId)->with('success', 'Question deleted');
    }
}
