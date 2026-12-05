<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // Menampilkan semua kursus
    public function index()
    {
        $courses = Course::with('category')
            ->latest()
            ->paginate(10);

        return CourseResource::collection($courses);
    }

    // Menambahkan kursus
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|integer|exists:categories,id',
            'title' => 'required|string|max:150',
            'description' => 'nullable|string|max:2000',
            'price' => 'required|numeric|min:0',
            'level' => 'required|in:beginner,intermediate,advanced',
        ]);

        $course = Course::create($validated);
        $course->load('category');

        return (new CourseResource($course))
            ->response()
            ->setStatusCode(201);
    }

    // Menampilkan detail kursus
    public function show(Course $course)
    {
        return new CourseResource($course->load('category'));
    }

    // Mengubah kursus
    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'category_id' => 'sometimes|required|integer|exists:categories,id',
            'title' => 'sometimes|required|string|max:150',
            'description' => 'sometimes|nullable|string|max:2000',
            'price' => 'sometimes|required|numeric|min:0',
            'level' => 'sometimes|required|in:beginner,intermediate,advanced',
        ]);

        $course->update($validated);

        return new CourseResource($course->load('category'));
    }

    // Menghapus kursus
    public function destroy(Course $course)
    {
        $course->delete();

        return response()->noContent();
    }
}
