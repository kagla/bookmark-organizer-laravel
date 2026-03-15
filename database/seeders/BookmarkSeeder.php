<?php

namespace Database\Seeders;

use App\Models\Bookmark;
use Illuminate\Database\Seeder;

class BookmarkSeeder extends Seeder
{
    public function run(): void
    {
        // 개발 (folder_id: 1)
        Bookmark::create([
            'folder_id' => 1,
            'title' => 'Laravel 공식 문서',
            'url' => 'https://laravel.com/docs',
            'description' => 'Laravel 프레임워크 공식 문서. 설치부터 배포까지 전부 정리되어 있음',
            'is_favorite' => true,
        ]);

        Bookmark::create([
            'folder_id' => 1,
            'title' => 'GitHub',
            'url' => 'https://github.com',
            'description' => '코드 저장소 및 오픈소스 허브',
            'is_favorite' => true,
        ]);

        Bookmark::create([
            'folder_id' => 1,
            'title' => '44BITS - 클라우드/DevOps 기술 블로그',
            'url' => 'https://www.44bits.io',
            'description' => 'AWS, Docker, Kubernetes 등 클라우드 인프라 관련 한국어 기술 블로그',
            'is_favorite' => false,
        ]);

        // 디자인 (folder_id: 2)
        Bookmark::create([
            'folder_id' => 2,
            'title' => 'Dribbble',
            'url' => 'https://dribbble.com',
            'description' => 'UI/UX 디자인 영감 사이트',
            'is_favorite' => false,
        ]);

        Bookmark::create([
            'folder_id' => 2,
            'title' => 'GDWEB - 지디웹',
            'url' => 'https://www.gdweb.co.kr',
            'description' => '국내 웹디자인 트렌드와 수상작 모음. 한국 웹 디자인 레퍼런스로 좋음',
            'is_favorite' => false,
        ]);

        // 뉴스/커뮤니티 (folder_id: 3)
        Bookmark::create([
            'folder_id' => 3,
            'title' => 'GeekNews - 긱뉴스',
            'url' => 'https://news.hada.io',
            'description' => '개발/기술/스타트업 뉴스를 한국어로 요약해주는 커뮤니티. 매일 체크!',
            'is_favorite' => true,
        ]);

        Bookmark::create([
            'folder_id' => 3,
            'title' => 'Hacker News',
            'url' => 'https://news.ycombinator.com',
            'description' => 'Y Combinator 운영 기술 뉴스. 긱뉴스의 원조격',
            'is_favorite' => false,
        ]);

        Bookmark::create([
            'folder_id' => 3,
            'title' => 'disquiet - 디스콰이엇',
            'url' => 'https://disquiet.io',
            'description' => 'IT 프로덕트 메이커들의 커뮤니티. 사이드 프로젝트 영감 얻기 좋음',
            'is_favorite' => false,
        ]);

        Bookmark::create([
            'folder_id' => 3,
            'title' => '요즘IT',
            'url' => 'https://yozm.wishket.com/magazine/',
            'description' => '위시켓에서 운영하는 IT 매거진. 실무 개발자 인터뷰와 기술 트렌드 아티클',
            'is_favorite' => true,
        ]);

        // 학습 (folder_id: 4)
        Bookmark::create([
            'folder_id' => 4,
            'title' => '인프런',
            'url' => 'https://www.inflearn.com',
            'description' => '국내 최대 온라인 강의 플랫폼. 무료 강의도 많음',
            'is_favorite' => true,
        ]);

        Bookmark::create([
            'folder_id' => 4,
            'title' => '노마드코더',
            'url' => 'https://nomadcoders.co',
            'description' => '니콜라스의 무료/유료 코딩 강의. 클론코딩 시리즈가 유명',
            'is_favorite' => false,
        ]);

        Bookmark::create([
            'folder_id' => 4,
            'title' => '백준 Online Judge',
            'url' => 'https://www.acmicpc.net',
            'description' => '알고리즘 문제 풀이 사이트. 코딩 테스트 준비 필수',
            'is_favorite' => false,
        ]);

        // 도구 (folder_id: 5)
        Bookmark::create([
            'folder_id' => 5,
            'title' => 'Notion - 노션',
            'url' => 'https://www.notion.so',
            'description' => '올인원 워크스페이스. 문서, 프로젝트 관리, 위키 등',
            'is_favorite' => true,
        ]);

        Bookmark::create([
            'folder_id' => 5,
            'title' => 'Figma',
            'url' => 'https://www.figma.com',
            'description' => '협업 디자인 툴. 개발자도 디자인 확인할 때 필수',
            'is_favorite' => false,
        ]);
    }
}
