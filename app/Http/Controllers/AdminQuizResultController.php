<?php

namespace App\Http\Controllers;

use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminQuizResultController extends Controller
{
    public function index(Request $request)
    {
        $query = QuizAttempt::with(['user', 'quiz'])
            ->orderBy('submitted_at', 'desc');

        if ($request->has('quiz_id') && $request->quiz_id) {
            $query->where('quiz_id', $request->quiz_id);
        }

        $attempts = $query->get()->map(function ($attempt, $index) {
            return [
                'no' => $index + 1,
                'user_name' => $attempt->user->name,
                'quiz_title' => $attempt->quiz->title,
                'score' => $attempt->score . '/' . $attempt->total,
                'percentage' => $attempt->percentage,
                'duration' => $this->formatDuration($attempt->time_taken),
                'submitted_at' => $attempt->submitted_at->format('Y-m-d H:i'),
            ];
        });

        $quizzes = \App\Models\Quiz::orderBy('title')->get(['id', 'title']);

        return Inertia::render('admin/QuizResults', [
            'results' => $attempts,
            'quizzes' => $quizzes,
            'filters' => [
                'quiz_id' => $request->quiz_id,
            ],
        ]);
    }

    private function formatDuration($seconds)
    {
        $minutes = floor($seconds / 60);
        $remainingSeconds = $seconds % 60;
        return $minutes . ':' . str_pad($remainingSeconds, 2, '0', STR_PAD_LEFT);
    }
}
