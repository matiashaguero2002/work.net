#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
perf_test.py
Latencia secuencial (30 repeticiones por endpoint) y carga concurrente
(10 y 25 usuarios) para Work.net.

Genera:
  - resultados_rendimiento_worknet.csv  (delimitador ';')
  - resultados_rendimiento_worknet.json (latencia + carga; conserva otras claves)

Uso:
  python perf_test.py
  python perf_test.py --base-url http://127.0.0.1:8000 --reps 30
  python perf_test.py --reps 2 --load 2:4        # prueba rápida

Requisitos: requests. La aplicación debe estar corriendo (php artisan serve).
"""
import argparse
import csv
import json
import math
import os
import re
import sys
import time
from concurrent.futures import ThreadPoolExecutor
from datetime import datetime

import requests

# Cuentas de demostración creadas por los seeders (README del proyecto)
ACCOUNTS = {
    "admin": ("admin@test.com", "admin123"),
    "candidato": ("candidato@test.com", "candidato123"),
    "empleador": ("empresa@test.com", "empresa123"),
}

# Endpoints medidos (equivalentes a la Tabla 20 del TFG)
ENDPOINTS = [
    ("Login (público)", "GET", "/login", "público"),
    ("Mapa de ofertas (público)", "GET", "/mapa", "público"),
    ("Panel admin", "GET", "/admin", "admin"),
    ("Admin - Usuarios", "GET", "/admin/usuarios", "admin"),
    ("Admin - Ofertas", "GET", "/admin/ofertas", "admin"),
    ("Admin - Detalle oferta", "GET", "/admin/ofertas/{id_oferta}", "admin"),
    ("Admin - Reportes", "GET", "/admin/reportes", "admin"),
    ("Candidato - Dashboard", "GET", "/candidato/dashboard", "candidato"),
    ("Candidato - Postulaciones", "GET", "/candidato/postulaciones", "candidato"),
    ("Candidato - Guardadas", "GET", "/candidato/guardadas", "candidato"),
    ("Candidato - Notificaciones", "GET", "/notificaciones", "candidato"),
    ("Candidato - Entrevistas", "GET", "/entrevistas", "candidato"),
    ("Empleador - Dashboard", "GET", "/empleador/dashboard", "empleador"),
    ("Empleador - Ofertas", "GET", "/empleador/ofertas", "empleador"),
    ("Empleador - Postulantes", "GET", "/empleador/postulantes", "empleador"),
    ("Empleador - Entrevistas", "GET", "/empleador/entrevistas", "empleador"),
    ("POST /login (sesión nueva)", "POST", "/login", "público"),
]


def p95(values):
    """Percentil 95 con interpolación por rango más cercano."""
    if not values:
        return None
    ordered = sorted(values)
    idx = max(0, math.ceil(0.95 * len(ordered)) - 1)
    return ordered[idx]


def stats(values):
    if not values:
        return {"n": 0, "avg_ms": None, "p50_ms": None, "p95_ms": None, "max_ms": None}
    ordered = sorted(values)
    return {
        "n": len(values),
        "avg_ms": round(sum(values) / len(values), 2),
        "p50_ms": round(ordered[len(ordered) // 2], 2),
        "p95_ms": round(p95(values), 2),
        "max_ms": round(ordered[-1], 2),
    }


def csrf_token(html):
    m = re.search(r'name="_token"\s+value="([^"]+)"', html)
    if not m:
        m = re.search(r'value="([^"]+)"\s+name="_token"', html)
    return m.group(1) if m else None


def login(base_url, email, password, timeout=30):
    """Crea una sesión autenticada y devuelve (session, ok, detalle)."""
    session = requests.Session()
    try:
        r = session.get(base_url + "/login", timeout=timeout)
        token = csrf_token(r.text)
        if not token:
            return session, False, "no se encontró el token CSRF"
        r = session.post(
            base_url + "/login",
            data={"email": email, "password": password, "_token": token},
            timeout=timeout,
            allow_redirects=True,
        )
        ok = r.status_code == 200 and "/login" not in r.url
        return session, ok, r.url
    except Exception as exc:  # noqa: BLE001
        return session, False, repr(exc)


def measure(session, method, url, timeout=60):
    """Mide una petición. Devuelve (ms, status, bytes, error)."""
    start = time.perf_counter()
    try:
        if method == "GET":
            r = session.get(url, timeout=timeout, allow_redirects=False)
        else:
            r = session.post(url, timeout=timeout, allow_redirects=False)
        elapsed = (time.perf_counter() - start) * 1000
        error = r.status_code >= 400
        return elapsed, r.status_code, len(r.content), error
    except Exception as exc:  # noqa: BLE001
        elapsed = (time.perf_counter() - start) * 1000
        return elapsed, None, 0, True


def latency_test(base_url, reps, timeout):
    sessions = {}
    rows = []
    omissions = []

    for role in ("admin", "candidato", "empleador"):
        email, password = ACCOUNTS[role]
        session, ok, detail = login(base_url, email, password, timeout)
        sessions[role] = session if ok else None
        print(f"[login {role}] {'OK' if ok else 'FALLÓ'} -> {detail}")

    # ID real de una oferta para el detalle del admin
    offer_id = 2
    if sessions.get("admin"):
        try:
            r = sessions["admin"].get(base_url + "/admin/ofertas", timeout=timeout)
            m = re.search(r"/admin/ofertas/(\d+)", r.text)
            if m:
                offer_id = int(m.group(1))
        except Exception:  # noqa: BLE001
            pass
    print(f"[admin] id de oferta usado en el detalle: {offer_id}")

    for name, method, route, role in ENDPOINTS:
        path = route.format(id_oferta=offer_id)
        url = base_url + path
        if method == "POST":
            # Sesión nueva en cada repetición: se mide solo el POST.
            samples, statuses, sizes, errors = [], [], [], 0
            for _ in range(reps):
                s = requests.Session()
                try:
                    r = s.get(base_url + "/login", timeout=timeout)
                    token = csrf_token(r.text)
                except Exception:  # noqa: BLE001
                    token = None
                if not token:
                    errors += 1
                    continue
                start = time.perf_counter()
                try:
                    r = s.post(url, data={"email": ACCOUNTS["candidato"][0],
                                         "password": ACCOUNTS["candidato"][1],
                                         "_token": token},
                               timeout=timeout, allow_redirects=False)
                    samples.append((time.perf_counter() - start) * 1000)
                    statuses.append(r.status_code)
                    sizes.append(len(r.content))
                    if r.status_code >= 400:
                        errors += 1
                except Exception:  # noqa: BLE001
                    errors += 1
            row = {"endpoint": name, "metodo": method, "ruta": path, "rol": role,
                   "errores": errors, "bytes_promedio": round(sum(sizes) / len(sizes), 1) if sizes else 0,
                   "status_ultimo": statuses[-1] if statuses else None}
            row.update(stats(samples))
            rows.append(row)
            print(f"  {name:<32} n={row['n']:<3} avg={row['avg_ms']} ms  p95={row['p95_ms']} ms")
            continue

        session = sessions.get(role) if role != "público" else requests.Session()
        if session is None:
            omissions.append({"endpoint": name, "motivo": "login fallido para el rol " + role})
            print(f"  {name:<32} OMITIDO (login {role} falló)")
            continue

        # calentamiento (no se cuenta)
        measure(session, method, url, timeout)

        samples, statuses, sizes, errors = [], [], [], 0
        for _ in range(reps):
            ms, status, nbytes, error = measure(session, method, url, timeout)
            samples.append(ms)
            statuses.append(status)
            sizes.append(nbytes)
            if error:
                errors += 1

        row = {"endpoint": name, "metodo": method, "ruta": path, "rol": role,
               "errores": errors, "bytes_promedio": round(sum(sizes) / len(sizes), 1) if sizes else 0,
               "status_ultimo": statuses[-1] if statuses else None}
        row.update(stats(samples))
        rows.append(row)
        print(f"  {name:<32} n={row['n']:<3} avg={row['avg_ms']} ms  p95={row['p95_ms']} ms  err={errors}")

    return rows, omissions


def load_test(base_url, scenarios, timeout):
    results = []
    for users, total in scenarios:
        url = base_url + "/mapa"
        # calentamiento
        for _ in range(2):
            try:
                requests.get(url, timeout=timeout)
            except Exception:  # noqa: BLE001
                pass

        latencies, errors = [], 0

        def one():
            start = time.perf_counter()
            try:
                r = requests.get(url, timeout=timeout)
                ms = (time.perf_counter() - start) * 1000
                return ms, r.status_code >= 400
            except Exception:  # noqa: BLE001
                return (time.perf_counter() - start) * 1000, True

        start = time.perf_counter()
        with ThreadPoolExecutor(max_workers=users) as pool:
            futures = [pool.submit(one) for _ in range(total)]
            for fut in futures:
                ms, error = fut.result()
                latencies.append(ms)
                if error:
                    errors += 1
        duration = time.perf_counter() - start

        st = stats(latencies)
        row = {
            "usuarios_concurrentes": users,
            "requests": total,
            "duracion_s": round(duration, 2),
            "throughput_req_s": round(total / duration, 2) if duration else None,
            "avg_ms": st["avg_ms"],
            "p95_ms": st["p95_ms"],
            "max_ms": st["max_ms"],
            "errores": errors,
            "tasa_error_pct": round(errors * 100 / total, 2) if total else None,
            "endpoint": "/mapa",
        }
        results.append(row)
        print(f"  carga {users:>2} usuarios / {total:>3} req: {row['duracion_s']} s, "
              f"{row['throughput_req_s']} req/s, avg={row['avg_ms']} ms, p95={row['p95_ms']} ms, err={errors}")
    return results


def merge_json(path, payload):
    data = {}
    if os.path.exists(path):
        try:
            with open(path, encoding="utf-8") as fh:
                data = json.load(fh)
        except Exception:  # noqa: BLE001
            data = {}
    data.update(payload)
    with open(path, "w", encoding="utf-8") as fh:
        json.dump(data, fh, ensure_ascii=False, indent=2)


def main():
    parser = argparse.ArgumentParser(description="Latencia y carga de Work.net")
    parser.add_argument("--base-url", default="http://127.0.0.1:8000")
    parser.add_argument("--reps", type=int, default=30, help="repeticiones por endpoint (default 30)")
    parser.add_argument("--load", default="10:60,25:100",
                        help="escenarios de carga usuarios:requests separados por coma (default 10:60,25:100)")
    parser.add_argument("--timeout", type=int, default=60)
    parser.add_argument("--outdir", default=os.path.dirname(os.path.abspath(__file__)))
    args = parser.parse_args()

    scenarios = []
    for chunk in args.load.split(","):
        users, total = chunk.split(":")
        scenarios.append((int(users), int(total)))

    print(f"Work.net | {args.base_url} | {args.reps} repeticiones | {datetime.now().isoformat(timespec='seconds')}")
    print("\n== Latencia secuencial ==")
    rows, omissions = latency_test(args.base_url, args.reps, args.timeout)

    print("\n== Carga concurrente ==")
    load_rows = load_test(args.base_url, scenarios, args.timeout)

    server_header = ""
    try:
        server_header = requests.get(args.base_url + "/login", timeout=args.timeout).headers.get("Server", "")
    except Exception:  # noqa: BLE001
        pass

    meta = {
        "fecha": datetime.now().isoformat(timespec="seconds"),
        "base_url": args.base_url,
        "repeticiones": args.reps,
        "escenarios_carga": [{"usuarios": u, "requests": r} for u, r in scenarios],
        "server_header": server_header,
        "python": sys.version.split()[0],
        "nota": "Mediciones en caliente sobre php artisan serve (servidor monohilo en Windows).",
    }

    # CSV de latencia
    csv_path = os.path.join(args.outdir, "resultados_rendimiento_worknet.csv")
    with open(csv_path, "w", newline="", encoding="utf-8") as fh:
        writer = csv.writer(fh, delimiter=";", lineterminator="\n")
        writer.writerow(["endpoint", "metodo", "ruta", "rol", "n", "avg_ms", "p50_ms", "p95_ms",
                         "max_ms", "errores", "bytes_promedio", "status_ultimo"])
        for row in rows:
            writer.writerow([row.get(k, "") for k in
                             ("endpoint", "metodo", "ruta", "rol", "n", "avg_ms", "p50_ms", "p95_ms",
                              "max_ms", "errores", "bytes_promedio", "status_ultimo")])

    json_path = os.path.join(args.outdir, "resultados_rendimiento_worknet.json")
    merge_json(json_path, {"meta": meta, "latencia": rows, "carga": load_rows, "omitidos": omissions})

    print(f"\nGenerado: {csv_path}")
    print(f"Generado: {json_path}")


if __name__ == "__main__":
    main()
