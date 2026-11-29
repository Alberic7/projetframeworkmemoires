import * as pdfjsLib from 'pdfjs-dist';
import workerUrl from 'pdfjs-dist/build/pdf.worker.min.mjs?url';

pdfjsLib.GlobalWorkerOptions.workerSrc = workerUrl;

const viewer = document.getElementById('pdf-viewer');
const canvas = document.getElementById('pdf-canvas');
const ctx = canvas.getContext('2d');
const pageEl = document.getElementById('pdf-page');
const totalEl = document.getElementById('pdf-total');
const erreurEl = document.getElementById('pdf-erreur');

let pdfDoc = null;
let pageNum = 1;
let scale = 1.3;
let rendering = false;
let pending = null;

async function render(num) {
    rendering = true;
    const page = await pdfDoc.getPage(num);
    const viewport = page.getViewport({ scale });
    canvas.width = viewport.width;
    canvas.height = viewport.height;
    await page.render({ canvasContext: ctx, viewport }).promise;
    rendering = false;
    pageEl.textContent = num;

    if (pending !== null) {
        const next = pending;
        pending = null;
        render(next);
    }
}

function queue(num) {
    if (rendering) {
        pending = num;
    } else {
        render(num);
    }
}

document.getElementById('pdf-prev').addEventListener('click', () => {
    if (pageNum > 1) queue(--pageNum);
});
document.getElementById('pdf-next').addEventListener('click', () => {
    if (pageNum < pdfDoc.numPages) queue(++pageNum);
});
document.getElementById('pdf-zoom-in').addEventListener('click', () => {
    scale = Math.min(scale + 0.2, 3);
    queue(pageNum);
});
document.getElementById('pdf-zoom-out').addEventListener('click', () => {
    scale = Math.max(scale - 0.2, 0.6);
    queue(pageNum);
});

pdfjsLib.getDocument({ url: viewer.dataset.url, withCredentials: true }).promise
    .then((doc) => {
        pdfDoc = doc;
        totalEl.textContent = doc.numPages;
        render(pageNum);
    })
    .catch(() => erreurEl.classList.remove('hidden'));