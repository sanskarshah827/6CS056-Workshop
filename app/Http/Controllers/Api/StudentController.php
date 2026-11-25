<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    // Get all students
    public function index()
    {
        return response()->json([
            'data' => Student::all()
        ]);
    }

    // Create a student
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
            'age' => 'nullable|integer|min:0',
            'course' => 'required|string|max:255',
        ]);

        $student = Student::create($validated);

        return response()->json([
            'data' => $student
        ], 201);
    }

    // Get one student
    public function show(string $id)
    {
        $student = Student::findOrFail($id);

        return response()->json([
            'data' => $student
        ]);
    }

    // Update a student
    public function update(Request $request, string $id)
    {
        $student = Student::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => [
                'sometimes',
                'required',
                'email',
                Rule::unique('students', 'email')->ignore($student->id),
            ],
            'phone' => 'sometimes|required|string|max:20',
            'address' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
            'age' => 'nullable|integer|min:0',
            'course' => 'sometimes|required|string|max:255',
        ]);

        $student->update($validated);

        return response()->json([
            'data' => $student->fresh()
        ]);
    }

    // Delete a student
    public function destroy(string $id)
    {
        $student = Student::findOrFail($id);

        $student->delete();

        return response()->json([
            'message' => 'Student deleted successfully'
        ]);
    }
}
