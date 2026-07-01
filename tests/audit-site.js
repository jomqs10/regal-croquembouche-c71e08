const { chromium } = require("playwright");

const edge = "C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe";
const baseUrl = process.env.PORTFOLIO_BASE_URL || "http://127.0.0.1:8088";
const pages = ["index.php", "projetos.php", "sobre.php", "processo.php", "contato.php", "projeto.php?id=holistica"];
const sizes = [
  { name: "desktop", width: 1440, height: 1000, isMobile: false },
  { name: "mobile", width: 390, height: 844, isMobile: true },
  { name: "small", width: 360, height: 780, isMobile: true },
];

async function auditPage(context, viewportName, pagePath) {
  const page = await context.newPage();
  const consoleErrors = [];

  page.on("console", (message) => {
    if (["error", "warning"].includes(message.type())) {
      consoleErrors.push(message.text());
    }
  });

  await page.goto(`${baseUrl}/${pagePath}${pagePath.includes("?") ? "&" : "?"}audit=${Date.now()}`, {
    waitUntil: "networkidle",
  });

  const data = await page.evaluate(() => {
    const isVisible = (element) => {
      const rect = element.getBoundingClientRect();
      const style = getComputedStyle(element);
      return style.display !== "none" && style.visibility !== "hidden" && rect.width > 0 && rect.height > 0;
    };

    const smallTargets = [...document.querySelectorAll("a,button,input,select,textarea")]
      .filter(isVisible)
      .filter((element) => {
        const rect = element.getBoundingClientRect();
        return rect.width < 40 || rect.height < 40;
      })
      .map((element) => ({
        text: (element.textContent || element.getAttribute("aria-label") || element.getAttribute("name") || "")
          .replace(/\s+/g, " ")
          .trim(),
        rect: element.getBoundingClientRect().toJSON(),
      }));

    const ids = [...document.querySelectorAll("[id]")].map((element) => element.id);

    return {
      overflow: document.body.scrollWidth > window.innerWidth + 1,
      brokenImages: [...document.images].filter((image) => image.complete && image.naturalWidth === 0).length,
      imagesWithoutAlt: [...document.images].filter((image) => !image.hasAttribute("alt")).length,
      hashLinks: document.querySelectorAll('a[href="#"]').length,
      duplicateIds: [...new Set(ids.filter((id, index) => ids.indexOf(id) !== index))],
      smallTargets,
    };
  });

  await page.close();

  return {
    viewport: viewportName,
    page: pagePath,
    consoleErrors,
    ...data,
  };
}

async function auditModal(browser) {
  const page = await browser.newPage({ viewport: { width: 390, height: 844 }, isMobile: true });
  await page.goto(`${baseUrl}/projetos.php?modal=${Date.now()}`, { waitUntil: "networkidle" });
  await page.locator(".project-card .project-hit").first().click({ force: true });
  await page.waitForURL(/projeto\.php\?id=/);
  const projectUrl = page.url();

  await page.locator("[data-viewer-open]").first().click({ force: true });
  await page.waitForSelector("[data-project-viewer]:not([hidden])");
  await page.waitForTimeout(200);

  const modal = await page.evaluate(() => {
    const stage = document.querySelector(".project-viewer-stage");
    const image = document.querySelector(".project-viewer-stage img");

    return {
      projectUrl: window.location.href,
      visible: !document.querySelector("[data-project-viewer]").hidden,
      title: document.querySelector("#project-viewer-title").textContent.trim(),
      stageWidth: stage.clientWidth,
      imageWidth: Math.round(image.getBoundingClientRect().width),
      headerTop: Math.round(document.querySelector(".project-viewer-header").getBoundingClientRect().top),
      overflow: document.body.scrollWidth > window.innerWidth + 1,
    };
  });

  await page.close();
  return {
    navigatedToProject: /projeto\.php\?id=/.test(projectUrl),
    ...modal,
  };
}

(async () => {
  const browser = await chromium.launch({ executablePath: edge, headless: true });
  const results = [];

  for (const size of sizes) {
    const context = await browser.newContext({
      viewport: { width: size.width, height: size.height },
      isMobile: size.isMobile,
    });

    for (const pagePath of pages) {
      results.push(await auditPage(context, size.name, pagePath));
    }

    await context.close();
  }

  const modal = await auditModal(browser);
  await browser.close();

  const problems = results.filter(
    (result) =>
      result.consoleErrors.length ||
      result.overflow ||
      result.brokenImages ||
      result.imagesWithoutAlt ||
      result.hashLinks ||
      result.duplicateIds.length ||
      result.smallTargets.length,
  );

  console.log(
    JSON.stringify(
      {
        checked: results.length,
        problemCount: problems.length,
        problems: problems.map((problem) => ({
          ...problem,
          smallTargets: problem.smallTargets.slice(0, 4),
        })),
        modal,
      },
      null,
      2,
    ),
  );
})();
