<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNoteRequest;
use App\Http\Requests\UpdateNoteRequest;
use App\Http\Resources\NoteResource;
use Illuminate\Http\Request;
use App\Models\Note;

class NoteController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->user()->notes()->with('user');

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $sort = $request->query('sort', 'latest');

        if (!in_array($sort, ['latest', 'oldest'])) {
            return response()->json([
                'message' => 'Invalid sort parameter.',
            ], 422);
        }

        $query = $sort === 'oldest'
            ? $query->oldest()
            : $query->latest();

        $notes = $query->paginate(10);

        return NoteResource::collection($notes);
    }

    public function store(StoreNoteRequest $request)
    {
        $validated = $request->validated();

        $note = $request->user()->notes()->create($validated);

        return new NoteResource($note);
    }

    public function show(Note $note)
    {
        $this->authorize('view', $note);

        return new NoteResource($note);
    }

    public function update(UpdateNoteRequest $request, Note $note)
    {
        $this->authorize('update', $note);

        $validated = $request->validated();

        $note->update($validated);

        return new NoteResource($note);
    }

    public function destroy(Note $note)
    {
        $this->authorize('delete', $note);

        $note->delete();

        return response()->json([
            'message' => 'Note deleted successfully'
        ]);
    }
}
