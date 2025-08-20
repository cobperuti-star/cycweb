<?php
// Modal de gestión (solo formulario). Draggable en desktop; backdrop=false desde JS.
?>
<div class="modal fade" id="modalGestion" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Agregar Gestión</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="formGestion">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">Identificador</label>
              <input type="text" class="form-control" id="g_identificador" name="identificador" readonly required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Documento</label>
              <input type="text" class="form-control" id="g_documento" readonly>
            </div>
            <div class="col-md-4">
              <label class="form-label">Teléfono</label>
              <select id="g_telefono" name="idtelefono" class="form-select"></select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Acción</label>
              <select id="g_accion" class="form-select"></select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Efecto</label>
              <select id="g_efecto" name="idefecto" class="form-select" required></select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Motivo</label>
              <select id="g_motivo" name="idmotivo" class="form-select"></select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Contacto</label>
              <select id="g_contacto" name="idcontacto" class="form-select"></select>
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
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button id="btnGuardarGestion" class="btn btn-primary">Guardar</button>
      </div>
    </div>
  </div>
</div>
