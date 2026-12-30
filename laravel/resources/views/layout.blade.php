<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{csrf_token()}}">
<title>Arsiva · Arsip Digital Dinas Pemda</title>
<link rel="stylesheet" href="/style.css">
</head>
<body>
<template id="logo"><div class="brand"><svg viewBox="0 0 40 40"><rect width="40" height="40" rx="11" fill="#ffda44"/><path fill="#181923" d="M6 30 15 10h7l-9 20zm10 0 9-20h3l6 20h-7l-2-8-3 8z"/></svg>arsiva</div></template>
@yield('body')
<script>document.querySelectorAll('[data-logo]').forEach(el=>el.append(document.querySelector('#logo').content.cloneNode(true)))</script>
</body></html>
