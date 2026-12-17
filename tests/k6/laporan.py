"""Susun tabel dan grafik dari empat keluaran asli k6, tanpa dependensi tambahan."""
import math
from pathlib import Path
import sys

folder = Path(sys.argv[1])
rows = []
for vu in [1, 25, 50, 100]:
    lines = (folder / f'{vu}.txt').read_text().replace(r'\n', '\n').splitlines()
    values = [s.strip() for s in next(s for s in lines if s.startswith(f'{vu} |')).split('|')]
    v, avg, p95, peak, rate, fail, count = map(float, values[:7])
    assert all(math.isfinite(x) and x >= 0 for x in (avg,p95,peak,rate,fail)) and count > 0
    rows.append((vu,avg,p95,peak,rate,fail,int(count),values[7]))
md = ['# P10 · Uji kinerja pencarian arsip', '',
      'M. Nur Ismoyo · 24161562022 · Kelompok 7', '',
      'Compose lokal, 50 arsip fiktif, GET /?q=Peta. Setiap pengguna menunggu 1 detik per iterasi. '
      'Target p95 < 1.500 ms, galat < 1% dan seluruh respons HTTP 200.', '',
      '|VU|Durasi (s)|Rerata ms|p95 ms|Maks ms|req/s|Galat %|Jumlah|Status|',
      '|---:|---:|---:|---:|---:|---:|---:|---:|---|']
for v,a,p,m,r,e,n,s in rows:
    md.append(f'|{v}|{30 if v==1 else 60}|{a:.3f}|{p:.3f}|{m:.3f}|{r:.3f}|{e:.4f}|{n}|{s}|')
md += ['', '![Grafik p95 dalam milidetik](p95.svg)', '', '## Pemeriksaan hasil', '']
for v,a,p,m,r,e,n,s in rows:
    md.append(f'- {v} VU menghasilkan {r:.2f} req/s. Perkiraan dengan jeda satu detik sebesar {v/(1+a/1000):.2f} req/s.')
a,b=rows[-2:]
md += ['',f'Dari 50 ke 100 VU, p95 berubah dari {a[2]:.3f} ke {b[2]:.3f} ms, throughput dari {a[4]:.2f} ke {b[4]:.2f} req/s dan galat dari {a[5]:.4f}% ke {b[5]:.4f}%. Pada 100 VU, maksimum {b[3]:.3f} ms dibanding p95 {b[2]:.3f} ms.']
out = Path('docs/kinerja')
out.mkdir(parents=True,exist_ok=True)
(out/'README.md').write_text('\n'.join(md)+'\n')
top=max(1,max(row[2] for row in rows)*1.25)
svg=['<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 760 368" font-family="sans-serif" fill="#17374c"><rect width="760" height="368" fill="white"/><text x="25" y="32" font-size="21" font-weight="bold">Pencarian arsip · p95 (ms)</text>']
for i in range(5):
    y=287-55*i
    svg.append(f'<path d="M72 {y}H710" stroke="#d3e2ea"/><text x="66" y="{y+5}" text-anchor="end" font-size="13">{top*i/4:.2f}</text>')
points=[(80+(row[0]-1)*6.23,287-row[2]/top*220) for row in rows]
svg.append('<polyline stroke="#087876" fill="none" stroke-width="3" points="'+' '.join(f'{x},{y}' for x,y in points)+'"/>')
for (x,y),row in zip(points,rows):
    svg.append(f'<circle cx="{x}" cy="{y}" r="5" fill="#087876"/><text x="{x}" y="{y-12}" text-anchor="middle">{row[2]:.2f}</text><text x="{x}" y="313" text-anchor="middle">{row[0]}</text>')
svg.append('<text x="390" y="349" text-anchor="middle">Pengguna virtual (VU)</text></svg>')
(out/'p95.svg').write_text(''.join(svg))
print('Buka docs/kinerja/README.md dalam Markdown Preview untuk melihat Tabel 3 dan grafik.')
