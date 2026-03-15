@extends('layouts.app')

@section('content')
<div class="max-w-2xl">

    {{-- 뒤로가기 + 제목 --}}
    <div class="mb-6">
        <a href="{{ route('folders.index') }}" class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-blue-600 transition mb-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            폴더 관리로 돌아가기
        </a>
        <h1 class="text-2xl font-bold text-slate-800">폴더 수정</h1>
        <p class="text-sm text-slate-500 mt-1">
            "{{ $folder->name }}" 폴더 정보를 수정합니다.
            @if($folder->bookmarks_count > 0)
                <span class="text-slate-400">&middot; 북마크 {{ $folder->bookmarks_count }}개</span>
            @endif
        </p>
    </div>

    {{-- 폼 --}}
    <form action="{{ route('folders.update', $folder) }}" method="POST" class="bg-white rounded-xl border border-slate-200 shadow-sm">
        @csrf
        @method('PUT')

        <div class="p-6 space-y-5">

            {{-- 폴더명 --}}
            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">
                    폴더명 <span class="text-red-500">*</span>
                </label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $folder->name) }}"
                    placeholder="예: 개발, 디자인, 뉴스"
                    class="w-full px-3.5 py-2.5 rounded-lg border text-sm transition
                           {{ $errors->has('name') ? 'border-red-300 bg-red-50 focus:border-red-500 focus:ring-red-200' : 'border-slate-300 bg-white focus:border-blue-500 focus:ring-blue-200' }}
                           focus:outline-none focus:ring-2"
                    required
                >
                @error('name')
                    <p class="mt-1.5 text-sm text-red-600 flex items-center gap-1">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- 색상 선택 --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-3">
                    폴더 색상
                </label>

                @php
                    $presetColors = [
                        '#3B82F6' => '파랑',
                        '#6366F1' => '인디고',
                        '#8B5CF6' => '보라',
                        '#EC4899' => '핑크',
                        '#EF4444' => '빨강',
                        '#F97316' => '주황',
                        '#EAB308' => '노랑',
                        '#22C55E' => '초록',
                        '#10B981' => '에메랄드',
                        '#14B8A6' => '틸',
                        '#06B6D4' => '시안',
                        '#64748B' => '슬레이트',
                    ];
                    $selectedColor = old('color', $folder->color ?? '#3B82F6');
                @endphp

                <div class="flex flex-wrap gap-2 mb-3">
                    @foreach($presetColors as $hex => $label)
                        <label class="relative cursor-pointer" title="{{ $label }}">
                            <input type="radio" name="color" value="{{ $hex }}"
                                   class="peer sr-only" @checked($selectedColor === $hex)
                                   onchange="document.getElementById('custom-color').value = this.value">
                            <span class="block w-8 h-8 rounded-lg border-2 transition
                                         peer-checked:border-slate-800 peer-checked:ring-2 peer-checked:ring-offset-1 peer-checked:ring-slate-300
                                         border-transparent hover:scale-110"
                                  style="background-color: {{ $hex }}"></span>
                        </label>
                    @endforeach

                    {{-- 커스텀 색상 --}}
                    <label class="relative cursor-pointer" title="직접 선택">
                        <input type="radio" name="color" value="{{ $selectedColor }}"
                               id="custom-color-radio" class="peer sr-only"
                               @checked(!in_array($selectedColor, array_keys($presetColors)))>
                        <span class="w-8 h-8 rounded-lg border-2 border-dashed border-slate-300 flex items-center justify-center
                                     peer-checked:border-slate-800 peer-checked:ring-2 peer-checked:ring-offset-1 peer-checked:ring-slate-300
                                     hover:border-slate-400 transition">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        </span>
                    </label>
                </div>

                <div class="flex items-center gap-3">
                    <input
                        type="color"
                        id="custom-color"
                        value="{{ $selectedColor }}"
                        class="w-10 h-10 rounded-lg border border-slate-300 cursor-pointer p-0.5"
                        onchange="document.getElementById('custom-color-radio').value = this.value; document.getElementById('custom-color-radio').checked = true; document.getElementById('color-hex').value = this.value"
                    >
                    <input
                        type="text"
                        id="color-hex"
                        value="{{ $selectedColor }}"
                        class="w-24 px-3 py-2 rounded-lg border border-slate-300 text-sm font-mono text-slate-600 bg-slate-50"
                        readonly
                    >
                    <span class="text-xs text-slate-400">색상을 직접 선택할 수 있습니다</span>
                </div>

                {{-- 미리보기 --}}
                <div class="mt-4 p-3 bg-slate-50 rounded-lg">
                    <p class="text-xs text-slate-400 mb-2">미리보기</p>
                    <div class="flex items-center gap-3">
                        <span id="preview-dot" class="w-3 h-3 rounded-full" style="background-color: {{ $selectedColor }}"></span>
                        <span id="preview-name" class="text-sm font-medium text-slate-700">{{ old('name', $folder->name) }}</span>
                        <span id="preview-badge" class="text-xs px-2 py-0.5 rounded-full text-white" style="background-color: {{ $selectedColor }}">태그</span>
                    </div>
                </div>
            </div>

        </div>

        {{-- 하단 버튼 --}}
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 rounded-b-xl flex items-center justify-between">
            {{-- 삭제 버튼 --}}
            <div>
                <form action="{{ route('folders.destroy', $folder) }}" method="POST" class="inline"
                      id="delete-folder-form">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="confirm_delete" value="1">
                    <button type="button"
                            onclick="confirmDeleteFolder()"
                            class="px-4 py-2.5 text-sm font-medium text-red-600 bg-white border border-red-200 rounded-lg hover:bg-red-50 transition">
                        폴더 삭제
                    </button>
                </form>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('folders.index') }}"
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

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const nameInput = document.getElementById('name');
    const previewName = document.getElementById('preview-name');
    const previewDot = document.getElementById('preview-dot');
    const previewBadge = document.getElementById('preview-badge');
    const customColor = document.getElementById('custom-color');
    const colorHex = document.getElementById('color-hex');

    nameInput?.addEventListener('input', function () {
        previewName.textContent = this.value || '폴더 이름';
    });

    document.querySelectorAll('input[name="color"]').forEach(radio => {
        radio.addEventListener('change', function () {
            updatePreviewColor(this.value);
        });
    });

    customColor?.addEventListener('input', function () {
        updatePreviewColor(this.value);
    });

    function updatePreviewColor(color) {
        previewDot.style.backgroundColor = color;
        previewBadge.style.backgroundColor = color;
        colorHex.value = color;
    }
});

function confirmDeleteFolder() {
    const count = {{ $folder->bookmarks_count }};
    let msg = '이 폴더를 삭제하시겠습니까?';
    if (count > 0) {
        msg = `이 폴더에 북마크가 ${count}개 있습니다. 폴더와 함께 모든 북마크가 삭제됩니다. 정말 삭제하시겠습니까?`;
    }
    if (confirm(msg)) {
        document.getElementById('delete-folder-form').submit();
    }
}
</script>
@endsection
