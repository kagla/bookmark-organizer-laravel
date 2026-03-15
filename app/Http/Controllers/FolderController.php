<?php

namespace App\Http\Controllers;

use App\Models\Folder;
use Illuminate\Http\Request;

class FolderController extends Controller
{
    public function index()
    {
        $folders = Folder::withCount('bookmarks')->latest()->get();
        return view('folders.index', compact('folders'));
    }

    public function create()
    {
        return view('folders.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'color' => 'nullable|string|max:7',
        ], [
            'name.required' => '폴더명을 입력해주세요.',
            'name.max' => '폴더명은 255자 이내로 입력해주세요.',
        ]);

        Folder::create($validated);

        return redirect()->route('folders.index')->with('success', '폴더가 생성되었습니다.');
    }

    public function show(Folder $folder)
    {
        $folder->load('bookmarks');
        return view('folders.show', compact('folder'));
    }

    public function edit(Folder $folder)
    {
        $folder->loadCount('bookmarks');
        return view('folders.edit', compact('folder'));
    }

    public function update(Request $request, Folder $folder)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'color' => 'nullable|string|max:7',
        ], [
            'name.required' => '폴더명을 입력해주세요.',
            'name.max' => '폴더명은 255자 이내로 입력해주세요.',
        ]);

        $folder->update($validated);

        return redirect()->route('folders.index')->with('success', '폴더가 수정되었습니다.');
    }

    public function destroy(Folder $folder)
    {
        $bookmarkCount = $folder->bookmarks()->count();

        if ($bookmarkCount > 0 && !request()->boolean('confirm_delete')) {
            return back()->with('error', "이 폴더에 북마크가 {$bookmarkCount}개 있습니다. 확인 후 다시 시도해주세요.");
        }

        $folder->delete();

        return redirect()->route('folders.index')->with('success', '폴더가 삭제되었습니다.');
    }
}
