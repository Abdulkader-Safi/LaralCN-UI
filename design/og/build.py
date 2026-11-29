#!/usr/bin/env python3
"""
Sovereign Forms, Plate II: og:image for LaralCN-UI.

The same taxonomic plate as Plate I, set in the docs site's own dark-mode
tokens: every registry component drawn as a numbered specimen.
Emits og.html; Chrome rasterises it at 1200x630, deviceScaleFactor 2.
"""

W, H = 1200, 630

# The website's dark theme, read off app.css (neutral OKLCH, no tint).
GROUND = "#0A0A0A"  # --background   oklch(0.145 0 0)
INK_1 = "#FAFAFA"  # --foreground   oklch(0.985 0 0)
INK_2 = "#A1A1A1"  # --muted-foreground
INK_3 = "#5C5C5C"  # hairline / tertiary
INK_4 = "#262626"  # --muted / --accent
ACCENT = "#155DFC"  # brand blue from --sidebar-primary, one step lighter so it reads at 9px; used exactly three times

# ── armature ──────────────────────────────────────────────────────────────────
MARGIN = 62
S = 0.8  # specimens are drawn in a 96x46 box and set at this scale
BW, BH = 96 * S, 46 * S
COLS, ROWS = 7, 6
CW, CH = 104, 77
PLATE_W = (COLS - 1) * CW + BW
PX = W - MARGIN - PLATE_W
PY = 116
LX = MARGIN

out = []
add = out.append


def esc(s):
    return s.replace("&", "&amp;").replace("<", "&lt;").replace(">", "&gt;")


def rect(x, y, w, h, r=0, fill="none", stroke=INK_2, sw=1.1, op=1):
    add(
        f'<rect x="{x:.2f}" y="{y:.2f}" width="{w:.2f}" height="{h:.2f}" rx="{r}" '
        f'fill="{fill}" stroke="{stroke}" stroke-width="{sw}" opacity="{op}"/>'
    )


def line(x1, y1, x2, y2, stroke=INK_2, sw=1.1, op=1, cap="round"):
    add(
        f'<line x1="{x1:.2f}" y1="{y1:.2f}" x2="{x2:.2f}" y2="{y2:.2f}" '
        f'stroke="{stroke}" stroke-width="{sw}" stroke-linecap="{cap}" opacity="{op}"/>'
    )


def circle(cx, cy, r, fill="none", stroke=INK_2, sw=1.1, op=1):
    add(
        f'<circle cx="{cx:.2f}" cy="{cy:.2f}" r="{r:.2f}" fill="{fill}" '
        f'stroke="{stroke}" stroke-width="{sw}" opacity="{op}"/>'
    )


def path(d, fill="none", stroke=INK_2, sw=1.1, op=1, cap="round", join="round"):
    add(
        f'<path d="{d}" fill="{fill}" stroke="{stroke}" stroke-width="{sw}" '
        f'stroke-linecap="{cap}" stroke-linejoin="{join}" opacity="{op}"/>'
    )


def text(x, y, s, size=10, fill=INK_2, family="mono", ls=0, weight=400, anchor="start", op=1):
    fam = "'Geist Mono'" if family == "mono" else "'Instrument Sans'"
    add(
        f'<text x="{x:.2f}" y="{y:.2f}" font-family="{fam}" font-size="{size}" '
        f'font-weight="{weight}" fill="{fill}" letter-spacing="{ls}" '
        f'text-anchor="{anchor}" opacity="{op}">{esc(s)}</text>'
    )


def chevron(cx, cy, s=3.2, direction="down", stroke=INK_2, sw=1.1, op=1):
    if direction == "down":
        d = f"M{cx - s:.2f} {cy - s / 1.8:.2f} L{cx:.2f} {cy + s / 1.8:.2f} L{cx + s:.2f} {cy - s / 1.8:.2f}"
    elif direction == "left":
        d = f"M{cx + s / 1.8:.2f} {cy - s:.2f} L{cx - s / 1.8:.2f} {cy:.2f} L{cx + s / 1.8:.2f} {cy + s:.2f}"
    else:
        d = f"M{cx - s / 1.8:.2f} {cy - s:.2f} L{cx + s / 1.8:.2f} {cy:.2f} L{cx - s / 1.8:.2f} {cy + s:.2f}"
    path(d, stroke=stroke, sw=sw, op=op)


def scrim(x, y):
    """The dimmed page behind an overlay. One tone, used identically everywhere."""
    rect(x + 2, y + 2, 92, 42, 3, fill=INK_4, stroke="none", op=0.6)


# ── the original twenty-five specimens ───────────────────────────────────────
# Each receives the top-left corner of its 96x46 drawing box.


def s_accordion(x, y):
    rect(x + 8, y + 2, 80, 11, 2.5, stroke=INK_3)
    chevron(x + 80, y + 7.5, 2.6, "down", INK_3)
    rect(x + 8, y + 16, 80, 20, 2.5, stroke=INK_2)
    line(x + 14, y + 24, x + 66, y + 24, INK_3, 1, 0.85)
    line(x + 14, y + 30, x + 52, y + 30, INK_3, 1, 0.85)
    rect(x + 8, y + 39, 80, 5, 2.5, stroke=INK_3, op=0.55)


def s_alert(x, y):
    rect(x + 6, y + 8, 84, 30, 4, stroke=INK_2)
    circle(x + 17, y + 18, 3.4, stroke=INK_2)
    line(x + 26, y + 18, x + 78, y + 18, INK_2, 1.4)
    line(x + 26, y + 28, x + 62, y + 28, INK_3, 1.1, 0.9)


def s_avatar(x, y):
    circle(x + 26, y + 23, 11.5, stroke=INK_2)
    path(f"M{x + 19.5:.2f} {y + 29.5:.2f} a6.5 5.5 0 0 1 13 0", stroke=INK_2, sw=1.1)
    circle(x + 26, y + 19.5, 4, stroke=INK_2)
    circle(x + 48, y + 23, 11.5, stroke=INK_3, op=0.75)
    circle(x + 70, y + 23, 11.5, stroke=INK_3, op=0.4)


def s_badge(x, y):
    rect(x + 12, y + 16, 30, 14, 7, fill=INK_1, stroke="none")
    rect(x + 48, y + 16, 34, 14, 7, stroke=INK_2)


def s_breadcrumb(x, y):
    line(x + 8, y + 23, x + 26, y + 23, INK_3, 1.4, 0.85)
    chevron(x + 34, y + 23, 3, "right", INK_3)
    line(x + 42, y + 23, x + 60, y + 23, INK_3, 1.4, 0.85)
    chevron(x + 68, y + 23, 3, "right", INK_3)
    line(x + 76, y + 23, x + 90, y + 23, INK_1, 1.6)


def s_button(x, y):
    rect(x + 6, y + 13, 40, 20, 4, fill=INK_1, stroke="none")
    rect(x + 52, y + 13, 40, 20, 4, stroke=INK_2)


def s_card(x, y):
    rect(x + 10, y + 3, 76, 40, 4, stroke=INK_2)
    line(x + 18, y + 14, x + 56, y + 14, INK_1, 1.6)
    line(x + 18, y + 24, x + 78, y + 24, INK_3, 1, 0.9)
    line(x + 18, y + 31, x + 66, y + 31, INK_3, 1, 0.9)
    line(x + 18, y + 38, x + 40, y + 38, INK_3, 1, 0.55)


def s_checkbox(x, y):
    rect(x + 14, y + 15, 16, 16, 3, fill=INK_1, stroke="none")
    path(f"M{x + 18:.2f} {y + 23:.2f} l3.4 3.4 l6.2 -7", stroke=GROUND, sw=2)
    line(x + 38, y + 23, x + 82, y + 23, INK_3, 1.4, 0.9)


def s_collapsible(x, y):
    line(x + 10, y + 8, x + 58, y + 8, INK_2, 1.4)
    chevron(x + 68, y + 8, 3, "down", INK_2)
    path(f"M{x + 16:.2f} {y + 16:.2f} v20", stroke=INK_3, sw=1, op=0.8)
    line(x + 24, y + 21, x + 74, y + 21, INK_3, 1.1, 0.9)
    line(x + 24, y + 30, x + 60, y + 30, INK_3, 1.1, 0.9)


def s_dialog(x, y):
    scrim(x, y)
    rect(x + 20, y + 10, 56, 26, 3.5, fill=GROUND, stroke=INK_1)
    line(x + 27, y + 19, x + 55, y + 19, INK_1, 1.5)
    line(x + 27, y + 26, x + 62, y + 26, INK_3, 1, 0.9)
    line(x + 66, y + 15, x + 70, y + 19, INK_2, 1, 0.9)
    line(x + 70, y + 15, x + 66, y + 19, INK_2, 1, 0.9)


def s_dropdown(x, y):
    rect(x + 10, y + 1, 36, 13, 3, stroke=INK_2)
    chevron(x + 39, y + 7.5, 2.6, "down", INK_2)
    rect(x + 10, y + 18, 60, 26, 3.5, stroke=INK_2)
    line(x + 16, y + 25, x + 56, y + 25, INK_3, 1.1, 0.9)
    line(x + 16, y + 31, x + 48, y + 31, INK_3, 1.1, 0.9)
    line(x + 16, y + 37, x + 52, y + 37, INK_3, 1.1, 0.9)


def s_input(x, y):
    rect(x + 8, y + 14, 80, 18, 3.5, stroke=INK_2)
    line(x + 16, y + 19, x + 16, y + 27, INK_1, 1.4, 1, "butt")
    line(x + 22, y + 23, x + 46, y + 23, INK_3, 1.1, 0.85)


def s_label(x, y):
    line(x + 10, y + 9, x + 34, y + 9, INK_1, 1.8)
    rect(x + 10, y + 17, 76, 17, 3.5, stroke=INK_3)
    line(x + 17, y + 26, x + 44, y + 26, INK_3, 1.1, 0.7)


def s_radio(x, y):
    circle(x + 22, y + 23, 8, stroke=INK_1)
    circle(x + 22, y + 23, 3.6, fill=INK_1, stroke="none")
    circle(x + 48, y + 23, 8, stroke=INK_3)
    line(x + 62, y + 23, x + 88, y + 23, INK_3, 1.4, 0.9)


def s_select(x, y):
    rect(x + 8, y + 14, 80, 18, 3.5, stroke=INK_2)
    line(x + 16, y + 23, x + 48, y + 23, INK_3, 1.1, 0.85)
    chevron(x + 78, y + 23, 3, "down", INK_2)


def s_separator(x, y):
    line(x + 12, y + 12, x + 60, y + 12, INK_3, 1.1, 0.5)
    line(x + 6, y + 23, x + 90, y + 23, INK_1, 1.2)
    line(x + 12, y + 34, x + 48, y + 34, INK_3, 1.1, 0.5)


def s_sheet(x, y):
    scrim(x, y)
    rect(x + 58, y + 2, 36, 42, 3, fill=GROUND, stroke=INK_1)
    line(x + 65, y + 12, x + 87, y + 12, INK_1, 1.5)
    line(x + 65, y + 21, x + 83, y + 21, INK_3, 1.1, 0.9)
    line(x + 65, y + 28, x + 87, y + 28, INK_3, 1.1, 0.9)


def s_sidebar(x, y):
    rect(x + 4, y + 2, 88, 42, 3, stroke=INK_3)
    rect(x + 4, y + 2, 26, 42, 3, fill=INK_4, stroke=INK_3, op=0.9)
    line(x + 10, y + 12, x + 24, y + 12, INK_2, 1.3)
    line(x + 10, y + 20, x + 24, y + 20, INK_3, 1.2, 0.9)
    line(x + 10, y + 28, x + 20, y + 28, INK_3, 1.2, 0.9)
    line(x + 38, y + 14, x + 82, y + 14, INK_3, 1.1, 0.75)
    line(x + 38, y + 23, x + 74, y + 23, INK_3, 1.1, 0.55)


def s_skeleton(x, y):
    rect(x + 10, y + 8, 76, 8, 4, fill=INK_3, stroke="none", op=0.7)
    rect(x + 10, y + 21, 60, 8, 4, fill=INK_3, stroke="none", op=0.55)
    rect(x + 10, y + 34, 40, 8, 4, fill=INK_3, stroke="none", op=0.4)


def s_switch(x, y):
    rect(x + 16, y + 15, 34, 17, 8.5, stroke=INK_2)
    circle(x + 41.5, y + 23.5, 5.6, fill=ACCENT, stroke="none")  # accent 1 of 3
    rect(x + 60, y + 15, 34, 17, 8.5, stroke=INK_3, op=0.75)
    circle(x + 68.5, y + 23.5, 5.6, fill=INK_3, stroke="none", op=0.9)


def s_table(x, y):
    rect(x + 8, y + 6, 80, 34, 2, stroke=INK_3)
    line(x + 8, y + 17, x + 88, y + 17, INK_2, 1.1)
    line(x + 8, y + 28.5, x + 88, y + 28.5, INK_3, 1, 0.7)
    line(x + 35, y + 6, x + 35, y + 40, INK_3, 1, 0.7)
    line(x + 62, y + 6, x + 62, y + 40, INK_3, 1, 0.7)


def s_tabs(x, y):
    rect(x + 12, y + 4, 72, 17, 4, stroke=INK_3)
    rect(x + 15, y + 7, 33, 11, 2.5, fill=INK_1, stroke="none")
    line(x + 12, y + 30, x + 84, y + 30, INK_3, 1.1, 0.9)
    line(x + 12, y + 38, x + 62, y + 38, INK_3, 1.1, 0.6)


def s_textarea(x, y):
    rect(x + 10, y + 5, 76, 36, 3.5, stroke=INK_2)
    line(x + 17, y + 15, x + 78, y + 15, INK_3, 1.1, 0.85)
    line(x + 17, y + 23, x + 78, y + 23, INK_3, 1.1, 0.85)
    line(x + 17, y + 31, x + 54, y + 31, INK_3, 1.1, 0.85)


def s_toast(x, y):
    scrim(x, y)
    rect(x + 34, y + 22, 58, 20, 3.5, fill=GROUND, stroke=INK_1)
    circle(x + 43, y + 32, 3, stroke=INK_2)
    line(x + 51, y + 29, x + 85, y + 29, INK_2, 1.3)
    line(x + 51, y + 36, x + 73, y + 36, INK_3, 1, 0.85)


def s_tooltip(x, y):
    rect(x + 22, y + 6, 52, 17, 4, fill=INK_1, stroke="none")
    line(x + 30, y + 14.5, x + 66, y + 14.5, GROUND, 1.6)
    path(
        f"M{x + 44:.2f} {y + 23:.2f} L{x + 48:.2f} {y + 28:.2f} L{x + 52:.2f} {y + 23:.2f} Z",
        fill=INK_1,
        stroke="none",
    )
    circle(x + 48, y + 36, 6, stroke=INK_3)



# ── the sixteen specimens added for Plate II, drawn to the same box ───────────


def s_alert_dialog(x, y):
    scrim(x, y)
    rect(x + 18, y + 6, 60, 34, 3.5, fill=GROUND, stroke=INK_1)
    line(x + 25, y + 14, x + 55, y + 14, INK_1, 1.5)
    line(x + 25, y + 21, x + 66, y + 21, INK_3, 1, 0.9)
    rect(x + 41, y + 28, 15, 7, 2, stroke=INK_2)
    rect(x + 59, y + 28, 15, 7, 2, fill=INK_1, stroke="none")


def s_aspect_ratio(x, y):
    rect(x + 16, y + 5, 64, 36, 3, stroke=INK_2)
    line(x + 16, y + 5, x + 80, y + 41, INK_3, 1, 0.5)
    line(x + 80, y + 5, x + 16, y + 41, INK_3, 1, 0.5)
    line(x + 16, y + 45, x + 80, y + 45, INK_3, 1, 0.55, "butt")
    line(x + 16, y + 43, x + 16, y + 47, INK_3, 1, 0.55, "butt")
    line(x + 80, y + 43, x + 80, y + 47, INK_3, 1, 0.55, "butt")


def s_carousel(x, y):
    rect(x + 4, y + 9, 18, 28, 3, stroke=INK_3, op=0.55)
    rect(x + 28, y + 5, 40, 36, 3.5, stroke=INK_1)
    rect(x + 74, y + 9, 18, 28, 3, stroke=INK_3, op=0.55)
    line(x + 35, y + 31, x + 55, y + 31, INK_3, 1, 0.9)
    circle(x + 42, y + 45, 1.3, fill=INK_3, stroke="none")
    circle(x + 48, y + 45, 1.3, fill=INK_1, stroke="none")
    circle(x + 54, y + 45, 1.3, fill=INK_3, stroke="none")


def s_hover_card(x, y):
    line(x + 10, y + 7, x + 40, y + 7, INK_1, 1.4)
    line(x + 10, y + 10, x + 40, y + 10, INK_3, 1, 0.8)
    rect(x + 10, y + 16, 72, 28, 3.5, stroke=INK_2)
    circle(x + 22, y + 30, 6, stroke=INK_2)
    line(x + 33, y + 26, x + 70, y + 26, INK_2, 1.3)
    line(x + 33, y + 34, x + 60, y + 34, INK_3, 1, 0.85)


def s_pagination(x, y):
    chevron(x + 9, y + 23, 3, "left", INK_3)
    for i, cx in enumerate([20, 36, 52]):
        rect(x + cx, y + 15, 13, 16, 3, stroke=INK_1 if i == 1 else INK_3, op=1 if i == 1 else 0.6)
        line(x + cx + 6.5, y + 20, x + cx + 6.5, y + 26, INK_1 if i == 1 else INK_3, 1.2, 1, "butt")
    for dx in (71, 75, 79):
        circle(x + dx, y + 23, 0.9, fill=INK_3, stroke="none")
    chevron(x + 89, y + 23, 3, "right", INK_3)


def s_progress(x, y):
    rect(x + 8, y + 19, 80, 8, 4, fill=INK_4, stroke="none")
    rect(x + 8, y + 19, 50, 8, 4, fill=INK_1, stroke="none")


def s_scroll_area(x, y):
    rect(x + 12, y + 3, 72, 40, 3.5, stroke=INK_2)
    for i, w in enumerate([48, 40, 50, 34]):
        line(x + 19, y + 11 + i * 8, x + 19 + w, y + 11 + i * 8, INK_3, 1.1, 0.85)
    line(x + 79, y + 8, x + 79, y + 38, INK_4, 2.4)
    line(x + 79, y + 9, x + 79, y + 21, INK_2, 2.4)


def s_slider(x, y):
    line(x + 8, y + 23, x + 88, y + 23, INK_4, 3)
    line(x + 8, y + 23, x + 56, y + 23, INK_1, 3)
    circle(x + 56, y + 23, 6, fill=GROUND, stroke=INK_1, sw=1.3)


def s_toggle(x, y):
    rect(x + 22, y + 13, 20, 20, 3.5, fill=INK_4, stroke=INK_2)
    path(f"M{x + 29:.2f} {y + 18:.2f} h4 a3 3 0 0 1 0 6 h-4 z M{x + 29:.2f} {y + 24:.2f} h5 a3 3 0 0 1 0 6 h-5 z",
         stroke=INK_1, sw=1.2)
    rect(x + 50, y + 13, 20, 20, 3.5, stroke=INK_3, op=0.75)
    line(x + 62, y + 18, x + 58, y + 28, INK_3, 1.3, 0.85)


def s_toggle_group(x, y):
    rect(x + 14, y + 13, 68, 20, 3.5, stroke=INK_2)
    line(x + 36.7, y + 13, x + 36.7, y + 33, INK_2, 1.1, 1, "butt")
    line(x + 59.3, y + 13, x + 59.3, y + 33, INK_2, 1.1, 1, "butt")
    rect(x + 37.3, y + 13.6, 21.4, 18.8, 0, fill=INK_4, stroke="none")
    for cx, ink in ((25.3, INK_3), (48, INK_1), (70.7, INK_3)):
        line(x + cx - 5, y + 20, x + cx + 5, y + 20, ink, 1.2)
        line(x + cx - 5, y + 26, x + cx + 2, y + 26, ink, 1.2)


def s_combobox(x, y):
    rect(x + 10, y + 1, 70, 13, 3, stroke=INK_2)
    line(x + 16, y + 7.5, x + 44, y + 7.5, INK_2, 1.2)
    path(f"M{x + 71:.2f} {y + 6:.2f} l2.2 -2.2 l2.2 2.2 M{x + 71:.2f} {y + 9:.2f} l2.2 2.2 l2.2 -2.2", stroke=INK_3, sw=1)
    rect(x + 10, y + 18, 70, 27, 3.5, stroke=INK_2)
    line(x + 16, y + 24, x + 74, y + 24, INK_4, 1)
    rect(x + 13, y + 28, 64, 7, 2, fill=INK_4, stroke="none")
    path(f"M{x + 17:.2f} {y + 31.5:.2f} l1.6 1.6 l3 -3.4", stroke=INK_1, sw=1.1)
    line(x + 26, y + 31.5, x + 52, y + 31.5, INK_1, 1.1)
    line(x + 26, y + 40, x + 46, y + 40, INK_3, 1.1, 0.85)


def s_command(x, y):
    scrim(x, y)
    rect(x + 16, y + 4, 64, 38, 3.5, fill=GROUND, stroke=INK_1)
    circle(x + 23, y + 11, 2.2, stroke=INK_2, sw=1)
    line(x + 29, y + 11, x + 54, y + 11, INK_3, 1.1, 0.9)
    rect(x + 64, y + 8, 11, 6, 1.5, stroke=INK_3, sw=0.9)
    line(x + 16, y + 17, x + 80, y + 17, INK_3, 1, 0.6, "butt")
    rect(x + 19, y + 21, 58, 7, 2, fill=INK_4, stroke="none")
    line(x + 23, y + 24.5, x + 52, y + 24.5, INK_1, 1.1)
    line(x + 23, y + 33, x + 46, y + 33, INK_3, 1.1, 0.85)


def s_data_table(x, y):
    rect(x + 8, y + 3, 80, 41, 2, stroke=INK_3)
    line(x + 8, y + 13, x + 88, y + 13, INK_2, 1.1)
    for i in range(3):
        yy = y + 13 + (i + 0.5) * 10.3
        rect(x + 12, yy - 2.6, 5.2, 5.2, 1, fill=INK_1 if i == 1 else "none", stroke=INK_1 if i == 1 else INK_3, sw=0.9)
        line(x + 23, yy, x + 50, yy, INK_3, 1, 0.85)
        line(x + 66, yy, x + 82, yy, INK_3, 1, 0.85)
        if i < 2:
            line(x + 8, yy + 5.15, x + 88, yy + 5.15, INK_3, 0.8, 0.45)
    rect(x + 12, y + 5.4, 5.2, 5.2, 1, stroke=INK_3, sw=0.9)
    line(x + 23, y + 8, x + 40, y + 8, INK_2, 1.1)
    path(f"M{x + 44:.2f} {y + 6.4:.2f} l1.4 -1.4 l1.4 1.4 M{x + 44:.2f} {y + 9.6:.2f} l1.4 1.4 l1.4 -1.4", stroke=INK_2, sw=0.9)


def s_date_picker(x, y):
    rect(x + 20, y + 1, 56, 44, 3.5, stroke=INK_2)
    chevron(x + 26, y + 7, 2, "left", INK_3, 1)
    line(x + 40, y + 7, x + 56, y + 7, INK_1, 1.3)
    chevron(x + 70, y + 7, 2, "right", INK_3, 1)
    for r in range(5):
        for c in range(7):
            cx, cy = x + 26 + c * 7.4, y + 15 + r * 6.8
            if r == 2 and c == 3:
                rect(cx - 3, cy - 3, 6, 6, 1.5, fill=INK_1, stroke="none")
            else:
                circle(cx, cy, 0.95, fill=INK_3 if (r, c) not in ((0, 0), (0, 1), (4, 6)) else INK_4, stroke="none")


def s_file_upload(x, y):
    add(f'<rect x="{x + 12:.2f}" y="{y + 1:.2f}" width="72" height="26" rx="4" fill="none" '
        f'stroke="{INK_2}" stroke-width="1.1" stroke-dasharray="3 2.4"/>')
    path(f"M{x + 48:.2f} {y + 19:.2f} v-11 M{x + 44:.2f} {y + 12:.2f} l4 -4 l4 4", stroke=INK_1, sw=1.3)
    line(x + 43, y + 22, x + 53, y + 22, INK_3, 1, 0.8)
    rect(x + 12, y + 32, 72, 13, 3, stroke=INK_3)
    path(f"M{x + 17:.2f} {y + 35:.2f} h4 l2 2 v5 h-6 z", stroke=INK_2, sw=1)
    line(x + 28, y + 38.5, x + 60, y + 38.5, INK_3, 1.1, 0.9)
    line(x + 75, y + 36, x + 79, y + 41, INK_3, 1, 0.8)
    line(x + 79, y + 36, x + 75, y + 41, INK_3, 1, 0.8)


def s_stepper(x, y):
    line(x + 23, y + 23, x + 41, y + 23, INK_1, 1.2, 1, "butt")
    line(x + 55, y + 23, x + 73, y + 23, INK_3, 1.2, 0.7, "butt")
    circle(x + 16, y + 23, 7, fill=INK_1, stroke="none")
    path(f"M{x + 12.8:.2f} {y + 23:.2f} l2.2 2.2 l4.2 -4.6", stroke=GROUND, sw=1.5)
    circle(x + 48, y + 23, 7, stroke=INK_1, sw=1.3)
    circle(x + 48, y + 23, 2, fill=INK_1, stroke="none")
    circle(x + 80, y + 23, 7, stroke=INK_3, op=0.8)

SPECIMENS = [
    ("accordion", s_accordion), ("alert", s_alert), ("alert-dialog", s_alert_dialog),
    ("aspect-ratio", s_aspect_ratio), ("avatar", s_avatar), ("badge", s_badge),
    ("breadcrumb", s_breadcrumb), ("button", s_button), ("card", s_card),
    ("carousel", s_carousel), ("checkbox", s_checkbox), ("collapsible", s_collapsible),
    ("combobox", s_combobox), ("command", s_command), ("data-table", s_data_table),
    ("date-picker", s_date_picker), ("dialog", s_dialog), ("dropdown-menu", s_dropdown),
    ("file-upload", s_file_upload), ("hover-card", s_hover_card), ("input", s_input),
    ("label", s_label), ("pagination", s_pagination), ("progress", s_progress),
    ("radio", s_radio), ("scroll-area", s_scroll_area), ("select", s_select),
    ("separator", s_separator), ("sheet", s_sheet), ("sidebar", s_sidebar),
    ("skeleton", s_skeleton), ("slider", s_slider), ("stepper", s_stepper),
    ("switch", s_switch), ("table", s_table), ("tabs", s_tabs),
    ("textarea", s_textarea), ("toast", s_toast), ("toggle", s_toggle),
    ("toggle-group", s_toggle_group), ("tooltip", s_tooltip),
]
assert len(SPECIMENS) == 41

add(f'<rect width="{W}" height="{H}" fill="{GROUND}"/>')

# ── plate header ──────────────────────────────────────────────────────────────
HEAD_Y = 56
text(PX, HEAD_Y, "FORTY-ONE COMPONENTS", 9, INK_2, ls=2.6)
text(PX + PLATE_W, HEAD_Y, "EACH SELF-CONTAINED", 9, INK_3, ls=2.6, anchor="end")

TICK_Y = 74
TICKS = 61
for i in range(TICKS):
    tx = PX + PLATE_W * i / (TICKS - 1)
    tall = i % 10 == 0
    line(tx, TICK_Y, tx, TICK_Y + (6.5 if tall else 3.5), INK_3, 1, 0.75 if tall else 0.36, "butt")

# ── specimens ─────────────────────────────────────────────────────────────────
LABEL_DY = BH + 12
for i, (name, draw) in enumerate(SPECIMENS):
    col, row = i % COLS, i // COLS
    cx, cy = PX + col * CW, PY + row * CH
    add(f'<g transform="translate({cx:.2f} {cy:.2f}) scale({S})" class="sp">')
    draw(0, 0)
    add("</g>")
    text(cx, cy + LABEL_DY, f"{i + 1:02d}", 7, INK_2, ls=1.1)
    text(cx + 15, cy + LABEL_DY, name.upper(), 7, INK_3, ls=1.1)

# ── left column ───────────────────────────────────────────────────────────────
line(LX, HEAD_Y - 4, LX + 13, HEAD_Y - 4, INK_3, 1, 0.85, "butt")
line(LX, HEAD_Y - 4, LX, HEAD_Y + 9, INK_3, 1, 0.85, "butt")
text(LX + 24, HEAD_Y, "PLATE II", 9, INK_2, ls=2.6)

text(LX - 2, 250, "LaralCN-UI", 56, INK_1, family="sans", ls=-1.4, weight=400)
text(LX, 284, "Copy-and-own Blade components for Laravel.", 12, INK_2, family="sans", ls=0.1)

DY, ROW = 340, 26
LEAD_X1, LEAD_X2, VAL_X = LX + 104, LX + 152, LX + 160
data = [
    ("COMPONENTS", "41", INK_1),
    ("BLOCKS", "15", INK_1),
    ("DEPENDENCIES", "0", ACCENT),  # accent 2 of 3
    ("DIRECTION", "LTR · RTL", INK_1),
    ("TAILWIND", "V4 · OKLCH", INK_1),
]
for i, (k, v, col) in enumerate(data):
    yy = DY + i * ROW
    text(LX, yy, k, 9, INK_3, ls=2.2)
    line(LEAD_X1, yy - 3, LEAD_X2, yy - 3, INK_4, 1, 1, "butt")
    text(VAL_X, yy, v, 9, col, ls=2.2, weight=700 if col == ACCENT else 400)

# colophon on the baseline of the last specimen row
COLO_Y = PY + (ROWS - 1) * CH + LABEL_DY
text(LX, COLO_Y, "LARALCN-UI.ABDULKADERSAFI.COM", 8, INK_3, ls=1.8, op=0.9)

# closing registration mark, mirroring the opening one; accent 3 of 3
RX, RY = W - MARGIN, H - (HEAD_Y - 4)
line(RX, RY - 13, RX, RY, ACCENT, 1.2, 1, "butt")
line(RX - 13, RY, RX, RY, ACCENT, 1.2, 1, "butt")

body = "\n".join(out)

html = f"""<!doctype html>
<meta charset="utf-8">
<title>LaralCN-UI og:image</title>
<style>
  @font-face {{ font-family:'Instrument Sans'; src:url('fonts/InstrumentSans-Regular.ttf') format('truetype'); font-weight:400; font-display:block; }}
  @font-face {{ font-family:'Instrument Sans'; src:url('fonts/InstrumentSans-Bold.ttf') format('truetype'); font-weight:600 700; font-display:block; }}
  @font-face {{ font-family:'Geist Mono'; src:url('fonts/GeistMono-Regular.ttf') format('truetype'); font-weight:400; font-display:block; }}
  @font-face {{ font-family:'Geist Mono'; src:url('fonts/GeistMono-Regular.ttf') format('truetype'); font-weight:700; font-display:block; }}
  html,body {{ margin:0; padding:0; background:{GROUND}; }}
  #artboard {{ width:{W}px; height:{H}px; overflow:hidden; }}
  svg {{ display:block; }}
  .sp * {{ vector-effect: non-scaling-stroke; }}
</style>
<div id="artboard">
<svg xmlns="http://www.w3.org/2000/svg" width="{W}" height="{H}" viewBox="0 0 {W} {H}"
     shape-rendering="geometricPrecision" text-rendering="geometricPrecision">
  <defs>
    <filter id="grain" x="0" y="0" width="100%" height="100%">
      <feTurbulence type="fractalNoise" baseFrequency="0.85" numOctaves="3" stitchTiles="stitch" result="n"/>
      <feColorMatrix in="n" type="saturate" values="0"/>
    </filter>
  </defs>
{body}
  <rect width="{W}" height="{H}" filter="url(#grain)" opacity="0.04"
        style="mix-blend-mode:overlay" pointer-events="none"/>
</svg>
</div>
"""

import pathlib

pathlib.Path(__file__).with_name("og.html").write_text(html)
print(f"wrote og.html: {len(SPECIMENS)} specimens, plate {PLATE_W:.0f}px at x={PX:.0f}")
