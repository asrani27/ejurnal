<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEditorRequest;
use App\Http\Requests\UpdateEditorRequest;
use App\Models\User;
use Illuminate\Http\Request;

class EditorController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'Editor');

        if ($request->has('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->has('is_active')) {
            $query->where('is_active', $request->is_active === 'active');
        }

        $editors = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.editors.index', compact('editors'));
    }

    public function create()
    {
        return view('admin.editors.create');
    }

    public function store(StoreEditorRequest $request)
    {
        $data = $request->validated();
        $data['role'] = 'Editor';
        $data['is_active'] = $request->has('is_active');
        
        User::create($data);

        return redirect()->route('admin.editors.index')->with('success', 'Editor berhasil ditambahkan.');
    }

    public function edit(User $editor)
    {
        return view('admin.editors.edit', compact('editor'));
    }

    public function update(UpdateEditorRequest $request, User $editor)
    {
        $data = $request->validated();

        if (empty($data['password'])) {
            unset($data['password']);
        }

        if (isset($data['is_active'])) {
            $data['is_active'] = $request->has('is_active');
        }

        $editor->update($data);

        return redirect()->route('admin.editors.index')->with('success', 'Editor berhasil diperbarui.');
    }

    public function destroy(User $editor)
    {
        if ($editor->id === auth()->id()) {
            return redirect()->route('admin.editors.index')->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        $editor->delete();

        return redirect()->route('admin.editors.index')->with('success', 'Editor berhasil dihapus.');
    }
}
