<aside class="wn-filters" id="filtersPanel">
    <div class="wn-filters-header" id="filtersHeader">
        <div class="wn-filters-title">
            <i class="bi bi-funnel-fill"></i>
            <span>Filtros</span>
        </div>
        <button class="wn-filters-toggle" type="button" aria-label="Abrir filtros">
            <i class="bi bi-chevron-down"></i>
        </button>
    </div>

    <div class="wn-filters-body">
        <div class="wn-filter-group">
            <label class="wn-filter-label">Buscar</label>
            <div class="wn-filter-search">
                <i class="bi bi-search"></i>
                <input type="text" class="wn-filter-input" id="filterSearch" placeholder="Cargo, empresa...">
            </div>
        </div>

        <div class="wn-filter-group">
            <label class="wn-filter-label">Modalidad</label>
            <div class="wn-filter-chips">
                <label class="wn-filter-chip">
                    <input type="checkbox" name="modality" value="presencial">
                    <i class="bi bi-building"></i> Presencial
                </label>
                <label class="wn-filter-chip">
                    <input type="checkbox" name="modality" value="remoto" checked>
                    <i class="bi bi-house"></i> Remoto
                </label>
                <label class="wn-filter-chip">
                    <input type="checkbox" name="modality" value="hibrido">
                    <i class="bi bi-arrow-left-right"></i> Híbrido
                </label>
            </div>
        </div>

        <div class="wn-filter-group">
            <label class="wn-filter-label">Tipo de contrato</label>
            <select class="wn-filter-select" id="filterContract">
                <option value="">Todos</option>
                <option value="tiempo-completo">Tiempo completo</option>
                <option value="medio-tiempo">Medio tiempo</option>
                <option value="pasantia">Pasantía</option>
                <option value="contrato">Por contrato</option>
                <option value="freelance">Freelance</option>
            </select>
        </div>

        <div class="wn-filter-group">
            <label class="wn-filter-label">Remuneración mínima (Gs.)</label>
            <input type="text" class="wn-filter-input" id="filterSalary" inputmode="numeric" placeholder="Ej: 5.000.000">
        </div>

        <div class="wn-filter-group">
            <label class="wn-filter-label">Distancia máxima</label>
            <input type="range" class="wn-filter-range" min="0.5" max="10" step="0.5" value="5" id="distanceRange">
            <div class="wn-distance-display">
                <span>0,5 km</span>
                <span id="distanceValue">5 km</span>
                <span>10 km</span>
            </div>
        </div>
    </div>

    <div class="wn-filters-actions">
        <button class="btn-wn-secondary" type="button" id="filtersClear">
            <i class="bi bi-x-lg"></i> Limpiar
        </button>
        <button class="btn-wn-primary" type="button" id="filtersApply">
            <i class="bi bi-search"></i> Aplicar
        </button>
    </div>
</aside>

{{-- Ubicación manual: alternativa al GPS del dispositivo. Al activarlo,
     el usuario hace clic (o arrastra el marcador) en cualquier punto del mapa. --}}
<button class="wn-manual-locate" type="button" id="manualLocationToggle"
        aria-pressed="false"
        aria-label="Elegir mi ubicación en el mapa"
        title="Elegir mi ubicación en el mapa">
    <i class="bi bi-cursor-fill"></i>
</button>
