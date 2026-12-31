"""Recorta las fotos de design/full.jpg. Coordenadas: capturas a 1440px (x, y de página + 48/80)."""
import cv2, numpy as np
src = cv2.imread('design/full.jpg')
OUT = 'theme/lobera/assets/img/'
P = lambda x, y: (round((x + 32) * 1.5), round(y * 1.5))

def crop(name, x0, y0, x1, y1, clean=None):
    (a, b), (c, d) = P(x0, y0), P(x1, y1)
    img = src[b:d, a:c].copy()
    if clean:
        mask = np.zeros(img.shape[:2], np.uint8)
        gray = cv2.cvtColor(img, cv2.COLOR_BGR2GRAY)
        bg = cv2.medianBlur(gray, 121)
        for kind, bx0, by0, bx1, by1 in clean:
            (p, q), (r, s) = P(bx0, by0), P(bx1, by1)
            p, r, q, s = p - a, r - a, q - b, s - b
            if kind == 'glyph':  # solo los trazos claros
                mask[q:s, p:r] |= ((gray[q:s, p:r].astype(int) - bg[q:s, p:r]) > 18).astype(np.uint8) * 255
            else:                # la forma completa (píldora redondeada)
                rad = min((s - q) // 2, 36)
                cv2.rectangle(mask, (p + rad, q), (r - rad, s), 255, -1)
                cv2.rectangle(mask, (p, q + rad), (r, s - rad), 255, -1)
                for cx in (p + rad, r - rad):
                    for cy in (q + rad, s - rad):
                        cv2.circle(mask, (cx, cy), rad, 255, -1)
        mask = cv2.dilate(mask, np.ones((11, 11), np.uint8))
        img = cv2.inpaint(img, mask, 7, cv2.INPAINT_TELEA)
    cv2.imwrite(OUT + name + '.jpg', img, [cv2.IMWRITE_JPEG_QUALITY, 84, cv2.IMWRITE_JPEG_PROGRESSIVE, 1])

crop('hero', 68, 100, 1468, 959, [
    ('glyph', 88, 128, 262, 168), ('shape', 551, 121, 985, 175), ('shape', 1300, 121, 1452, 175),
    ('glyph', 124, 276, 712, 432), ('glyph', 122, 448, 604, 502), ('shape', 124, 544, 372, 604),
    ('shape', 124, 847, 348, 904), ('shape', 1011, 733, 1411, 902)])
crop('cta', 128, 6191, 1408, 6720, [
    ('glyph', 515, 6320, 1024, 6432), ('glyph', 548, 6442, 990, 6492), ('shape', 646, 6531, 891, 6591)])
crop('card', 1021, 743, 1221, 892)
crop('about', 128, 1099, 671, 1664)
for i, x in enumerate((128, 563, 997)):
    crop(f'property-{i+1}', x, 1998, x + 411, 2427)
    crop(f'property-{i+4}', x, 2584, x + 411, 3013)
crop('service-1', 152, 3478, 390, 3668)
crop('service-2', 148, 3725, 386, 3915)
crop('service-3', 148, 3976, 386, 4166)
crop('service-4', 148, 4227, 386, 4417)
crop('avatar-1', 160, 5060, 208, 5108)
crop('avatar-2', 812, 4977, 860, 5025)
crop('avatar-3', 1247, 4977, 1295, 5025)
crop('faq', 128, 5301, 726, 6031)
crop('footer', 1146, 6841, 1408, 7156)

# La zona bajo la tarjeta del hero queda borrosa al inpintar; en otros anchos se ve. Se clona roca real.
hero = cv2.imread(OUT + 'hero.jpg')
patch = hero[915:1245, 720:1380].copy()
patch = cv2.flip(patch, 1)
mask = np.zeros(patch.shape[:2], np.uint8)
cv2.ellipse(mask, (330, 165), (322, 158), 0, 0, 360, 255, -1)
hero = cv2.seamlessClone(patch, hero, mask, (1715, 1078), cv2.NORMAL_CLONE)
cv2.imwrite(OUT + 'hero.jpg', hero, [cv2.IMWRITE_JPEG_QUALITY, 84, cv2.IMWRITE_JPEG_PROGRESSIVE, 1])

# A sangre completa se verían las esquinas blancas del diseño: se rellenan.
h, w = hero.shape[:2]
r = 90
corners = np.zeros((h, w), np.uint8)
for x0, y0 in ((0, 0), (w - r, 0), (0, h - r), (w - r, h - r)):
    cx, cy = (r if x0 == 0 else w - r - 1), (r if y0 == 0 else h - r - 1)
    yy, xx = np.ogrid[y0:y0 + r, x0:x0 + r]
    corners[y0:y0 + r, x0:x0 + r] = (((xx - cx) ** 2 + (yy - cy) ** 2) > (r - 8) ** 2) * 255
hero = cv2.inpaint(hero, corners, 9, cv2.INPAINT_TELEA)
cv2.imwrite(OUT + 'hero.jpg', hero, [cv2.IMWRITE_JPEG_QUALITY, 84, cv2.IMWRITE_JPEG_PROGRESSIVE, 1])
