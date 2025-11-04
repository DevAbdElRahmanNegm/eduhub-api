<?php

namespace Database\Seeders;

use App\Enums\CourseStatus;
use App\Enums\DifficultyLevel;
use App\Enums\LessonType;
use App\Enums\PricingPlanType;
use App\Enums\UserRole;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\PricingPlan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@eduhub.com',
            'password' => Hash::make('password'),
            'role' => UserRole::ADMIN->value,
            'phone' => '01012345678',
            'is_active' => true,
        ]);

        $instructor1 = User::create([
            'name' => 'instructor 1',
            'email' => 'instructor1@eduhub.com',
            'password' => Hash::make('password'),
            'role' => UserRole::INSTRUCTOR->value,
            'phone' => '01098765432',
            'is_active' => true,
        ]);

        $instructor2 = User::create([
            'name' => 'instructor 2',
            'email' => 'instructor2@eduhub.com',
            'password' => Hash::make('password'),
            'role' => UserRole::INSTRUCTOR->value,
            'phone' => '01123456789',
            'is_active' => true,
        ]);

        $students = [];
        for ($i = 1; $i <= 20; $i++) {
            $students[] = User::create([
                'name' => fake()->name(),
                'email' => fake()->unique()->safeEmail(),
                'password' => Hash::make('password'),
                'role' => UserRole::STUDENT->value,
                'phone' => '010'.rand(10000000, 99999999),
                'is_active' => rand(0, 1) ? true : false,
            ]);
        }

        $course1 = Course::create([
            'instructor_id' => $instructor1->id,
            'title' => 'Laravel Complete Guide',
            'slug' => 'laravel-complete-guide',
            'description' => 'Learn Laravel from scratch to advanced level',
            'category' => 'Web Development',
            'difficulty_level' => DifficultyLevel::INTERMEDIATE->value,
            'status' => CourseStatus::PUBLISHED->value,
            'duration_hours' => 40,
        ]);

        $course2 = Course::create([
            'instructor_id' => $instructor1->id,
            'title' => 'React Modern Development',
            'slug' => 'react-modern-development',
            'description' => 'Build modern web apps with React and hooks',
            'category' => 'Frontend',
            'difficulty_level' => DifficultyLevel::BEGINNER->value,
            'status' => CourseStatus::PUBLISHED->value,
            'duration_hours' => 30,
        ]);

        $course3 = Course::create([
            'instructor_id' => $instructor2->id,
            'title' => 'Python for Data Science',
            'slug' => 'python-for-data-science',
            'description' => 'Master data analysis and visualization with Python',
            'category' => 'Data Science',
            'difficulty_level' => DifficultyLevel::INTERMEDIATE->value,
            'status' => CourseStatus::PUBLISHED->value,
            'duration_hours' => 50,
        ]);

        $course4 = Course::create([
            'instructor_id' => $instructor2->id,
            'title' => 'Machine Learning Basics',
            'slug' => 'machine-learning-basics',
            'description' => 'Introduction to ML algorithms and applications',
            'category' => 'Artificial Intelligence',
            'difficulty_level' => DifficultyLevel::ADVANCED->value,
            'status' => CourseStatus::DRAFT->value,
            'duration_hours' => 60,
        ]);

        $lesson1 = Lesson::create([
            'course_id' => $course1->id,
            'order' => 1,
            'title' => 'Introduction to Laravel',
            'description' => 'Overview of Laravel framework',
            'type' => LessonType::VIDEO->value,
            'content' => 'Laravel is a powerful PHP framework',
            'video_url' => 'https://youtube.com/watch?v=example1',
            'is_published' => true,
        ]);

        $lesson2 = Lesson::create([
            'course_id' => $course1->id,
            'order' => 2,
            'prerequisite_lesson_id' => $lesson1->id,
            'title' => 'Laravel Routing',
            'description' => 'Understanding Laravel routing system',
            'type' => LessonType::VIDEO->value,
            'content' => 'Routes define how your app responds to requests',
            'video_url' => 'https://youtube.com/watch?v=example2',
            'is_published' => true,
        ]);

        $lesson3 = Lesson::create([
            'course_id' => $course1->id,
            'order' => 3,
            'prerequisite_lesson_id' => $lesson2->id,
            'title' => 'Eloquent ORM',
            'description' => 'Working with Eloquent models',
            'type' => LessonType::TEXT->value,
            'content' => 'Eloquent makes database operations easy and intuitive',
            'is_published' => true,
        ]);

        $lesson4 = Lesson::create([
            'course_id' => $course2->id,
            'order' => 1,
            'title' => 'React Fundamentals',
            'description' => 'Learn React basics',
            'type' => LessonType::VIDEO->value,
            'content' => 'React is a JavaScript library for building UIs',
            'video_url' => 'https://youtube.com/watch?v=example3',
            'is_published' => true,
        ]);

        $lesson5 = Lesson::create([
            'course_id' => $course2->id,
            'order' => 2,
            'prerequisite_lesson_id' => $lesson4->id,
            'title' => 'React Hooks',
            'description' => 'Master useState and useEffect',
            'type' => LessonType::VIDEO->value,
            'content' => 'Hooks let you use state in functional components',
            'video_url' => 'https://youtube.com/watch?v=example4',
            'is_published' => true,
        ]);

        $lesson6 = Lesson::create([
            'course_id' => $course3->id,
            'order' => 1,
            'title' => 'Python Basics',
            'description' => 'Python syntax and data types',
            'type' => LessonType::TEXT->value,
            'content' => 'Python is easy to learn and powerful',
            'is_published' => true,
        ]);

        $lesson7 = Lesson::create([
            'course_id' => $course3->id,
            'order' => 2,
            'prerequisite_lesson_id' => $lesson6->id,
            'title' => 'Pandas Library',
            'description' => 'Data manipulation with Pandas',
            'type' => LessonType::VIDEO->value,
            'content' => 'Pandas makes data analysis simple',
            'video_url' => 'https://youtube.com/watch?v=example5',
            'is_published' => true,
        ]);

        $lesson8 = Lesson::create([
            'course_id' => $course3->id,
            'order' => 3,
            'prerequisite_lesson_id' => $lesson7->id,
            'title' => 'Data Visualization Quiz',
            'description' => 'Test your knowledge',
            'type' => LessonType::QUIZ->value,
            'content' => 'Quiz about matplotlib and seaborn',
            'is_published' => true,
        ]);

        PricingPlan::create([
            'course_id' => $course1->id,
            'name' => 'Standard Access',
            'type' => PricingPlanType::ONE_TIME->value,
            'price' => 299.00,
            'discount_price' => 199.00,
            'currency' => 'USD',
            'is_active' => true,
            'valid_from' => now(),
            'valid_until' => now()->addMonths(6),
        ]);

        PricingPlan::create([
            'course_id' => $course2->id,
            'name' => 'Full Course',
            'type' => PricingPlanType::ONE_TIME->value,
            'price' => 199.00,
            'discount_price' => 149.00,
            'currency' => 'USD',
            'is_active' => true,
            'valid_from' => now(),
            'valid_until' => now()->addMonths(3),
        ]);

        PricingPlan::create([
            'course_id' => $course3->id,
            'name' => 'Monthly Subscription',
            'type' => PricingPlanType::SUBSCRIPTION->value,
            'price' => 49.00,
            'currency' => 'USD',
            'is_active' => true,
            'valid_from' => now(),
        ]);

        PricingPlan::create([
            'course_id' => $course3->id,
            'name' => 'Lifetime Access',
            'type' => PricingPlanType::ONE_TIME->value,
            'price' => 399.00,
            'discount_price' => 299.00,
            'currency' => 'USD',
            'is_active' => true,
            'valid_from' => now(),
        ]);

    }
}
