@extends('layouts.app')

@section('content')
<div class="max-w-4xl">

    {{-- 페이지 헤더 --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">폴더 관리</h1>
            <p class="text-sm text-slate-500 mt-1">총 {{ $folders->count() }}개의 폴더</p>
        </div>
        <a href="{{ route('folders.create') }}"
           class="inline-flex items-center gap-1.5 px-4 py-2.5 text-sm font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700 shadow-sm transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            새 폴더
        </a>
    </div>

    {{-- 폴더 목록 --}}
    @if($folders->isEmpty())
        <div class="flex flex-col items-center justify-center py-20 text-center">
            <div class="w-20 h-20 rounded-full bg-blue-50 flex items-center justify-center mb-4">
                <svg class="w-10 h-10 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-slate-700 mb-1">아직 폴더가 없습니다</h3>
            <p class="text-slate-500 text-sm mb-6">북마크를 분류할 폴더를 만들어 보세요.</p>
            <a href="{{ route('folders.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                첫 폴더 만들기
            </a>
        </div>
    @else
        <div class="space-y-3">
            @foreach($folders as $folder)
                <div class="group bg-white rounded-xl border border-slate-200 hover:shadow-md hover:border-blue-200 transition-all duration-200">
                    <div class="p-4 sm:p-5 flex items-center gap-4">

                        {{-- 색상 원 --}}
                        <div class="w-10 h-10 rounded-lg shrink-0 flex items-center justify-center"
                             style="background-color: {{ $folder->color ?? '#94A3B8' }}20">
                            <span class="w-4 h-4 rounded-full" style="background-color: {{ $folder->color ?? '#94A3B8' }}"></span>
                        </div>

                        {{-- 폴더 정보 --}}
                        <div class="flex-1 min-w-0">
                            <a href="{{ route('bookmarks.index', ['folder_id' => $folder->id]) }}"
                               class="text-base font-semibold text-slate-800 hover:text-blue-600 transition truncate block">
                                {{ $folder->name }}
                            </a>
                            <p class="text-sm text-slate-500 mt-0.5">
                                북마크 {{ $folder->bookmarks_count }}개
                                &middot; {{ $folder->created_at->format('Y.m.d') }} 생성
                            </p>
                        </div>

                        {{-- 액션 버튼 --}}
                        <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity shrink-0">
                            {{-- 해당 폴더 북마크 보기 --}}
                            <a href="{{ route('bookmarks.index', ['folder_id' => $folder->id]) }}"
                               class="p-2 rounded-lg text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition"
                               title="북마크 보기">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                                </svg>
                            </a>

                            {{-- 수정 --}}
                            <a href="{{ route('folders.edit', $folder) }}"
                               class="p-2 rounded-lg text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition"
                               title="수정">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </a>

                            {{-- 삭제 --}}
                            <form action="{{ route('folders.destroy', $folder) }}" method="POST" class="inline"
                                  onsubmit="return confirm('{{ $folder->bookmarks_count > 0 ? "이 폴더에 북마크가 {$folder->bookmarks_count}개 있습니다. 폴더와 함께 모든 북마크가 삭제됩니다. 정말 삭제하시겠습니까?" : "이 폴더를 삭제하시겠습니까?" }}')">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="confirm_delete" value="1">
                                <button type="submit"
                                        class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition"
                                        title="삭제">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
