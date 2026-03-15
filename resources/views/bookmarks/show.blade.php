@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-sm p-6 max-w-lg">
    <h1 class="text-2xl font-bold mb-4">{{ $bookmark->title }}</h1>
    <p class="mb-2"><strong>URL:</strong> <a href="{{ $bookmark->url }}" target="_blank" class="text-indigo-600 hover:underline">{{ $bookmark->url }}</a></p>
    <p class="mb-2"><strong>폴더:</strong> {{ $bookmark->folder->name }}</p>
    @if($bookmark->description)
        <p class="mb-2"><strong>메모:</strong> {{ $bookmark->description }}</p>
    @endif
    <p class="mb-4"><strong>즐겨찾기:</strong> {{ $bookmark->is_favorite ? '★' : '☆' }}</p>
    <a href="{{ route('bookmarks.index') }}" class="text-indigo-600 hover:underline">&larr; 목록으로</a>
</div>
@endsection
