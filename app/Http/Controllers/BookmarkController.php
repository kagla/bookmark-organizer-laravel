<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use App\Models\Folder;
use Illuminate\Http\Request;

class BookmarkController extends Controller
{
    public function index(Request $request)
    {
        $query = Bookmark::with('folder');

        if ($request->filled('folder_id')) {
            $query->where('folder_id', $request->folder_id);
        }

        $bookmarks = $query
            ->orderByDesc('is_favorite')
            ->latest()
            ->get();

        $folders = Folder::withCount('bookmarks')->get();
        $currentFolderId = $request->folder_id;

        return view('bookmarks.index', compact('bookmarks', 'folders', 'currentFolderId'));
    }

    public function create()
    {
        $folders = Folder::all();
        return view('bookmarks.create', compact('folders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'url' => 'required|url|max:500',
            'description' => 'nullable|max:1000',
            'folder_id' => 'required|exists:folders,id',
            'is_favorite' => 'boolean',
        ], [
            'title.required' => '제목을 입력해주세요.',
            'title.max' => '제목은 255자 이내로 입력해주세요.',
            'url.required' => 'URL을 입력해주세요.',
            'url.url' => '올바른 URL 형식이 아닙니다. (예: https://example.com)',
            'url.max' => 'URL은 500자 이내로 입력해주세요.',
            'description.max' => '메모는 1000자 이내로 입력해주세요.',
            'folder_id.required' => '폴더를 선택해주세요.',
            'folder_id.exists' => '존재하지 않는 폴더입니다.',
        ]);

        $validated['is_favorite'] = $request->boolean('is_favorite');

        Bookmark::create($validated);

        return redirect()->route('bookmarks.index')->with('success', '북마크가 추가되었습니다.');
    }

    public function show(Bookmark $bookmark)
    {
        $bookmark->load('folder');
        return view('bookmarks.show', compact('bookmark'));
    }

    public function edit(Bookmark $bookmark)
    {
        $folders = Folder::all();
        return view('bookmarks.edit', compact('bookmark', 'folders'));
    }

    public function update(Request $request, Bookmark $bookmark)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'url' => 'required|url|max:500',
            'description' => 'nullable|max:1000',
            'folder_id' => 'required|exists:folders,id',
            'is_favorite' => 'boolean',
        ], [
            'title.required' => '제목을 입력해주세요.',
            'title.max' => '제목은 255자 이내로 입력해주세요.',
            'url.required' => 'URL을 입력해주세요.',
            'url.url' => '올바른 URL 형식이 아닙니다. (예: https://example.com)',
            'url.max' => 'URL은 500자 이내로 입력해주세요.',
            'description.max' => '메모는 1000자 이내로 입력해주세요.',
            'folder_id.required' => '폴더를 선택해주세요.',
            'folder_id.exists' => '존재하지 않는 폴더입니다.',
        ]);

        $validated['is_favorite'] = $request->boolean('is_favorite');

        $bookmark->update($validated);

        return redirect()->route('bookmarks.index')->with('success', '북마크가 수정되었습니다.');
    }

    public function destroy(Bookmark $bookmark)
    {
        $bookmark->delete();

        return redirect()->route('bookmarks.index')->with('success', '북마크가 삭제되었습니다.');
    }
}
