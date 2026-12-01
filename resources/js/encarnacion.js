// Work.net — límite de la ciudad de Encarnación (compartido).
// Los contornos llegan desde config/encarnacion.php a través del atributo
// data-city-boundary de cada mapa. Sin datos, el límite no se aplica.

let rings = [];

/** Carga los contornos municipales (anillos de pares [latitud, longitud]). */
export function setBoundary(points) {
    rings = [];
    if (!Array.isArray(points)) return;

    points.forEach((ring) => {
        if (!Array.isArray(ring) || ring.length < 3) return;

        const clean = [];
        ring.forEach((point) => {
            if (!Array.isArray(point) || point.length < 2) return;
            const lat = Number(point[0]);
            const lng = Number(point[1]);
            if (Number.isFinite(lat) && Number.isFinite(lng)) {
                clean.push([lat, lng]);
            }
        });

        if (clean.length >= 3) rings.push(clean);
    });
}

export function hasBoundary() {
    return rings.length > 0;
}

/** Punto en polígono (ray-casting) sobre todos los contornos. */
export function isWithinEncarnacion(lat, lng) {
    lat = Number(lat);
    lng = Number(lng);

    if (!Number.isFinite(lat) || !Number.isFinite(lng)) return false;
    if (!hasBoundary()) return true;

    let inside = false;

    rings.forEach((ring) => {
        for (let i = 0, j = ring.length - 1; i < ring.length; j = i++) {
            const [latI, lngI] = ring[i];
            const [latJ, lngJ] = ring[j];
            const intersects = ((latI > lat) !== (latJ > lat))
                && (lng < ((lngJ - lngI) * (lat - latI)) / (latJ - latI) + lngI);
            if (intersects) inside = !inside;
        }
    });

    return inside;
}

/** Caja envolvente de todos los contornos como [[sur, oeste], [norte, este]]. */
export function boundaryBoundsArray() {
    if (!hasBoundary()) return null;

    let south = Infinity;
    let north = -Infinity;
    let west = Infinity;
    let east = -Infinity;

    rings.forEach((ring) => {
        ring.forEach(([lat, lng]) => {
            if (lat < south) south = lat;
            if (lat > north) north = lat;
            if (lng < west) west = lng;
            if (lng > east) east = lng;
        });
    });

    return [[south, west], [north, east]];
}

/** Contornos listos para L.polygon(). */
export function boundaryLatLngs() {
    return rings.map((ring) => ring.slice());
}
