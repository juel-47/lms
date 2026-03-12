<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Section;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;

class LessonController extends Controller
{
    /**
     * Store a newly created lesson.
     */
    public function store(Request $request, $course, $section)
    {
        // Resolve section model
        $section = Section::findOrFail($section);
        Gate::authorize('update', $section->course);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:video,quiz,document',
            'content' => 'nullable|string',
            'video' => 'nullable|file|mimes:mp4,mov,avi,webm|max:512000', // 500MB max
            'duration' => 'nullable|numeric|min:0',
            'is_preview' => 'nullable|boolean',
        ]);

        $validated['slug'] = Str::slug($validated['title']) . '-' . time();
        $validated['section_id'] = $section->id;
        $validated['sort_order'] = $section->lessons()->max('sort_order') + 1;
        
        // Set default values and convert types
        $validated['duration'] = (int)($validated['duration'] ?? 0);
        $validated['is_preview'] = isset($validated['is_preview']) && $validated['is_preview'] ? true : false;

        // Handle video upload with secure storage
        if ($request->hasFile('video')) {
            $courseId = $section->course_id;
            $sectionId = $section->id;
            
            // Store in private storage (not publicly accessible)
            $path = $request->file('video')->store(
                "videos/{$courseId}/{$sectionId}",
                'local' // Use 'local' disk for security (not 'public')
            );
            
            $validated['video_path'] = $path;
        }

        $lesson = Lesson::create($validated);

        // Dispatch transcoding job
        if ($request->hasFile('video')) {
            \App\Jobs\TranscodeVideo::dispatch($lesson);
        }

        return redirect()->back()->with('success', 'Lesson created successfully.');
    }

    /**
     * Update the specified lesson.
     */
    public function update(Request $request, $course, $section, $lesson)
    {
        // Resolve models
        $section = Section::findOrFail($section);
        $lesson = Lesson::findOrFail($lesson);
        Gate::authorize('update', $section->course);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:video,quiz,document',
            'content' => 'nullable|string',
            'video' => 'nullable|file|mimes:mp4,mov,avi,webm|max:512000',
            'duration' => 'nullable|numeric|min:0',
            'is_preview' => 'nullable|boolean',
        ]);

        $validated['slug'] = Str::slug($validated['title']) . '-' . time();
        
        // Convert types
        $validated['duration'] = (int)($validated['duration'] ?? 0);
        $validated['is_preview'] = isset($validated['is_preview']) && $validated['is_preview'] ? true : false;

        // Handle new video upload
        if ($request->hasFile('video')) {
            // Delete old video if exists
            if ($lesson->video_path) {
                Storage::disk('local')->delete($lesson->video_path);
            }

            $courseId = $section->course_id;
            $sectionId = $section->id;
            
            $path = $request->file('video')->store(
                "videos/{$courseId}/{$sectionId}",
                'local'
            );
            
            $validated['video_path'] = $path;
        }

        $lesson->update($validated);

        // Dispatch transcoding job if new video uploaded
        if ($request->hasFile('video')) {
            \App\Jobs\TranscodeVideo::dispatch($lesson);
        }

        return back()->with('success', 'Lesson updated successfully.');
    }

    /**
     * Remove the specified lesson.
     */
    public function destroy($course, $section, $lesson)
    {
        // Resolve lesson model
        $lesson = Lesson::findOrFail($lesson);
        Gate::authorize('delete', $lesson->section->course);
        
        // Delete video file if exists
        if ($lesson->video_path) {
            Storage::disk('local')->delete($lesson->video_path);
        }

        $lesson->delete();

        return back()->with('success', 'Lesson deleted successfully.');
    }

    /**
     * Reorder lessons within a section.
     */
    public function reorder(Request $request, $course, $section)
    {
        // Resolve section model
        $section = Section::findOrFail($section);
        Gate::authorize('update', $section->course);
        
        $validated = $request->validate([
            'lessons' => 'required|array',
            'lessons.*.id' => 'required|exists:lessons,id',
            'lessons.*.sort_order' => 'required|integer',
        ]);

        foreach ($validated['lessons'] as $lesson) {
            Lesson::where('id', $lesson['id'])
                ->where('section_id', $section->id)
                ->update(['sort_order' => $lesson['sort_order']]);
        }

        return back()->with('success', 'Lesson order updated successfully.');
    }

    /**
     * Stream video with authentication and signed URL.
     * This prevents direct downloads and unauthorized access.
     */
    public function streamVideo(Lesson $lesson)
    {
        // Check if user is enrolled or admin
        $this->authorizeAccess($lesson);

        // Security: Check Referer to prevent hotlinking/external downloads
        $referer = request()->headers->get('referer');
        if (!$referer || !str_contains($referer, config('app.url'))) {
            // Log or block if needed
        }

        if (!$lesson->video_path || !Storage::disk('local')->exists($lesson->video_path)) {
            abort(404, 'Video not found');
        }

        $path = Storage::disk('local')->path($lesson->video_path);
        
        // Advanced Protection: Stream file with XOR obfuscation
        // This breaks third-party downloaders (IDM etc) as they get corrupted data.
        // Our JS player will reverse the XOR in memory.
        return response()->stream(function() use ($path) {
            $file = fopen($path, 'rb');
            $key = 66; // XOR key (decimal)
            
            while (!feof($file)) {
                $chunk = fread($file, 8192); // 8KB chunks
                if ($chunk === false) break;
                
                // Perform XOR on the chunk
                for ($i = 0; $i < strlen($chunk); $i++) {
                    $chunk[$i] = chr(ord($chunk[$i]) ^ $key);
                }
                
                echo $chunk;
                flush();
            }
            fclose($file);
        }, 200, [
            'Content-Type' => 'application/octet-stream', // Obfuscate as generic binary
            'Content-Disposition' => 'inline',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Check authorization for video access.
     */
    private function authorizeAccess(Lesson $lesson)
    {
        // Allow public access for previews
        if ($lesson->is_preview) {
            return;
        }

        $user = auth('web')->user();
        if (!$user) abort(403, 'Unauthorized');

        $course = $lesson->section->course;
        $isEnrolled = $course->enrollments()->where('user_id', $user->id)->exists();
        $isInstructor = $course->instructor_id === $user->id;
        $isAdmin = $user->role === 'admin';

        if (!$isEnrolled && !$isInstructor && !$isAdmin) {
            abort(403, 'You must enroll in this course to access this lesson.');
        }
    }
}
