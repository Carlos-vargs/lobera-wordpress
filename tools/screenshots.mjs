// Capturas del README desde el WordPress local.
// Uso: PLAYWRIGHT=/ruta/a/node_modules/@playwright/test/index.mjs node --env-file=.env tools/screenshots.mjs
const { chromium } = await import(process.env.PLAYWRIGHT ?? '@playwright/test');
const BASE = 'http://localhost:8088';
const OUT = 'docs/screenshots';
const browser = await chromium.launch();
const problems = [];

async function open(viewport, path) {
  const page = await browser.newPage({ viewport, reducedMotion: 'reduce' });
  page.on('pageerror', (e) => problems.push(`${path}: ${e.message}`));
  await page.goto(BASE + path, { waitUntil: 'networkidle' });
  await page.evaluate(async () => {
    document.documentElement.style.scrollBehavior = 'auto';
    const imgs = [...document.images];
    imgs.forEach((i) => (i.loading = 'eager'));
    await Promise.all(imgs.map((i) => i.decode().catch(() => {})));
    await document.fonts.ready;
  });
  return page;
}
const shot = (page, name, extra = {}) => page.screenshot({ path: `${OUT}/${name}.jpg`, quality: 78, type: 'jpeg', ...extra });
const desktop = { width: 1440, height: 900 };
const mobile = { width: 390, height: 844 };

for (const [name, path] of [['home', '/'], ['property', '/property/azurewave-villa/'], ['services', '/services/'], ['privacy', '/privacy/']]) {
  const page = await open(desktop, path);
  await shot(page, name);
  if (name === 'home') {
    await shot(page, 'home-full', { fullPage: true });
    for (const [file, selector] of [['nav-light', '.listings'], ['testimonials', '.clients']]) {
      await page.evaluate((s) => window.scrollTo(0, document.querySelector(s).offsetTop + 20), selector);
      await page.waitForTimeout(700);
      await page.hover('.nav__menu a >> nth=2');
      await page.waitForTimeout(700);
      await shot(page, file);
    }
  }
  await page.close();
}

const phone = await open(mobile, '/');
await shot(phone, 'mobile-home');
await phone.click('.nav__toggle');
await phone.waitForTimeout(400);
await shot(phone, 'mobile-menu');
await phone.close();
const detail = await open(mobile, '/property/azurewave-villa/');
await shot(detail, 'mobile-property');
await detail.close();

// Panel: el personalizador, con el usuario local del .env
const admin = await browser.newPage({ viewport: desktop });
await admin.goto(`${BASE}/wp-login.php`);
await admin.fill('#user_login', process.env.WP_ADMIN_USER);
await admin.fill('#user_pass', process.env.WP_ADMIN_PASSWORD);
await Promise.all([admin.waitForURL(/wp-admin/), admin.click('#wp-submit')]);
await admin.goto(`${BASE}/wp-admin/customize.php?autofocus[panel]=lobera`, { waitUntil: 'networkidle' });
await admin.waitForTimeout(2500);
await shot(admin, 'customizer');
await browser.close();
console.log(problems.join('\n') || 'sin errores de JavaScript');
