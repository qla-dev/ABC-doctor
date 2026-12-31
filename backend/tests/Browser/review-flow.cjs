// Requires Playwright with Chromium and a local Expo web export.
// From frontend, export with EXPO_PUBLIC_API_BACKEND=local and EXPO_NO_DOTENV=1:
// npx expo export --platform web --output-dir <temporary-directory>
// node ../backend/tests/Browser/review-flow.cjs <temporary-directory> [webkit]
const assert = require('node:assert/strict');
const { spawn } = require('node:child_process');
const { existsSync } = require('node:fs');
const path = require('node:path');
const { createInterface } = require('node:readline');
const { chromium, webkit } = require('playwright');

const root = path.resolve(process.argv[2]);
assert(existsSync(path.join(root, 'index.html')), 'Pass the Expo web export directory');
const cases = [
  { mode: 'quick' }, { mode: 'timer' },
  { mode: 'quick', embedded: true }, { mode: 'timer', embedded: true },
  { mode: 'expired' }, { mode: 'expired', embedded: true, empty: true },
  { mode: 'quick', delayed: true }, { mode: 'timer', embedded: true, fail: true },
];

async function main() {
  const engine = process.argv[3] === 'webkit' ? webkit : chromium;
  const browser = await engine.launch();
  const api = spawn('php', [path.join(__dirname, 'review-api.php')], {
    cwd: path.resolve(__dirname, '../..'),
    stdio: ['pipe', 'pipe', 'inherit'],
    env: {
      ...process.env, APP_ENV: 'testing', DB_CONNECTION: 'sqlite', DB_DATABASE: ':memory:',
      DB_URL: '', CACHE_STORE: 'array', SESSION_DRIVER: 'array', QUEUE_CONNECTION: 'sync',
      PRACTICE_EVALUATION_QUEUE: 'sync',
    },
  });
  const responses = createInterface({ input: api.stdout })[Symbol.asyncIterator]();
  try {
    const page = await browser.newPage({ locale: 'bs-BA', viewport: { width: 420, height: 860 } });
    page.setDefaultTimeout(20000);
    page.on('dialog', dialog => dialog.accept());
    await page.addInitScript(() => {
      sessionStorage.abc_doctor_token = 'synthetic';
      sessionStorage.abc_doctor_user = JSON.stringify({ id: 1, name: 'Tester', email: 'test@example.org' });
    });
    let scenario, finishes, reads;
    await page.route('**/*', async route => {
      const request = route.request();
      const url = new URL(request.url());
      if (url.origin === 'http://localhost:8082') {
        const file = path.resolve(root, '.' + decodeURIComponent(url.pathname));
        if (!file.startsWith(root + path.sep)) return route.abort();
        return route.fulfill({ path: existsSync(file) ? file : path.join(root, 'index.html') });
      }
      if (url.origin !== 'http://127.0.0.1:8000' || !url.pathname.startsWith('/api/')) return route.abort();
      const headers = {
        'access-control-allow-origin': '*', 'access-control-allow-methods': 'GET,POST,PUT,OPTIONS',
        'access-control-allow-headers': '*', 'content-type': 'application/json',
      };
      if (request.method() === 'OPTIONS') return route.fulfill({ status: 204, headers });
      const finishing = url.pathname.endsWith('/finish');
      if (finishing) finishes++;
      api.stdin.write(JSON.stringify({
        url: url.pathname + url.search, method: request.method(), body: request.postData(),
        fail: Boolean(finishing && scenario.fail && finishes === 1),
      }) + '\n');
      const response = JSON.parse((await responses.next()).value);
      if (/^\/api\/practice\/\d+$/.test(url.pathname) && ++reads === 1 && scenario.delayed) {
        const envelope = JSON.parse(response.body);
        envelope.data = { ...envelope.data, status: 'evaluating', report: null };
        response.body = JSON.stringify(envelope);
      }
      return route.fulfill({ ...response, headers });
    });

    const button = name => page.getByRole('button', { name, exact: typeof name === 'string' });
    const text = value => page.getByText(value, { exact: true });
    async function send(body) {
      await page.getByRole('textbox').fill(body);
      await button('Gotovo').click();
      await text(body).waitFor();
    }

    for (scenario of cases) {
      finishes = reads = 0;
      const timed = scenario.mode !== 'quick';
      await page.goto('http://localhost:8082/patient-simulator');
      await button(timed ? 'Počni konsultaciju, Timer' : 'Počni konsultaciju, Brzi početak').click();
      await page.waitForURL(/mark\?conversationId=/);
      const id = new URL(page.url()).searchParams.get('conversationId');
      let pill = timed ? button(/^Preostalo /) : button('Reviziraj');
      await pill.waitFor();
      assert.equal(await button(timed ? 'Reviziraj' : /^Preostalo /).count(), 0);
      if (scenario.mode === 'expired') {
        await page.evaluate(() => { const now = Date.now; Date.now = () => now() + 181_000; });
        pill = button('Vrijeme je isteklo');
        await pill.waitFor();
      }
      const question = 'Koliko dugo? ' + id;
      if (!scenario.empty) {
        await send(question);
        await text('Dobar dan, doktore.').waitFor();
      }
      if (scenario.embedded) {
        await send('Završi provjeru');
        await button('Završi i pregledaj').waitFor();
        assert.equal(finishes, 0);
        await button('Završi i pregledaj').click();
      } else {
        await pill.click();
        await button(timed ? 'Završi i pregledaj' : 'Reviziraj').last().click();
      }
      await page.waitForURL('**/review/' + id);
      assert.equal(finishes, 1);
      if (scenario.fail) await button('Ponovi evaluaciju').click();
      if (scenario.delayed) await text('Priprema povratnih informacija…').waitFor();
      const summary = scenario.empty ? page.getByText(/^No doctor dialogue/) : text('Reviewed: ' + question);
      await summary.waitFor();
      if (!scenario.empty) await text('100/100').waitFor();
      assert.equal(await page.evaluate(id => Object.keys(localStorage).some(k => k.endsWith('case-timer:' + id)), id), false);
      await page.goBack();
      await button('Prikaži pregled').waitFor();
      assert.equal(await button('Završi i pregledaj').count(), 0);
      await button('Prikaži pregled').click();
      await summary.waitFor();
      assert.equal(finishes, scenario.fail ? 2 : 1);
      console.log('PASS', scenario);
    }
  } finally {
    api.stdin.end();
    await browser.close();
  }
}

main().catch(error => { console.error(error); process.exitCode = 1; });
