<?php

namespace Database\Seeders;

use App\Models\Quiz;
use App\Models\Question;
use App\Models\Option;
use Illuminate\Database\Seeder;

class QuizSeeder extends Seeder
{
    public function run(): void
    {
        $quiz = Quiz::create([
            'title' => 'Laravel Basics',
            'duration' => 10,
            'is_active' => true,
        ]);

        $q1 = Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => 'What is Laravel?',
            'order' => 1,
        ]);
        Option::create(['question_id' => $q1->id, 'option_text' => 'A JavaScript framework', 'is_correct' => false]);
        Option::create(['question_id' => $q1->id, 'option_text' => 'A PHP framework', 'is_correct' => true]);
        Option::create(['question_id' => $q1->id, 'option_text' => 'A Python framework', 'is_correct' => false]);
        Option::create(['question_id' => $q1->id, 'option_text' => 'A database management system', 'is_correct' => false]);

        $q2 = Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => 'Which PHP framework is Laravel built on top of?',
            'order' => 2,
        ]);
        Option::create(['question_id' => $q2->id, 'option_text' => 'Symfony', 'is_correct' => true]);
        Option::create(['question_id' => $q2->id, 'option_text' => 'CodeIgniter', 'is_correct' => false]);
        Option::create(['question_id' => $q2->id, 'option_text' => 'Yii', 'is_correct' => false]);
        Option::create(['question_id' => $q2->id, 'option_text' => 'CakePHP', 'is_correct' => false]);

        $q3 = Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => 'What is the purpose of migrations in Laravel?',
            'order' => 3,
        ]);
        Option::create(['question_id' => $q3->id, 'option_text' => 'To cache application data', 'is_correct' => false]);
        Option::create(['question_id' => $q3->id, 'option_text' => 'To manage database schema versions', 'is_correct' => true]);
        Option::create(['question_id' => $q3->id, 'option_text' => 'To handle file uploads', 'is_correct' => false]);
        Option::create(['question_id' => $q3->id, 'option_text' => 'To send emails', 'is_correct' => false]);

        $q4 = Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => 'Which command is used to create a new controller in Laravel?',
            'order' => 4,
        ]);
        Option::create(['question_id' => $q4->id, 'option_text' => 'php artisan make:model', 'is_correct' => false]);
        Option::create(['question_id' => $q4->id, 'option_text' => 'php artisan make:controller', 'is_correct' => true]);
        Option::create(['question_id' => $q4->id, 'option_text' => 'php artisan make:migration', 'is_correct' => false]);
        Option::create(['question_id' => $q4->id, 'option_text' => 'php artisan make:view', 'is_correct' => false]);

        $q5 = Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => 'What is Eloquent ORM?',
            'order' => 5,
        ]);
        Option::create(['question_id' => $q5->id, 'option_text' => 'A JavaScript library', 'is_correct' => false]);
        Option::create(['question_id' => $q5->id, 'option_text' => 'An object-relational mapper for Laravel', 'is_correct' => true]);
        Option::create(['question_id' => $q5->id, 'option_text' => 'A CSS framework', 'is_correct' => false]);
        Option::create(['question_id' => $q5->id, 'option_text' => 'A testing tool', 'is_correct' => false]);
    }
}
