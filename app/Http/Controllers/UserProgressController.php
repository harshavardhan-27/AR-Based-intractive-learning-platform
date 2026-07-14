<?php

namespace App\Http\Controllers;

use App\Models\UserProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserProgressController extends Controller
{
    public function updateProgress(Request $request)
    {
        $request->validate([
            'lesson_key' => 'required|string',
            'course_key' => 'required|string',
            'lesson_title' => 'required|string',
            'subject' => 'required|string',
            'completed' => 'boolean',
        ]);

        $user = Auth::user();
        
        $progress = UserProgress::firstOrNew([
            'user_id' => $user->id,
            'lesson_key' => $request->lesson_key,
        ]);

        $progress->fill([
            'course_key' => $request->course_key,
            'lesson_title' => $request->lesson_title,
            'subject' => $request->subject,
        ]);

        if (!$progress->exists) {
            $progress->viewed_at = now();
        }

        if ($request->has('completed') && $request->completed) {
            $progress->completed = true;
            if (!$progress->completed_at) {
                $progress->completed_at = now();
            }
        }

        $progress->save();

        return response()->json([
            'success' => true,
            'progress' => $progress
        ]);
    }

    public function saveQuizProgress(Request $request)
    {
        $request->validate([
            'lesson_key' => 'required|string',
            'course_key' => 'required|string',
            'lesson_title' => 'required|string',
            'subject' => 'required|string',
            'score' => 'required|integer|min:0|max:5',
        ]);

        $user = Auth::user();

        $progress = UserProgress::firstOrNew([
            'user_id' => $user->id,
            'lesson_key' => $request->lesson_key,
        ]);

        $progress->fill([
            'course_key' => $request->course_key,
            'lesson_title' => $request->lesson_title,
            'subject' => $request->subject,
        ]);

        if (!$progress->exists) {
            $progress->viewed_at = now();
        }

        $progress->quiz_completed = true;
        // Keep the highest score achieved
        $progress->quiz_score = max($progress->quiz_score ?? 0, $request->score);
        $progress->quiz_completed_at = now();

        // Auto-complete lesson if they score 3/5 or higher
        if ($progress->quiz_score >= 3) {
            $progress->completed = true;
            if (!$progress->completed_at) {
                $progress->completed_at = now();
            }
        }

        $progress->save();

        return response()->json([
            'success' => true,
            'progress' => $progress
        ]);
    }
}
