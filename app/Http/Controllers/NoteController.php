<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\NoteHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoteController extends Controller
{
    public function index()
    {
        // Langsung ambil semua catatan tanpa mempedulikan folder
        $notes = Note::latest()->get();
        return view('notes.index', compact('notes'));
    }

    public function store(Request $request)
    {
        $note = Note::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'content' => '',
            // folder_id otomatis diabaikan/dikosongkan
        ]);

        $html = view('notes.partials.note-card', compact('note'))->render();

        return response()->json([
            'success' => true,
            'html' => $html
        ]);
    }

    public function update(Request $request, Note $note)
    {
        $note->update(['content' => $request->content]);
        return response()->json(['status' => 'Updated']);
    }

    public function destroy(Note $note)
    {
        $note->delete();
        return response()->json(['status' => 'Deleted']);
    }

    public function saveHistory(Request $request, Note $note)
    {
        NoteHistory::create([
            'note_id' => $note->id,
            'user_id' => Auth::id(),
            'content' => $request->content
        ]);
        return response()->json(['status' => 'success']);
    }

    public function getHistory(Note $note)
    {
        $histories = NoteHistory::with('user')->where('note_id', $note->id)->latest()->get();
        return response()->json($histories);
    }
}