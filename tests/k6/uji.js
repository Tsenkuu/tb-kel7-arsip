import http from 'k6/http';
import { check, sleep } from 'k6';

export const options = {
  vus: 1,
  duration: '30s',
  summaryTrendStats: ['avg', 'p(95)', 'max'],
  thresholds: {
    http_req_duration: ['p(95)<1500'],
    http_req_failed: ['rate<0.01'],
    checks: ['rate==1'],
  },
};

export default function () {
  const response = http.get('http://app:8080/?q=Peta', { redirects: 0 });
  check(response, { 'pencarian arsip HTTP 200': r => r.status === 200 });
  sleep(1);
}

export function handleSummary(data) {
  const m = data.metrics;
  const t = m.http_req_duration.values;
  const failed = m.http_req_failed.values.rate;
  const ok = t['p(95)'] < 1500 && failed < 0.01 && m.checks.values.rate === 1;
  const stat = [
    __ENV.TINGKAT || m.vus_max.values.max, t.avg.toFixed(3),
    t['p(95)'].toFixed(3), t.max.toFixed(3), m.http_reqs.values.rate.toFixed(3),
    (failed * 100).toFixed(4), m.http_reqs.values.count, ok ? 'Lulus' : 'Belum'
  ];
  return { stdout: [
    'P10 | GET /?q=Peta | ' + (data.state.testRunDurationMs / 1000).toFixed(1) + ' s',
    'VU | avg_ms | p95_ms | max_ms | req/s | error_% | requests | THRESHOLDS',
    stat.join(' | '), ''
  ].join('\\n') };
}
