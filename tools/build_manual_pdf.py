"""Build the Manual Book PDF from docs/MANUAL_BOOK.md using PyMuPDF."""
import os
import re

import pymupdf

BASE = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
MD = os.path.join(BASE, 'docs', 'MANUAL_BOOK.md')
OUT = os.path.join(BASE, 'docs', 'ManualBook_NovaMediaLibrary_NovacidaHaqs_51423115.pdf')

FONT_REG = r'C:\Windows\Fonts\segoeui.ttf'
FONT_BOLD = r'C:\Windows\Fonts\segoeuib.ttf'
FONT_MONO = r'C:\Windows\Fonts\consola.ttf'

doc = pymupdf.open()


def register_fonts(target):
    target.insert_font(fontname='reg', fontfile=FONT_REG)
    target.insert_font(fontname='bold', fontfile=FONT_BOLD)
    target.insert_font(fontname='mono', fontfile=FONT_MONO)


W, H = 595, 842  # A4
M = 52
CONTENT_W = W - 2 * M

page = None
y = H - M
page_no = 1


def new_page(cover=False):
    global page, y, page_no
    page = doc.new_page(width=W, height=H)
    register_fonts(page)
    page_no += 1
    y = H - M
    if not cover:
        draw_header_footer()


def draw_header_footer():
    page.insert_text((M, 34), 'NOVA MEDIA LIBRARY - MANUAL BOOK', fontname='bold',
                     fontsize=8, color=(0.35, 0.35, 0.45))
    page.draw_line((M, 42), (W - M, 42), color=(0.85, 0.85, 0.9), width=0.6)
    page.draw_line((M, H - 46), (W - M, H - 46), color=(0.85, 0.85, 0.9), width=0.6)
    page.insert_text((M, H - 32), 'Novacida Haqs (51423115) | 4IA02 | Sistem Multimedia',
                     fontname='reg', fontsize=8, color=(0.45, 0.45, 0.5))
    page.insert_text((W - M - 22, H - 32), str(page_no - 1), fontname='bold',
                     fontsize=8, color=(0.35, 0.35, 0.45))


def ensure(space):
    global y
    if y - space < 62:
        new_page()


def clean(text):
    text = re.sub(r'`([^`]+)`', r'\1', text)
    text = text.replace('**', '')
    text = re.sub(r'\[([^\]]+)\]\([^)]+\)', r'\1', text)
    # Replace typographic characters that Segoe UI subset maps to private-use glyphs
    text = (text.replace('—', ' - ').replace('–', '-')
                .replace('·', ' | ').replace('•', '-')
                .replace('→', '->').replace('×', 'x'))
    return text.strip()


def write_line(text, fontname='reg', fontsize=10, color=(0.12, 0.14, 0.2),
               x=M, leading=None, indent=0):
    global y
    leading = leading or fontsize * 1.55
    wrapped = textwrap(text, fontname, fontsize, CONTENT_W - indent)
    for line in wrapped:
        ensure(leading + 4)
        page.insert_text((x + indent, y), line, fontname=fontname,
                         fontsize=fontsize, color=color)
        y -= leading


def textwrap(text, fontname, fontsize, max_width):
    font = pymupdf.Font(fontfile={
        'reg': FONT_REG, 'bold': FONT_BOLD, 'mono': FONT_MONO
    }[fontname])
    words = text.split(' ')
    lines, cur = [], ''
    for w in words:
        trial = (cur + ' ' + w).strip()
        if font.text_length(trial, fontsize=fontsize) <= max_width or not cur:
            cur = trial
        else:
            lines.append(cur)
            cur = w
    if cur:
        lines.append(cur)
    return lines or ['']


def heading(level, text):
    global y
    sizes = {1: 20, 2: 15, 3: 12}
    size = sizes.get(level, 11)
    gap_before = 20 if level == 2 else (13 if level == 3 else 0)
    ensure(gap_before + size + 12)
    y -= gap_before
    color = (0.15, 0.16, 0.45) if level <= 2 else (0.2, 0.25, 0.55)
    write_line(clean(text), fontname='bold', fontsize=size, color=color,
               leading=size * 1.4)
    if level == 2:
        page.draw_line((M, y + 4), (W - M, y + 4), color=(0.65, 0.65, 0.9), width=1)
        y -= 10
    else:
        y -= 3


def table_block(rows):
    global y
    cells = [[clean(c) for c in r] for r in rows]
    ncols = len(cells[0])
    col_w = CONTENT_W / ncols
    head = cells[0]
    # measure header height
    head_lines = [textwrap(c, 'bold', 8.5, col_w - 12) for c in head]
    hh = max(len(l) for l in head_lines) * 13 + 10
    ensure(hh + 25)
    rect = pymupdf.Rect(M, y - hh, W - M, y)
    page.draw_rect(rect, color=(0.75, 0.76, 0.85), fill=(0.92, 0.93, 0.98), width=0.5)
    for i, lines in enumerate(head_lines):
        x = M + i * col_w + 6
        ty = y - hh + 14
        for ln in lines:
            page.insert_text((x, ty), ln, fontname='bold', fontsize=8.5,
                             color=(0.15, 0.16, 0.4))
            ty += 13
    y -= hh
    for r in cells[1:]:
        wrapped = [textwrap(c, 'reg', 8.5, col_w - 12) for c in r]
        rh = max(len(l) for l in wrapped) * 12 + 8
        ensure(rh + 6)
        rect = pymupdf.Rect(M, y - rh, W - M, y)
        page.draw_rect(rect, color=(0.85, 0.86, 0.9), width=0.4)
        for i, lines in enumerate(wrapped):
            x = M + i * col_w + 6
            ty = y - rh + 13
            for ln in lines:
                page.insert_text((x, ty), ln, fontname='reg', fontsize=8.5,
                                 color=(0.15, 0.15, 0.2))
                ty += 12
        y -= rh
    y -= 8


def code_block(lines):
    global y
    fontsize = 8
    leading = 11.5
    wrapped = []
    for ln in lines:
        wrapped.extend(textwrap(ln, 'mono', fontsize, CONTENT_W - 20) or [''])
    h = len(wrapped) * leading + 14
    ensure(h + 6)
    rect = pymupdf.Rect(M, y - h, W - M, y)
    page.draw_rect(rect, color=(0.85, 0.86, 0.92), fill=(0.96, 0.96, 0.98), width=0.5)
    ty = y - h + 14
    for ln in wrapped:
        page.insert_text((M + 10, ty), ln, fontname='mono', fontsize=fontsize,
                         color=(0.12, 0.15, 0.25))
        ty += leading
    y -= h + 8


def image_block(path, caption):
    global y
    img_path = os.path.join(BASE, 'docs', path)
    if not os.path.exists(img_path):
        return
    img = pymupdf.Pixmap(img_path)
    max_w, max_h = CONTENT_W - 20, 300
    scale = min(max_w / img.width, max_h / img.height, 1.5)
    dw, dh = img.width * scale, img.height * scale
    ensure(dh + 34)
    x = M + (CONTENT_W - dw) / 2
    page.draw_rect(pymupdf.Rect(x - 2, y - dh - 2, x + dw + 2, y + 2),
                   color=(0.8, 0.8, 0.9), width=0.6)
    page.insert_image(pymupdf.Rect(x, y - dh, x + dw, y), filename=img_path)
    y -= dh + 14
    write_line(caption, fontname='reg', fontsize=8.5, color=(0.4, 0.4, 0.48), leading=12)
    y -= 6


# ---- COVER ----
cover = doc.new_page(width=W, height=H)
register_fonts(cover)
cover.draw_rect(pymupdf.Rect(0, 0, W, 250), color=None, fill=(0.12, 0.11, 0.29))
cover.insert_text((M, 90), 'PRAKTIKUM SISTEM MULTIMEDIA', fontname='bold',
                  fontsize=12, color=(0.75, 0.78, 0.98))
cover.insert_text((M, 140), 'UNIVERSITAS GUNADARMA', fontname='bold',
                  fontsize=18, color=(1, 1, 1))
cover.insert_text((M, 172), '2026', fontname='reg', fontsize=12, color=(0.8, 0.82, 0.95))
cover.insert_text((M, 320), 'MANUAL BOOK', fontname='bold', fontsize=30,
                  color=(0.12, 0.11, 0.29))
cover.insert_text((M, 370), 'NOVA MEDIA LIBRARY', fontname='bold', fontsize=22,
                  color=(0.31, 0.27, 0.9))
cover.draw_line((M, 395), (W - M, 395), color=(0.5, 0.45, 0.9), width=2)
cover.insert_text((M, 435), 'Sistem Manajemen Karya Multimedia Berbasis Web CRUD',
                  fontname='reg', fontsize=12, color=(0.3, 0.32, 0.4))
cover.insert_text((M, 460), '(Gambar, Audio, Video, dan Animasi)',
                  fontname='reg', fontsize=11, color=(0.4, 0.42, 0.5))

cover_info = [
    ('Nama', 'Novacida Haqs'),
    ('NPM', '51423115'),
    ('Kelas', '4IA02'),
    ('Mata Praktikum', 'Sistem Multimedia'),
    ('Tugas', 'Tugas Akhir — Aplikasi Web & Manual Book'),
]
cy = 550
for k, v in cover_info:
    cover.insert_text((M, cy), k, fontname='bold', fontsize=11, color=(0.25, 0.25, 0.35))
    cover.insert_text((M + 150, cy), ':  ' + v, fontname='reg', fontsize=11,
                      color=(0.15, 0.15, 0.2))
    cy += 28

cover.draw_line((M, H - 90), (W - M, H - 90), color=(0.8, 0.8, 0.9), width=0.6)
cover.insert_text((M, H - 68), 'Node.js · Express · EJS · SQLite · Tailwind CSS · GitHub',
                  fontname='reg', fontsize=9.5, color=(0.45, 0.45, 0.55))

# ---- BODY ----
page = None
y = H - M
page_no = 1
new_page()

with open(MD, 'r', encoding='utf-8') as f:
    lines = f.read().splitlines()

i = 0
while i < len(lines):
    ln = lines[i]
    stripped = ln.strip()

    if stripped.startswith('```'):
        i += 1
        code = []
        while i < len(lines) and not lines[i].strip().startswith('```'):
            code.append(lines[i])
            i += 1
        i += 1
        code_block(code)
        continue

    if stripped.startswith('|') and i + 1 < len(lines) and re.match(r'^\|[\s:\-|]+\|$', lines[i + 1].strip()):
        rows = [stripped.strip('|').split('|')]
        i += 2
        while i < len(lines) and lines[i].strip().startswith('|'):
            rows.append(lines[i].strip().strip('|').split('|'))
            i += 1
        table_block(rows)
        continue

    m = re.match(r'^!\[(.*?)\]\((.*?)\)$', stripped)
    if m:
        image_block(m.group(2), m.group(1))
        i += 1
        continue

    if stripped == '---':
        i += 1
        continue

    m = re.match(r'^(#{1,3})\s+(.*)$', stripped)
    if m:
        # skip the document title on body (already on cover)
        if len(m.group(1)) == 1:
            i += 1
            continue
        heading(len(m.group(1)), m.group(2))
        i += 1
        continue

    if not stripped:
        y -= 4
        i += 1
        continue

    m = re.match(r'^(\d+)\.\s+(.*)$', stripped)
    if m:
        write_line(f'{m.group(1)}. {clean(m.group(2))}', leading=15, indent=8)
        i += 1
        continue

    if stripped.startswith('- '):
        write_line('•  ' + clean(stripped[2:]), leading=15, indent=8)
        i += 1
        continue

    if stripped.startswith('>'):
        write_line(clean(stripped.lstrip('> ')), fontname='reg', fontsize=9.5,
                   color=(0.35, 0.3, 0.15), leading=14, indent=8)
        i += 1
        continue

    write_line(clean(stripped), leading=15)
    i += 1

try:
    doc.subset_fonts()
except Exception:
    pass
doc.save(OUT, garbage=4, deflate=True)
print('Saved', OUT, 'pages:', len(doc))
