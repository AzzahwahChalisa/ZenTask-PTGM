<?php
namespace App\Http\Controllers;

use App\Models\Board;
use App\Models\Kartu;
use Illuminate\Http\Request;

class BoardController extends Controller
{
    public function index()
    {
        $boards = Board::where('user_id', auth()->id())->with('kartu')->latest()->get();

        $mepet = Kartu::with('board')
            ->whereHas('board', fn ($q) => $q->where('user_id', auth()->id()))
            ->where('status', '!=', 'done')
            ->whereDate('deadline', '<=', today()->addDays(2))
            ->orderBy('deadline')->get();

        return view('boards.index', compact('boards', 'mepet'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['nama' => 'required|max:100']);
        Board::create($data + ['user_id' => auth()->id()]);
        return redirect()->route('boards.index')->with('success', 'Papan berhasil ditambahkan');
    }

    public function show(Board $board)
    {
        abort_if($board->user_id !== auth()->id(), 403);
        $board->load('kartu');
        return view('boards.show', compact('board'));
    }

    public function destroy(Board $board)
    {
        abort_if($board->user_id !== auth()->id(), 403);
        $board->delete();
        return redirect()->route('boards.index')->with('success', 'Papan berhasil dihapus');
    }
}
