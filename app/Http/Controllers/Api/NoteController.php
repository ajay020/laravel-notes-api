<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Note;

class NoteController extends Controller
{
    public function index(Request $request)
    {
        $notes = Note::all();
        $user = $request->user();

        return response()->json([
            'data' => $notes,
            'user' => $user
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ]);

        $note = Note::create($validated);

        return response()->json([
            'message' => 'Note created successfully',
            'data' => $note
        ], 201);
    }

    public function show(Note $note)
    {
        return response()->json([
            'data' => $note
        ]);
    }

    public function update(Request $request, Note $note)
    {
        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'content' => ['sometimes', 'required', 'string'],
        ]);

        $note->update($validated);

        return response()->json([
            'message' => 'Note updated successfully',
            'data' => $note
        ]);
    }

    public function destroy(Note $note)
    {
        $note->delete();

        return response()->json([
            'message' => 'Note deleted successfully'
        ]);
    }
}
