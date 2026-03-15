@extends('layouts.app')

@section('content')
<div class="flex items-center gap-3 mb-6">
    <span class="w-4 h-4 rounded-full inline-block" style="background-color: {{ $folder->color ?? '#6B7280' }}"></span>
    <h1 class="text-2xl font-bold">{{ $folder->name }}</h1>
</div>

@forelse($folder->bookmarks as $bookmark)
<div class="bg-white rounded-lg shadow-sm p-4 mb-3 flex items-center justify-between">
    <div class="flex items-center gap-3">
        <span class="text-xl">{{ $bookmark->is_favorite ? '★' : '☆' }}</span>
        <div>
            <a href="{{ $bookmark->url }}" target="_blank" class="text-indigo-600 font-medium hover:underline">{{ $bookmark->title }}</a>
            @if($bookmark->description)
                <p class="text-sm text-gray-500 mt-1">{{ $bookmark->description }}</p>
            @endif
        </div>
    </div>
</div>
@empty
<p class="text-gray-500">이 폴더에 북마크가 없습니다.</p>
@endforelse

<a href="{{ route('folders.index') }}" class="text-indigo-600 hover:underline">&larr; 폴더 목록</a>
@endsection
