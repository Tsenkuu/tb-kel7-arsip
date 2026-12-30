"use strict";
const $ = (s) => document.querySelector(s),
  esc = (t) =>
    String(t).replace(
      /[&<>"']/g,
      (c) =>
        ({
          "&": "&amp;",
          "<": "&lt;",
          ">": "&gt;",
          '"': "&quot;",
          "'": "&#39;",
        })[c],
    );
const icons = {
  home: "M3 10 12 3l9 7v10H3z M9 20v-7h6v7",
  star: "m12 2 3 6.6 7 1-5.1 5 1.2 7-6.1-3.4-6.1 3.4 1.2-7-5.1-5 7-1z",
  inbox: "M3 14 6 4h12l3 10v6H3z M3 14h5l2 3h4l2-3h5",
  send: "M21 3 3 10l8 3 3 8z M11 13 21 3",
  trash: "M3 6h18M9 6V3h6v3M6 6l1 15h10l1-15M10 10v7m4-7v7",
  folder:
    "M2 6a2 2 0 0 1 2-2h6l3 3h7a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2z",
  cloud: "M7 19a5 5 0 0 1-1-10 7 7 0 0 1 13 2 4 4 0 0 1-1 8z",
  logout: "M10 3H4v18h6m6-13 4 4-4 4M9 12h11",
  menu: "M3 6h18M3 12h18M3 18h18",
  search: "M18 10a7.5 7.5 0 1 1-15 0 7.5 7.5 0 1 1 15 0ZM16 16l5 5",
  help: "M22 12a10 10 0 1 1-20 0 10 10 0 1 1 20 0ZM9 9a3 3 0 1 1 5 2.2Q12 12 12 14m0 3v.1",
  upload: "M12 16V3m-5 5 5-5 5 5M4 14v6h16v-6",
  download: "M12 3v13m-5-5 5 5 5-5M4 17v4h16v-4",
  rows: "M8 6h13M8 12h13M8 18h13M3 6h.5M3 12h.5M3 18h.5",
  grid: "M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z",
  sort: "M7 4v16l-4-4m14 4V4l4 4",
  close: "M6 6l12 12M18 6 6 18",
  arrow: "M5 12h14m-6-6 6 6-6 6",
  more: "M5 12h.1M12 12h.1M19 12h.1",
  back: "M4 4v6h6M4 10a8 8 0 1 1 1 7",
  share:
    "M9 12l6-4m-6 5 6 4M9 12a3 3 0 1 1-6 0 3 3 0 1 1 6 0M21 6a3 3 0 1 1-6 0 3 3 0 1 1 6 0M21 18a3 3 0 1 1-6 0 3 3 0 1 1 6 0",
};
const icon = (n, c = "none") =>
  `<svg aria-hidden="true" viewBox="0 0 24 24" stroke="currentColor" fill="${c}" stroke-width="${n === "more" ? 3.5 : 1.75}" stroke-linecap="round" stroke-linejoin="round"><path d="${icons[n]}"/></svg>`;
document
  .querySelectorAll("[data-i]")
  .forEach((i) => (i.innerHTML = icon(i.dataset.i)));
const colors = [
  ["#fff8de", "#ffce47", "#e8a320"],
  ["#eaf1ff", "#82afff", "#477edf"],
  ["#eafaf3", "#68d5ad", "#29a778"],
  ["#f2ecff", "#b49aff", "#8461e3"],
];
function art(i) {
  const [bg, fill, shade] = colors[i];
  return `<div class="art" style="--bg:${bg}"><svg aria-hidden="true" viewBox="0 0 140 110">
 <defs><linearGradient id="g${i}" x2=".2" y2="1"><stop stop-color="white" stop-opacity=".33"/><stop offset="1" stop-color="white" stop-opacity="0"/></linearGradient></defs>
 <g transform="rotate(-6 70 55)"><path d="M17 26Q17 19 24 19H53L63 29H116Q123 29 123 36V87Q123 94 115 94H25Q17 94 17 86Z" fill="${shade}"/>
 <rect x="29" y="26" width="75" height="54" rx="4" fill="#ffffff" transform="rotate(-5 29 26)"/>
 <g transform="rotate(10 68 43)"><rect x="40" y="16" width="72" height="60" rx="5" fill="#fff" stroke="#ebebef"/>
 <path d="M48 25h18M48 32h48M48 39h36" stroke="#dadde9" stroke-width="3" stroke-linecap="round"/></g>
 <path id="front${i}" d="M17 42Q16 37 23 37H60L70 43H123Q130 43 129 50L124 88Q123 96 115 96H25Q17 96 17 88Z" fill="${fill}"/>
 <path d="M17 42Q16 37 23 37H60L70 43H123Q130 43 129 50L124 88Q123 96 115 96H25Q17 96 17 88Z" fill="url(#g${i})"/>
 <path d="M29 81h21" stroke="#fff" opacity=".85" stroke-width="4" stroke-linecap="round"/></g></svg></div>`;
}
function fileIcon(name) {
  const ext = name.split(".").pop().toUpperCase(),
    color =
      {
        PDF: "#ed554d",
        XLSX: "#14a776",
        XLS: "#14a776",
        CSV: "#14a776",
        JPG: "#9454ed",
        JPEG: "#9454ed",
        PNG: "#9454ed",
        PPTX: "#f28d36",
      }[ext] || "#4084ec";
  return `<svg class="filetype" viewBox="0 0 36 41"><path d="M5 5Q5 1 9 1H23L34 12V36Q34 40 30 40H9Q5 40 5 36Z" fill="${color}" opacity=".14"/><path d="M23 1V9Q23 12 26 12H34" fill="${color}" opacity=".6"/><rect x="1" y="18" width="31" height="15" rx="3" fill="${color}"/><text x="16.5" y="28.5" text-anchor="middle" font-family="Arial" font-size="9" font-weight="700" fill="white">${esc(ext.slice(0, 4))}</text></svg>`;
}
const nav = [
  ["home", "Arsip saya"],
  ["inbox", "Diterima"],
  ["send", "Dibagikan"],
  ["star", "Berbintang"],
  ["trash", "Sampah"],
];
const dialog = $("dialog"),
  modal = $("#modal"),
  search = $("#search");
let files = [],
  view = "home",
  folder = "",
  grid = false,
  order = 0,
  timer;
function notice(s) {
  const t = $("#toast");
  t.textContent = s;
  t.hidden = false;
  clearTimeout(timer);
  timer = setTimeout(() => (t.hidden = true), 3400);
}
function show(title, html) {
  dialog.querySelector("h2").textContent = title;
  modal.innerHTML = html;
  $(".error").textContent = "";
  if (!dialog.open) dialog.showModal();
}
function error(e) {
  if (dialog.open) $(".error").textContent = e.message;
  else notice(e.message);
}
async function api(path, data) {
  const headers = {
    Accept: "application/json",
    "X-CSRF-TOKEN": $("meta[name=csrf-token]").content,
  };
  let body = data;
  if (data && !(data instanceof FormData)) {
    headers["Content-Type"] = "application/json";
    body = JSON.stringify(data);
  }
  const res = await fetch(path, {
    headers,
    body,
    method: data ? "POST" : "GET",
  });
  if ([401, 419].includes(res.status)) {
    location.href = "/masuk";
    throw Error("Sesi berakhir.");
  }
  if (res.status === 413) throw Error("File terlalu besar.");
  if (!res.ok) {
    const e = await res.json().catch(() => ({}));
    throw Error(
      res.status >= 500
        ? "Server bermasalah. Coba lagi."
        : e.message || "Permintaan gagal.",
    );
  }
  return res.json();
}
function size(n) {
  return n >= 1048576
    ? (n / 1048576).toFixed(1) + " MB"
    : n >= 1024
      ? Math.ceil(n / 1024) + " KB"
      : n + " B";
}
async function load() {
  const data = await api("/arsip");
  files = data.files;
  const used = files
    .filter((f) => f.mine)
    .reduce((s, f) => s + Number(f.bytes), 0);
  $("progress").value = (100 * used) / data.capacity;
  $("#used").textContent = size(used) + " dari 500 MB terpakai";
  render();
}
function navigate(v, f = "") {
  view = v;
  folder = f;
  search.value = "";
  document.body.classList.remove("open");
  render();
}
function control(op, label, i, cls = "") {
  return `<button title="${label}" aria-label="${label}" class="icon ${cls}" data-op="${op}">${icon(i)}</button>`;
}
function render() {
  const query = search.value.toLowerCase().trim(),
    mine = files.filter((f) => f.mine && !f.deleted_at),
    incoming = files.filter((f) => !f.mine);
  $("#nav").innerHTML = nav
    .map(
      ([n, title]) =>
        `<button data-page="${n}" class="${!folder && n === view ? "active" : ""}">${icon(n)}${title}${n === "inbox" && incoming.length ? "<small>" + incoming.length + "</small>" : ""}</button>`,
    )
    .join("");
  $("#incoming em").hidden = !incoming.length;
  $("#folders").innerHTML = folders
    .map(
      (f, i) =>
        `<button class="${folder === f ? "active" : ""}" data-folder="${i}">${icon("folder", colors[i][1])}${esc(f)}</button>`,
    )
    .join("");
  $("#heading").textContent = folder || nav.find((n) => n[0] === view)[1];
  $("#folderBlock").hidden = view !== "home" || !!folder || !!query;
  $("#cards").innerHTML = folders
    .map(
      (f, i) =>
        `<button class="card" data-folder="${i}">${art(i)}<div class="caption"><div>${esc(f)}<small>${mine.filter((x) => x.folder === f).length} file</small></div><i>${icon("arrow")}</i></div></button>`,
    )
    .join("");
  let data = {
    home: mine,
    star: mine.filter((f) => f.starred),
    send: mine.filter((f) => f.shared || f.recipients.length),
    inbox: incoming,
    trash: files.filter((f) => f.deleted_at),
  }[view];
  data = data.filter(
    (f) =>
      (!folder || f.folder === folder) &&
      [f.name, f.folder, f.author].join(" ").toLowerCase().includes(query),
  );
  data.sort((a, b) =>
    order === 0
      ? Date.parse((b.sent_at || b.created_at).replace(" ", "T")) -
          Date.parse((a.sent_at || a.created_at).replace(" ", "T")) ||
        b.id - a.id
      : order === 1
        ? a.name.localeCompare(b.name)
        : b.bytes - a.bytes,
  );
  $("#listTitle").textContent = query
    ? "Hasil pencarian"
    : view === "home" && !folder && order === 0
      ? "File terbaru"
      : "File (" + data.length + ")";
  $("#files").className = grid ? "grid" : "";
  $("#files").innerHTML = data.length
    ? `<div class="row head"><span>Nama file</span><span>${view === "inbox" ? "Pengirim" : "Folder"}</span><span>${view === "inbox" ? "Diterima" : "Diunggah"}</span><span>Ukuran</span><span></span></div>` +
      data
        .map((f) => {
          const date = new Date(
            (f.sent_at || f.created_at).replace(" ", "T") + "Z",
          ).toLocaleDateString("id-ID", {
            day: "numeric",
            month: "short",
            year: "numeric",
            timeZone: "Asia/Jakarta",
          });
          return `<div class="row" data-id="${f.id}"><button class="filename" data-op="more" title="${esc(f.name)}">${fileIcon(f.name)}<span>${esc(f.name)}</span></button>
 <span class="tag nowrap"><b class="dot" style="--tone:${colors[folders.indexOf(f.folder)][1]}"></b>${esc(f.mine ? f.folder : f.author)}</span><span>${date}</span><span>${size(f.bytes)}</span>
 <div class="actions">${f.deleted_at ? control("restore", "Pulihkan", "back") : f.mine ? control("star", f.starred ? "Lepas bintang" : "Beri bintang", "star", f.starred ? "star" : "") + control("share", "Bagikan", "share") : `<a class="icon" href="/unduh/${f.id}" aria-label="Unduh">${icon("download")}</a>`}${control("more", "Pilihan file", "more")}</div></div>`;
        })
        .join("")
    : `<div class="empty">${icon(query ? "search" : "folder")}<h2>${query ? "File tidak ditemukan" : "Belum ada file"}</h2><p>${query ? "Coba kata kunci lain." : view === "home" ? "Seret file ke sini atau pilih Unggah file." : { inbox: "File dari anggota lain akan muncul di sini.", star: "Klik bintang di samping file untuk menyimpannya di sini.", trash: "File yang kamu hapus akan muncul di sini.", send: "File yang kamu bagikan akan muncul di sini." }[view]}</p></div>`;
}
const options = (selected) =>
  folders
    .map(
      (f) => `<option ${f === selected ? "selected" : ""}>${esc(f)}</option>`,
    )
    .join("");
function upload(initial = []) {
  let chosen = Array.from(initial);
  show(
    "Unggah file",
    `<form><label class="picker">${icon("upload")}Pilih file dari perangkat<input type="file" multiple accept=".pdf,.jpg,.jpeg,.png,.csv,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt"></label><p id="chosen"></p><small>PDF, Office, JPG, PNG, TXT, CSV · 5 file, maks. 10 MB per file</small><label>Simpan di<select>${options(folder || folders[0])}</select></label><button class="primary">Unggah</button></form>`,
  );
  function update() {
    $("#chosen").textContent = chosen
      .map((f) => f.name + " (" + size(f.size) + ")")
      .join(", ");
  }
  update();
  modal.querySelector("input").onchange = (e) => {
    chosen = Array.from(e.target.files);
    update();
  };
  modal.querySelector("form").onsubmit = async (e) => {
    e.preventDefault();
    if (
      !chosen.length ||
      chosen.length > 5 ||
      chosen.some((f) => f.size > 10485760)
    )
      return error(Error("Pilih 1–5 file, masing-masing maksimal 10 MB."));
    const body = new FormData(),
      dest = modal.querySelector("select").value;
    chosen.forEach((f) => body.append("files[]", f));
    body.append("folder", dest);
    const btn = e.submitter;
    btn.disabled = true;
    btn.textContent = "Mengunggah…";
    try {
      const r = await api("/unggah", body);
      dialog.close();
      navigate("home", folder ? dest : "");
      await load();
      notice(r.count + " file berhasil diunggah");
    } catch (e) {
      error(e);
    } finally {
      btn.disabled = false;
      btn.textContent = "Unggah";
    }
  };
}
const choice = (op, name, i) =>
  `<button class="choice ${["trash", "destroy"].includes(op) ? "danger" : ""}" data-op="${op}">${icon(i)}${name}</button>`;
async function act(id, op, extra = {}) {
  const f = files.find((x) => x.id === id);
  if (!f) return;
  const file = `<p>${esc(f.name)} · ${size(f.bytes)}</p>`;
  if (op === "more")
    return show(
      "Pilihan file",
      `<div data-id="${id}">${file}${f.deleted_at ? choice("restore", "Pulihkan", "back") + choice("destroy", "Hapus permanen", "trash") : `<a href="/unduh/${id}" class="choice">${icon("download")}Unduh</a>` + (f.mine ? choice("share", "Bagikan", "share") + choice("move", "Pindah folder", "folder") + choice("trash", "Pindahkan ke sampah", "trash") : "")}</div>`,
    );
  if (op === "share") return share(f);
  if (op === "move" && !extra.folder) {
    show(
      "Pindah folder",
      file +
        `<select>${options(f.folder)}</select><button class="primary">Pindahkan</button>`,
    );
    modal.querySelector("button").onclick = () =>
      act(id, "move", { folder: modal.querySelector("select").value }).catch(
        error,
      );
    return;
  }
  if (
    ["destroy", "trash", "link"].includes(op) &&
    !(op === "link" && !f.shared) &&
    !confirm(
      {
        destroy: "Hapus permanen? File tidak bisa dipulihkan.",
        trash: "Pindahkan ke sampah? Semua akses berbagi akan dicabut.",
        link: "Ganti tautan aktif? Tautan lama akan berhenti berfungsi.",
      }[op],
    )
  )
    return;
  const result = await api("/arsip/" + id, { action: op, ...extra });
  await load();
  if (op === "link")
    return share(
      files.find((x) => x.id === id),
      location.origin + result.path,
    );
  if (["revoke", "remove", "send"].includes(op))
    return share(
      files.find((x) => x.id === id),
      "",
      op === "send" ? "File sudah masuk ke kotak penerima." : "Akses dicabut.",
    );
  if (op !== "star") {
    dialog.close();
    notice(
      {
        trash: "Dipindahkan ke sampah",
        restore: "File dipulihkan",
        move: "Folder diperbarui",
        destroy: "File dihapus permanen",
      }[op],
    );
  }
}
function share(f, url = "", msg = "") {
  show(
    "Bagikan file",
    `<p>${esc(f.name)}</p><form><label>Kirim ke kotak masuk anggota<input required type="email" placeholder="Email anggota terdaftar"></label><button class="primary">${icon("send")} Kirim file</button></form><p role="status">${msg}</p>` +
      f.recipients
        .map(
          (r, i) =>
            `<div class="title"><small>${esc(r.email)}</small><button class="link" data-remove="${i}">Cabut</button></div>`,
        )
        .join("") +
      `<div class="line"><b>Tautan unduhan</b><p>Siapa pun yang memiliki tautan bisa mengunduh selama 24 jam.</p>${url ? `<input aria-label="Tautan" class="copy" readonly value="${esc(url)}"><button id="copy" class="link">Salin tautan</button>` : `<button class="link" id="make">${f.shared ? "Ganti tautan aktif" : "Buat tautan"}</button>`}${f.shared ? '<button id="revoke" class="choice danger">Cabut tautan</button>' : ""}</div>`,
  );
  const doIt = (op, extra) => act(f.id, op, extra).catch(error);
  modal.querySelector("form").onsubmit = (e) => {
    e.preventDefault();
    doIt("send", { email: e.target.querySelector("input").value });
  };
  modal
    .querySelectorAll("[data-remove]")
    .forEach(
      (el) =>
        (el.onclick = () =>
          doIt("remove", { email: f.recipients[el.dataset.remove].email })),
    );
  if ($("#make")) $("#make").onclick = () => doIt("link");
  if ($("#revoke")) $("#revoke").onclick = () => doIt("revoke");
  if ($("#copy"))
    $("#copy").onclick = async () => {
      try {
        await navigator.clipboard.writeText(url);
        $("#copy").textContent = "Tersalin";
      } catch {
        $(".copy").select();
        $("#copy").textContent = "Tekan Ctrl+C untuk menyalin";
      }
    };
}
document.addEventListener("click", (e) => {
  const b = e.target.closest("button");
  if (!b) return;
  if (b.dataset.page) navigate(b.dataset.page);
  if (b.dataset.folder) navigate("home", folders[b.dataset.folder]);
  if (b.dataset.op)
    act(Number(b.closest("[data-id]").dataset.id), b.dataset.op).catch(error);
});
$("#menu").onclick = $("#shade").onclick = () =>
  document.body.classList.toggle("open");
$(".close").onclick = () => dialog.close();
$("#upload").onclick = () => upload();
$("#help").onclick = () =>
  show(
    "Bantuan",
    `<p>Gunakan Unggah file atau seret dokumen ke halaman. Pilih folder lalu klik Unggah.</p><p>Klik ikon bagikan untuk mengirim file ke akun terdaftar. Penerima dapat mengunduhnya melalui menu Diterima. Untuk orang di luar tim, kirim tautan unduhan.</p><p>Cabut akses lewat menu Dibagikan. Menghapus file akan mencabut tautan dan akses anggota.</p>`,
  );
$("#incoming").onclick = () => {
  navigate("inbox");
  load().catch(error);
};
$("#sort").onclick = () => {
  order = (order + 1) % 3;
  $("#sort span").textContent = ["Terbaru", "Nama A–Z", "Terbesar"][order];
  render();
};
for (const name of ["rows", "tiles"])
  $("#" + name).onclick = () => {
    grid = name === "tiles";
    $("#rows").classList.toggle("selected", !grid);
    $("#tiles").classList.toggle("selected", grid);
    render();
  };
search.oninput = render;
document.addEventListener("keydown", (e) => {
  if (!dialog.open && (e.ctrlKey || e.metaKey) && e.key.toLowerCase() === "k") {
    e.preventDefault();
    search.focus();
  }
});
document.ondragover = (e) => {
  e.preventDefault();
  if (!dialog.open) $("#drop").hidden = false;
};
document.ondragleave = (e) => {
  if (!e.relatedTarget) $("#drop").hidden = true;
};
document.ondrop = (e) => {
  e.preventDefault();
  $("#drop").hidden = true;
  if (!dialog.open && e.dataTransfer.files.length) upload(e.dataTransfer.files);
};
window.onfocus = () => {
  if (!dialog.open) load().catch(error);
};
load().catch(error);
