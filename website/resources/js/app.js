// Everything below is the docs site's own chrome. The registry components carry
// their own inline scripts, so none of this is needed for them to work.

// Copy buttons: [data-copy] holds the text; the label swaps via data-copied.
document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-copy]');
    if (!button) return;

    navigator.clipboard.writeText(button.dataset.copy);
    button.dataset.copied = 'true';
    setTimeout(() => delete button.dataset.copied, 1500);
});

// Copy Page: [data-copy-url] fetches the page's Markdown twin and copies that,
// so the button ships the whole page instead of one snippet.
document.addEventListener('click', async (event) => {
    const button = event.target.closest('[data-copy-url]');
    if (!button) return;

    try {
        const response = await fetch(button.dataset.copyUrl);
        if (!response.ok) throw new Error(response.status);
        await navigator.clipboard.writeText(await response.text());
        button.dataset.copied = 'true';
        setTimeout(() => delete button.dataset.copied, 1500);
    } catch {
        // Clipboard or network refused: open the Markdown so the page is
        // still reachable by hand rather than failing silently.
        window.open(button.dataset.copyUrl, '_blank', 'noopener');
    }
});

// Tab strips: [data-site-tabs] wraps [data-site-tab="key"] buttons and [data-site-panel="key"].
document.addEventListener('click', (event) => {
    const tab = event.target.closest('[data-site-tab]');
    if (!tab) return;

    const root = tab.closest('[data-site-tabs]');
    root.querySelectorAll('[data-site-tab]').forEach((el) => {
        el.setAttribute('aria-selected', String(el === tab));
    });
    root.querySelectorAll('[data-site-panel]').forEach((panel) => {
        panel.classList.toggle('hidden', panel.dataset.sitePanel !== tab.dataset.siteTab);
    });
});

// Left/Right arrows move between tabs, as the ARIA tabs pattern expects.
document.addEventListener('keydown', (event) => {
    if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
    const tab = event.target.closest('[data-site-tab]');
    if (!tab) return;

    const tabs = [...tab.closest('[role=tablist]').querySelectorAll('[data-site-tab]')];
    const step = event.key === 'ArrowRight' ? 1 : -1;
    const next = tabs[(tabs.indexOf(tab) + step + tabs.length) % tabs.length];
    next.focus();
    next.click();
});

// Dark-mode switch in the header.
document.addEventListener('click', (event) => {
    if (!event.target.closest('[data-theme-toggle]')) return;
    document.documentElement.classList.toggle('dark');
});

// Block previews render an iframe at a desktop viewport, then scale it down so
// the block's desktop layout still fits the narrower content column. Blocks
// vary wildly in height (a navbar is 64px, an app shell is a full screen), so
// the frame is measured from its own content rather than given a fixed height.
const fitPreview = (box) => {
    const width = Number(box.dataset.previewWidth || 1280);
    const min = Number(box.dataset.previewMinHeight || 200);
    const max = Number(box.dataset.previewMaxHeight || 800);
    const frame = box.querySelector('iframe');
    const scale = box.clientWidth ? Math.min(1, box.clientWidth / width) : 1;

    let height = max;
    try {
        const body = frame.contentDocument && frame.contentDocument.body;
        // A sticky navbar leaves an empty body scrollHeight, so take the
        // furthest bottom edge of the block's own top-level children.
        if (body) {
            const content = [...body.children].reduce(
                (bottom, el) => Math.max(bottom, el.getBoundingClientRect().bottom),
                0,
            );
            if (content) height = Math.min(max, Math.max(min, Math.ceil(content) + 48));
        }
    } catch {
        // Cross-origin frame: fall back to the max height.
    }

    frame.style.width = `${width}px`;
    frame.style.height = `${height}px`;
    frame.style.transform = `scale(${scale})`;
    frame.style.transformOrigin = 'top left';
    box.style.height = `${height * scale}px`;
};

const fitPreviews = () => document.querySelectorAll('[data-preview]').forEach(fitPreview);

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-preview] iframe').forEach((frame) => {
        frame.addEventListener('load', () => fitPreview(frame.closest('[data-preview]')));
    });
    fitPreviews();
});
window.addEventListener('resize', fitPreviews);
