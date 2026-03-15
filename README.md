# Bookmark Organizer

Laravel 12 기반의 북마크 정리함 웹 애플리케이션입니다.
폴더별로 북마크를 분류하고, 즐겨찾기 기능으로 중요한 링크를 관리할 수 있습니다.

## 주요 기능

- 북마크 CRUD (추가, 조회, 수정, 삭제)
- 폴더별 북마크 분류 (색상 지정 가능)
- 즐겨찾기 기능 (상단 고정)
- 폴더별 필터링
- 반응형 디자인 (모바일 사이드바 토글)

## 기술 스택

- **Backend**: Laravel 12, PHP 8.2+
- **Frontend**: Blade, Tailwind CSS 4.0, Vite
- **Database**: SQLite

## 설치 방법

### 요구사항

- PHP 8.2 이상
- Composer
- Node.js 18 이상 & npm

### 설치

```bash
# 저장소 클론
git clone https://github.com/kagla/bookmark-organizer-laravel.git
cd bookmark-organizer-laravel

# PHP 의존성 설치
composer install

# 환경 설정
cp .env.example .env
php artisan key:generate

# SQLite 데이터베이스 생성
touch database/database.sqlite

# 마이그레이션 및 시드 데이터 생성
php artisan migrate --seed

# Node 의존성 설치 및 빌드
npm install
npm run build
```

### 실행

```bash
php artisan serve
```

브라우저에서 `http://localhost:8000` 으로 접속합니다.

### 개발 모드

프론트엔드를 실시간으로 수정하려면 Vite 개발 서버를 함께 실행합니다.

```bash
# 터미널 1
php artisan serve

# 터미널 2
npm run dev
```

## 프로젝트 구조

```
app/
├── Http/Controllers/
│   ├── BookmarkController.php   # 북마크 CRUD
│   └── FolderController.php     # 폴더 CRUD
├── Models/
│   ├── Bookmark.php             # 북마크 모델 (belongsTo Folder)
│   └── Folder.php               # 폴더 모델 (hasMany Bookmarks)
resources/views/
├── layouts/app.blade.php        # 메인 레이아웃 (네비게이션 + 사이드바)
├── bookmarks/                   # 북마크 뷰 (index, create, edit, show)
└── folders/                     # 폴더 뷰 (index, create, edit, show)
```

## 라우트

| Method | URI | 설명 |
|--------|-----|------|
| GET | `/` | 메인 (전체 북마크 목록) |
| GET | `/bookmarks?folder_id=X` | 폴더별 필터링 |
| GET | `/bookmarks/create` | 북마크 추가 폼 |
| POST | `/bookmarks` | 북마크 저장 |
| GET | `/bookmarks/{id}/edit` | 북마크 수정 폼 |
| PUT | `/bookmarks/{id}` | 북마크 업데이트 |
| DELETE | `/bookmarks/{id}` | 북마크 삭제 |
| GET | `/folders` | 폴더 관리 |
| POST | `/folders` | 폴더 생성 |
| PUT | `/folders/{id}` | 폴더 수정 |
| DELETE | `/folders/{id}` | 폴더 삭제 |
