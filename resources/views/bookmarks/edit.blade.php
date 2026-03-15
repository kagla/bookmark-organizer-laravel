@extends('layouts.app')

@section('content')
<div class="max-w-2xl">

    {{-- 뒤로가기 + 제목 --}}
    <div class="mb-6">
        <a href="{{ route('bookmarks.index') }}" class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-blue-600 transition mb-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            목록으로 돌아가기
        </a>
        <h1 class="text-2xl font-bold text-slate-800">북마크 수정</h1>
        <p class="text-sm text-slate-500 mt-1">북마크 정보를 수정합니다.</p>
    </div>

    {{-- 폼 --}}
    <form action="{{ route('bookmarks.update', $bookmark) }}" method="POST" class="bg-white rounded-xl border border-slate-200 shadow-sm">
        @csrf
        @method('PUT')

        <div class="p-6 space-y-5">

            {{-- 제목 --}}
            <div>
                <label for="title" class="block text-sm font-medium text-slate-700 mb-1.5">
                    제목 <span class="text-red-500">*</span>
                </label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title', $bookmark->title) }}"
                    placeholder="예: Laravel 공식 문서"
                    class="w-full px-3.5 py-2.5 rounded-lg border text-sm transition
                           {{ $errors->has('title') ? 'border-red-300 bg-red-50 focus:border-red-500 focus:ring-red-200' : 'border-slate-300 bg-white focus:border-blue-500 focus:ring-blue-200' }}
                           focus:outline-none focus:ring-2"
                    required
                >
                @error('title')
                    <p class="mt-1.5 text-sm text-red-600 flex items-center gap-1">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- URL --}}
            <div>
                <label for="url" class="block text-sm font-medium text-slate-700 mb-1.5">
                    URL <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                        </svg>
                    </div>
                    <input
                        type="url"
                        id="url"
                        name="url"
                        value="{{ old('url', $bookmark->url) }}"
                        placeholder="https://example.com"
                        class="w-full pl-10 pr-3.5 py-2.5 rounded-lg border text-sm transition
                               {{ $errors->has('url') ? 'border-red-300 bg-red-50 focus:border-red-500 focus:ring-red-200' : 'border-slate-300 bg-white focus:border-blue-500 focus:ring-blue-200' }}
                               focus:outline-none focus:ring-2"
                        required
                    >
                </div>
                @error('url')
                    <p class="mt-1.5 text-sm text-red-600 flex items-center gap-1">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- 폴더 선택 --}}
            <div>
                <label for="folder_id" class="block text-sm font-medium text-slate-700 mb-1.5">
                    폴더 <span class="text-red-500">*</span>
                </label>
                <select
                    id="folder_id"
                    name="folder_id"
                    class="w-full px-3.5 py-2.5 rounded-lg border text-sm transition appearance-none bg-[url('data:image/svg+xml;charset=UTF-8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%2212%22%20height%3D%2212%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22%2394a3b8%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpath%20d%3D%22M6%209l6%206%206-6%22%2F%3E%3C%2Fsvg%3E')] bg-[length:1rem] bg-[right_0.75rem_center] bg-no-repeat pr-10
                           {{ $errors->has('folder_id') ? 'border-red-300 bg-red-50 focus:border-red-500 focus:ring-red-200' : 'border-slate-300 bg-white focus:border-blue-500 focus:ring-blue-200' }}
                           focus:outline-none focus:ring-2"
                    required
                >
                    <option value="">폴더를 선택하세요</option>
                    @foreach($folders as $folder)
                        <option value="{{ $folder->id }}" @selected(old('folder_id', $bookmark->folder_id) == $folder->id)>
                            {{ $folder->name }}
                        </option>
                    @endforeach
                </select>
                @error('folder_id')
                    <p class="mt-1.5 text-sm text-red-600 flex items-center gap-1">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- 메모 --}}
            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 mb-1.5">
                    메모
                    <span class="font-normal text-slate-400">(선택)</span>
                </label>
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    placeholder="이 북마크에 대한 간단한 메모를 남겨보세요."
                    class="w-full px-3.5 py-2.5 rounded-lg border text-sm transition resize-none
                           {{ $errors->has('description') ? 'border-red-300 bg-red-50 focus:border-red-500 focus:ring-red-200' : 'border-slate-300 bg-white focus:border-blue-500 focus:ring-blue-200' }}
                           focus:outline-none focus:ring-2"
                >{{ old('description', $bookmark->description) }}</textarea>
                @error('description')
                    <p class="mt-1.5 text-sm text-red-600 flex items-center gap-1">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
                <p class="mt-1 text-xs text-slate-400">최대 1000자</p>
            </div>

            {{-- 즐겨찾기 --}}
            <div>
                <label class="relative flex items-start gap-3 cursor-pointer group">
                    <div class="flex items-center h-6">
                        <input
                            type="checkbox"
                            name="is_favorite"
                            value="1"
                            @checked(old('is_favorite', $bookmark->is_favorite))
                            class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500 transition"
                        >
                    </div>
                    <div>
                        <span class="text-sm font-medium text-slate-700 group-hover:text-slate-900 transition">즐겨찾기에 추가</span>
                        <p class="text-xs text-slate-400 mt-0.5">즐겨찾기한 북마크는 목록 상단에 표시됩니다.</p>
                    </div>
                </label>
            </div>

        </div>

        {{-- 하단 버튼 --}}
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 rounded-b-xl flex items-center justify-between">
            <button type="button" onclick="document.getElementById('delete-bookmark-form').submit()"
                    class="px-4 py-2.5 text-sm font-medium text-red-600 bg-white border border-red-200 rounded-lg hover:bg-red-50 transition">
                삭제
            </button>
            <div class="flex items-center gap-3">
                <a href="{{ route('bookmarks.index') }}"
                   class="px-4 py-2.5 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition">
                    취소
                </a>
                <button type="submit"
                        class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 shadow-sm transition">
                    변경사항 저장
                </button>
            </div>
        </div>
    </form>

    {{-- 삭제 폼 (수정 폼 바깥에 분리) --}}
    <form id="delete-bookmark-form"
          action="{{ route('bookmarks.destroy', $bookmark) }}" method="POST"
          onsubmit="return confirm('이 북마크를 삭제하시겠습니까?')">
        @csrf
        @method('DELETE')
    </form>

</div>
@endsection
