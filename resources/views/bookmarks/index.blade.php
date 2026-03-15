@extends('layouts.app')

@section('content')
{{-- 페이지 헤더 --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-800">
            @if($currentFolderId)
                @php $currentFolder = $folders->firstWhere('id', $currentFolderId); @endphp
                @if($currentFolder)
                    <span class="inline-block w-3 h-3 rounded-full mr-1 align-middle" style="background-color: {{ $currentFolder->color ?? '#94A3B8' }}"></span>
                    {{ $currentFolder->name }}
                @endif
            @else
                전체 북마크
            @endif
        </h1>
        <p class="text-sm text-slate-500 mt-1">총 {{ $bookmarks->count() }}개의 북마크</p>
    </div>
</div>

{{-- 북마크 그리드 --}}
@if($bookmarks->isEmpty())
    <div class="flex flex-col items-center justify-center py-20 text-center">
        <div class="w-20 h-20 rounded-full bg-blue-50 flex items-center justify-center mb-4">
            <svg class="w-10 h-10 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
            </svg>
        </div>
        <h3 class="text-lg font-semibold text-slate-700 mb-1">아직 북마크가 없습니다</h3>
        <p class="text-slate-500 text-sm mb-6">자주 방문하는 사이트를 북마크에 추가해 보세요.</p>
        <a href="{{ route('bookmarks.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            첫 북마크 추가하기
        </a>
    </div>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        @foreach($bookmarks as $bookmark)
            <div class="group bg-white rounded-xl border border-slate-200 p-4 flex flex-col hover:shadow-lg hover:border-blue-200 hover:-translate-y-0.5 transition-all duration-200">

                {{-- 카드 상단: 폴더 태그 + 즐겨찾기 --}}
                <div class="flex items-center justify-between mb-3">
                    @if($bookmark->folder)
                        <span class="inline-flex items-center gap-1 text-xs font-medium px-2 py-0.5 rounded-full text-white"
                              style="background-color: {{ $bookmark->folder->color ?? '#94A3B8' }}">
                            {{ $bookmark->folder->name }}
                        </span>
                    @else
                        <span></span>
                    @endif

                    @if($bookmark->is_favorite)
                        <span class="text-amber-400 text-lg leading-none" title="즐겨찾기">&#9733;</span>
                    @else
                        <span class="text-slate-300 text-lg leading-none group-hover:text-slate-400 transition">&#9734;</span>
                    @endif
                </div>

                {{-- 제목 --}}
                <h3 class="font-semibold text-slate-800 mb-1 line-clamp-2 leading-snug">
                    <a href="{{ $bookmark->url }}" target="_blank" rel="noopener noreferrer"
                       class="hover:text-blue-600 transition">
                        {{ $bookmark->title }}
                    </a>
                </h3>

                {{-- URL 축약 --}}
                <a href="{{ $bookmark->url }}" target="_blank" rel="noopener noreferrer"
                   class="text-xs text-blue-500 hover:text-blue-700 truncate mb-2 transition">
                    {{ parse_url($bookmark->url, PHP_URL_HOST) }}{{ Str::limit(parse_url($bookmark->url, PHP_URL_PATH), 20) }}
                </a>

                {{-- 메모 --}}
                @if($bookmark->description)
                    <p class="text-sm text-slate-500 line-clamp-2 mb-3 leading-relaxed">{{ $bookmark->description }}</p>
                @else
                    <div class="mb-3"></div>
                @endif

                {{-- 카드 하단: 날짜 + 액션 --}}
                <div class="mt-auto pt-3 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-xs text-slate-400">
                        {{ $bookmark->created_at->format('Y.m.d') }}
                    </span>
                    <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                        <a href="{{ route('bookmarks.edit', $bookmark) }}"
                           class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition"
                           title="수정">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </a>
                        <form action="{{ route('bookmarks.destroy', $bookmark) }}" method="POST"
                              onsubmit="return confirm('이 북마크를 삭제하시겠습니까?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition"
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
@endsection
