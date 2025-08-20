<?php
// Offcanvas derecho con tabs: Detalle y Agregar Gestión
?>
<div class="offcanvas offcanvas-end" tabindex="-1" id="offDetalle" aria-labelledby="offDetalleLabel" style="width: 900px; max-width: 100%;">
  <div class="offcanvas-header">
    <h5 id="offDetalleLabel" class="offcanvas-title">Detalle del registro</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <ul class="nav nav-tabs" id="tabDetalle" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="tab-detalle" data-bs-toggle="tab" data-bs-target="#pane-detalle" type="button" role="tab">Detalle</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="tab-gestion" data-bs-toggle="tab" data-bs-target="#pane-gestion" type="button" role="tab">Agregar Gestión</button>
      </li>
    </ul>
    <div class="tab-content pt-3">
      <div class="tab-pane fade show active" id="pane-detalle" role="tabpanel">
        <div class="table-responsive" style="max-height:60vh; overflow:auto;">
          <table class="table table-sm table-striped" id="tablaDetalle">
            <tbody></tbody>
          </table>
        </div>
      </div>
      <div class="tab-pane fade" id="pane-gestion" role="tabpanel">
        <form id="formGestionOff">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Identificador</label>
              <input type="text" class="form-control" id="off_identificador" name="identificador" readonly required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Documento</label>
              <input type="text" class="form-control" id="off_documento" readonly>
            </div>

            <div class="col-md-6">
              <label class="form-label">Acción</label>
              <select id="off_accion" class="form-select"></select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Efecto</label>
              <select id="off_efecto" name="idefecto" class="form-select" required></select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Motivo</label>
              <select id="off_motivo" name="idmotivo" class="form-select"></select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Contacto</label>
              <select id="off_contacto" name="idcontacto" class="form-select"></select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Teléfono</label>
              <select id="off_telefono" name="idtelefono" class="form-select"></select>
            </div>

            <div class="col-md-12">
              <label class="form-label">Observación</label>
              <textarea name="observacion" class="form-control" rows="3" maxlength="1000"></textarea>
            </div>
            <div class="col-md-6">
              <label class="form-label">Contacto (nombre)</label>
              <input type="text" name="nomcontacto" class="form-control" maxlength="120">
            </div>
            <div class="col-md-3">
              <label class="form-label">Fecha promesa</label>
              <input type="date" name="fecha_promesa" class="form-control">
            </div>
            <div class="col-md-3">
              <label class="form-label">Monto promesa</label>
              <input type="number" step="0.01" min="0" name="monto_promesa" class="form-control">
            </div>
          </div>
        </form>
        <div class="text-end mt-3">
          <button id="btnGuardarGestionOff" class="btn btn-primary">Guardar gestión</button>
        </div>
      </div>
    </div>
  </div>
</div>
