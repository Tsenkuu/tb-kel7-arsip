import http from 'k6/http';
import { check, sleep } from 'k6';
export const options = {
  vus: 1, duration: '30s',
  thresholds: {
    http_req_duration: ['p(95)<1500'],
    http_req_failed: ['rate<0.01'],
    checks: ['rate==1'],
  },
};
export default function () {
  const r = http.get('http://app:8080/?q=Peta', { redirects: 0 });
  check(r, { 'pencarian 200': x => x.status === 200 });
  sleep(1);
}
