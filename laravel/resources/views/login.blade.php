@extends('layout')
@section('body')
<main class="auth">
<form class="box" action="/masuk" method="post">
@csrf
<div data-logo></div>
<h1>Masuk ke Arsiva</h1>
<p>Ruang arsip digital Dinas Pemda · Kelompok 7</p>
@if($errors->any())<p class="error">{{$errors->first()}}</p>@endif
<input name="mode" type="hidden" value="masuk">
<label hidden>Nama lengkap<input disabled required name="name" maxlength="80" autocomplete="name"></label>
<label>Email<input type="email" name="email" required placeholder="nama@kantor.id" autocomplete="email"></label>
<label>Kata sandi<input name="password" required type="password" autocomplete="current-password" placeholder="Minimal 10 karakter"></label>
<label hidden>Kode undangan<input disabled required name="invite" type="password" autocomplete="off"></label>
<button class="primary">Masuk</button>
<button class="switch" type="button">Belum punya akun? Daftar</button>
</form></main>
<script>
const form=document.querySelector('form')
form.querySelector('.switch').onclick=()=>{
const reg=form.mode.value==='masuk'
form.mode.value=reg?'daftar':'masuk'
for(const key of ['name','invite']){
const el=form.elements.namedItem(key);el.disabled=!reg;el.parentElement.hidden=!reg}
form.querySelector('h1').textContent=reg?'Buat akun':'Masuk ke Arsiva'
form.password.autocomplete=reg?'new-password':'current-password'
form.querySelector('.primary').textContent=reg?'Daftar':'Masuk'
form.querySelector('.switch').textContent=reg?'Sudah punya akun? Masuk':'Belum punya akun? Daftar'
}
</script>
@endsection
