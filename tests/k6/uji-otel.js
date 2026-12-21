import http from "k6/http";
import { check, sleep } from "k6";
import { Trend } from "k6/metrics";

const katalog = new Trend("katalog_ms", true);
export const options = { vus: 20, duration: "1m" };
export default function () {
  const rute = Math.random() < 0.2 ? "/lambat" : "/";
  const r = http.get(__ENV.URL + rute);
  if (rute === "/") katalog.add(r.timings.duration);
  check(r, { "status 200": (x) => x.status === 200 });
  sleep(1);
}
