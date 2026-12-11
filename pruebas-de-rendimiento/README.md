# Pruebas de rendimiento

Scripts y resultados de la corrida del 11/12/2026 sobre PHP 8.5.13, PostgreSQL 18.6 y `php artisan serve` (servidor monohilo en Windows).

- `perf_test.py`: latencia secuencial (30 repeticiones por endpoint) y carga concurrente (10 y 25 usuarios).
- `db_bench.php`: benchmark de consultas PostgreSQL con Query Builder y Eloquent (20 repeticiones).
- `cpu_test.py`: CPU real con `psutil.cpu_times` y tamaño de respuestas.
- `resultados_rendimiento_worknet.csv`: latencia por endpoint (delimitador `;`).
- `resultados_rendimiento_worknet.json`: latencia, carga y benchmark de BD.
- `resultados_cpu_worknet.json`: CPU, memoria y tamaños de respuesta.

Ejecución (con la aplicación levantada en `http://127.0.0.1:8000`):

```bash
python perf_test.py
php db_bench.php
python cpu_test.py
```
