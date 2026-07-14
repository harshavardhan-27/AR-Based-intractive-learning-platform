<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\ArModel;

class ArController extends Controller
{
    public function explore()
    {
        $models = ArModel::with('lesson.course')->get();

        return view('ar.explore', [
            'models' => $models,
        ]);
    }

    public function show($lessonId)
    {
        // Try finding by ID or Slug in the database
        $lesson = Lesson::where('id', $lessonId)
            ->orWhere('slug', $lessonId)
            ->first();

        if (!$lesson) {
            // It's a static/generic lesson!
            // Let's parse the lessonId, which could be like "physics-1" or "chemistry-2"
            $subject = 'physics';
            $index = 1;
            
            if (preg_match('/^([a-z]+)-([0-9]+)$/i', $lessonId, $matches)) {
                $subject = strtolower($matches[1]);
                $index = (int) $matches[2];
            } else if (is_numeric($lessonId)) {
                // Fallback for raw numbers (default to physics)
                $index = (int) $lessonId;
            }
            
            // Define static lessons data to get the exact title
            $staticLessons = [
                'physics' => [
                    1 => 'Laws of Motion',
                    2 => 'Gravitational Force',
                    3 => 'Electromagnetic Fields',
                    4 => 'Electric Circuit Simulation',
                    5 => 'Reflection and Refraction',
                    6 => 'Human Eye Visualization',
                    7 => 'Wave Motion',
                    8 => 'Sound Propagation',
                    9 => 'Nuclear Energy',
                    10 => 'Thermodynamics',
                    11 => 'Projectile Motion',
                    12 => 'Quantum Physics Basics',
                ],
                'chemistry' => [
                    1 => 'Atomic Structure Visualization',
                    2 => 'Periodic Table Interactive AR',
                    3 => 'Chemical Bonding Simulation',
                    4 => 'Molecule Structure Explorer',
                    5 => 'Acids and Bases Reactions',
                    6 => 'States of Matter Demonstration',
                    7 => 'Electrolysis Process',
                    8 => 'Chemical Reaction Laboratory',
                    9 => 'Carbon and Its Compounds',
                    10 => 'Crystal Structure Visualization',
                    11 => 'Water Purification Process',
                    12 => 'DNA & Biochemical Molecules',
                ],
                'biology' => [
                    1 => 'Human Heart Anatomy',
                    2 => 'Human Digestive System',
                    3 => 'Human Respiratory System',
                    4 => 'Human Brain Structure',
                    5 => 'Human Skeletal System',
                    6 => 'Human Nervous System',
                    7 => 'Photosynthesis Process',
                    8 => 'Plant Cell Structure',
                    9 => 'Animal Cell Structure',
                    10 => 'Parts of a Flower',
                    11 => 'Seed Germination Process',
                    12 => 'DNA Double Helix Structure',
                ],
                'astronomy' => [
                    1 => 'Solar System Exploration',
                    2 => 'Structure of the Sun',
                    3 => 'Moon Phases Simulation',
                    4 => 'Earth’s Rotation and Revolution',
                    5 => 'Constellations and Star Patterns',
                    6 => 'Black Hole Visualization',
                    7 => 'Galaxy Structure Exploration',
                    8 => 'Space Shuttle and Rocket Systems',
                    9 => 'International Space Station (ISS)',
                    10 => 'Asteroids and Comets',
                    11 => 'Exoplanets and Habitable Worlds',
                    12 => 'Life Cycle of Stars',
                ],
                'mathematics' => [
                    1 => 'Geometry Visualization',
                    2 => '3D Shapes Explorer',
                    3 => 'Trigonometry Interactive AR',
                    4 => 'Algebraic Equations',
                    5 => 'Coordinate Geometry',
                    6 => 'Calculus Fundamentals',
                    7 => 'Graph Plotting System',
                    8 => 'Probability Simulations',
                    9 => 'Statistics Visualization',
                    10 => 'Matrix Operations',
                    11 => 'Vector Mathematics',
                    12 => 'Mathematical Transformations',
                ]
            ];

            $title = $staticLessons[$subject][$index] ?? 'AR Model';

            // Construct a dummy lesson object for static generic lessons
            $lesson = new Lesson();
            $lesson->title = $title;
            $lesson->slug = $index; // Keep it as numeric index for subjects.lessons.show
            $lesson->summary = 'Visualize core concepts in science with interactive AR models.';
            
            // Construct a dummy course
            $course = new \App\Models\Course();
            $course->title = ucfirst($subject) . ' Course';
            $course->subject = ucfirst($subject);
            $course->slug = $subject;
            $lesson->course = $course;

            // Construct a dummy AR model
            $arModel = new ArModel();
            $arModel->name = $title . ' Model';
            $arModel->description = 'Interact with the augmented reality placeholder and visualize core concepts in science.';
            $arModel->model_key = 'generic-' . $subject;
            $lesson->arModel = $arModel;
        } else {
            $lesson->load('arModel');
        }

        return view('ar.show', [
            'lesson' => $lesson,
        ]);
    }
}
