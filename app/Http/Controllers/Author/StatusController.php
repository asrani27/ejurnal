<?php

namespace App\Http\Controllers\Author;

use App\Http\Controllers\Controller;
use App\Models\Manuscript;
use Illuminate\Http\Request;

class StatusController extends Controller
{
    public function index()
    {
        $manuscripts = Manuscript::where('author_id', auth()->id())
            ->with('category', 'editor')
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('author.status.index', compact('manuscripts'));
    }
}
