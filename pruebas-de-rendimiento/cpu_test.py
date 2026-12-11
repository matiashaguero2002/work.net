#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
cpu_test.py
Medición de CPU real (psutil.cpu_times) del servidor PHP de Work.net y
tamaño de las respuestas por ruta.

Genera:
  - resultados_cpu_worknet.json

Uso:
  python cpu_test.py
  python cpu_test.py --requests 100
  python cpu_test.py --requests 5          # prueba rápida

Requisitos: requests y psutil. La aplicación debe estar corriendo.
"""
import argparse
import json
import os
import sys
import time
from datetime import datetime

import psutil
import requests

ACCOUNTS = {
    "admin": ("admin@test.com", "admin123"),
    "candidato": ("candidato@test.com", "candidato123"),
    "empleador": ("empresa@test.com", "empresa123"),
}

RUTAS = [
    ("/login", "público"),
    ("/mapa", "público"),
    ("/admin", "admin"),
    ("/admin/usuarios", "admin"),
    ("/admin/ofertas", "admin"),
    ("/admin/reportes", "admin"),
    ("/candidato/dashboard", "candidato"),
    ("/candidato/postulaciones", "candidato"),
    ("/candidato/guardadas", "candidato"),
    ("/notificaciones", "candidato"),
    ("/entrevistas", "candidato"),
    ("/empleador/dashboard", "empleador"),
    ("/empleador/ofertas", "empleador"),
    ("/empleador/postulantes", "empleador"),
    ("/empleador/entrevistas", "empleador"),
]


def csrf_token(html):
    import re
    m = re.search(r'name="_token"\s+value="([^"]+)"', html)
    if not m:
        m = re.search(r'value="([^"]+)"\s+name="_token"', html)
    return m.group(1) if m else None


def login(base_url, email, password, timeout):
    s = requests.Session()
    r = s.get(base_url + "/login", timeout=timeout)
    token = csrf_token(r.text)
    if token:
        s.post(base_url + "/login",
               data={"email": email, "password": password, "_token": token},
               timeout=timeout, allow_redirects=True)
    return s


def php_server_processes():
    procs = []
    for proc in psutil.process_iter(["pid", "name", "cmdline"]):
        try:
            name = (proc.info["name"] or "").lower()
            cmd = " ".join(proc.info["cmdline"] or []).lower()
            if "php" in name and ("artisan" in cmd or "server.php" in cmd or " -s " in cmd or "php -s" in cmd):
                procs.append(proc)
        except (psutil.NoSuchProcess, psutil.AccessDenied):
            continue
    return procs


def cpu_snapshot(procs):
    user = system = 0.0
    for proc in procs:
        try:
            times = proc.cpu_times()
            user += times.user
            system += times.system
        except (psutil.NoSuchProcess, psutil.AccessDenied):
            continue
    return user, system


def rss_mb(procs):
    total = 0
    for proc in procs:
        try:
            total += proc.memory_info().rss
        except (psutil.NoSuchProcess, psutil.AccessDenied):
            continue
    return round(total / (1024 * 1024), 1)


def main():
    parser = argparse.ArgumentParser(description="CPU y tamaños de respuesta de Work.net")
    parser.add_argument("--base-url", default="http://127.0.0.1:8000")
    parser.add_argument("--requests", type=int, default=100, help="peticiones a /mapa para medir CPU (default 100)")
    parser.add_argument("--timeout", type=int, default=60)
    parser.add_argument("--outdir", default=os.path.dirname(os.path.abspath(__file__)))
    args = parser.parse_args()

    procs = php_server_processes()
    print("Procesos PHP del servidor:", [(p.pid, p.name()) for p in procs])

    # ---- CPU durante N peticiones a /mapa ----
    session = requests.Session()
    cpu_result = {
        "peticiones": args.requests,
        "endpoint": "/mapa",
        "procesos_php": [p.pid for p in procs],
    }
    if procs:
        u0, s0 = cpu_snapshot(procs)
        start = time.perf_counter()
        errors = 0
        for _ in range(args.requests):
            try:
                r = session.get(args.base_url + "/mapa", timeout=args.timeout)
                if r.status_code >= 400:
                    errors += 1
            except Exception:  # noqa: BLE001
                errors += 1
        wall = time.perf_counter() - start
        u1, s1 = cpu_snapshot(procs)
        du, ds = u1 - u0, s1 - s0
        cpu_result.update({
            "wall_s": round(wall, 3),
            "cpu_user_s": round(du, 3),
            "cpu_system_s": round(ds, 3),
            "cpu_total_s": round(du + ds, 3),
            "cpu_pct": round((du + ds) / wall * 100, 2) if wall else None,
            "errores": errors,
            "rss_mb": rss_mb(procs),
            "nota": "psutil.cpu_times() sumado sobre los procesos PHP del servidor; porcentaje relativo a un núcleo.",
        })
        print(cpu_result)
    else:
        cpu_result["nota"] = "No se encontraron procesos PHP del servidor; no se pudo medir CPU."
        print(cpu_result["nota"])

    # ---- Tamaño de respuestas por ruta ----
    sessions = {}
    for role, (email, password) in ACCOUNTS.items():
        try:
            sessions[role] = login(args.base_url, email, password, args.timeout)
        except Exception:  # noqa: BLE001
            sessions[role] = None

    sizes = []
    for route, role in RUTAS:
        s = sessions.get(role) if role != "público" else requests.Session()
        if s is None:
            sizes.append({"ruta": route, "rol": role, "status": None, "bytes": None,
                          "motivo": "login fallido"})
            continue
        try:
            r = s.get(args.base_url + route, timeout=args.timeout, allow_redirects=False)
            sizes.append({"ruta": route, "rol": role, "status": r.status_code, "bytes": len(r.content)})
        except Exception as exc:  # noqa: BLE001
            sizes.append({"ruta": route, "rol": role, "status": None, "bytes": None, "motivo": repr(exc)})

    payload = {
        "meta": {
            "fecha": datetime.now().isoformat(timespec="seconds"),
            "base_url": args.base_url,
            "python": sys.version.split()[0],
            "psutil": psutil.__version__,
        },
        "cpu": cpu_result,
        "tamanos_respuesta": sizes,
    }

    out = os.path.join(args.outdir, "resultados_cpu_worknet.json")
    with open(out, "w", encoding="utf-8") as fh:
        json.dump(payload, fh, ensure_ascii=False, indent=2)
    print(f"\nGenerado: {out}")


if __name__ == "__main__":
    main()
