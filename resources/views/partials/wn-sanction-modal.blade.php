{{-- MODAL DE SANCIÓN / SUSPENSIÓN (compartido: reportes y usuarios) --}}
<div class="wn-modal-backdrop wn-page-admin" id="sanctionModal" role="dialog" aria-modal="true" aria-labelledby="sanctionModalTitle">
    <div class="wn-modal wn-sanction-modal">
        <div class="wn-modal-icon success"><i class="bi bi-shield-exclamation"></i></div>
        <div class="wn-sanction-head">
            <h2 id="sanctionModalTitle">Sancionar cuenta</h2>
            <p id="sanctionModalTarget">La cuenta seleccionada será sancionada.</p>
        </div>
        <form id="sanctionForm">
            <div class="wn-sanction-options">
                <label class="wn-sanction-option">
                    <input type="radio" name="sancion_tipo" value="temporal" checked>
                    <span class="wn-sanction-option-content">
                        <i class="bi bi-clock-history"></i>
                        <strong>Suspensión temporal</strong>
                        <small>La cuenta se reactiva automáticamente al vencer el plazo.</small>
                    </span>
                </label>
                <label class="wn-sanction-option">
                    <input type="radio" name="sancion_tipo" value="permanente">
                    <span class="wn-sanction-option-content">
                        <i class="bi bi-ban"></i>
                        <strong>Ban permanente</strong>
                        <small>La cuenta queda suspendida hasta que un admin la revierta.</small>
                    </span>
                </label>
                <label class="wn-sanction-option">
                    <input type="radio" name="sancion_tipo" value="none">
                    <span class="wn-sanction-option-content">
                        <i class="bi bi-check-circle"></i>
                        <strong>Sin sanción</strong>
                        <small>No se aplica ninguna sanción a la cuenta.</small>
                    </span>
                </label>
            </div>
            <div class="wn-sanction-days" id="sanctionDaysField">
                <label class="wn-filter-label" for="sanctionDays">Cantidad de días</label>
                <select id="sanctionDays" name="dias" class="wn-filter-select">
                    <option value="1">1 día</option>
                    <option value="3">3 días</option>
                    <option value="7" selected>7 días</option>
                    <option value="15">15 días</option>
                    <option value="30">30 días</option>
                    <option value="60">60 días</option>
                    <option value="90">90 días</option>
                </select>
            </div>
        </form>
        <div class="wn-modal-actions">
            <button type="button" class="btn-wn-secondary" id="sanctionModalNo">
                <i class="bi bi-x-lg"></i> Cancelar
            </button>
            <button type="button" class="btn-wn-primary" id="sanctionModalYes">
                <i class="bi bi-check-lg"></i> Confirmar
            </button>
        </div>
    </div>
</div>
