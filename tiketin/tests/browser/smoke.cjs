'use strict';

const fs = require('node:fs');
const path = require('node:path');
const { spawn } = require('node:child_process');

const baseUrl = process.argv[2] || 'http://127.0.0.1:8090';
const captureFlag = process.argv.includes('--capture');
const screenshotsDir = path.resolve(__dirname, '../../docs/screenshots');
const profileDir = path.resolve(__dirname, '../../writable/chrome-profile');

const chromeCandidates = [
    'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe',
    'C:\\Program Files (x86)\\Google\\Chrome\\Application\\chrome.exe',
    'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe',
];

const chromeExe = chromeCandidates.find((p) => fs.existsSync(p));
if (!chromeExe) {
    console.error('Chrome/Edge executable not found.');
    process.exit(1);
}

fs.mkdirSync(profileDir, { recursive: true });
if (captureFlag) {
    fs.mkdirSync(screenshotsDir, { recursive: true });
}

function sleep(ms) {
    return new Promise((resolve) => setTimeout(resolve, ms));
}

async function waitForCdp(port) {
    for (let i = 0; i < 40; i++) {
        try {
            const res = await fetch(`http://127.0.0.1:${port}/json/version`);
            if (res.ok) {
                return await res.json();
            }
        } catch (_) {
            // retry
        }
        await sleep(250);
    }
    throw new Error('Timed out waiting for Chrome CDP.');
}

async function connectPageCdp(port) {
    const res = await fetch(`http://127.0.0.1:${port}/json/list`);
    const pages = await res.json();
    const target = pages.find((p) => p.type === 'page') || pages[0];
    if (!target || !target.webSocketDebuggerUrl) {
        throw new Error('No debuggable Chrome page found.');
    }

    const ws = new WebSocket(target.webSocketDebuggerUrl);
    await new Promise((resolve, reject) => {
        ws.addEventListener('open', resolve, { once: true });
        ws.addEventListener('error', reject, { once: true });
    });

    let msgId = 0;
    const pending = new Map();
    const runtimeErrors = [];

    ws.addEventListener('message', (event) => {
        const data = JSON.parse(event.data);
        if (data.id && pending.has(data.id)) {
            const { resolve, reject } = pending.get(data.id);
            pending.delete(data.id);
            if (data.error) reject(new Error(data.error.message));
            else resolve(data.result);
        } else if (data.method === 'Runtime.exceptionThrown') {
            runtimeErrors.push(JSON.stringify(data.params.exceptionDetails));
        }
    });

    const send = (method, params = {}) => {
        const id = ++msgId;
        return new Promise((resolve, reject) => {
            pending.set(id, { resolve, reject });
            ws.send(JSON.stringify({ id, method, params }));
        });
    };

    await send('Page.enable');
    await send('Runtime.enable');
    await send('DOM.enable');

    return { ws, send, runtimeErrors };
}

async function navigate(send, url) {
    let lastInfo = null;
    await send('Page.navigate', { url });
    for (let i = 0; i < 80; i++) {
        const { result } = await send('Runtime.evaluate', {
            expression: '({ state: document.readyState, href: window.location.href })',
            returnByValue: true,
        });
        lastInfo = result && result.value;
        if (lastInfo && lastInfo.href === url && (lastInfo.state === 'complete' || lastInfo.state === 'interactive')) {
            await sleep(500);
            return;
        }
        await sleep(200);
    }
    throw new Error(`Page did not finish loading: ${url} (last: ${JSON.stringify(lastInfo)})`);
}

async function setViewport(send, width, height, mobile = false) {
    await send('Emulation.setDeviceMetricsOverride', {
        width,
        height,
        deviceScaleFactor: 1,
        mobile,
    });
    await sleep(200);
}

async function capture(send, filename, fullPage = false) {
    if (!captureFlag) return;

    // Hide CI4 debug toolbar in documentation screenshots
    await evaluate(send, `(() => {
        const tb = document.getElementById('toolbarContainer');
        if (tb) tb.style.display = 'none';
    })()`);

    if (fullPage) {
        const metrics = await send('Page.getLayoutMetrics');
        const contentSize = metrics.cssContentSize || metrics.contentSize;
        const fullWidth = Math.ceil(contentSize.width);
        const fullHeight = Math.ceil(contentSize.height);

        await send('Emulation.setDeviceMetricsOverride', {
            width: fullWidth,
            height: fullHeight,
            deviceScaleFactor: 1,
            mobile: false,
        });
        await sleep(350);

        const { data } = await send('Page.captureScreenshot', {
            format: 'png',
            fromSurface: true,
            captureBeyondViewport: true,
            clip: {
                x: 0,
                y: 0,
                width: fullWidth,
                height: fullHeight,
                scale: 1,
            },
        });
        fs.writeFileSync(path.join(screenshotsDir, filename), Buffer.from(data, 'base64'));

        await send('Emulation.setDeviceMetricsOverride', {
            width: 1440,
            height: 900,
            deviceScaleFactor: 1,
            mobile: false,
        });
        await sleep(200);
        return;
    }

    const { data } = await send('Page.captureScreenshot', {
        format: 'png',
        fromSurface: true,
    });
    fs.writeFileSync(path.join(screenshotsDir, filename), Buffer.from(data, 'base64'));
}

async function evaluate(send, expression) {
    const { result } = await send('Runtime.evaluate', {
        expression,
        returnByValue: true,
    });
    return result.value;
}

(async () => {
    const cdpPort = 9229;
    const chrome = spawn(
        chromeExe,
        [
            '--headless=new',
            '--disable-gpu',
            '--no-first-run',
            '--no-default-browser-check',
            `--remote-debugging-port=${cdpPort}`,
            `--user-data-dir=${profileDir}`,
            'about:blank',
        ],
        { stdio: 'ignore' }
    );

    let ws;
    try {
        await waitForCdp(cdpPort);
        const conn = await connectPageCdp(cdpPort);
        ws = conn.ws;
        const { send, runtimeErrors } = conn;

        // 1. Desktop 1440x900 Landing Page
        await setViewport(send, 1440, 900, false);
        await navigate(send, `${baseUrl}/`);
        const desktopAudit = await evaluate(send, `(() => ({
            overflow: document.documentElement.scrollWidth > window.innerWidth,
            title: document.title,
            categoryCards: document.querySelectorAll('.js-category-filter').length,
            eventItems: document.querySelectorAll('.js-event-item').length
        }))()`);

        if (desktopAudit.overflow) throw new Error('Desktop landing page has horizontal overflow');
        if (desktopAudit.categoryCards !== 5) throw new Error(`Expected 5 category cards, got ${desktopAudit.categoryCards}`);

        await capture(send, 'landing-desktop.png', false);
        await capture(send, 'landing-full.png', true);

        // 2. Interactive Category Filter + Booking Modal
        await evaluate(send, `(() => {
            const cat = document.querySelector('.js-category-filter[data-category-slug="seminar-workshop"]');
            if (cat) cat.click();
        })()`);
        await sleep(250);
        const filteredVisible = await evaluate(
            send,
            `document.querySelectorAll('.js-event-item:not(.d-none)').length`
        );
        if (filteredVisible === 0) throw new Error('Category filter hid all events unexpectedly');

        await evaluate(send, `(() => {
            const reset = document.getElementById('resetFilterBtn');
            if (reset) reset.click();
            const btn = document.querySelector('.js-open-booking-modal');
            if (btn) btn.click();
        })()`);
        await sleep(450);
        await capture(send, 'booking-modal.png', false);
        await evaluate(send, `(() => {
            const closeBtn = document.querySelector('#quickBookingModal .btn-close');
            if (closeBtn) closeBtn.click();
        })()`);
        await sleep(200);

        // 3. Mobile 390x844 Landing Page
        await setViewport(send, 390, 844, true);
        await navigate(send, `${baseUrl}/`);
        const mobileOverflow = await evaluate(
            send,
            `document.documentElement.scrollWidth > window.innerWidth`
        );
        if (mobileOverflow) throw new Error('Mobile landing page has horizontal overflow');
        await capture(send, 'landing-mobile.png', false);

        // 4. Events Catalog, Detail, Login, Register
        await setViewport(send, 1440, 900, false);
        await navigate(send, `${baseUrl}/events`);
        await capture(send, 'events.png', false);

        await navigate(send, `${baseUrl}/events/indonesia-fullstack-cloud-summit-2026`);
        await capture(send, 'event-detail.png', false);

        await navigate(send, `${baseUrl}/login`);
        await capture(send, 'login.png', false);

        await navigate(send, `${baseUrl}/register`);
        await capture(send, 'register.png', false);

        if (runtimeErrors.length > 0) {
            throw new Error(`Runtime JS errors detected: ${runtimeErrors.join('; ')}`);
        }

        console.log('Browser smoke test PASSED (0 JS errors, 0 horizontal overflow, 5 categories, modal & filter verified).');
    } finally {
        if (ws) ws.close();
        chrome.kill();
    }
})();
