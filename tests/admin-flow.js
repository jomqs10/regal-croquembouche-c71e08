const { chromium } = require("playwright");

const baseUrl = process.env.PORTFOLIO_BASE_URL || "http://127.0.0.1:8088";
const edgePath = process.env.EDGE_EXE || "C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe";
const password = process.env.PORTFOLIO_ADMIN_PASSWORD || "portfolio-admin-2026";
const testTitle = "Teste UX Temporario";

async function readHomeState(page) {
  await page.goto(`${baseUrl}/index.php`, { waitUntil: "domcontentloaded", timeout: 30000 });

  return page.evaluate((title) => ({
    hasTestProject: document.body.innerText.includes(title),
    cards: document.querySelectorAll(".project-card").length,
    overflow: document.documentElement.scrollWidth > window.innerWidth,
    title: document.title,
  }), testTitle);
}

async function login(page) {
  await page.goto(`${baseUrl}/admin.php`, { waitUntil: "domcontentloaded", timeout: 30000 });

  if (await page.locator("input[name='password']").count()) {
    await page.fill("input[name='password']", password);
    await page.click("button[type='submit']");
    await page.waitForLoadState("domcontentloaded");
  }
}

async function deleteTestProject(page) {
  await page.goto(`${baseUrl}/admin.php`, { waitUntil: "domcontentloaded", timeout: 30000 });

  const items = await page.locator(".admin-project-item").count();

  for (let index = 0; index < items; index += 1) {
    const item = page.locator(".admin-project-item").nth(index);
    const text = await item.innerText();

    if (text.includes(testTitle)) {
      page.once("dialog", (dialog) => dialog.accept());
      await item.locator("button[aria-label='Remover projeto']").click();
      await page.waitForLoadState("domcontentloaded");
      return true;
    }
  }

  return false;
}

(async () => {
  const browser = await chromium.launch({ headless: true, executablePath: edgePath });
  const page = await browser.newPage({ viewport: { width: 1440, height: 1100 } });

  await login(page);
  await deleteTestProject(page);

  const homeBefore = await readHomeState(page);

  await page.goto(`${baseUrl}/admin.php`, { waitUntil: "domcontentloaded", timeout: 30000 });
  await page.fill("input[name='title']", testTitle);
  await page.fill("input[name='category']", "Teste");
  await page.fill("textarea[name='summary']", "Projeto temporario para validar o cadastro no painel.");
  await page.fill("input[name='url']", "https://example.com");
  await page.click("button[type='submit']");
  await page.waitForLoadState("domcontentloaded");

  const homeAfterAdd = await readHomeState(page);

  await login(page);
  const deleted = await deleteTestProject(page);
  const homeAfterDelete = await readHomeState(page);

  await browser.close();

  console.log(JSON.stringify({
    homeBefore,
    homeAfterAdd,
    deleted,
    homeAfterDelete,
  }, null, 2));
})().catch((error) => {
  console.error(error);
  process.exit(1);
});
