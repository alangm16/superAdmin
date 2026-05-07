axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-app',
    data: {
        table: "",
        filtro_estado: "activo",
        busqueda: "",
        total_resultados: 0,
        cargando: false,
        clientes: [],
        mostrar_crear_cliente: false,
        nuevo_cliente: { nombre: "" },
        creando_cliente: false,
        nueva_instancia: { id_cliente: '', nombre: '', titulo: '', tipo: 'clever' },
        guardando_instancia: false,
        modo_edicion: false,
        id_instancia_editar: null,
        nombre_editado: false,
        titulo_editado: false,
    },
    computed: {
        cliente_sugerido_nombre() {
            let cliente = this.clientes.find(c => c.ID == this.nueva_instancia.id_cliente);
            if (!cliente) return '';
            return cliente.NOMBRE ? cliente.NOMBRE.toLowerCase().replace(/\s+/g, '') : '';
        },
        cliente_sugerido_titulo() {
            let cliente = this.clientes.find(c => c.ID == this.nueva_instancia.id_cliente);
            if (!cliente) return '';
            return cliente.NOMBRE ? cliente.NOMBRE.charAt(0).toUpperCase() + cliente.NOMBRE.slice(1) : '';
        },
        nombre_sugerido_desde_titulo() {
            if (!this.nueva_instancia.titulo) return '';
            return this.nueva_instancia.titulo
                .toLowerCase()
                .replace(/\s+/g, '-') // Reemplazar espacios con guiones
                .replace(/[^a-zA-Z0-9\-]/g, '') // Solo letras, números y guiones
                + '-cloud';
        }
    },
    watch: {
        'nueva_instancia.id_cliente': function(newVal, oldVal) {
            let cliente = this.clientes.find(c => c.ID == newVal);
            if (cliente) {
                if (!this.titulo_editado) {
                    this.nueva_instancia.titulo = cliente.NOMBRE.charAt(0).toUpperCase() + cliente.NOMBRE.slice(1) + ' Cloud';
                }
                if (!this.nombre_editado) {
                    this.nueva_instancia.nombre = this.nombre_sugerido_desde_titulo;
                }
            }
        },
        'nueva_instancia.titulo': function(newVal, oldVal) {
            if (!this.nombre_editado && newVal) {
                this.nueva_instancia.nombre = this.nombre_sugerido_desde_titulo;
            }
        }
    },
    mounted: function(){
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
        this.obtener_instancias();        
        let th = this;
        $(document).off('click', '.btn-editar-instancia').on('click', '.btn-editar-instancia', function(e) {
            e.preventDefault();
            let index = $(this).data('index');
            let instancia = th.table.row(index).data();
            th.editar_instancia(instancia);
        });
        
        $(document).off('click', '.btn-toggle-activo').on('click', '.btn-toggle-activo', function(e) {
            e.preventDefault();
            let id = $(this).data('id');
            th.toggle_instancia_activo(id);
        });
    },
    methods: {
        obtener_instancias: async function() {
            let th = this;
            this.cargando = true;
            
            try {
                const response = await axios.get(GLOBAL_APISERVER + '/private/superadmin/instancias/filtradas/', {
                    params: {
                        estado: this.filtro_estado,
                        busqueda: this.busqueda
                    }
                });
                
                let instancias = response.data.data;
                this.total_resultados = response.data.total;
                
                // Destruir tabla existente si existe
                if (this.table) {
                    this.table.destroy();
                }
                
                let _tabla = this.table = $('#datatable-instancias').DataTable({
                    pageLength: 100,
                    dom: 'lrtip',
                    lengthChange: false,
                    responsive: true,
                    searching: false, // Desactivamos búsqueda interna de DataTable
                    data: instancias,
                    columns: [
                        {data: 'ID'},
                        {data: 'NOMBRE'},
                        {data: 'TITULO'},
                        {data: 'NOMBRE_CLIENTE'},
                        {data: 'TIPO'},
                        {data: 'ACTIVO'},
                        {data: 'ULTIMO_LOGIN'},
                        {data: 'ID'},
                    ],
                    buttons: [
                        'print',
                        'copyHtml5',
                        'excelHtml5',
                        'csvHtml5',
                        'pdfHtml5',
                    ],
                    order: [],
                    language: {
                        processing:     "Procesando...",
                        search:         "Buscar",
                        lengthMenu:     "Mostar _MENU_ registros",
                        info:           "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                        infoEmpty:      "No se encontraron registros",
                        infoFiltered:   "(Se encontraron _TOTAL_ registros en este periodo)",
                        infoPostFix:    "",
                        loadingRecords: "Cargando Registros",
                        zeroRecords:    "No se encontraron registros",
                        emptyTable:     "No hay datos disponibles",
                        aria: {
                            sortAscending:  ": Activar para ordenar la columna en orden ascendente",
                            sortDescending: ": Activar para ordenar la columna en orden descendente"
                        }
                    },
                    columnDefs: [
                        {
                            targets: -1, // Columna Acciones (última)
                            orderable: false,
                            render: function(data, type, full, meta) { 
                                let th = this;
                                let editarBtn = `<a class='dropdown-item btn-editar-instancia' data-index='${meta.row}' href='#'>Editar</a>`;
                                let toggleBtn = full.ACTIVO == 1 ? 
                                    `<a class='dropdown-item btn-toggle-activo' data-id='${data}' href='#' style='color: #dc3545;'>Desactivar</a>` :
                                    `<a class='dropdown-item btn-toggle-activo' data-id='${data}' href='#' style='color: #28a745;'>Activar</a>`;
                                let divider = `<div class='dropdown-divider'></div>`;
                                return `<div class="btn-group dropdown">
                                            <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle">
                                                Opciones
                                            </button>
                                            <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                                                ${editarBtn}
                                                ${divider}
                                                <a class="dropdown-item" href="./?view=superadmin-instancia-perfil&menu=superadmin-instancias&id_instancia=${data}&tab=estadisticas" target="_blank">
                                                    Estadísticas
                                                </a>
                                                <a class="dropdown-item" href="./?view=superadmin-instancia-perfil&menu=superadmin-instancias&id_instancia=${data}&tab=modulos" target="_blank">
                                                    Módulos
                                                </a>
                                                <a class="dropdown-item" href="./?view=superadmin-instancia-perfil&menu=superadmin-instancias&id_instancia=${data}&tab=usuarios" target="_blank">
                                                    Usuarios
                                                </a>
                                                <a class="dropdown-item" href="./?view=superadmin-instancia-perfil&menu=superadmin-instancias&id_instancia=${data}&tab=roles" target="_blank">
                                                    Roles
                                                </a>
                                                ${divider}
                                                ${toggleBtn}
                                            </div>
                                        </div>`;
                            },
                        },
                        {
                            targets: -3, // Columna Estado (ahora es la penúltima antes de Último Login)
                            orderable: false,
                            render: function(data, type, full, meta) { 
                                let status = `<strong>
                                            <span class="label label-lg label-light-success label-inline">activo</span>
                                        </strong>
                                        `;
                                if (data == 0){
                                    status = `<strong>
                                            <span class="label label-lg label-light-danger label-inline">inactivo</span>
                                        </strong>
                                        `;
                                    }
                                return status;
                            },
                        },
                        {
                            targets: 1, // Columna NOMBRE (Instancia)
                            render: function(data, type, full, meta) {
                                let hash = full.HASH ? `<br><span class='text-muted' style='font-size:12px;'>${full.HASH}</span>` : '';
                                let link = `<a href="./?view=superadmin-instancia-perfil&menu=superadmin-instancias&id_instancia=${full.ID}" class="text-primary font-weight-bold" style="text-decoration: none;" target="_blank">${data}</a>`;
                                return `${link}${hash}`;
                            }
                        },
                        {
                            targets: 6, // Columna Último Login
                            orderable: true,
                            render: function(data, type, full, meta) {
                                if (!data || data === '0000-00-00 00:00:00' || data === 'null') {
                                    return '<span class="label label-sm label-light-dark label-inline">Nunca</span>';
                                }
                                
                                // Formatear la fecha
                                let fecha = new Date(data);
                                if (isNaN(fecha.getTime())) {
                                    return '<span class="label label-sm label-light-dark label-inline">Fecha inválida</span>';
                                }
                                
                                // Calcular días desde el último login
                                let ahora = new Date();
                                let diasDiferencia = Math.floor((ahora - fecha) / (1000 * 60 * 60 * 24));
                                
                                // Determinar color según los días
                                let badgeClase = '';
                                if (diasDiferencia <= 7) {
                                    badgeClase = 'label-success'; // Verde
                                } else if (diasDiferencia <= 30) {
                                    badgeClase = 'label-warning'; // Amarillo
                                } else {
                                    badgeClase = 'label-danger'; // Rojo
                                }
                                
                                // Formato: "15 Ene 2024" (solo fecha, sin hora)
                                let opciones = {
                                    day: '2-digit',
                                    month: 'short',
                                    year: 'numeric'
                                };
                                
                                let fechaFormateada = fecha.toLocaleDateString('es-ES', opciones);
                                return `<span class="label label-sm ${badgeClase} label-inline font-weight-bold">${fechaFormateada}</span>`;
                            }
                        }
                    ],
                });

                // Configurar eventos de exportación
                $('#export_excel').on('click', function(e) {
                    e.preventDefault();
                    th.table.button(2).trigger();
                });

                // Configurar tooltips
                $('[data-toggle="tooltip"]').tooltip();
                $('#datatable-instancias').on('draw.dt', function () {
                    $('[data-toggle="tooltip"]').tooltip();
                });
                
            } catch (error) {
                console.log(error);
                Swal.fire({
                    title: "Error",
                    text: "No se pudieron cargar las instancias",
                    icon: "error"
                });
            } finally {
                this.cargando = false;
            }
        },
        
        aplicar_filtros: function() {
            this.obtener_instancias();
        },
        
        limpiar_busqueda: function() {
            this.busqueda = "";
            this.obtener_instancias();
        },
        abrir_modal_nueva_instancia: async function() {
            this.modo_edicion = false;
            this.id_instancia_editar = null;
            this.nueva_instancia = { id_cliente: '', nombre: '', titulo: '', tipo: 'clever', hash: '' };
            this.mostrar_crear_cliente = false;
            this.nuevo_cliente = { nombre: '' };
            this.creando_cliente = false;
            this.guardando_instancia = false;
            this.nombre_editado = false;
            this.titulo_editado = false;
            await this.cargar_clientes();
            $('#modal-nueva-instancia').modal('show');
        },
        cargar_clientes: async function() {
            try {
                const response = await axios.get(GLOBAL_APISERVER + '/private/superadmin/clientes/');
                this.clientes = response.data.data.sort((a, b) => b.ID - a.ID);
            } catch (e) {
                this.clientes = [];
            }
        },
        crear_cliente: async function() {
            if (this.nuevo_cliente.nombre.trim() === '') return;
            this.creando_cliente = true;
            try {
                const response = await axios.post(GLOBAL_APISERVER + '/private/superadmin/cliente/', { NOMBRE: this.nuevo_cliente.nombre });
                if (response.data.response === 'success') {
                    await this.cargar_clientes();
                    // Selecciona el nuevo cliente automáticamente
                    const nuevo = this.clientes.find(c => c.NOMBRE === this.nuevo_cliente.nombre);
                    if (nuevo) {
                        this.nueva_instancia.id_cliente = nuevo.ID;
                        this.nombre_editado = false;
                        this.titulo_editado = false;
                    }
                    this.mostrar_crear_cliente = false;
                    this.nuevo_cliente.nombre = '';
                    Swal.fire('¡Éxito!', 'Cliente creado correctamente', 'success');
                } else {
                    Swal.fire('Error', response.data.message || 'No se pudo crear el cliente', 'error');
                }
            } catch (e) {
                Swal.fire('Error', 'No se pudo crear el cliente', 'error');
            }
            this.creando_cliente = false;
        },
        editar_instancia: function(instanciaStr) {
            let instancia = typeof instanciaStr === 'string' ? JSON.parse(decodeURIComponent(instanciaStr)) : instanciaStr;
            this.modo_edicion = true;
            this.id_instancia_editar = instancia.ID;
            this.nueva_instancia = {
                id_cliente: instancia.ID_CLIENTE,
                nombre: instancia.NOMBRE,
                titulo: instancia.TITULO,
                tipo: instancia.TIPO,
                hash: instancia.HASH || ''
            };
            this.mostrar_crear_cliente = false;
            this.nuevo_cliente = { nombre: '' };
            this.creando_cliente = false;
            this.guardando_instancia = false;
            this.nombre_editado = true;
            this.titulo_editado = true;
            this.cargar_clientes().then(() => {
                $('#modal-nueva-instancia').modal('show');
            });
        },
        guardar_nueva_instancia: async function() {
            if (!this.nueva_instancia.id_cliente || !this.nueva_instancia.nombre.trim() || !this.nueva_instancia.titulo.trim() || !this.nueva_instancia.tipo) return;
            
            // Validar que el nombre no contenga espacios
            if (this.nueva_instancia.nombre.includes(' ')) {
                Swal.fire('Error', 'El nombre de la instancia no puede contener espacios. Solo se permiten letras, números y guiones.', 'error');
                return;
            }
            
            // Validar que el nombre solo contenga caracteres permitidos
            if (!/^[a-zA-Z0-9\-]+$/.test(this.nueva_instancia.nombre)) {
                Swal.fire('Error', 'El nombre de la instancia solo puede contener letras, números y guiones.', 'error');
                return;
            }
            this.guardando_instancia = true;
            try {
                const payload = {
                    ID_CLIENTE: this.nueva_instancia.id_cliente,
                    NOMBRE: this.nueva_instancia.nombre,
                    TITULO: this.nueva_instancia.titulo,
                    TIPO: this.nueva_instancia.tipo
                };
                if (this.modo_edicion && this.id_instancia_editar) {
                    payload.ID = this.id_instancia_editar;
                    const response = await axios.put(GLOBAL_APISERVER + '/private/superadmin/instancia/', payload);
                    if (response.data.response === 'success') {
                        $('#modal-nueva-instancia').modal('hide');
                        Swal.fire('¡Éxito!', 'Instancia actualizada correctamente', 'success');
                        this.obtener_instancias();
                    } else {
                        Swal.fire('Error', response.data.message || 'No se pudo actualizar la instancia', 'error');
                    }
                } else {
                    const response = await axios.post(GLOBAL_APISERVER + '/private/superadmin/instancia/', payload);
                    if (response.data.response === 'success') {
                        if (response.data.HASH) {
                            this.nueva_instancia.hash = response.data.HASH;
                        } else if (response.data.id) {
                            try {
                                const resp = await axios.get(GLOBAL_APISERVER + '/private/superadmin/instancia/', { params: { id: response.data.id } });
                                if (resp.data.data && resp.data.data[0] && resp.data.data[0].HASH) {
                                    this.nueva_instancia.hash = resp.data.data[0].HASH;
                                }
                            } catch (e) {}
                        }
                        $('#modal-nueva-instancia').modal('hide');
                        Swal.fire('¡Éxito!', 'Instancia creada correctamente', 'success');
                        this.obtener_instancias();
                    } else {
                        Swal.fire('Error', response.data.message || 'No se pudo crear la instancia', 'error');
                    }
                }
            } catch (e) {
                Swal.fire('Error', 'No se pudo guardar la instancia', 'error');
            }
            this.guardando_instancia = false;
            this.modo_edicion = false;
            this.id_instancia_editar = null;
        },
        
        toggle_instancia_activo: async function(id) {
            try {
                // Confirmar la acción
                const result = await Swal.fire({
                    title: '¿Estás seguro?',
                    text: '¿Deseas cambiar el estado de esta instancia?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Sí, cambiar',
                    cancelButtonText: 'Cancelar'
                });
                
                if (result.isConfirmed) {
                    const response = await axios.put(GLOBAL_APISERVER + '/private/superadmin/instancia/toggle_activo/', {
                        ID: id
                    });
                    
                    if (response.data.response === 'success') {
                        Swal.fire(
                            '¡Completado!',
                            response.data.message,
                            'success'
                        );
                        // Recargar la tabla
                        this.obtener_instancias();
                    } else {
                        Swal.fire(
                            'Error',
                            response.data.message || 'No se pudo cambiar el estado de la instancia',
                            'error'
                        );
                    }
                }
            } catch (error) {
                console.log('Error:', error);
                Swal.fire(
                    'Error',
                    'No se pudo cambiar el estado de la instancia',
                    'error'
                );
            }
        }
    },
});