<p align="center"><img src="assets/hero.ko.png" alt="Pastel Magazine: 데모 사이트의 데스크톱·모바일 실제 화면" width="100%"></p>

<p align="center">
<img alt="License GPL-2.0-or-later" src="https://img.shields.io/badge/license-GPL--2.0--or--later-blue">
<img alt="WordPress 6.0+" src="https://img.shields.io/badge/WordPress-6.0%2B-21759b">
<img alt="PHP 7.4+" src="https://img.shields.io/badge/PHP-7.4%2B-777bb4">
<img alt="theme check script 32 of 32" src="https://img.shields.io/badge/theme%20check%20(own%20script)-32%2F32-brightgreen">
</p>

<h1 align="center">🎨 Pastel Magazine: gzip 7.6 KB 스타일시트 하나로 만든 워드프레스 블로그 테마</h1>
<h3 align="center">카드 목록, 자동 목차, 업데이트 날짜, 글쓴이 상자, 다크 모드를 갖춘 독립형 매거진 테마예요. 아래 숫자는 로컬 데모 사이트에서 Lighthouse를 3번씩 돌린 값이에요.</h3>

<table align="center"><tr>
<td align="center">🪶<br><b>7.6 KB</b><br><b>스타일시트 하나 (gzip)</b><br><sub>원본 33.3 KB, jQuery·페이지 빌더 없음</sub></td>
<td align="center">♿<br><b>97 / 100</b><br><b>글 화면 접근성</b><br><sub>Lighthouse 모바일, 3회 중앙값</sub></td>
<td align="center">🔎<br><b>100 / 100</b><br><b>글 화면 권장사항·SEO</b><br><sub>요청 13개, CLS 0</sub></td>
</tr></table>

<p align="center"><a href="#-설치">🚀 설치</a> · <a href="#-결과">📊 결과</a> · <a href="#%EF%B8%8F-동작-방식">⚙️ 동작 방식</a> · <a href="README.md">🇺🇸 English</a></p>

<p align="center"><img src="assets/lighthouse.ko.png" alt="데모 홈과 글 화면의 Lighthouse 점수" width="100%"></p>

<p align="center"><img src="assets/demo.gif" alt="실제 데모 사이트 스크롤: 홈, 목차가 있는 글, 밤하늘 모드" width="720"></p>
<p align="center"><sub>실제 데모 사이트(WordPress Playground, 로컬)를 녹화한 거예요. 가짜 화면은 없어요.</sub></p>

## 🙋 처음이라면

워드프레스는 블로그를 운영할 때 가장 많이 쓰는 도구고, "테마"는 블로그의 모양을 정하는 파일 묶음이에요. `Pastel Magazine`은 부드러운 잡지 느낌의 무료 테마예요. 최신 글은 크게, 나머지는 카드로 보여 줘요. 긴 글에는 목차가 저절로 만들어지고, 눈에 띄는 "업데이트" 날짜로 글이 최신이라는 걸 알려 줘요. 다크 모드도 있어요. 플러그인을 많이 설치하지 않고 깔끔하고 빠르고 읽기 쉬운 사이트를 원하는 블로거에게 맞아요. 대표 숫자 "CSS 7.6 KB"는 사이트 전체의 모양을 정하는 파일 하나의 크기예요. 짧은 이메일 정도의 크기예요. 작으면 페이지가 빨리 열려요. 100점 만점 점수는 구글의 무료 검사 도구 Lighthouse에서 나온 거예요.

### 📖 용어 풀이

- **워드프레스 / 테마**: 블로그 프로그램, 그리고 그 모양과 배치를 정하는 추가 꾸러미예요.
- **CSS / 스타일시트 / gzip 압축**: 색, 크기, 간격을 담은 파일이에요. gzip 크기는 압축한 뒤의 크기로, 방문자가 실제로 내려받는 양이에요.
- **KB(킬로바이트)**: 파일 크기 단위예요. 1 KB는 대략 글자 1000개 정도예요.
- **PHP / 템플릿(`index.php`)**: 워드프레스가 돌아가는 프로그래밍 언어, 그리고 각 페이지를 만들어 주는 파일이에요.
- **jQuery / 페이지 빌더**: 흔한 도우미 스크립트, 그리고 끌어서 놓는 페이지 디자인 플러그인이에요. 이 테마는 둘 다 필요 없어요.
- **플러그인 / 위젯**: 워드프레스에 추가하는 기능, 그리고 사이드바 같은 곳에 놓는 작은 내용 상자예요.
- **사용자 정의하기(Customizer)**: 테마의 제목, 사진, 글을 바꾸는 워드프레스 설정 화면이에요.
- **목차 / H2 제목 / 앵커**: 섹션 목록을 자동으로 만든 거예요. H2는 두 번째 단계 제목, 앵커는 그 섹션으로 바로 가는 링크예요.
- **고정 글(sticky post)**: 항상 맨 앞에 오도록 고정해 둔 글이에요.
- **야간 모드 / `localStorage`**: 어두운 색상표, 그리고 그 선택을 기억해 두는 브라우저 속 저장 공간이에요.
- **Lighthouse**: 웹 페이지를 속도, 접근성, 좋은 작성 방식, 검색 엔진 기본기로 100점 만점 평가하는 구글의 무료 검사 도구예요.
- **성능 / 접근성 / 권장사항 / SEO**: Lighthouse의 네 점수예요. 속도, 장애가 있는 사람도 쓰기 쉬운 정도, 안전하고 최신 방식의 코딩, 검색 엔진에 친절한 정도예요.
- **LCP / CLS**: LCP는 주요 내용이 나타나기까지의 시간이고, CLS는 로딩 중 화면이 얼마나 출렁이는지예요(0이면 안 출렁여요).
- **요청 수 / 용량**: 페이지가 요청하는 파일 개수, 그리고 총 내려받는 킬로바이트예요.
- **모바일 / 데스크톱 설정**: Lighthouse가 느린 연결의 휴대폰인 척하거나, 컴퓨터인 척하는 거예요.
- **3회 중앙값**: 세 번 실행한 결과 중 가운데 값이에요.
- **총 차단 시간 / 배경 블러 / WASM**: 로딩 중 페이지가 멈춰 있는 시간, 불투명 유리 같은 효과, 브라우저 안에서 PHP 같은 프로그램을 돌리는 방법(여기서는 데모 서버용)이에요.
- **FSE / `theme.json`**: 워드프레스의 새 블록 기반 테마 방식이에요. 이 테마는 쓰지 않아요.
- **`.pot` / `.po` / `.mo` / 텍스트 도메인**: 테마 글의 번역을 담은 파일, 그리고 번역을 이 테마와 묶어 주는 이름이에요.
- **GPL**: 워드프레스 테마가 따라야 하는 오픈소스 라이선스예요. 테마를 자유롭게 쓰고 고칠 수 있어요.
- **CDN(jsDelivr)**: 글꼴처럼 같이 쓰는 파일을 전달해 주는 공용 서버예요.
- **스크린 리더**: 시각장애인을 위해 페이지를 소리 내어 읽어 주는 프로그램이에요.

## 전후 비교

<p align="center"><img src="assets/before-after.ko.png" alt="전후 비교" width="100%"></p>

같은 데모 글 8개의 첫 화면을 기본 Twenty Twenty-Five 테마(왼쪽)와 Pastel Magazine(오른쪽)으로 보여 줘요. 둘 다 WordPress Playground로 띄웠어요. `python analysis/before_after.py`로 다시 만들어요.

## 🤔 왜 만들었나요

작은 잡지처럼 보이면서도 글 읽기를 방해하지 않는 블로그 테마가 필요했어요. 읽기 좋은 글 화면, 스스로 만들어지는 목차, 글이 최신인지 알려 주는 "업데이트" 날짜가 핵심이에요. 제 블로그에서 쓰던 테마에서 개인 정보를 모두 걷어내고 영어 기본값을 붙여 공개했어요. 템플릿 파일은 `index.php` 하나, 스타일시트도 하나, 필수 플러그인은 없어요.

| 기능 | 하는 일 |
|---|---|
| 대표 글 + 카드 목록 | 첫 글은 크게(고정 글이 먼저), 나머지는 카테고리 알약이 붙은 카드로 보여요 |
| 목차 | H2 소제목이 3개 이상이면 접을 수 있는 목차와 앵커 id를 자동으로 넣어요 |
| 업데이트 날짜 | 발행 후 하루 넘게 지나 고친 글에만 표시해요 |
| 글쓴이 상자 | 글 아래 짧은 소개와 선택형 "오류 알리기" 링크(사용자 정의하기에서 설정) |
| 밤하늘 모드 | 상단 버튼으로 전환하고 `localStorage`에 기억해요. 첫 화면 깜빡임 없음 |
| 사이드바·푸터 3칸·배너 아래 영역 | 기본 위젯 영역이고 코어 블록 스타일을 입혀 뒀어요 |
| BGM 위젯(선택) | 사이드바에서 유튜브 링크 목록을 재생하고 곡과 위치를 기억해요. 쓸 때만 유튜브를 불러와요 |
| 사용자 정의하기 | 제목, 소제목, 배너 이미지(비우면 파스텔 그라데이션), 프로필 카드, 글쓴이 문구, 푸터 문구 |
| 번역 | 기본 영어, 한국어(`ko_KR`) 포함, 다른 언어는 `.pot` 사용 |

<p align="center"><img src="assets/features.ko.png" alt="데모 사이트 잘라낸 화면: 카드 목록, 목차, 업데이트 날짜, 글쓴이 상자, 사이드바" width="100%"></p>

## 🚀 설치

<p align="center"><img src="assets/terminal.gif" alt="테마 zip 만들기, 검사 실행, 측정 표 출력" width="720"></p>

```bash
git clone https://github.com/Cray5TP/pastel-magazine-wp-theme
cd pastel-magazine-wp-theme
python tools/build_zip.py          # -> dist/pastel-magazine-3.0.3.zip
```

워드프레스에서 **외모 > 테마 > 새로 추가 > 테마 업로드**로 zip을 올리고 활성화해요. 또는 `theme/pastel-magazine/` 폴더를 `wp-content/themes/`에 복사해도 돼요.

워드프레스를 따로 설치하지 않고 써 보려면(Node 필요, WordPress Playground 사용, 처음엔 워드프레스를 내려받아요):

```bash
npx @wp-playground/cli server --blueprint demo/blueprint.json \
  --mount-dir theme/pastel-magazine /wordpress/wp-content/themes/pastel-magazine \
  --mount-dir demo /demo
```

직접 그린 이미지가 붙은 데모 글 8개가 만들어져요. 요구 사항: WordPress 6.0 이상, PHP 7.4 이상.

## 📊 결과

<table>
<tr>
<td align="center"><img src="assets/lighthouse.ko.png" width="440"><br><sub><b>그림 1</b> Lighthouse 모바일: 글 94 / 97 / 100 / 100, 홈 65 / 96 / 100 / 92 (성능 / 접근성 / 권장사항 / SEO)</sub></td>
<td align="center"><img src="assets/features.ko.png" width="440"><br><sub><b>그림 2</b> 데모 사이트에서 잘라낸 다섯 가지 구성 요소</sub></td>
</tr>
<tr>
<td align="center"><img src="assets/shots/home-desktop.png" width="440"><br><sub><b>그림 3</b> 홈 화면 1440x900 (데모 내용)</sub></td>
<td align="center"><img src="assets/shots/home-desktop-dark.png" width="440"><br><sub><b>그림 4</b> 같은 화면의 밤하늘 모드</sub></td>
</tr>
</table>

| 화면 (3회 중앙값) | 성능 | 접근성 | 권장사항 | SEO | 용량 | 요청 수 | LCP | CLS |
|---|--:|--:|--:|--:|--:|--:|--:|--:|
| 홈, 모바일 | 65 | 96 | 100 | 92 | 229 KB | 17 | 2242 ms | 0 |
| 홈, 데스크톱 | 80 | 96 | 100 | 100 | 237 KB | 17 | 598 ms | 0 |
| 글, 모바일 | 94 | 97 | 100 | 100 | 895 KB | 13 | 1692 ms | 0 |
| 글, 데스크톱 | 96 | 97 | 100 | 100 | 894 KB | 13 | 489 ms | 0 |

`style.css`는 33,328바이트(gzip 7,808바이트)예요. 글 화면이 더 무거운 건 데모 대표 이미지가 가로 1200px이기 때문이에요.

**숫자 읽는 법.** Lighthouse 점수는 0~100이고 높을수록 좋아요. 보통 90점 이상이 좋고, 50~89점은 손볼 곳이 있고, 50점 미만은 나쁜 편이에요. 여기서 글 페이지는 94~100점으로 좋아요. 홈 페이지의 모바일 성능은 65점으로 보통이에요(느린 로컬 테스트 서버에서 돌렸다는 단서는 한계 참고). LCP는 낮을수록 좋고 약 2.5초 이하면 좋은 값이에요. CLS는 0이면 완벽하고, 약 0.1을 넘으면 페이지가 눈에 띄게 출렁여요. 용량과 요청 수는 적고 작을수록 빨라요. 스타일시트 7.6 KB(gzip)는 아주 작아요.

**측정 방법:** 2026-12-14, Windows 11 PC, 헤드리스 Chrome의 Lighthouse, 칸마다 3회 중앙값이에요. 사이트는 WordPress Playground(PHP 8.3, WASM)가 `127.0.0.1`에서 띄운 데모 내용이에요. 재현하려면 데모 서버를 켜고 `python analysis/measure.py`를 실행해요(필요한 환경 변수는 파일 맨 위 설명에 있어요). 원본 기록은 [`analysis/results.json`](analysis/results.json), 근사 Theme Check 출력은 [`analysis/theme_check.txt`](analysis/theme_check.txt)에 있어요.

## ⚙️ 동작 방식

- `theme/pastel-magazine/index.php`가 모든 화면(홈, 글, 페이지, 보관함, 검색, 404)을 그려요. `functions.php`에는 사용자 정의하기 설정, 위젯 영역, 목차 필터, 선택형 BGM 위젯이 있어요.
- 색과 간격은 `style.css` 맨 위의 CSS 변수예요. 밤하늘 모드는 `html[data-theme="dark"]` 아래에서 변수만 바꿔요.
- 글꼴은 [Pretendard](https://github.com/orioncactus/pretendard)(SIL OFL 1.1)이고 jsDelivr에서 불러와요. 파일에 넣지 않았어요. [THIRD_PARTY.md](THIRD_PARTY.md)를 보세요.
- 화면에 보이는 문자열은 모두 `pastel-magazine` 텍스트 도메인을 써요. `python tools/make_i18n.py`로 `languages/pastel-magazine.pot`, `ko_KR.po`, `ko_KR.mo`를 다시 만들어요(gettext 없이 돼요).

## 🛠️ 설정

외모 > 사용자 정의하기 > **Pastel Magazine Theme**에서 제목, 소제목, 제목 위 작은 문구, 배너 표시와 이미지, 프로필 이름·소개·사진, 글쓴이 상자 표시와 문구, 문의 페이지 주소(비우면 오류 알리기 링크 숨김), 푸터 문구, 넓은 화면용 양옆 장식 이미지 두 장을 바꿀 수 있어요. BGM 플레이어는 외모 > 위젯에서 추가해요. SEO 플러그인이 없으면 메타 설명을 넣어 주고, `mt_meta_description` 필터로 바꿀 수 있어요.

## ⚠️ 한계

- **템플릿이 하나뿐인 테마**(`header.php`, `footer.php`, `comments.php` 없음)라서 이대로는 WordPress.org 테마 심사를 통과하지 못해요. Theme Check는 제가 만든 스크립트(`analysis/theme_check.py`)로 근사했고, 진짜 Theme Check 플러그인은 돌리지 않았어요.
- 클래식 테마만 지원해요. 블록 테마(FSE)와 `theme.json`은 없어요.
- Lighthouse는 소프트웨어 렌더링으로 도는 로컬 WASM PHP 서버에서 측정했어요. 홈 모바일 성능이 65이고 총 차단 시간이 약 1.9초인데 원인을 찾지 못했어요. 배경 흐림, 고정 배경, 배너 이미지, 카드 이미지를 각각 빼 봐도 0.2초 이하로만 변했어요(1회씩). 성능 점수는 실서비스 값이 아니라 상대 비교용으로만 보세요.
- Chrome(Playwright·Lighthouse)에서만 확인했어요. Firefox, Safari, 실제 휴대폰은 안 봤어요.
- 접근성은 Lighthouse 자동 점수뿐이고 스크린 리더로 직접 확인하지 않았어요.
- 사용자 정의하기 화면, BGM 위젯, 한국어 번역은 워드프레스 안에서 직접 눌러 보지 않았어요. `.mo` 파일은 파이썬 `gettext`로만 확인했어요.
- Pretendard와 유튜브 플레이어는 외부 서버에서 불러와요.

## ⭐ 도움이 됐다면

별을 눌러 주시면 다른 분이 찾기 쉬워져요. 레이아웃이 이상한 화면 제보도 환영해요.

## 📄 라이선스

GPL-2.0-or-later, [LICENSE](LICENSE)를 보세요(워드프레스 테마는 GPL이어야 해요). 서드파티 고지: [THIRD_PARTY.md](THIRD_PARTY.md).
