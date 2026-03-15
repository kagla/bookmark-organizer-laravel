<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 min-h-screen flex flex-col">

    {{-- 상단 네비게이션 --}}
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            {{-- 좌측: 로고 + 모바일 메뉴 버튼 --}}
            <div class="flex items-center gap-3">
                <button
                    onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')"
                    class="lg:hidden p-2 rounded-md text-slate-500 hover:bg-slate-100"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                    </svg>
                    <span class="text-lg font-bold text-slate-800 hidden sm:inline">Bookmark Organizer</span>
                </a>
            </div>

            {{-- 우측: 액션 버튼들 --}}
            <div class="flex items-center gap-2">
                <a href="{{ route('folders.create') }}"
                   class="inline-flex items-center gap-1.5 px-3 py-2 text-sm font-medium rounded-lg border border-slate-300 text-slate-700 bg-white hover:bg-slate-50 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                    </svg>
                    <span class="hidden sm:inline">새 폴더</span>
                </a>
                <a href="{{ route('bookmarks.create') }}"
                   class="inline-flex items-center gap-1.5 px-3 py-2 text-sm font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700 shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span class="hidden sm:inline">새 북마크</span>
                </a>
            </div>
        </div>
    </header>

    <div class="flex flex-1 max-w-7xl mx-auto w-full">

        {{-- 사이드바 오버레이 (모바일) --}}
        <div
            id="sidebar-overlay"
            class="fixed inset-0 bg-black/30 z-30 lg:hidden hidden"
            onclick="document.getElementById('sidebar').classList.add('-translate-x-full'); this.classList.add('hidden')"
        ></div>

        {{-- 사이드바 --}}
        <aside
            id="sidebar"
            class="fixed lg:sticky top-16 left-0 z-40 lg:z-0 w-64 h-[calc(100vh-4rem)] bg-white border-r border-slate-200 overflow-y-auto transform -translate-x-full lg:translate-x-0 transition-transform duration-200"
        >
            <nav class="p-4 space-y-1">
                <h2 class="px-3 mb-3 text-xs font-semibold uppercase tracking-wider text-slate-400">폴더</h2>

                @php
                    $currentFolderId = request('folder_id');
                @endphp

                {{-- 전체 보기 --}}
                <a href="{{ route('bookmarks.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition
                          {{ !$currentFolderId ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100' }}">
                    <svg class="w-4 h-4 {{ !$currentFolderId ? 'text-blue-500' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                    전체 보기
                    <span class="ml-auto text-xs bg-slate-200 text-slate-600 rounded-full px-2 py-0.5">
                        {{ App\Models\Bookmark::count() }}
                    </span>
                </a>

                {{-- 폴더 목록 --}}
                @foreach(App\Models\Folder::withCount('bookmarks')->get() as $folder)
                    <a href="{{ route('bookmarks.index', ['folder_id' => $folder->id]) }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition
                              {{ $currentFolderId == $folder->id ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100' }}">
                        <span class="w-3 h-3 rounded-full shrink-0" style="background-color: {{ $folder->color ?? '#94A3B8' }}"></span>
                        <span class="truncate">{{ $folder->name }}</span>
                        <span class="ml-auto text-xs bg-slate-200 text-slate-600 rounded-full px-2 py-0.5">
                            {{ $folder->bookmarks_count }}
                        </span>
                    </a>
                @endforeach
            </nav>

            {{-- 사이드바 하단: 폴더 관리 링크 --}}
            <div class="p-4 border-t border-slate-200">
                <a href="{{ route('folders.index') }}" class="flex items-center gap-2 text-sm text-slate-500 hover:text-blue-600 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    폴더 관리
                </a>
            </div>
        </aside>

        {{-- 메인 콘텐츠 --}}
        <main class="flex-1 p-4 sm:p-6 lg:p-8 min-w-0">
            {{-- 성공 메시지 --}}
            @if(session('success'))
                <div id="flash-success" class="mb-6 flex items-center justify-between p-3 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg text-sm">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ session('success') }}
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @endif

            {{-- 에러 메시지 --}}
            @if(session('error'))
                <div class="mb-6 flex items-center justify-between p-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ session('error') }}
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    {{-- 모바일 사이드바 토글 스크립트 --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            const toggleBtn = sidebar?.previousElementSibling;

            document.querySelectorAll('[onclick*="sidebar"]').length;

            const menuBtn = document.querySelector('button[onclick*="sidebar"]');
            if (menuBtn) {
                menuBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const isHidden = sidebar.classList.contains('-translate-x-full');
                    if (isHidden) {
                        sidebar.classList.remove('-translate-x-full');
                        overlay.classList.remove('hidden');
                    } else {
                        sidebar.classList.add('-translate-x-full');
                        overlay.classList.add('hidden');
                    }
                });
            }

            // 사이드바 링크 클릭 시 모바일에서 자동 닫기
            sidebar?.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => {
                    if (window.innerWidth < 1024) {
                        sidebar.classList.add('-translate-x-full');
                        overlay.classList.add('hidden');
                    }
                });
            });
        });
    </script>
</body>
</html>
