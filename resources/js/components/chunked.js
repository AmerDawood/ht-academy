/*
 * رفع ملف كبير على قطع (فيديو الدرس لحد 1 جيجا). كل قطعة طلب صغير، فبيمشي حتى لو السيرفر حاطط حد صغير للرفع،
 * ولو انقطع النت بيستنى وبيكمّل من آخر قطعة وصلت بدل ما يبدأ من الأول.
 *   chunkUpload(file, { url, csrf, chunk, onProgress(loaded, total), signal }) => token
 * الـ token بينبعت مع فورم الدرس باسم upload. السيرفر: App\Support\Media\ChunkedUpload
 */
const MIN = 256 * 1024;
const sleep = (ms, signal) => new Promise((ok, no) => {
  const tm = setTimeout(ok, ms);
  signal?.addEventListener("abort", () => { clearTimeout(tm); no(new DOMException("aborted", "AbortError")); }, { once: true });
});
const newId = () => (crypto.randomUUID ? crypto.randomUUID() : Date.now().toString(36) + Math.random().toString(36).slice(2) + Math.random().toString(36).slice(2)).replace(/-/g, "");
const fail = (code, message = code) => Object.assign(new Error(message), { code });

/* طلب واحد بـ XHR عشان نعرف قديش انرفع من القطعة */
function send(url, body, csrf, signal, onUp) {
  return new Promise((ok, no) => {
    const x = new XMLHttpRequest();
    x.open("POST", url);
    x.withCredentials = true;
    x.setRequestHeader("Accept", "application/json");
    x.setRequestHeader("X-Requested-With", "XMLHttpRequest");
    if (csrf) x.setRequestHeader("X-CSRF-TOKEN", csrf);
    x.upload.onprogress = e => e.lengthComputable && onUp?.(e.loaded);
    x.onload = () => { let j = {}; try { j = JSON.parse(x.responseText || "{}"); } catch { /* رد مش JSON */ } ok({ status: x.status, j }); };
    x.onerror = () => ok(null);
    x.ontimeout = () => ok(null);
    x.onabort = () => no(new DOMException("aborted", "AbortError"));
    signal?.addEventListener("abort", () => x.abort(), { once: true });
    x.send(body);
  });
}

export async function chunkUpload(file, { url, csrf, chunk = 2 * 1048576, onProgress, signal } = {}) {
  const id = newId();
  let offset = 0, size = Math.max(MIN, chunk), tries = 0, jumps = 0;
  for (;;) {
    if (signal?.aborted) throw new DOMException("aborted", "AbortError");
    const end = Math.min(offset + size, file.size);
    const body = new FormData();
    body.append("id", id); body.append("offset", offset); body.append("size", file.size); body.append("name", file.name);
    body.append("chunk", file.slice(offset, end), "chunk");
    const base = offset;
    const r = await send(url, body, csrf, signal, n => onProgress?.(Math.min(file.size, base + n), file.size));

    if (r && r.status === 200) {
      tries = 0; offset = +r.j.received || end; onProgress?.(offset, file.size);
      if (r.j.done) return r.j.token;
      continue;
    }
    // السيرفر عنده جزء ثاني (رجعنا بعد انقطاع): بنكمّل من عنده
    if (r && r.status === 409 && r.j.received != null && ++jumps < 50) { offset = +r.j.received; continue; }
    // القطعة أكبر من حد السيرفر: بنصغّرها
    if (r && (r.status === 413 || (r.status === 422 && r.j.errors?.chunk)) && size > MIN) { size = Math.max(MIN, Math.floor(size / 2)); continue; }
    if (r && (r.status === 401 || r.status === 419)) throw fail("session");
    if (r && r.status === 422) throw fail("invalid", Object.values(r.j.errors || {})[0]?.[0] || r.j.message || "");
    if (r && r.status === 404) throw fail("lost");
    // انقطع النت أو السيرفر مشغول: بنستنى شوي وبنجرب كمان (لحد 8 مرات)
    if (++tries > 8) throw fail("network");
    await sleep(Math.min(20000, 1000 * 2 ** (tries - 1)), signal);
  }
}
