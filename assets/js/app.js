/* Grid.js con búsqueda funcional, Acciones al final; 
   "Agregar gestión" abre MODAL sólo formulario (draggable en desktop); 
   "Ver detalle" acordeón sin campos repetidos; Logout por GET. */

(function(){
  const BASE = window.BASE_URL || '';
  const $doc = $(document);

  const WANTED = [
    ['documento','doc'],
    ['nombre','NOMBRE'],
    ['producto','PRODUCTO'],
    ['deudatotal','DEUDATOTAL'],
    ['capital','CAPITAL'],
    ['saldoporpagar','SALDOPORPAGAR','saldo_por_pagar','saldo_pagar'],
    ['montocampaña','MONTOCAMPANA','montocampana','monto_campaña']
  ];

  function pickColumns(all){
    const lowered = all.map(c => c.toLowerCase());
    const picked = [];
    WANTED.forEach(group => {
      let found = null;
      for (const alias of group) {
        const i = lowered.indexOf(alias.toLowerCase());
        if (i >= 0) { found = all[i]; break; }
      }
      if (found) picked.push(found);
    });
    return picked;
  }

  function setParam(url, key, value){
    const encKey = key.replace(/[[\]]/g, (m)=>({ '[':'\\[', ']':'\\]' }[m]));
    const re = new RegExp('([?&])' + encKey + '=.*?(&|$)', 'i');
    const sep = url.indexOf('?') >= 0 ? '&' : '?';
    const val = encodeURIComponent(value == null ? '' : value);
    if (url.match(re)) return url.replace(re, '$1' + key + '=' + val + '$2');
    return url + sep + key + '=' + val;
  }

  // Logout por GET (más confiable)
  $doc.on('click', '#btnLogout', function(){
    window.location = BASE + '/api/auth.php?action=logout';
  });

  let colsAll = [];
  let colsPicked = [];

  function initGrid(){
    const el = document.getElementById('gridCartera');
    if (!el) return;

    const baseUrl = `${BASE}/api/dashboard.php?action=list&draw=1&start=0&length=10`;

    fetch(baseUrl)
      .then(r => r.json())
      .then(meta => {
        colsAll = meta.cols || [];
        colsPicked = pickColumns(colsAll);

        const columns = colsPicked.map(c => ({ id: c, name: c }));
        columns.push({
          name: 'Acciones',
          width: '180px',
          formatter: (cell) => {
            const ident = cell?.ident || '';
            const doc   = cell?.doc || '';
            return gridjs.html(`
              <div class="d-flex gap-1 justify-content-end">
                <button class="btn btn-sm btn-outline-secondary btn-ver" data-ident="${ident}" data-doc="${doc}">Ver detalle</button>
                <button class="btn btn-sm btn-primary btn-gestionar" data-ident="${ident}" data-doc="${doc}">Agregar gestión</button>
              </div>`);
          }
        });

        new gridjs.Grid({
          columns,
          className: { table: 'table table-sm' },
          style: { th: { 'white-space': 'nowrap' }, table: { 'font-size': '0.875rem' } },
          search: {
            server: {
              url: (prev, keyword) => {
                let u = setParam(prev, 'search[value]', keyword || '');
                // resetear a primera página al buscar
                u = setParam(u, 'start', 0);
                return u;
              }
            }
          },
          pagination: {
            limit: 10,
            server: {
              url: (prev, page, limit) => {
                let u = setParam(prev, 'start', page*limit);
                u = setParam(u, 'length', limit);
                return u;
              }
            }
          },
          sort: {
            multiColumn: false,
            server: {
              url: (prev, columns) => {
                if (!columns || !columns.length) return prev;
                const c = columns[0];
                if (c.index >= colsPicked.length) return prev; // ignorar "Acciones"
                const colName = colsPicked[c.index];
                const idxReal = colsAll.indexOf(colName);
                const dir = c.direction === 1 ? 'asc' : 'desc';
                let u = setParam(prev, 'order[0][column]', idxReal);
                u = setParam(u, 'order[0][dir]', dir);
                return u;
              }
            }
          },
          server: {
            url: baseUrl,
            then: data => {
              return (data.data || []).map(row => {
                const arr = colsPicked.map(c => (row[c] ?? ''));
                const ident = row['identificador'] ?? row['IDENTIFICADOR'] ?? row['id'] ?? row['ID'] ?? '';
                const doc   = row['documento'] ?? row['DOC'] ?? '';
                arr.push({ ident, doc, raw: row });
                return arr;
              });
            },
            total: data => data.recordsFiltered || 0
          }
        }).render(el);
      });
  }

  // Acordeón con resto de campos (no repetidos)
  function toggleRowDetails($btn){
    const ident = $btn.data('ident');
    const $tr   = $btn.closest('tr');
    const $next = $tr.next('.row-details');
    if ($next.length) { $next.remove(); return; }

    const colsCount = $tr.children('td,th').length;
    const uid = String(ident || Date.now()).replace(/[^a-zA-Z0-9_-]+/g, '_');
    const html = `
      <tr class="row-details">
        <td colspan="${colsCount}" class="bg-light">
          <div class="accordion accordion-flush" id="acc_${uid}">
            <div class="accordion-item">
              <h2 class="accordion-header" id="h_det_${uid}">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#c_det_${uid}">
                  Detalle del registro
                </button>
              </h2>
              <div id="c_det_${uid}" class="accordion-collapse collapse" data-bs-parent="#acc_${uid}">
                <div class="accordion-body">
                  <div class="table-responsive" style="max-height:45vh; overflow:auto;">
                    <table class="table table-sm table-striped mb-0">
                      <tbody id="body_det_${uid}">
                        <tr><td>Cargando...</td></tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </td>
      </tr>`;
    const $row = $(html);
    $tr.after($row);

    $.get(`${BASE}/api/dashboard.php?action=detalle&identificador=${encodeURIComponent(ident)}`)
      .done(r => {
        const tb = $row.find('#body_det_'+uid).empty();
        const row = r.row || {};
        const pickedSet = new Set(colsPicked.map(c => c.toLowerCase()));
        Object.keys(row).forEach(k => {
          if (pickedSet.has(String(k).toLowerCase())) return;
          tb.append(`<tr><th class="text-nowrap">${k}</th><td>${row[k] ?? ''}</td></tr>`);
        });
      });
  }

  // Modal de gestión: sólo formulario, sin detalle; draggable en desktop, backdrop=false
  function enableModalDrag(modalEl){
    if (window.matchMedia('(max-width: 767px)').matches) return; // evitar en móviles
    const dialog = modalEl.querySelector('.modal-dialog');
    const header = modalEl.querySelector('.modal-header');
    if (!dialog || !header) return;
    dialog.style.position = 'fixed';
    dialog.style.top = '10%';
    dialog.style.left = '50%';
    dialog.style.transform = 'translateX(-50%)';
    header.style.cursor = 'move';
    let startX=0, startY=0, startTop=0, startLeft=0, dragging=false;
    header.addEventListener('mousedown', (e)=>{
      dragging = true;
      startX = e.clientX;
      startY = e.clientY;
      startTop = parseInt(dialog.style.top) || dialog.getBoundingClientRect().top;
      startLeft = (dialog.getBoundingClientRect().left);
      document.body.style.userSelect = 'none';
    });
    window.addEventListener('mousemove', (e)=>{
      if (!dragging) return;
      const dx = e.clientX - startX;
      const dy = e.clientY - startY;
      dialog.style.left = (startLeft + dx) + 'px';
      dialog.style.top  = (startTop + dy) + 'px';
      dialog.style.transform = 'translateX(0)'; // ya no centrado
    });
    window.addEventListener('mouseup', ()=>{
      dragging = false;
      document.body.style.userSelect = '';
    });
  }

  function abrirModalGestion(ident, doc){
    // Set campos base del form
    $('#g_identificador').val(ident);
    $('#g_documento').val(doc || '');

    // Combos/telefonos
    $.get(`${BASE}/api/catalogos.php?action=acciones`).done(rr => {
      const $sel = $('#g_accion').empty().append('<option value="">-- Seleccione --</option>');
      (rr.rows || []).forEach(x => $sel.append(`<option value="${x.IDACCION}">${x.ACCION}</option>`));
    });
    if (doc) {
      $.get(`${BASE}/api/catalogos.php?action=telefonos&doc=${encodeURIComponent(doc)}`)
        .done(rr => {
          const $t = $('#g_telefono').empty().append('<option value="">-- Seleccione --</option>');
          (rr.rows || []).forEach(x => $t.append(`<option value="${x.IDTELEFONO}">${x.NUMERO}</option>`));
        });
    } else {
      $('#g_telefono').empty().append('<option value="">-- Seleccione --</option>');
    }

    const modalEl = document.getElementById('modalGestion');
    const modal = new bootstrap.Modal(modalEl, { backdrop: false, keyboard: true });
    modal.show();
    enableModalDrag(modalEl);
  }

  // Eventos
  $doc.on('click', '.btn-ver', function(){ toggleRowDetails($(this)); });
  $doc.on('click', '.btn-gestionar', function(){
    const ident = $(this).data('ident');
    const doc   = $(this).data('doc') || '';
    abrirModalGestion(ident, doc);
  });

  // Cascadas del modal
  $doc.on('change', '#g_accion', function(){
    const v = $(this).val();
    $('#g_efecto').empty().append('<option value="">Cargando...</option>');
    $('#g_motivo').empty().append('<option value="">--</option>');
    $('#g_contacto').empty().append('<option value="">--</option>');
    if (!v) return;
    $.get(`${BASE}/api/catalogos.php?action=efectos&idaccion=${v}`).done(r => {
      const $sel = $('#g_efecto').empty().append('<option value="">-- Seleccione --</option>');
      (r.rows || []).forEach(x => $sel.append(`<option value="${x.IDEFECTO}">${x.EFECTO}</option>`));
    });
  });
  $doc.on('change', '#g_efecto', function(){
    const v = $(this).val();
    $('#g_motivo').empty().append('<option value="">Cargando...</option>');
    $('#g_contacto').empty().append('<option value="">Cargando...</option>');
    if (!v) return;
    $.get(`${BASE}/api/catalogos.php?action=motivos&idefecto=${v}`).done(r => {
      const $sel = $('#g_motivo').empty().append('<option value="">-- Seleccione --</option>');
      (r.rows || []).forEach(x => $sel.append(`<option value="${x.IDMOTIVO}">${x.MOTIVO}</option>`));
    });
    $.get(`${BASE}/api/catalogos.php?action=contactos&idefecto=${v}`).done(r => {
      const $sel = $('#g_contacto').empty().append('<option value="">-- Seleccione --</option>');
      (r.rows || []).forEach(x => $sel.append(`<option value="${x.IDCONTACTO}">${x.CONTACTO}</option>`));
    });
  });

  // Guardar gestión desde modal
  $doc.on('click', '#btnGuardarGestion', function(){
    const form = $('#formGestion')[0];
    const fd = new FormData(form);
    fd.append('action', 'crear');
    $.ajax({
      url: BASE + '/api/gestion.php',
      method: 'POST',
      data: fd,
      contentType: false,
      processData: false
    })
    .done(r => {
      if (r.ok) {
        Swal.fire('OK', r.msg || 'Guardado', 'success');
        const modal = bootstrap.Modal.getInstance('#modalGestion');
        if (modal) modal.hide();
      } else {
        Swal.fire('Error', r.error || 'No fue posible registrar', 'error');
      }
    })
    .fail(xhr => Swal.fire('Error', xhr.responseJSON?.error || 'No fue posible registrar', 'error'));
  });

  $(initGrid);
})();
