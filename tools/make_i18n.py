"""Builds languages/pastel-magazine.pot, ko_KR.po and ko_KR.mo (no gettext needed). Run: python tools/make_i18n.py"""
import pathlib, struct
from extract_strings import strings

OUT = pathlib.Path(__file__).resolve().parent.parent / "theme" / "pastel-magazine" / "languages"
KO = {
 "Main menu": "상단 메뉴",
 "Right sidebar": "오른쪽 사이드바",
 "Stacks below the profile card. Good for the BGM player, categories and recent posts.": "프로필 카드 아래에 쌓입니다. BGM 플레이어, 카테고리, 최근 글 위젯을 추천합니다.",
 "Below hero (home)": "배너 아래 (첫 화면)",
 "Shown as cards right under the hero banner. Good for notices or an intro.": "메인 배너 바로 아래에 카드처럼 가로로 나열됩니다. 공지나 소개글에 좋습니다.",
 "Footer column 1": "푸터 1칸", "Footer column 2": "푸터 2칸", "Footer column 3": "푸터 3칸",
 "Pastel Magazine": "파스텔 매거진",
 "Notes on the anime, games and stories I love": "내가 좋아하는 애니와 게임, 이야기를 기록하는 곳",
 "✦ BLOG & MAGAZINE": "✦ BLOG & MAGAZINE",
 "Your Name": "이름",
 "Write a short intro here.\nTwo lines look best.": "여기에 짧은 소개를 적어요.\n두 줄이 가장 예뻐요.",
 "I write about what I like and keep each post up to date. If something changes, I edit the post and show the updated date at the top.": "좋아하는 것을 직접 겪어 보고 기록해요. 정보가 바뀌면 글을 고친 뒤 위에 업데이트 날짜를 남겨요.",
 "Pastel Magazine Theme": "파스텔 매거진 테마",
 "Site title (shown in the hero)": "블로그 제목",
 "Subtitle": "소제목",
 "Small text above the title (empty = hidden)": "배너 위 작은 문구 (비우면 숨김)",
 "Show hero banner": "메인 배너 표시",
 "Show hero on every page (off = home only)": "모든 페이지에 배너 표시 (끄면 첫 화면만)",
 "Hero image vertical position (0 = top, 100 = bottom)": "배너 이미지 세로 위치 (0=위, 100=아래)",
 "Show profile card in the sidebar": "사이드바 프로필 카드 표시",
 "Profile name": "프로필 이름", "Profile text": "프로필 소개",
 "Show author box under posts": "글 아래 글쓴이 상자 표시",
 "Author box text": "글쓴이 상자 문구",
 "Contact page URL (empty = no \"Report a mistake\" link)": "문의 페이지 주소 (비우면 '오류 알리기' 링크 숨김)",
 "Footer text (empty = automatic copyright line)": "푸터 문구 (비우면 자동 저작권 표기)",
 "Hero image (landscape, 1920x800 or larger; empty = pastel gradient)": "메인 배너 이미지 (가로형 권장 1920×800 이상, 비우면 파스텔 그라데이션)",
 "Profile picture (square)": "프로필 사진 (정사각형)",
 "Left side decoration (optional, tall transparent PNG; wide screens only)": "화면 왼쪽 장식 (선택 · 세로형 배경 투명 PNG · 넓은 화면만)",
 "Right side decoration (optional, tall transparent PNG; wide screens only)": "화면 오른쪽 장식 (선택 · 세로형 배경 투명 PNG · 넓은 화면만)",
 "Featured": "추천", "Post": "글",
 "Posts": "글", "Categories": "카테고리", "Comments": "댓글",
 "Search": "검색", "Search…": "작품 이름으로 검색", "Home": "홈",
 "Comments %s": "댓글 %s", "Leave a comment": "댓글 남기기", "Submit": "등록",
 "BGM Player (YouTube)": "BGM 플레이어 (유튜브)",
 "Add one YouTube URL per line and it plays in the sidebar. Remembers the track and position across pages.": "유튜브 음악 주소를 한 줄에 하나씩 넣으면 사이드바에서 재생됩니다. 페이지를 옮겨도 곡과 위치를 기억합니다.",
 "Play": "재생", "Pause": "일시정지", "Press play": "재생 버튼을 눌러주세요",
 "Previous track": "이전 곡", "Next track": "다음 곡", "Title": "제목",
 "YouTube URLs (one per line)": "유튜브 주소 (한 줄에 하나)",
 "Hide the video and show only the controls (not recommended by YouTube policy)": "영상 숨기고 재생바만 표시 (유튜브 정책상 권장하지 않음)",
 "Contents": "목차", "Skip to content": "본문 바로가기",
 "Toggle night mode": "밤하늘 모드 전환", "Hero banner": "메인 배너",
 "Updated": "업데이트", "%s min read": "약 %s분 읽기",
 "About the author": "글쓴이", "Report a mistake": "오류 알리기",
 "Post navigation": "이전 글과 다음 글", "Previous": "이전 글", "Next": "다음 글",
 "Page not found.": "찾으시는 페이지가 없어요.", "Latest posts": "최신 글",
 "Search results for \"%s\"": "\"%s\" 검색 결과", "Read the post": "읽으러 가기",
 "More posts": "모아보기", "No results found.": "검색 결과가 없어요.", "No posts yet.": "아직 글이 없어요.",
 "Sidebar": "사이드바", "Recent posts": "최근 글", "Back to top": "맨 위로",
}
KO_CTX = {("characters read per minute", "1000"): "600"}

def q(s):
    return '"' + s.replace("\\", "\\\\").replace('"', '\\"').replace("\n", "\\n") + '"'

def entry(ctx, msg, tr, where):
    out = [f"#: {where}"]
    if ctx: out.append(f"msgctxt {q(ctx)}")
    out += [f"msgid {q(msg)}", f"msgstr {q(tr)}", ""]
    return "\n".join(out)

HEAD = ('msgid ""\nmsgstr ""\n"Project-Id-Version: Pastel Magazine 3.0.3\\n"\n"Content-Type: text/plain; charset=UTF-8\\n"\n"Content-Transfer-Encoding: 8bit\\n"\n'
        '{lang}"X-Domain: pastel-magazine\\n"\n\n')

def main():
    items = strings()
    missing = [m for (c, m) in items if (c, m) not in KO_CTX and m not in KO]
    assert not missing, missing
    OUT.mkdir(exist_ok=True)
    pot = HEAD.format(lang="") + "".join(entry(c, m, "", w) for (c, m), w in items.items())
    (OUT / "pastel-magazine.pot").write_text(pot, encoding="utf8", newline="\n")
    trans = {(c, m): KO_CTX.get((c, m)) or KO[m] for (c, m) in items}
    po = HEAD.format(lang='"Language: ko_KR\\n"\n"Plural-Forms: nplurals=1; plural=0;\\n"\n') + "".join(entry(c, m, trans[(c, m)], w) for (c, m), w in items.items())
    (OUT / "ko_KR.po").write_text(po, encoding="utf8", newline="\n")
    # write .mo directly (no msgfmt needed)
    pairs = []
    for (c, m), t in trans.items():
        pairs.append(((c + "\x04" if c else "") + m, t))
    meta = "Content-Type: text/plain; charset=UTF-8\nLanguage: ko_KR\nPlural-Forms: nplurals=1; plural=0;\n"
    pairs.append(("", meta)); pairs.sort(key=lambda p: p[0].encode())
    ids = [k.encode() for k, _ in pairs]; strs = [v.encode() for _, v in pairs]
    n = len(pairs); ko = 7 * 4; vo = ko + n * 8; start = vo + n * 8
    idb = b"\0".join(ids) + b"\0"; stb = b"\0".join(strs) + b"\0"
    ktab, vtab, o = b"", b"", start
    for i in ids: ktab += struct.pack("<II", len(i), o); o += len(i) + 1
    o = start + len(idb)
    for s in strs: vtab += struct.pack("<II", len(s), o); o += len(s) + 1
    mo = struct.pack("<IIIIIII", 0x950412de, 0, n, ko, vo, 0, 0) + ktab + vtab + idb + stb
    (OUT / "ko_KR.mo").write_bytes(mo)
    print(f"{n - 1} strings -> {OUT}")

if __name__ == "__main__":
    main()
