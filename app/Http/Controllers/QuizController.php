<?php

namespace App\Http\Controllers;

use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\AttemptAnswer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class QuizController extends Controller
{
    public function list()
    {
        $quizzes = Quiz::withCount('questions')->where('is_active', true)->orderBy('title')->get();
        return Inertia::render('QuizList', [
            'quizzes' => $quizzes,
        ]);
    }

    public function index(Quiz $quiz)
    {
        $quiz->load('questions.options');

        return Inertia::render('Quiz', [
            'quiz' => [
                'id' => $quiz->id,
                'title' => $quiz->title,
                'duration' => $quiz->duration,
            ],
            'questions' => $quiz->questions->map(function ($question) {
                return [
                    'id' => $question->id,
                    'question_text' => $question->question_text,
                    'order' => $question->order,
                    'options' => $question->options->map(function ($option) {
                        return [
                            'id' => $option->id,
                            'option_text' => $option->option_text,
                        ];
                    }),
                ];
            }),
        ]);
    }

    public function submit(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'answers' => 'required|array',
            'answers.*.question_id' => 'required|exists:questions,id',
            'answers.*.selected_option_id' => 'nullable|exists:options,id',
            'time_taken' => 'required|integer|min:0',
            'question_order' => 'required|array',
            'question_order.*' => 'required|integer',
        ]);

        $user = Auth::user();
        $score = 0;
        $total = count($validated['answers']);

        $attempt = QuizAttempt::create([
            'user_id' => $user->id,
            'quiz_id' => $quiz->id,
            'score' => 0,
            'total' => $total,
            'percentage' => 0,
            'time_taken' => $validated['time_taken'],
            'question_order' => $validated['question_order'],
            'submitted_at' => now(),
        ]);

        foreach ($validated['answers'] as $answer) {
            $option = Option::find($answer['selected_option_id']);
            $isCorrect = $option && $option->is_correct;

            if ($isCorrect) {
                $score++;
            }

            AttemptAnswer::create([
                'quiz_attempt_id' => $attempt->id,
                'question_id' => $answer['question_id'],
                'selected_option_id' => $answer['selected_option_id'],
                'is_correct' => $isCorrect,
            ]);
        }

        $percentage = $total > 0 ? round(($score / $total) * 100, 2) : 0;

        $attempt->update([
            'score' => $score,
            'percentage' => $percentage,
        ]);

        return redirect()->route('quiz.result', ['quiz' => $quiz->id, 'attempt' => $attempt->id]);
    }

    public function result(Request $request, Quiz $quiz)
    {
        $attemptId = $request->query('attempt');

        $attempt = QuizAttempt::with(['attemptAnswers.question', 'attemptAnswers.selectedOption', 'attemptAnswers.question.options'])
            ->where('user_id', Auth::id())
            ->where('quiz_id', $quiz->id)
            ->findOrFail($attemptId);

        return Inertia::render('Result', [
            'quiz' => [
                'id' => $quiz->id,
                'title' => $quiz->title,
            ],
            'attempt' => [
                'id' => $attempt->id,
                'score' => $attempt->score,
                'total' => $attempt->total,
                'percentage' => $attempt->percentage,
                'time_taken' => $attempt->time_taken,
                'question_order' => $attempt->question_order,
                'answers' => $attempt->attemptAnswers->map(function ($answer) {
                    $correctOption = $answer->question->options->where('is_correct', true)->first();
                    return [
                        'id' => $answer->id,
                        'question_id' => $answer->question_id,
                        'question_text' => $answer->question->question_text,
                        'selected_option_id' => $answer->selected_option_id,
                        'selected_option_text' => $answer->selectedOption ? $answer->selectedOption->option_text : null,
                        'correct_option_id' => $correctOption ? $correctOption->id : null,
                        'correct_option_text' => $correctOption ? $correctOption->option_text : null,
                        'is_correct' => $answer->is_correct,
                    ];
                }),
            ],
        ]);
    }
}
