"""Genera la marca de Lobera (cabeza de lobo) y la imagen para compartir."""
from PIL import Image, ImageDraw, ImageFont, ImageOps
OUT = 'theme/lobera/assets/img/'
NAVY, GOLD = '#17213d', '#c9af7d'
HEAD = [(12, 8), (23, 19), (32, 17), (41, 19), (52, 8), (53, 27), (58, 38), (45, 43), (32, 57), (19, 43), (6, 38), (11, 27)]
DARK = [[(18, 31), (28, 34), (24, 37)], [(46, 31), (36, 34), (40, 37)], [(27, 47), (37, 47), (32, 52)]]

def mark(size):
    k = size * 4 / 64
    img = Image.new('RGBA', (size * 4, size * 4), (0, 0, 0, 0))
    d = ImageDraw.Draw(img)
    d.rounded_rectangle((0, 0, size * 4 - 1, size * 4 - 1), radius=14 * k, fill=NAVY)
    for points, color in [(HEAD, GOLD)] + [(p, NAVY) for p in DARK]:
        d.polygon([(x * k, y * k) for x, y in points], fill=color)
    return img.resize((size, size), Image.LANCZOS)

pts = lambda p: ' '.join(f'{x},{y}' for x, y in p)
open(OUT + 'icon.svg', 'w').write(
    f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><rect width="64" height="64" rx="14" fill="{NAVY}"/>'
    f'<polygon points="{pts(HEAD)}" fill="{GOLD}"/>' + ''.join(f'<polygon points="{pts(p)}" fill="{NAVY}"/>' for p in DARK) + '</svg>')
mark(32).save(OUT + 'icon-32.png')
mark(180).save(OUT + 'icon-180.png')
mark(512).save(OUT + 'icon-512.png')

og = ImageOps.fit(Image.open(OUT + 'hero.jpg').convert('RGB'), (1200, 630))
shade = Image.linear_gradient('L').rotate(90).resize((1200, 630))  # oscuro a la izquierda
og = Image.composite(Image.new('RGB', og.size, '#0a1022'), og, shade.point(lambda v: int(v * .8)))
badge = mark(96)
og.paste(badge, (80, 150), badge)
d = ImageDraw.Draw(og)
F = '/usr/share/fonts/truetype/dejavu/DejaVuSans%s.ttf'
d.text((196, 198), 'LOBERA', font=ImageFont.truetype(F % '-Bold', 56), fill='white', anchor='lm')
d.multiline_text((80, 300), 'Find Your Dream\nHome With Ease', font=ImageFont.truetype(F % '-Bold', 66), fill='white', spacing=18)
d.text((80, 510), 'Real estate · Listings and services', font=ImageFont.truetype(F % '', 28), fill=GOLD)
og.save(OUT + 'og.jpg', quality=86)
