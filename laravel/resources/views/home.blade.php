@extends('layout')
@section('body')
<div id="shade"></div>
<aside>
<div data-logo></div>
<div class="space"><b>7</b><div>Kelompok 7<small>Dinas Pemda</small></div></div>
<nav id="nav"></nav>
<div class="label">FOLDER SAYA</div>
<nav id="folders"></nav>
<div class="storage"><div><i data-i="cloud"></i>Penyimpanan</div><progress max="100" value="0"></progress><small id="used"></small></div>
<form action="/keluar" method="post">@csrf<button class="user" title="Keluar dari akun" type="submit"><span class="avatar">{{mb_strtoupper(mb_substr(auth()->user()->name,0,1))}}</span><span>{{auth()->user()->name}}<small>{{auth()->user()->email}}</small></span><i data-i="logout"></i></button></form>
</aside>
<main class="workspace">
<header>
<button id="menu" class="icon" aria-label="Navigasi"><i data-i="menu"></i></button>
<div class="search"><i data-i="search"></i><input id="search" type="search" placeholder="Cari file atau folder..." aria-label="Cari file atau folder"><kbd>Ctrl K</kbd></div>
<div class="right"><button id="help" class="icon" aria-label="Bantuan"><i data-i="help"></i></button><button id="incoming" class="icon" aria-label="Kotak masuk"><i data-i="inbox"></i><em hidden></em></button><div class="avatar">{{mb_strtoupper(mb_substr(auth()->user()->name,0,1))}}</div></div>
</header>
<div class="inner">
<div class="title"><h1 id="heading">Arsip saya</h1><button class="primary" id="upload"><i data-i="upload"></i>Unggah file</button></div>
<section id="folderBlock"><h2>Folder</h2><div id="cards"></div></section>
<div class="toolbar"><h2 id="listTitle">File terbaru</h2><div class="tools"><button id="sort" title="Urutkan file"><i data-i="sort"></i><span>Terbaru</span></button><button id="rows" class="icon selected" aria-label="Tampilan daftar"><i data-i="rows"></i></button><button id="tiles" class="icon" aria-label="Tampilan kisi"><i data-i="grid"></i></button></div></div>
<section id="files" aria-live="polite">Memuat arsip…</section>
</div>
</main>
<dialog><div class="title"><h2></h2><button class="icon close" aria-label="Tutup"><i data-i="close"></i></button></div><div id="modal"></div><div role="alert" class="error"></div></dialog>
<div id="toast" role="status" hidden></div>
<div id="drop" hidden>Lepaskan file untuk mengunggah</div>
<script>const folders = {{Illuminate\Support\Js::from(App\Library::FOLDERS)}};</script>
<script src="/app.js" defer></script>
@endsection
