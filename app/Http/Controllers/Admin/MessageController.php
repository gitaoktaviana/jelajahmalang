<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $query = Message::latest();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(fn ($w) => $w->where('name', 'like', "%$q%")
                ->orWhere('email', 'like', "%$q%")
                ->orWhere('subject', 'like', "%$q%"));
        }
        if ($request->status === 'belum') {
            $query->where('is_read', false);
        } elseif ($request->status === 'sudah') {
            $query->where('is_read', true);
        }

        return view('admin.messages.index', ['messages' => $query->paginate(10)->withQueryString()]);
    }

    public function show(Message $message)
    {
        // membuka pesan otomatis menandainya sudah dibaca
        if (! $message->is_read) {
            $message->update(['is_read' => true]);
        }

        return view('admin.messages.show', compact('message'));
    }

    public function toggle(Message $message)
    {
        $message->update(['is_read' => ! $message->is_read]);

        return back()->with('success', 'Pesan ditandai ' . ($message->is_read ? 'sudah dibaca.' : 'belum dibaca.'));
    }

    public function destroy(Message $message)
    {
        $message->delete();

        return redirect()->route('admin.messages.index')->with('success', 'Pesan berhasil dihapus.');
    }
}