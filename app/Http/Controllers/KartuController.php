<?php
namespace App\Http\Controllers;

use App\Models\Board;
use App\Models\Kartu;
use Illuminate\Http\Request;

class KartuController extends Controller
{
    public function store(Request $request, Board $board)
    {
        abort_if($board->user_id !== auth()->id(), 403);
        $data = $request->validate([
            'judul'    => 'required|max:150',
            'deadline' => 'nullable|date',
        ]);
        $board->kartu()->create($data);
        return back()->with('success', 'Tugas ditambahkan');
    }

    public function update(Request $request, Kartu $kartu)
    {
        abort_if($kartu->board->user_id !== auth()->id(), 403);
        $data = $request->validate(['status' => 'required|in:todo,doing,done']);
        $kartu->update($data);
        return back();
    }

    public function destroy(Kartu $kartu)
    {
        abort_if($kartu->board->user_id !== auth()->id(), 403);
        $kartu->delete();
        return back()->with('success', 'Tugas dihapus');
    }
}
