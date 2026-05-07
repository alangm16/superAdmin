// Configuración de headers para axios
axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-app-superadmin-instancia-perfil',
    data: {
        vista_inicio_instancia: "",
        vistas_instancia: [],
        instancia: {
            ID: null,
            TITULO: '',
            NOMBRE: '',
            NOMBRE_CLIENTE: '',
            TIPO: '',
            HASH: '',
            ACTIVO: 1,
            FECHA_CREACION: '',
            FECHA_ACTUALIZACION: ''
        },
        branding: {},
        estadisticas: {
            usuarios_activos: 0,
            modulos_asignados: 0,
            sesiones_historicas: 0,
            ultimas_sesiones: []
        },
        sesiones_filtradas: [],
        total_sesiones: 0,
        filtros_sesiones: {
            busqueda: '',
            fecha_inicio: '',
            fecha_fin: ''
        },
        sesiones_usuario: [],
        usuario_sesiones: {
            ID_USUARIO: '',
            NOMBRE: '',
            EMAIL: '',
            USUARIO: ''
        },
        headerVisible: true,
        mostrar_vistas_archivadas: false,
        modulos_asignados: [],
        usuarios_asignados: [],
        usuarios_inactivos: [],
        modulos_disponibles: [],
        usuarios_disponibles: [],
        busqueda_modulo: '',
        busqueda_usuario: '',
        buscando_modulos: false,
        buscando_usuarios: false,
        timeout_busqueda: null,
        nuevo_usuario: {
            NOMBRE: '',
            EMAIL: '',
            USUARIO: '',
            PASSWORD: ''
        },
        mostrar_password: false,
        usuario_editar: {
            ID: '',
            NOMBRE: '',
            EMAIL: '',
            USUARIO: '',
            TELEFONO: '',
            NOTAS: ''
        },
        usuario_password: {
            ID: '',
            NOMBRE: '',
            NUEVA_PASSWORD: '',
            CONFIRMAR_PASSWORD: ''
        },
        mostrar_password_cambiar: false,
        usuario_vista_inicio: {
            ID: '',
            NOMBRE: '',
            ID_VISTA_INICIO: null
        },
        vistas_disponibles_usuario: [],
        cargando_vistas_usuario: false,
        usuario_permisos: {
            ID: '',
            NOMBRE: '',
            modulos_permisos: []
        },
        cargando_permisos: false,
        modulo_seleccionado: {
            NOMBRE: '',
            DESCRIPCION: '',
            ETIQUETA: '',
            KEY: '',
            ORDEN: 0,
            ICONO_V2: ''
        },
        usuario_seleccionado: null,
        archivos_huerfanos: [],
        vista_seleccionada: {
            ID: '',
            NOMBRE: '',
            SCRIPT: '',
            ORDEN: 0,
            TIPO: '',
            NIVEL: 2,
            LEFTNAV_ON: 0,
            ID_TOP_GROUP: '',
            ARCHIVADO: 0
        },
        vista_huerfana_seleccionada: {
            NOMBRE: '',
            SCRIPT: '',
            ORDEN: 0,
            TIPO: 'S',
            NIVEL: 2,
            LEFTNAV_ON: 0,
            ID_TOP_GROUP: '',
            archivo_php_existe: false,
            archivo_js_existe: false
        },
        nueva_vista: {
            NOMBRE: '',
            SCRIPT: '',
            ORDEN: 0,
            TIPO: 'S',
            NIVEL: 2,
            LEFTNAV_ON: 0,
            ID_TOP_GROUP: ''
        },
        // Variables para el modal de cambiar padre agrupador
        vista_padre_agrupador: {
            ID: '',
            NOMBRE: '',
            SCRIPT: '',
            ID_MODULO: '',
            ID_TOP_GROUP: ''
        },
        nuevo_padre_agrupador: null,
        modulo_nueva_vista: {
            ID: '',
            NOMBRE: '',
            KEY: ''
        },

        rol_form: { id: null, nombre: '', descripcion: '', activo: true },
        rol_original_nombre: '',
        rol_original_descripcion: '',
        rol_dirty_nombre: false,
        rol_dirty_descripcion: false,
        guardando_rol: false,

        vistas_rol: [],
        cargando_vistas_rol: false,
        busqueda_vistas: '',
        filtro_vistas: '',

        // si no los tienes ya
        roles: [],
        total_roles: 0,
        cargando_roles: false
    },
    mounted: function()
    {
        this.cargar_instancia();
        this.cargar_estadisticas();
        this.cargar_sesiones_filtradas();
        this.cargar_modulos();
        this.cargar_usuarios();
        this.obtener_vistas_instancia();
        this.obtener_vista_inicio_instancia();
        $('#modal_editar_modulo').on('shown.bs.modal', function()
        {
            console.log('Modal abierto, módulo seleccionado:', this.modulo_seleccionado);
        }.bind(this));
        this.$nextTick(function()
        {
            this.abrirTabDesdeURL();
        });
        this.$watch('vista_seleccionada.TIPO', function(newVal)
        {
            if(newVal === 'S')
            {
                this.vista_seleccionada.ID_TOP_GROUP = '';
            }
            else if(newVal === 'A')
            {
                this.vista_seleccionada.NIVEL = 1;
                this.vista_seleccionada.LEFTNAV_ON = 0;
            }
        });
        this.$watch('vista_huerfana_seleccionada.TIPO', function(newVal)
        {
            if(newVal === 'S')
            {
                this.vista_huerfana_seleccionada.ID_TOP_GROUP = '';
            }
            else if(newVal === 'A')
            {
                this.vista_huerfana_seleccionada.NIVEL = 1;
                this.vista_huerfana_seleccionada.LEFTNAV_ON = 0;
            }
        });
        this.$watch('nueva_vista.TIPO', function(newVal)
        {
            if(newVal === 'S')
            {
                if(!this.nueva_vista.SCRIPT || this.nueva_vista.SCRIPT === '')
                {
                    this.nueva_vista.SCRIPT = this.modulo_nueva_vista.KEY + '-';
                }
                this.$forceUpdate();
            }
            else if(newVal === 'A')
            {
                this.nueva_vista.NIVEL = 1;
                this.nueva_vista.LEFTNAV_ON = 0;
                this.nueva_vista.SCRIPT = null;
                this.nueva_vista.ID_TOP_GROUP = null;
            }
        });
        this.$watch('vista_seleccionada', function()
        {
            this.validar_formulario_vista();
        },
        {
            deep: true
        });
        this.$watch('vista_huerfana_seleccionada', function()
        {
            this.validar_formulario_vista_huerfana();
        },
        {
            deep: true
        });
        this.$watch('nueva_vista', function()
        {
            this.validar_formulario_nueva_vista();
        },
        {
            deep: true
        });
        this.$watch('modulo_nueva_vista', function()
        {
            this.$forceUpdate();
        },
        {
            deep: true
        });
        this.$nextTick(function()
        {
            $('[data-toggle="tooltip"]').tooltip();
        });
        this.listar_roles();
    },
    methods: {
        cargar_instancia: function() {
            let th = this;
            if (id_instancia) {
                console.log('Cargando instancia con ID:', id_instancia);
                axios.get(GLOBAL_APISERVER + '/private/superadmin/instancia/?id=' + id_instancia)
                    .then(function(response) {
                        console.log('Respuesta del API:', response.data);
                        if (response.data.response === "success" && response.data.data) {
                            let data = response.data.data;
                            th.instancia = {
                                ID: data.ID,
                                TITULO: data.TITULO || data.NOMBRE || '',
                                NOMBRE: data.NOMBRE || '',
                                NOMBRE_CLIENTE: data.NOMBRE_CLIENTE || '',
                                TIPO: data.TIPO || '',
                                HASH: data.HASH || '',
                                ACTIVO: 1, // Por defecto activo
                                FECHA_CREACION: data.FECHA_CREACION ? th.formatearFecha(data.FECHA_CREACION) : '',
                                FECHA_ACTUALIZACION: data.FECHA_ACTUALIZACION ? th.formatearFecha(data.FECHA_ACTUALIZACION) : ''
                            };
                            console.log('Instancia cargada:', th.instancia);
                        } else {
                            console.error('Error al cargar instancia:', response.data);
                            // Mostrar datos de ejemplo si no se puede cargar
                            th.instancia = {
                                ID: id_instancia,
                                TITULO: 'Instancia Demo',
                                NOMBRE: 'Demo Instancia',
                                NOMBRE_CLIENTE: 'Cliente Demo',
                                TIPO: 'clever',
                                HASH: 'demo-hash-' + id_instancia,
                                ACTIVO: 1,
                                FECHA_CREACION: 'No disponible',
                                FECHA_ACTUALIZACION: 'No disponible'
                            };
                        }
                    })
                    .catch(function(error) {
                        console.error('Error en la petición:', error);
                        // Mostrar datos de ejemplo en caso de error
                        th.instancia = {
                            ID: id_instancia,
                            TITULO: 'Instancia Demo',
                            NOMBRE: 'Demo Instancia',
                            NOMBRE_CLIENTE: 'Cliente Demo',
                            TIPO: 'clever',
                            HASH: 'demo-hash-' + id_instancia,
                            ACTIVO: 1,
                            FECHA_CREACION: 'No disponible',
                            FECHA_ACTUALIZACION: 'No disponible'
                        };
                    });
            } else {
                console.log('No se proporcionó ID de instancia');
            }
        },

        obtener_vistas_instancia: function()
        {
            let th = this;
            if(id_instancia)
            {
                axios.get(GLOBAL_APISERVER + '/private/superadmin/instancia/vistas/by-id/?id_instancia=' + id_instancia)
                    .then(function(response)
                    {
                        if(response.data.response === "success" && response.data.data)
                        {
                            th.vistas_instancia = response.data.data.map(v => ({
                                ...v,
                                ID: Number(v.ID)
                            }));
                            console.log('Vistas de instancia cargadas:', th.vistas_instancia.length);
                        }
                        else
                        {
                            console.error('Error al cargar vistas de instancia:', response.data);
                            th.vistas_instancia = [];
                        }
                    })
                    .catch(function(error)
                    {
                        console.error('Error en la petición de vistas de instancia:', error);
                        th.vistas_instancia = [];
                    });
            }
            else
            {
                console.log('No se proporcionó ID de instancia para cargar vistas');
            }
        },

        obtener_vista_inicio_instancia: function()
        {
            let th = this;
            if(id_instancia)
            {
                axios.get(GLOBAL_APISERVER + '/private/superadmin/instancia/vista-inicio/?id_instancia=' + id_instancia)
                    .then(function(response)
                    {
                        if(response.data.response === "success" && response.data.vista)
                        {
                            const vista_inicio = response.data.vista;
                            th.vista_inicio_instancia = Number(vista_inicio.ID);
                            console.log('Vista de inicio de instancia cargada:', th.vista_inicio_instancia);
                        }
                        else
                        {
                            th.vista_inicio_instancia = "";
                            console.log('No hay vista de inicio configurada para esta instancia');
                        }
                    })
                    .catch(function(error)
                    {
                        console.error('Error al obtener vista de inicio:', error);
                        th.vista_inicio_instancia = "";
                    });
            }
            else
            {
                console.log('No se proporcionó ID de instancia para cargar vista de inicio');
            }
        },

        guardar_vista_inicio_instancia: function()
        {
            let th = this;
            if(!id_instancia)
            {
                toastr.error('Error: No se encontró la instancia', '',
                {
                    timeOut: 2000,
                    progressBar: true,
                    closeButton: true,
                    toastClass: "toast-primary"
                });
                return;
            }
            axios.post(GLOBAL_APISERVER + '/private/superadmin/instancia/vista-inicio/guardar/', {
                id_instancia: id_instancia,
                id_vista: this.vista_inicio_instancia || ""
            })
                .then(function(response)
                {
                    if(response.data.response === "success")
                    {
                        if(!th.vista_inicio_instancia || th.vista_inicio_instancia === "")
                        {
                            toastr.success('Vista de inicio removida correctamente', '',
                            {
                                timeOut: 2000,
                                progressBar: true,
                                closeButton: true,
                                toastClass: "toast-primary"
                            });
                        }
                        else
                        {
                            const vista_nombre = th.vistas_instancia.find(
                                v => v.ID === th.vista_inicio_instancia
                            )?.NOMBRE || "Vista";
                            toastr.success(`Vista de inicio "${vista_nombre}" guardada correctamente`, '',
                            {
                                timeOut: 2000,
                                progressBar: true,
                                closeButton: true,
                                toastClass: "toast-primary"
                            });
                        }
                    }
                    else
                    {
                        toastr.error(response.data.message || 'Error al guardar vista de inicio', '',
                        {
                            timeOut: 3000,
                            progressBar: true,
                            closeButton: true,
                            toastClass: "toast-primary"
                        });
                    }
                })
                .catch(function(error)
                {
                    console.error('Error al guardar vista de inicio:', error);
                    toastr.error('Error al guardar vista de inicio', '',
                    {
                        timeOut: 3000,
                        progressBar: true,
                        closeButton: true,
                        toastClass: "toast-primary"
                    });
                });
        },

        abrir_modal_agregar_modulo() {
            console.log('Abriendo modal para agregar módulo');
            // Asegurar que cualquier modal anterior esté cerrado
            $('.modal').modal('hide');
            this.limpiar_formulario_modulo();
            console.log('Módulo inicializado:', this.modulo_seleccionado);
            $('#modal_editar_modulo').modal('show');
        },
        abrir_modal_conectar_modulo() {
            console.log('Abriendo modal para conectar módulo');
            // Asegurar que cualquier modal anterior esté cerrado
            $('.modal').modal('hide');
            this.limpiar_busqueda_modulos();
            $('#modal_conectar_modulo').modal('show');
        },
        seleccionar_modulo(modulo) {
            console.log('Seleccionando módulo:', modulo);
            // Asegurar que cualquier modal anterior esté cerrado
            $('.modal').modal('hide');
            this.modulo_seleccionado = {
                ID: modulo.ID || '',
                NOMBRE: modulo.NOMBRE || '',
                DESCRIPCION: modulo.DESCRIPCION || '',
                ETIQUETA: modulo.ETIQUETA || '',
                KEY: modulo.KEY || '',
                ORDEN: modulo.ORDEN || 0,
                ICONO_V2: modulo.ICONO_V2 || ''
            };
            console.log('Módulo seleccionado:', this.modulo_seleccionado);
            $('#modal_editar_modulo').modal('show');
        },
        validarYCorregirSVG: function(svgString) {
            // Si es solo el SVG sin el span wrapper, agregarlo
            if (svgString.trim().startsWith('<svg')) {
                svgString = '<span class="svg-icon svg-icon-primary svg-icon-3x mr-5">' + svgString + '</span>';
            }
            
            // Si ya tiene el span wrapper, verificar las clases
            if (svgString.includes('<span')) {
                // Buscar el span que contiene el SVG
                const spanMatch = svgString.match(/<span[^>]*>/);
                if (spanMatch) {
                    let spanTag = spanMatch[0];
                    const requiredClasses = ['svg-icon', 'svg-icon-primary', 'svg-icon-3x', 'mr-5'];
                    
                    // Primero, quitar svg-icon-2x si existe y reemplazarlo con svg-icon-3x
                    spanTag = spanTag.replace(/svg-icon-2x/g, 'svg-icon-3x');
                    
                    // Verificar si faltan clases
                    const missingClasses = requiredClasses.filter(cls => !spanTag.includes(cls));
                    
                    if (missingClasses.length > 0) {
                        // Agregar las clases faltantes
                        missingClasses.forEach(cls => {
                            spanTag = spanTag.replace('class="', 'class="' + cls + ' ');
                            spanTag = spanTag.replace('class=\'', 'class=\'' + cls + ' ');
                        });
                        
                        // Reemplazar el span original con el corregido
                        svgString = svgString.replace(spanMatch[0], spanTag);
                    }
                }
            }
            
            return svgString;
        },
        guardar_modulo() {
            let th = this;
            if (!this.modulo_seleccionado) return;
            
            // Crear copia para no modificar el original
            let send_data = {...this.modulo_seleccionado};
            
            // Agregar el id_instancia a los datos
            if (typeof id_instancia !== 'undefined' && id_instancia) {
                send_data.id_instancia = id_instancia;
            }
            
            // Validar y corregir el SVG si existe
            if (send_data.ICONO_V2 && send_data.ICONO_V2.trim()) {
                send_data.ICONO_V2 = this.validarYCorregirSVG(send_data.ICONO_V2);
                console.log('SVG corregido:', send_data.ICONO_V2);
            }
            
            console.log('Guardando módulo:', send_data);
            
            const url = GLOBAL_APISERVER + '/private/superadmin/modulo/asignar_instancia/';
            console.log('URL del endpoint:', url);
            console.log('Método HTTP:', send_data.ID ? 'PUT' : 'POST');
            
            const method = send_data.ID ? 'PUT' : 'POST';
            const isEditing = !!send_data.ID;
            
            axios({
                method: method,
                url: url,
                data: send_data
            })
            .then(function(response) {
                console.log('Respuesta del servidor:', response.data);
                if (response.data.response === "success") {
                    // Cerrar modal y limpiar formulario
                    $('#modal_editar_modulo').modal('hide');
                    th.limpiar_formulario_modulo();
                    console.log('Llamando a cargar_modulos() después de guardar...');
                    th.cargar_modulos(); // Recargar módulos
                    
                    Swal.fire({
                        title: "¡Éxito!",
                        text: isEditing ? "Módulo actualizado correctamente" : "Módulo agregado correctamente",
                        icon: "success",
                        confirmButtonText: "Aceptar"
                    }).then(function() {
                        // Asegurar que el modal esté cerrado después del SweetAlert
                        $('#modal_editar_modulo').modal('hide');
                    });
                } else {
                    Swal.fire({
                        title: "Error",
                        text: response.data.message || "Error al guardar el módulo",
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                }
            })
            .catch(function(error) {
                console.error('Error en la petición:', error);
                console.error('Respuesta del error:', error.response);
                
                // Si el error es 200 pero hay un problema en la respuesta
                if (error.response && error.response.status === 200) {
                    $('#modal_editar_modulo').modal('hide');
                    th.limpiar_formulario_modulo();
                    console.log('Llamando a cargar_modulos() después de guardar (catch)...');
                    th.cargar_modulos();
                    Swal.fire({
                        title: "¡Éxito!",
                        text: isEditing ? "Módulo actualizado correctamente" : "Módulo agregado correctamente",
                        icon: "success",
                        confirmButtonText: "Aceptar"
                    });
                } else {
                    Swal.fire({
                        title: "Error",
                        text: "Error al guardar el módulo",
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                }
            });
        },
        quitar_modulo(modulo) {
            let th = this;
            
            // Confirmar la acción
            Swal.fire({
                title: "¿Estás seguro?",
                text: `¿Deseas quitar el módulo '${modulo.NOMBRE}' de esta instancia?`,
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Sí, quitar",
                cancelButtonText: "Cancelar"
            }).then((result) => {
                if (result.isConfirmed) {
                    th.ejecutar_quitar_modulo(modulo);
                }
            });
        },
        
        ejecutar_quitar_modulo(modulo) {
            let th = this;
            
            Swal.fire({
                title: "Quitando módulo...",
                text: "Por favor espera",
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Llamar al endpoint para desvincular el módulo
            axios.post(GLOBAL_APISERVER + '/private/superadmin/intancia-usuario-modulo-quitar/', datos, {
                data: {
                    ID_INSTANCIA: id_instancia,
                    ID_MODULO: modulo.ID
                }
            })
            .then(response => {
                console.log('Módulo quitado:', response.data);
                if (response.data.response === 'success') {
                    Swal.fire({
                        title: "¡Módulo quitado!",
                        text: `El módulo '${modulo.NOMBRE}' ha sido desvinculado de la instancia`,
                        icon: "success",
                        confirmButtonText: "Aceptar"
                    }).then(() => {
                        // Recargar los módulos para reflejar el cambio
                        th.cargar_modulos();
                    });
                } else {
                    throw new Error(response.data.message || "Error al quitar el módulo");
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    title: "Error",
                    text: error.message || "Error al quitar el módulo. Intenta de nuevo.",
                    icon: "error",
                    confirmButtonText: "Aceptar"
                });
            });
        },
        abrir_modal_agregar_usuario() {
            console.log('Abriendo modal para agregar usuario');
            this.limpiar_formulario_usuario();
            $('#modal_agregar_usuario').modal('show');
        },
        
        limpiar_formulario_usuario() {
            this.nuevo_usuario = {
                NOMBRE: '',
                EMAIL: '',
                USUARIO: '',
                PASSWORD: ''
            };
            this.mostrar_password = false;
        },
        
        validar_formulario_usuario() {
            return this.nuevo_usuario.NOMBRE.trim() !== '' &&
                   this.nuevo_usuario.EMAIL.trim() !== '' &&
                   this.nuevo_usuario.USUARIO.trim() !== '' &&
                   this.nuevo_usuario.PASSWORD.trim() !== '' &&
                   this.nuevo_usuario.PASSWORD.length >= 6;
        },
        
        crear_usuario() {
            if (!this.validar_formulario_usuario()) {
            Swal.fire({
                    title: "Campos incompletos",
                    text: "Por favor completa todos los campos requeridos",
                    icon: "warning",
                confirmButtonText: "Aceptar"
                });
                return;
            }
            
            this.ejecutar_creacion_usuario();
        },
        
        ejecutar_creacion_usuario() {
            let th = this;
            
            Swal.fire({
                title: "Creando usuario...",
                text: "Por favor espera",
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Primero crear el usuario
            axios.post(GLOBAL_APISERVER + '/private/superadmin/usuarios/crear/', this.nuevo_usuario)
            .then(response => {
                console.log('Usuario creado:', response.data);
                if (response.data.response === 'success') {
                    const id_usuario_creado = response.data.data.id_usuario;
                    
                    // Luego conectar el usuario a la instancia
                    return axios.post(GLOBAL_APISERVER + '/private/superadmin/instancia/conectar_usuario/', {
                        id_usuario: id_usuario_creado,
                        id_instancia: id_instancia
                    });
                } else {
                    throw new Error(response.data.message || "Error al crear usuario");
                }
            })
            .then(response => {
                console.log('Usuario conectado:', response.data);
                if (response.data.response === 'success') {
                    Swal.fire({
                        title: "¡Usuario creado!",
                        text: `${this.nuevo_usuario.NOMBRE} ha sido creado y conectado a la instancia`,
                        icon: "success",
                confirmButtonText: "Aceptar"
                    }).then(() => {
                        // Cerrar modal y recargar usuarios
                        $('#modal_agregar_usuario').modal('hide');
                        th.cargar_usuarios();
                        th.limpiar_formulario_usuario();
                    });
                } else {
                    throw new Error(response.data.message || "Error al conectar usuario");
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    title: "Error",
                    text: error.message || "Error al crear o conectar usuario. Intenta de nuevo.",
                    icon: "error",
                    confirmButtonText: "Aceptar"
                });
            });
        },
        
        abrir_modal_conectar_usuario() {
            console.log('Abriendo modal para conectar usuario existente');
            this.limpiar_busqueda_usuarios();
            $('#modal_conectar_usuario').modal('show');
        },
        seleccionar_usuario(usuario) {
            console.log('Usuario seleccionado:', usuario);
            this.cargar_datos_usuario_editar(usuario);
            $('#modal_editar_usuario').modal('show');
        },
        quitar_usuario(usuario) {
            // Aquí iría la llamada al endpoint para quitar usuario de la instancia
            // Por ahora solo lo removemos del array local
            this.usuarios_asignados = this.usuarios_asignados.filter(u => u.ID_USUARIO !== usuario.ID_USUARIO);
            
            Swal.fire(
                "¡Usuario removido!",
                `${usuario.NOMBRE} ha sido removido de la instancia`,
                "success"
            );
        },
        
        archivar_usuario(usuario) {
            this.ejecutar_archivar_usuario(usuario);
        },
        
        ejecutar_archivar_usuario(usuario) {
            let th = this;
            
            Swal.fire({
                title: "Archivando usuario...",
                text: "Por favor espera",
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            axios.post(GLOBAL_APISERVER + '/private/superadmin/usuarios/archivar/', {
                id: usuario.ID_USUARIO
            })
            .then(response => {
                console.log('Usuario archivado:', response.data);
                if (response.data.response === 'success') {
                    Swal.fire({
                        title: "¡Usuario archivado!",
                        text: `${usuario.NOMBRE} ha sido archivado exitosamente`,
                        icon: "success",
                        confirmButtonText: "Aceptar"
                    }).then(() => {
                        // Recargar usuarios para reflejar el cambio
                        th.cargar_usuarios();
                    });
                } else {
                    Swal.fire({
                        title: "Error",
                        text: response.data.message || "Error al archivar usuario",
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                }
            })
            .catch(error => {
                console.error('Error al archivar usuario:', error);
                Swal.fire({
                    title: "Error",
                    text: "Error al archivar usuario. Intenta de nuevo.",
                    icon: "error",
                    confirmButtonText: "Aceptar"
                });
            });
        },
        
        cargar_datos_usuario_editar(usuario) {
            this.usuario_editar = {
                ID: usuario.ID_USUARIO,
                NOMBRE: usuario.NOMBRE,
                EMAIL: usuario.EMAIL,
                USUARIO: usuario.USUARIO,
                TELEFONO: usuario.TELEFONO || '',
                NOTAS: usuario.NOTAS || ''
            };
        },
        
        limpiar_formulario_editar_usuario() {
            this.usuario_editar = {
                ID: '',
                NOMBRE: '',
                EMAIL: '',
                USUARIO: '',
                TELEFONO: '',
                NOTAS: ''
            };
        },
        
        validar_formulario_editar_usuario() {
            return this.usuario_editar.NOMBRE.trim() !== '' &&
                   this.usuario_editar.EMAIL.trim() !== '' &&
                   this.usuario_editar.USUARIO.trim() !== '';
        },
        
        guardar_cambios_usuario() {
            if (!this.validar_formulario_editar_usuario()) {
                Swal.fire({
                    title: "Campos incompletos",
                    text: "Por favor completa todos los campos requeridos",
                    icon: "warning",
                    confirmButtonText: "Aceptar"
                });
                return;
            }
            
            this.ejecutar_actualizacion_usuario();
        },
        
        ejecutar_actualizacion_usuario() {
            let th = this;
            
            Swal.fire({
                title: "Guardando cambios...",
                text: "Por favor espera",
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Preparar datos para enviar
            const datos_actualizar = {
                id: this.usuario_editar.ID,
                NOMBRE: this.usuario_editar.NOMBRE,
                EMAIL: this.usuario_editar.EMAIL,
                USUARIO: this.usuario_editar.USUARIO,
                TELEFONO: this.usuario_editar.TELEFONO,
                NOTAS: this.usuario_editar.NOTAS
            };
            
            axios.post(GLOBAL_APISERVER + '/private/superadmin/usuarios/actualizar/', datos_actualizar)
            .then(response => {
                console.log('Usuario actualizado:', response.data);
                if (response.data.response === 'success') {
                    Swal.fire({
                        title: "¡Cambios guardados!",
                        text: `${this.usuario_editar.NOMBRE} ha sido actualizado exitosamente`,
                        icon: "success",
                        confirmButtonText: "Aceptar"
                    }).then(() => {
                        // Cerrar modal y recargar usuarios
                        $('#modal_editar_usuario').modal('hide');
                        th.cargar_usuarios();
                        th.limpiar_formulario_editar_usuario();
                    });
                } else {
                    Swal.fire({
                        title: "Error",
                        text: response.data.message || "Error al actualizar usuario",
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                }
            })
            .catch(error => {
                console.error('Error al actualizar usuario:', error);
                Swal.fire({
                    title: "Error",
                    text: "Error al actualizar usuario. Intenta de nuevo.",
                    icon: "error",
                    confirmButtonText: "Aceptar"
                });
            });
        },
        
        cambiar_password_usuario(usuario) {
            console.log('Cambiando password para usuario:', usuario);
            this.usuario_password = {
                ID: usuario.ID_USUARIO,
                NOMBRE: usuario.NOMBRE,
                NUEVA_PASSWORD: '',
                CONFIRMAR_PASSWORD: ''
            };
            this.mostrar_password_cambiar = false;
            $('#modal_cambiar_password').modal('show');
        },
        
        limpiar_formulario_password() {
            this.usuario_password = {
                ID: '',
                NOMBRE: '',
                NUEVA_PASSWORD: '',
                CONFIRMAR_PASSWORD: ''
            };
            this.mostrar_password_cambiar = false;
        },
        
        validar_formulario_password() {
            return this.usuario_password.NUEVA_PASSWORD.trim() !== '' &&
                   this.usuario_password.NUEVA_PASSWORD.length >= 6 &&
                   this.usuario_password.NUEVA_PASSWORD === this.usuario_password.CONFIRMAR_PASSWORD;
        },
        
        guardar_nueva_password() {
            if (!this.validar_formulario_password()) {
                let mensaje = "Por favor completa todos los campos requeridos";
                if (this.usuario_password.NUEVA_PASSWORD !== this.usuario_password.CONFIRMAR_PASSWORD) {
                    mensaje = "Las contraseñas no coinciden";
                } else if (this.usuario_password.NUEVA_PASSWORD.length < 6) {
                    mensaje = "La contraseña debe tener al menos 6 caracteres";
                }
                
                Swal.fire({
                    title: "Error de validación",
                    text: mensaje,
                    icon: "warning",
                    confirmButtonText: "Aceptar"
                });
                return;
            }
            
            this.ejecutar_cambio_password();
        },
        
        ejecutar_cambio_password() {
            let th = this;
            
            Swal.fire({
                title: "Cambiando contraseña...",
                text: "Por favor espera",
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            axios.post(GLOBAL_APISERVER + '/private/superadmin/usuarios/cambiar_password/', {
                id: this.usuario_password.ID,
                NUEVA_PASSWORD: this.usuario_password.NUEVA_PASSWORD
            })
            .then(response => {
                console.log('Contraseña cambiada:', response.data);
                if (response.data.response === 'success') {
                    Swal.fire({
                        title: "¡Contraseña cambiada!",
                        text: `La contraseña de ${this.usuario_password.NOMBRE} ha sido actualizada exitosamente`,
                        icon: "success",
                        confirmButtonText: "Aceptar"
                    }).then(() => {
                        // Cerrar modal y limpiar formulario
                        $('#modal_cambiar_password').modal('hide');
                        th.limpiar_formulario_password();
                    });
                } else {
                    Swal.fire({
                        title: "Error",
                        text: response.data.message || "Error al cambiar contraseña",
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                }
            })
            .catch(error => {
                console.error('Error al cambiar contraseña:', error);
                Swal.fire({
                    title: "Error",
                    text: "Error al cambiar contraseña. Intenta de nuevo.",
                    icon: "error",
                    confirmButtonText: "Aceptar"
                });
            });
        },
        
        reactivar_usuario(usuario) {
            this.ejecutar_reactivar_usuario(usuario);
        },
        
        ejecutar_reactivar_usuario(usuario) {
            let th = this;
            
            Swal.fire({
                title: "Reactivando usuario...",
                text: "Por favor espera",
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            axios.post(GLOBAL_APISERVER + '/private/superadmin/usuarios/reactivar/', {
                id: usuario.ID_USUARIO
            })
            .then(response => {
                console.log('Usuario reactivado:', response.data);
                if (response.data.response === 'success') {
                    Swal.fire({
                        title: "¡Usuario reactivado!",
                        text: `${usuario.NOMBRE} ha sido reactivado exitosamente`,
                        icon: "success",
                        confirmButtonText: "Aceptar"
                    }).then(() => {
                        // Recargar usuarios para reflejar el cambio
                        th.cargar_usuarios();
                    });
                } else {
                    Swal.fire({
                        title: "Error",
                        text: response.data.message || "Error al reactivar usuario",
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                }
            })
            .catch(error => {
                console.error('Error al reactivar usuario:', error);
                Swal.fire({
                    title: "Error",
                    text: "Error al reactivar usuario. Intenta de nuevo.",
                    icon: "error",
                    confirmButtonText: "Aceptar"
                });
            });
        },
        
        gestionar_permisos_usuario(usuario) {
            console.log('Gestionando permisos para usuario:', usuario);
            this.usuario_permisos = {
                ID: usuario.ID_USUARIO,
                NOMBRE: usuario.NOMBRE,
                modulos_permisos: []
            };
            this.cargando_permisos = true;
            $('#modal_permisos_usuario').modal('show');
            this.cargar_permisos_usuario();
            
            // Configurar eventos de collapse después de que se cargue el modal
            setTimeout(() => {
                this.configurar_eventos_collapse();
            }, 500);
        },
        
        configurar_vista_inicio_usuario(usuario) {
            let th = this;
            this.usuario_vista_inicio.ID = usuario.ID_USUARIO;
            this.usuario_vista_inicio.NOMBRE = usuario.NOMBRE;
            this.usuario_vista_inicio.ID_VISTA_INICIO = null;
            this.vistas_disponibles_usuario = [];
            this.cargando_vistas_usuario = true;
            
            $('#modal_vista_inicio_usuario').modal('show');
            
            this.cargar_vistas_disponibles_usuario(usuario.ID_USUARIO);
            this.cargar_vista_inicio_actual_usuario(usuario.ID_USUARIO);
        },
        
        cargar_vistas_disponibles_usuario: function(id_usuario) {
            let th = this;
            axios.get(GLOBAL_APISERVER + '/private/superadmin/usuario/vistas-disponibles/?id_usuario=' + id_usuario + '&id_instancia=' + id_instancia)
                .then(function(response) {
                    if(response.data.response === "success" && response.data.data) {
                        th.vistas_disponibles_usuario = response.data.data.map(v => ({
                            ID: Number(v.ID),
                            NOMBRE: v.NOMBRE,
                            RUTA: v.RUTA,
                            MODULO: v.MODULO
                        }));
                        th.cargando_vistas_usuario = false;
                    } else {
                        th.vistas_disponibles_usuario = [];
                        th.cargando_vistas_usuario = false;
                    }
                })
                .catch(function(error) {
                    console.error('Error al cargar vistas del usuario:', error);
                    th.vistas_disponibles_usuario = [];
                    th.cargando_vistas_usuario = false;
                });
        },
        
        cargar_vista_inicio_actual_usuario: function(id_usuario) {
            let th = this;
            axios.get(GLOBAL_APISERVER + '/private/superadmin/usuario/vista-inicio/?id_usuario=' + id_usuario)
                .then(function(response) {
                    if(response.data.response === "success" && response.data.vista) {
                        th.usuario_vista_inicio.ID_VISTA_INICIO = Number(response.data.vista.ID);
                    } else {
                        th.usuario_vista_inicio.ID_VISTA_INICIO = null;
                    }
                })
                .catch(function(error) {
                    console.error('Error al cargar vista de inicio del usuario:', error);
                    th.usuario_vista_inicio.ID_VISTA_INICIO = null;
                });
        },
        
        guardar_vista_inicio_usuario: function() {
            let th = this;
            let vistaData = {
                id_usuario: this.usuario_vista_inicio.ID,
                id_vista: this.usuario_vista_inicio.ID_VISTA_INICIO
            };
            
            axios.post(GLOBAL_APISERVER + '/private/superadmin/usuario/vista-inicio/', vistaData)
                .then(function(response) {
                    if(response.data.response === "success") {
                        let mensaje = '';
                        if(!th.usuario_vista_inicio.ID_VISTA_INICIO) {
                            mensaje = 'Vista de inicio removida correctamente';
                        } else {
                            const vista_nombre = th.vistas_disponibles_usuario.find(
                                v => v.ID === th.usuario_vista_inicio.ID_VISTA_INICIO
                            )?.NOMBRE || "Vista";
                            mensaje = `Vista de inicio "${vista_nombre}" guardada correctamente`;
                        }
                        
                        Swal.fire({
                            title: "¡Guardado!",
                            text: mensaje,
                            icon: "success",
                            confirmButtonText: "Aceptar"
                        }).then(() => {
                            $('#modal_vista_inicio_usuario').modal('hide');
                            th.limpiar_formulario_vista_inicio();
                        });
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: response.data.message || "Error al guardar vista de inicio",
                            icon: "error",
                            confirmButtonText: "Aceptar"
                        });
                    }
                })
                .catch(function(error) {
                    console.error('Error al guardar vista de inicio:', error);
                    Swal.fire({
                        title: "Error",
                        text: "Error al guardar vista de inicio. Intenta de nuevo.",
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                });
        },
        
        limpiar_formulario_vista_inicio: function() {
            this.usuario_vista_inicio = {
                ID: '',
                NOMBRE: '',
                ID_VISTA_INICIO: null
            };
            this.vistas_disponibles_usuario = [];
            this.cargando_vistas_usuario = false;
        },
        
        cargar_permisos_usuario() {
            let th = this;
            
            axios.get(GLOBAL_APISERVER + '/private/superadmin/modulosvistas/checked/byinstanciausuario/?instancia=' + id_instancia + '&usuario=' + this.usuario_permisos.ID)
                .then(response => {
                    if (response.data.response === 'success') {
                        // Procesar los datos usando la nueva función
                        th.usuario_permisos.modulos_permisos = th.procesar_permisos_modulos(response.data.data);
                        
                        // Procesar íconos SVG
                        th.usuario_permisos.modulos_permisos.forEach(modulo => {
                            if (modulo.ICONO_V2) {
                                modulo.ICONO_V2 = th.procesar_icono_svg(modulo.ICONO_V2);
                            }
                        });
                    } else {
                        th.usuario_permisos.modulos_permisos = [];
                    }
                    th.cargando_permisos = false;
                })
                .catch(error => {
                    console.error('Error al cargar permisos:', error);
                    th.usuario_permisos.modulos_permisos = [];
                    th.cargando_permisos = false;
                });
        },
        
        procesar_permisos_modulos(datos) {
            if (!datos || !Array.isArray(datos)) return [];
            
            return datos.map(modulo => {
                // Contar vistas con permisos
                let vistas_con_permisos = 0;
                if (modulo.VISTAS && Array.isArray(modulo.VISTAS)) {
                    vistas_con_permisos = modulo.VISTAS.filter(vista => vista.CHECKED).length;
                }
                
                // Organizar vistas por jerarquía
                let vistas_organizadas = [];
                if (modulo.VISTAS && Array.isArray(modulo.VISTAS)) {
                    vistas_organizadas = this.organizar_vistas_permisos(modulo.VISTAS);
                }
                
                return {
                    ...modulo,
                    vistas_con_permisos: vistas_con_permisos,
                    vistas_organizadas: vistas_organizadas,
                    collapse_disabled: !modulo.CHECKED
                };
            });
        },
        
        toggle_todas_vistas_modulo(modulo, estadoForzado = null) {
            const nuevoEstado = estadoForzado !== null ? estadoForzado : modulo.CHECKED;

            if (modulo.VISTAS && modulo.VISTAS.length > 0) {
                modulo.VISTAS.forEach(vista => {
                    vista.CHECKED = nuevoEstado;
                });
            }

            this.$forceUpdate();

            // Guardar backend
            if (modulo.VISTAS && modulo.VISTAS.length > 0) {

                const promesas = modulo.VISTAS.map(vista => {
                    return this.guardar_permiso_vista(vista, nuevoEstado);
                });

                Promise.all(promesas)
                    .then(() => {
                        const mensaje = nuevoEstado
                            ? `Permisos otorgados a todas las vistas del módulo ${modulo.NOMBRE_MODULO}`
                            : `Permisos removidos de todas las vistas del módulo ${modulo.NOMBRE_MODULO}`;

                        toastr.success(mensaje, '', {
                            timeOut: 2000,
                            progressBar: true,
                            closeButton: true,
                            toastClass: "toast-primary"
                        });

                        this.actualizar_estado_modulo(modulo);
                    })
                    .catch(error => {
                        console.error('Error al aplicar permisos:', error);
                        toastr.error('Error al aplicar algunos permisos', 'Error', {
                            timeOut: 3000,
                            progressBar: true,
                            closeButton: true,
                            toastClass: "toast-primary"
                        });
                    });
            }
        },

        
        actualizar_estado_modulo(modulo) {
            if (!modulo.VISTAS) return;
            
            const totalVistas = modulo.VISTAS.length;
            const vistasSeleccionadas = modulo.VISTAS.filter(v => v.CHECKED).length;
            
            if (vistasSeleccionadas === 0) {
                modulo.CHECKED = false;
            } else if (vistasSeleccionadas === totalVistas) {
                modulo.CHECKED = true;
            } else {
                modulo.CHECKED = true;
            }
            
            console.log(`Módulo ${modulo.NOMBRE_MODULO}: ${vistasSeleccionadas}/${totalVistas} vistas - CHECKED: ${modulo.CHECKED}`);
        },
        
        limpiar_formulario_permisos() {
            this.usuario_permisos = {
                ID: '',
                NOMBRE: '',
                modulos_permisos: []
            };
            this.cargando_permisos = false;
        },
        
        // Método para verificar si el endpoint de módulos está funcionando
        verificar_endpoint_modulos() {
            console.log('Verificando endpoint de módulos...');
            const datos = {
                ID_INSTANCIA: id_instancia,
                ID_USUARIO: this.usuario_permisos.ID,
                ID_MODULO: 1 // ID de prueba
            };
            
            axios.post(GLOBAL_APISERVER + '/private/superadmin/intancia-usuario-modulo/', datos)
                .then(response => {
                    console.log('Endpoint de módulos funciona:', response.data);
                })
                .catch(error => {
                    console.error('Error en endpoint de módulos:', error);
                });
        },
        
        // Método para manejar el toggle del collapse del módulo
        toggle_collapse_modulo(modulo) {
            if (modulo.collapse_disabled || !modulo.CHECKED) {
                // Mostrar mensaje si intenta abrir un módulo sin permiso
                if (!modulo.CHECKED) {
                    toastr.warning('Primero debes otorgar permiso al módulo', 'Acceso denegado', {
                        timeOut: 3000,
                        progressBar: true,
                        closeButton: true,
                        toastClass: "toast-primary"
                    });
                }
                return; // No hacer nada si está deshabilitado o sin permiso
            }
            
            const collapseId = `collapseModuloPermisos${modulo.ID_MODULO}`;
            const headerId = `headingModuloPermisos${modulo.ID_MODULO}`;
            const collapseElement = document.getElementById(collapseId);
            const headerElement = document.getElementById(headerId);
            
            if (collapseElement && headerElement) {
                // Usar Bootstrap collapse
                $(`#${collapseId}`).collapse('toggle');
                
                // Actualizar el estado del header
                const isExpanded = headerElement.getAttribute('aria-expanded') === 'true';
                headerElement.setAttribute('aria-expanded', !isExpanded);
            }
        },
        
        // Configurar eventos de collapse para actualizar el chevron
        configurar_eventos_collapse() {
            this.usuario_permisos.modulos_permisos.forEach(modulo => {
                const collapseId = `collapseModuloPermisos${modulo.ID_MODULO}`;
                
                $(`#${collapseId}`).on('show.bs.collapse', function() {
                    const headerId = this.getAttribute('aria-labelledby');
                    const headerElement = document.getElementById(headerId);
                    if (headerElement) {
                        headerElement.setAttribute('aria-expanded', 'true');
                    }
                });
                
                $(`#${collapseId}`).on('hide.bs.collapse', function() {
                    const headerId = this.getAttribute('aria-labelledby');
                    const headerElement = document.getElementById(headerId);
                    if (headerElement) {
                        headerElement.setAttribute('aria-expanded', 'false');
                    }
                });
            });
        },
        
        // Método para actualizar el estado visual del módulo
        actualizar_estado_visual_modulo(modulo, habilitado) {
            const headerId = `headingModuloPermisos${modulo.ID_MODULO}`;
            const headerElement = document.getElementById(headerId);
            
            if (headerElement) {
                if (habilitado) {
                    // Habilitar visualmente
                    headerElement.style.cursor = 'pointer';
                    headerElement.style.opacity = '1';
                    headerElement.classList.remove('modulo-deshabilitado');
                } else {
                    // Deshabilitar visualmente
                    headerElement.style.cursor = 'not-allowed';
                    headerElement.style.opacity = '0.6';
                    headerElement.classList.add('modulo-deshabilitado');
                }
            }
        },
        
        // Método para procesar íconos SVG
        procesar_icono_svg(icono_svg) {
            if (!icono_svg) return icono_svg;
            
            // Si ya tiene las clases CSS necesarias, retornarlo tal como está
            if (icono_svg.includes('svg-icon') && icono_svg.includes('svg-icon-primary')) {
                return icono_svg;
            }
            
            // Agregar las clases CSS necesarias si no las tiene
            let icono_procesado = icono_svg;
            
            // Agregar clase svg-icon si no la tiene
            if (!icono_svg.includes('svg-icon')) {
                icono_procesado = icono_procesado.replace('<svg', '<svg class="svg-icon"');
            }
            
            // Agregar clase svg-icon-primary si no la tiene
            if (!icono_svg.includes('svg-icon-primary')) {
                icono_procesado = icono_procesado.replace('class="svg-icon"', 'class="svg-icon svg-icon-primary"');
                // Si no tenía class, agregarlo
                if (!icono_procesado.includes('class=')) {
                    icono_procesado = icono_procesado.replace('<svg', '<svg class="svg-icon svg-icon-primary"');
                }
            }
            
            return icono_procesado;
        },
        
        guardar_permisos_usuario() {
            let th = this;
            
            // Verificar que tenemos datos válidos
            if (!this.usuario_permisos.modulos_permisos || !Array.isArray(this.usuario_permisos.modulos_permisos)) {
                console.error('No hay módulos de permisos válidos');
                Swal.fire({
                    title: "Error",
                    text: "No hay datos de permisos válidos para guardar",
                    icon: "error",
                    confirmButtonText: "Aceptar"
                });
                return;
            }
            
            const datos = {
                id_usuario: this.usuario_permisos.ID,
                id_instancia: id_instancia,
                permisos: this.usuario_permisos.modulos_permisos.map(modulo => ({
                    id_modulo: modulo.ID_MODULO,
                    vistas: (modulo.VISTAS && Array.isArray(modulo.VISTAS)) ? modulo.VISTAS.map(vista => ({
                        id_vista: vista.ID,
                        tiene_permiso: vista.CHECKED || false
                    })) : []
                }))
            };
            
            console.log('Datos a guardar:', datos);
            this.ejecutar_guardar_permisos(datos);
        },
        
        toggle_permiso_modulo(modulo) {
            console.log('Toggle módulo:', modulo);

            Swal.fire({
                title: "Aplicando cambios...",
                text: "Procesando permiso del módulo",
                allowOutsideClick: false,
                onOpen: () => Swal.showLoading()
            });

            const datos = {
                ID_INSTANCIA: id_instancia,
                ID_USUARIO: this.usuario_permisos.ID,
                ID_MODULO: modulo.ID_MODULO
            };

            // Esta función actualiza tanto listas planas como listas con grupos (vistas_hijas)
            const actualizarEstadoVisual = (lista, estado) => {
                if (!lista || !Array.isArray(lista)) return;

                lista.forEach(item => {
                    // 1. Actualizar el item actual
                    if (typeof this.$set === 'function') {
                        this.$set(item, 'CHECKED', estado);
                    } else {
                        item.CHECKED = estado;
                    }

                    // 2. Si es un agrupador y tiene hijas, actualizarlas también
                    if (item.vistas_hijas && Array.isArray(item.vistas_hijas)) {
                        item.vistas_hijas.forEach(hija => {
                            if (typeof this.$set === 'function') {
                                this.$set(hija, 'CHECKED', estado);
                            } else {
                                hija.CHECKED = estado;
                            }
                        });
                    }
                });
            };

            // CASO 1: ACTIVAR EL MÓDULO
            if (modulo.CHECKED) {

                axios.post(GLOBAL_APISERVER + '/private/superadmin/intancia-usuario-modulo/', datos)
                    .then(response => {
                        if (response.data.response === "success") {

                            Swal.fire({
                                title: "¡Permiso otorgado!",
                                text: `Se ha otorgado permiso al módulo ${modulo.NOMBRE_MODULO}`,
                                icon: "success",
                                timer: 1500,
                                showConfirmButton: false
                            });

                            modulo.collapse_disabled = false;

                            actualizarEstadoVisual(modulo.VISTAS, true);
                            actualizarEstadoVisual(modulo.vistas_organizadas, true);
                            if (modulo.VISTAS) modulo.VISTAS = [...modulo.VISTAS];
                            if (modulo.vistas_organizadas) modulo.vistas_organizadas = [...modulo.vistas_organizadas];

                            this.$forceUpdate();

                            this.$nextTick(() => {
                                this.actualizar_estado_visual_modulo(modulo, true);
                            });

                        } else {
                            modulo.CHECKED = false;
                            Swal.fire({ title: "Error", text: response.data.message, icon: "error" });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        modulo.CHECKED = false;
                        Swal.fire({ title: "Error", text: "Error al procesar", icon: "error" });
                    });
                return;
            }

            
            // CASO 2: DESACTIVAR EL MÓDULO
      
            axios.post(GLOBAL_APISERVER + '/private/superadmin/intancia-usuario-modulo-quitar/', datos)
                .then(response => {
                    if (response.data.response === "success") {

                        Swal.fire({
                            title: "¡Permiso removido!",
                            text: `Se ha removido permiso del módulo ${modulo.NOMBRE_MODULO}`,
                            icon: "success",
                            timer: 1500,
                            showConfirmButton: false
                        });

                        modulo.collapse_disabled = true;

                        actualizarEstadoVisual(modulo.VISTAS, false);
                        actualizarEstadoVisual(modulo.vistas_organizadas, false);
                        if (modulo.VISTAS) modulo.VISTAS = [...modulo.VISTAS];
                        if (modulo.vistas_organizadas) modulo.vistas_organizadas = [...modulo.vistas_organizadas];

                        // Cerrar acordeón
                        const collapseId = `collapseModuloPermisos${modulo.ID_MODULO}`;
                        if ($(`#${collapseId}`).length) {
                            $(`#${collapseId}`).collapse('hide');
                        }

                        this.$forceUpdate();
                        this.actualizar_estado_visual_modulo(modulo, false);

                    } else {
                        modulo.CHECKED = true;
                        Swal.fire({ title: "Error", text: response.data.message, icon: "error" });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    modulo.CHECKED = true;
                    Swal.fire({ title: "Error", text: "Error al procesar", icon: "error" });
                });
        },
      
        toggle_permiso_vista(vista, modulo) {
            console.log('Toggle vista:', vista);
            console.log('Estado del módulo:', {
                NOMBRE: modulo.NOMBRE_MODULO,
                CHECKED: modulo.CHECKED,
                collapse_disabled: modulo.collapse_disabled
            });
            
            // Verificar que el módulo tenga permiso antes de permitir cambios en vistas
            // Solo verificar collapse_disabled, no CHECKED, porque CHECKED puede estar en estado indeterminado
            if (modulo.collapse_disabled) {
               /* toastr.warning('Primero debes otorgar permiso al módulo', 'Acceso denegado', {
                    timeOut: 3000,
                    progressBar: true,
                    closeButton: true,
                    toastClass: "toast-primary"
                });
                // Revertir el cambio
                vista.CHECKED = !vista.CHECKED;
                return;*/
            }
            
            // Deshabilitar temporalmente el switch para evitar clics múltiples
            const switchElement = document.querySelector(`input[type="checkbox"][data-vista-id="${vista.ID}"]`);
            if (switchElement) {
                switchElement.disabled = true;
            }
            
            // Debug adicional para entender el estado
            console.log('Permitiendo cambio de permiso para vista:', vista.NOMBRE);
            console.log('Módulo collapse_disabled:', modulo.collapse_disabled);
            console.log('Módulo CHECKED:', modulo.CHECKED);
            
            // Guardar el permiso inmediatamente
            this.guardar_permiso_vista(vista, vista.CHECKED).then(() => {
                // Mostrar feedback visual
                const mensaje = vista.CHECKED ? 
                    `Permiso otorgado a "${vista.NOMBRE}"` : 
                    `Permiso removido de "${vista.NOMBRE}"`;
                
                // Toast sutil para no interrumpir la experiencia
                toastr.success(mensaje, '', {
                    timeOut: 2000,
                    progressBar: true,
                    closeButton: true,
                    positionClass: "toast-top-right",
                    toastClass: "toast-primary"
                });
                
                // Actualizar el estado del módulo padre - SOLO para UI, no para lógica de permisos
                if (modulo && modulo.VISTAS) {
                    const totalVistas = modulo.VISTAS.length;
                    const vistasSeleccionadas = modulo.VISTAS.filter(v => v.CHECKED).length;
                    
                    if (vistasSeleccionadas === 0) {
                        modulo.CHECKED = false;
                    } else if (vistasSeleccionadas === totalVistas) {
                        modulo.CHECKED = true;
                    } else {
                        // Estado indeterminado - el módulo sigue activo pero no todas las vistas están seleccionadas
                        modulo.CHECKED = true; // Mantener el módulo como activo visualmente
                        console.log('Estado indeterminado del módulo:', modulo.NOMBRE_MODULO, '- Módulo activo con vistas parciales');
                    }
                    
                    this.$forceUpdate();
                }
                
                // Rehabilitar el switch después de un pequeño delay
                setTimeout(() => {
                    if (switchElement) {
                        switchElement.disabled = false;
                    }
                }, 500);
            }).catch(error => {
                console.error('Error al cambiar permiso de vista:', error);
                // Revertir el cambio en la UI si falla
                vista.CHECKED = !vista.CHECKED;
                
                // Rehabilitar el switch inmediatamente en caso de error
                if (switchElement) {
                    switchElement.disabled = false;
                }
                
                toastr.error('Error al aplicar el cambio de permiso', 'Error', {
                    timeOut: 3000,
                    progressBar: true,
                    closeButton: true,
                    toastClass: "toast-primary"
                });
            });
        },
        
        guardar_permiso_vista(vista, tiene_permiso) {
            const datos = {
                ID_INSTANCIA: id_instancia,
                ID_USUARIO: this.usuario_permisos.ID,
                ID_VISTA: vista.ID
            };
            
            console.log('Guardando permiso vista:', {
                vista: vista.NOMBRE,
                tiene_permiso: tiene_permiso,
                datos: datos
            });
            
            if (tiene_permiso) {
                // Dar permiso - ACTIVAR VISTA
                return axios.post(GLOBAL_APISERVER + '/private/superadmin/intancia-usuario-vista/', datos)
                    .then(response => {
                        if (response.data.response === "success") {
                            console.log('Permiso otorgado a vista:', vista.NOMBRE);
                            return response.data;
                        } else {
                            console.error('Error al otorgar permiso:', response.data.message);
                            throw new Error(response.data.message || 'Error al otorgar permiso');
                        }
                    })
                    .catch(error => {
                        console.error('Error al otorgar permiso:', error);
                        throw error;
                    });
            } else {
                // Quitar permiso - DESACTIVAR VISTA
                return axios.post(GLOBAL_APISERVER + '/private/superadmin/intancia-usuario-vista-quitar/', datos)
                    .then(response => {
                        if (response.data.response === "success") {
                            console.log('Permiso removido de vista:', vista.NOMBRE);
                            return response.data;
                        } else {
                            console.error('Error al remover permiso:', response.data.message);
                            throw new Error(response.data.message || 'Error al remover permiso');
                        }
                    })
                    .catch(error => {
                        console.error('Error al remover permiso:', error);
                        throw error;
                    });
            }
        },
        
        ejecutar_guardar_permisos(datos) {
            let th = this;
            
            Swal.fire({
                title: "Guardando permisos...",
                text: "Por favor espera",
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            axios.post(GLOBAL_APISERVER + '/private/superadmin/usuarios/guardar_permisos/', datos)
                .then(response => {
                    if (response.data.response === 'success') {
                        Swal.fire({
                            title: "¡Permisos guardados!",
                            text: `Los permisos de ${this.usuario_permisos.NOMBRE} han sido actualizados exitosamente`,
                            icon: "success",
                            confirmButtonText: "Aceptar"
                        }).then(() => {
                            $('#modal_permisos_usuario').modal('hide');
                            th.limpiar_formulario_permisos();
                        });
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: response.data.message || "Error al guardar permisos",
                            icon: "error",
                            confirmButtonText: "Aceptar"
                        });
                    }
                })
                .catch(error => {
                    console.error('Error al guardar permisos:', error);
                    Swal.fire({
                        title: "Error",
                        text: "Error al guardar permisos. Intenta de nuevo.",
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                });
        },
        
        buscar_usuarios() {
            if (this.busqueda_usuario.length < 3) {
                this.usuarios_disponibles = [];
                this.buscando_usuarios = false;
                return;
            }
            
            // Limpiar timeout anterior si existe
            if (this.timeout_busqueda) {
                clearTimeout(this.timeout_busqueda);
            }
            
            // Crear nuevo timeout para debounce
            this.timeout_busqueda = setTimeout(() => {
                this.ejecutar_busqueda_usuarios();
            }, 300);
        },
        
        ejecutar_busqueda_usuarios() {
            this.buscando_usuarios = true;
            
            const url = GLOBAL_APISERVER + '/private/superadmin/usuarios/disponibles/?busqueda=' + encodeURIComponent(this.busqueda_usuario) + '&id_instancia=' + id_instancia;
            
            axios.get(url)
                .then(response => {
                    if (response.data.response === 'success') {
                        this.usuarios_disponibles = response.data.data;
                    } else {
                        this.usuarios_disponibles = [];
                        console.error('Error al buscar usuarios:', response.data.message);
                    }
                    this.buscando_usuarios = false;
                })
                .catch(error => {
                    console.error('Error al buscar usuarios:', error);
                    this.usuarios_disponibles = [];
                    this.buscando_usuarios = false;
                });
        },
        
        conectar_usuario(usuario) {
            this.ejecutar_conexion_usuario(usuario);
        },
        
        ejecutar_conexion_usuario(usuario) {
            let th = this;
            
            Swal.fire({
                title: "Conectando usuario...",
                text: "Por favor espera",
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            axios.post(GLOBAL_APISERVER + '/private/superadmin/instancia/conectar_usuario/', {
                id_usuario: usuario.ID,
                id_instancia: id_instancia
            })
            .then(response => {
                console.log('Usuario conectado:', response.data);
                if (response.data.response === 'success') {
                    Swal.fire({
                        title: "¡Usuario conectado!",
                        text: `${usuario.NOMBRE} ha sido conectado a la instancia`,
                        icon: "success",
                        confirmButtonText: "Aceptar"
                    }).then(() => {
                        // Cerrar modal y recargar usuarios
                        $('#modal_conectar_usuario').modal('hide');
                        console.log('Recargando usuarios después de conectar...');
                        th.cargar_usuarios();
                        th.limpiar_busqueda_usuarios();
                    });
                } else {
                    Swal.fire({
                        title: "Error",
                        text: response.data.message || "Error al conectar usuario",
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                }
            })
            .catch(error => {
                console.error('Error al conectar usuario:', error);
                Swal.fire({
                    title: "Error",
                    text: "Error al conectar usuario. Intenta de nuevo.",
                    icon: "error",
                    confirmButtonText: "Aceptar"
                });
            });
        },
        
        limpiar_busqueda_usuarios() {
            // Limpiar timeout si existe
            if (this.timeout_busqueda) {
                clearTimeout(this.timeout_busqueda);
                this.timeout_busqueda = null;
            }
            
            this.busqueda_usuario = '';
            this.usuarios_disponibles = [];
            this.buscando_usuarios = false;
        },
        

        
        moverModuloArriba(modulo) {
            const idx = this.modulos_asignados.findIndex(m => m.ID === modulo.ID);
            if (idx > 0) {
                const temp = this.modulos_asignados[idx - 1];
                this.$set(this.modulos_asignados, idx - 1, modulo);
                this.$set(this.modulos_asignados, idx, temp);
            }
        },
        moverModuloAbajo(modulo) {
            const idx = this.modulos_asignados.findIndex(m => m.ID === modulo.ID);
            if (idx < this.modulos_asignados.length - 1) {
                const temp = this.modulos_asignados[idx + 1];
                this.$set(this.modulos_asignados, idx + 1, modulo);
                this.$set(this.modulos_asignados, idx, temp);
            }
        },
        
        toggle_vistas_archivadas: function() {
            this.mostrar_vistas_archivadas = !this.mostrar_vistas_archivadas;
            console.log('Mostrar vistas archivadas:', this.mostrar_vistas_archivadas);
            
            // Proporcionar feedback visual
            if (this.mostrar_vistas_archivadas) {
                // Mostrar toast o notificación sutil
                console.log('Vistas archivadas mostradas');
            } else {
                // Ocultar toast o notificación sutil
                console.log('Vistas archivadas ocultadas');
            }
        },
        formatearFecha: function(fecha) {
            if (!fecha) return '';
            
            const meses = [
                'Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun',
                'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'
            ];
            
            const date = new Date(fecha);
            const dia = date.getDate().toString().padStart(2, '0');
            const mes = meses[date.getMonth()];
            const año = date.getFullYear();
            
            return `${dia} ${mes} ${año}`;
        },
        cargar_estadisticas: function() {
            let th = this;
            if (id_instancia) {
                console.log('Cargando estadísticas de instancia con ID:', id_instancia);
                axios.get(GLOBAL_APISERVER + '/private/superadmin/instancia/estadisticas/?id=' + id_instancia)
                    .then(function(response) {
                        console.log('Respuesta de estadísticas:', response.data);
                        if (response.data.response === "success" && response.data.data) {
                            let data = response.data.data;
                            th.estadisticas = {
                                usuarios_activos: data.usuarios_activos || 0,
                                modulos_asignados: data.modulos_asignados || 0,
                                sesiones_historicas: data.sesiones_historicas || 0,
                                ultimas_sesiones: data.ultimas_sesiones || []
                            };
                            console.log('Estadísticas cargadas:', th.estadisticas);
                        } else {
                            console.error('Error al cargar estadísticas:', response.data);
                        }
                    })
                    .catch(function(error) {
                        console.error('Error en la petición de estadísticas:', error);
                    });
            } else {
                console.log('No se proporcionó ID de instancia para estadísticas');
            }
        },
        cargar_archivos_huerfanos: function(modulo_key) {
            let th = this;
            return new Promise((resolve) => {
                axios.get(GLOBAL_APISERVER + '/private/usuarios/archivos_huerfanos/?modulo=' + modulo_key)
                    .then(function(response) {
                        if (response.data.response === "success" && response.data.data) {
                            resolve(response.data.data);
                        } else {
                            resolve([]);
                        }
                    })
                    .catch(function() {
                        resolve([]);
                    });
            });
        },
        
        cargar_sesiones_filtradas: function() {
            let th = this;
            if (id_instancia) {
                console.log('Cargando sesiones filtradas para instancia:', id_instancia);
                
                let params = new URLSearchParams();
                params.append('id', id_instancia);
                
                if (th.filtros_sesiones.busqueda) {
                    params.append('busqueda', th.filtros_sesiones.busqueda);
                }
                if (th.filtros_sesiones.fecha_inicio) {
                    params.append('fecha_inicio', th.filtros_sesiones.fecha_inicio);
                }
                if (th.filtros_sesiones.fecha_fin) {
                    params.append('fecha_fin', th.filtros_sesiones.fecha_fin);
                }
                
                axios.get(GLOBAL_APISERVER + '/private/superadmin/instancia/sesiones_filtradas/?' + params.toString())
                    .then(function(response) {
                        console.log('Respuesta de sesiones filtradas:', response.data);
                        if (response.data.response === "success") {
                            th.sesiones_filtradas = response.data.data || [];
                            th.total_sesiones = response.data.total_resultados || 0;
                            console.log('Sesiones filtradas cargadas:', th.sesiones_filtradas.length);
                        } else {
                            console.error('Error al cargar sesiones filtradas:', response.data);
                            th.sesiones_filtradas = [];
                            th.total_sesiones = 0;
                        }
                    })
                    .catch(function(error) {
                        console.error('Error en la petición de sesiones filtradas:', error);
                        th.sesiones_filtradas = [];
                        th.total_sesiones = 0;
                    });
            } else {
                console.log('No se proporcionó ID de instancia para sesiones filtradas');
            }
        },
        
        limpiar_filtros_sesiones: function() {
            this.filtros_sesiones = {
                busqueda: '',
                fecha_inicio: '',
                fecha_fin: ''
            };
            this.cargar_sesiones_filtradas();
        },
        
        ver_sesiones_usuario: function(usuario) {
            this.usuario_sesiones = {
                ID_USUARIO: usuario.ID_USUARIO,
                NOMBRE: usuario.NOMBRE,
                EMAIL: usuario.EMAIL,
                USUARIO: usuario.USUARIO
            };
            this.cargar_sesiones_usuario(usuario.ID_USUARIO);
            $('#modal_sesiones_usuario').modal('show');
        },
        
        cargar_sesiones_usuario: function(id_usuario) {
            let th = this;
            if (id_instancia && id_usuario) {
                console.log('Cargando sesiones del usuario:', id_usuario, 'en instancia:', id_instancia);
                
                axios.get(GLOBAL_APISERVER + '/private/superadmin/instancia/sesiones_usuario/?id_instancia=' + id_instancia + '&id_usuario=' + id_usuario)
                    .then(function(response) {
                        console.log('Respuesta de sesiones del usuario:', response.data);
                        if (response.data.response === "success") {
                            th.sesiones_usuario = response.data.data || [];
                            console.log('Sesiones del usuario cargadas:', th.sesiones_usuario.length);
                        } else {
                            console.error('Error al cargar sesiones del usuario:', response.data);
                            th.sesiones_usuario = [];
                        }
                    })
                    .catch(function(error) {
                        console.error('Error en la petición de sesiones del usuario:', error);
                        th.sesiones_usuario = [];
                    });
            } else {
                console.log('No se proporcionó ID de instancia o usuario para cargar sesiones');
            }
        },
        
        limpiar_sesiones_usuario: function() {
            this.sesiones_usuario = [];
            this.usuario_sesiones = {
                ID_USUARIO: '',
                NOMBRE: '',
                EMAIL: '',
                USUARIO: ''
            };
        },
        cargar_modulos: function() {
            let th = this;
            console.log('Iniciando carga de módulos para instancia:', id_instancia);
            if (id_instancia) {
                axios.get(GLOBAL_APISERVER + '/private/superadmin/instancia/modulos/?id=' + id_instancia)
                    .then(function(response) {
                        console.log('Respuesta de carga de módulos:', response.data);
                        if (response.data.response === "success" && response.data.data) {
                            th.modulos_asignados = response.data.data.sort(function(a, b) {
                                const ordenA = a.ORDEN || 0;
                                const ordenB = b.ORDEN || 0;
                                return ordenA - ordenB;
                            });
                            console.log('Módulos ordenados:', th.modulos_asignados);
                            th.modulos_asignados.forEach(function(modulo) {
                                if (modulo.vistas && modulo.vistas.length > 0) {
                                    modulo.vistas.forEach(function(vista) {
                                        th.$set(vista, 'archivo_php_existe', false);
                                        th.$set(vista, 'archivo_js_existe', false);
                                    });
                                }
                            });
                            const promesas = [];
                            th.modulos_asignados.forEach(function(modulo) {
                                if (modulo.vistas && modulo.vistas.length > 0) {
                                    modulo.vistas.forEach(function(vista) {
                                        const promesa = th.verificarArchivosVista(vista.SCRIPT)
                                            .then(function(archivos_validados) {
                                                th.$set(vista, 'archivo_php_existe', archivos_validados.archivo_php_existe);
                                                th.$set(vista, 'archivo_js_existe', archivos_validados.archivo_js_existe);
                                            });
                                        promesas.push(promesa);
                                    });
                                }
                            });
                            Promise.all(promesas).then(function() {
                                // Una vez cargados los módulos, agregar los archivos huérfanos a cada módulo
                                const promesas_huerfanos = [];
                                th.modulos_asignados.forEach(function(modulo) {
                                    if (modulo.KEY) {
                                        const promesa = th.cargar_archivos_huerfanos(modulo.KEY)
                                            .then(function(archivos_huerfanos) {
                                                if (archivos_huerfanos && archivos_huerfanos.length > 0) {
                                                    let vistas_huerfanas = archivos_huerfanos.map(function(archivo) {
                                                        return {
                                                            ID: null,
                                                            NOMBRE: null,
                                                            SCRIPT: archivo.script,
                                                            archivo_php_existe: archivo.archivo_php_existe,
                                                            archivo_js_existe: archivo.archivo_js_existe,
                                                            ambos_existen: archivo.ambos_existen,
                                                            es_huerfano: true
                                                        };
                                                    });
                                                    if (!modulo.vistas) {
                                                        modulo.vistas = [];
                                                    }
                                                    modulo.vistas = modulo.vistas.concat(vistas_huerfanas);
                                                }
                                            });
                                        promesas_huerfanos.push(promesa);
                                    }
                                });
                                Promise.all(promesas_huerfanos).then(function() {
                                    console.log('Carga de módulos completada. Total módulos:', th.modulos_asignados.length);
                                    // Los archivos huérfanos se han agregado a cada módulo
                                    // Reinicializar tooltips después de cargar los datos
                                    th.$nextTick(function() {
                                        $('[data-toggle="tooltip"]').tooltip();
                                    });
                                });
                            });
                        } else {
                            console.log('No se recibieron datos válidos de módulos');
                        }
                    })
                    .catch(function(error) {
                        console.error('Error al cargar módulos:', error);
                    });
            } else {
                console.log('No se proporcionó ID de instancia para módulos');
            }
        },
        
        cargar_usuarios: function() {
            let th = this;
            if (id_instancia) {
                console.log('Cargando usuarios de instancia con ID:', id_instancia);
                console.log('URL del endpoint:', GLOBAL_APISERVER + '/private/superadmin/usuarios/byinstancia/array/?instancia=' + id_instancia);
                axios.get(GLOBAL_APISERVER + '/private/superadmin/usuarios/byinstancia/array/?instancia=' + id_instancia)
                    .then(function(response) {
                        console.log('Respuesta completa de usuarios:', response);
                        console.log('Respuesta de usuarios:', response.data);
                        if (response.data.response === "success") {
                            const todos_usuarios = response.data.data || [];
                            // Separar usuarios activos e inactivos
                            th.usuarios_asignados = todos_usuarios.filter(usuario => usuario.ACTIVO == 1);
                            th.usuarios_inactivos = todos_usuarios.filter(usuario => usuario.ACTIVO == 0);
                            console.log('Total de usuarios activos cargados:', th.usuarios_asignados.length);
                            console.log('Total de usuarios inactivos cargados:', th.usuarios_inactivos.length);
                            console.log('Usuarios activos cargados:', th.usuarios_asignados);
                            console.log('Usuarios inactivos cargados:', th.usuarios_inactivos);
                        } else {
                            console.error('Error al cargar usuarios:', response.data);
                            th.usuarios_asignados = [];
                        }
                    })
                    .catch(function(error) {
                        console.error('Error en la petición de usuarios:', error);
                        th.usuarios_asignados = [];
                    });
            } else {
                console.log('No se proporcionó ID de instancia para cargar usuarios');
                th.usuarios_asignados = [];
            }
        },
        
        verificarArchivosVista: function(script) {
            // Hacer petición al endpoint para verificar archivos
            return new Promise((resolve) => {
                axios.get(GLOBAL_APISERVER + '/private/usuarios/verificar_archivos_vista/?script=' + script)
                    .then(function(response) {
                        if (response.data.response === "success") {
                            const resultado = {
                                archivo_php_existe: response.data.data.archivo_php_existe,
                                archivo_js_existe: response.data.data.archivo_js_existe,
                                ambos_existen: response.data.data.ambos_existen
                            };
                            if (script === 'website-editar') {
                                console.log('DEBUG website-editar - Respuesta completa:', response.data);
                                console.log('DEBUG website-editar - Resultado procesado:', resultado);
                            }
                            resolve(resultado);
                        } else {
                            resolve({
                                archivo_php_existe: false,
                                archivo_js_existe: false,
                                ambos_existen: false
                            });
                        }
                    })
                    .catch(function(error) {
                        console.error('Error al verificar archivos para', script, ':', error);
                        resolve({
                            archivo_php_existe: false,
                            archivo_js_existe: false,
                            ambos_existen: false
                        });
                    });
            });
        },
        
        toggleHeader: function() {
            this.headerVisible = !this.headerVisible;
            // Aquí puedes agregar lógica adicional para mostrar/ocultar elementos específicos
            console.log('Header visible:', this.headerVisible);
        },
        limpiar_formulario_modulo: function() {
            this.modulo_seleccionado = {
                ID: '',
                NOMBRE: '',
                DESCRIPCION: '',
                ETIQUETA: '',
                KEY: '',
                ORDEN: 0,
                ICONO_V2: ''
            };
            console.log('Formulario limpiado:', this.modulo_seleccionado);
        },
        
        abrirTabDesdeURL: function() {
            // Obtener parámetro tab de la URL
            const urlParams = new URLSearchParams(window.location.search);
            const tab = urlParams.get('tab');
            
            if (tab) {
                console.log('Abriendo tab desde URL:', tab);
                
                // Mapeo de tabs
                const tabMapping = {
                    'estadisticas': '#view_tab_estadisticas',
                    'modulos': '#view_tab_modulos', 
                    'usuarios': '#view_tab_usuarios',
                    'roles': '#view_tab_roles'
                };
                
                const tabSelector = tabMapping[tab];
                if (tabSelector) {
                    // Ocultar todos los tabs primero
                    $('.tab-pane').removeClass('show active');
                    $('.nav-link').removeClass('active');
                    
                    // Activar el tab correspondiente
                    $(tabSelector).addClass('show active');
                    $('a[href="' + tabSelector + '"]').addClass('active');
                    
                    console.log('Tab activado:', tabSelector);
                } else {
                    console.warn('Tab no reconocido:', tab);
                }
            } else {
                console.log('No se especificó tab en la URL, usando tab por defecto');
            }
        },
        
        editar_vista: function(vista) {
            console.log('Editando vista:', vista);
            
            // Verificar que la vista tenga ID (no es huérfana)
            if (!vista.ID) {
                Swal.fire({
                    title: "Error",
                    text: "No se puede editar una vista huérfana (sin ID en base de datos)",
                    icon: "error",
                    confirmButtonText: "Aceptar"
                });
                return;
            }
            
            // Cargar datos completos de la vista desde el servidor
            let th = this;
            axios.get(GLOBAL_APISERVER + '/private/superadmin/vista/?id=' + vista.ID)
                .then(function(response) {
                    console.log('Datos de vista cargados:', response.data);
                    if (response.data.response === "success" && response.data.data) {
                        let vistaData = response.data.data;
                        th.vista_seleccionada = {
                            ID: vistaData.ID || '',
                            NOMBRE: vistaData.NOMBRE || '',
                            SCRIPT: vistaData.SCRIPT || '',
                            ORDEN: vistaData.ORDEN || 0,
                            TIPO: vistaData.TIPO || 'S',
                            NIVEL: vistaData.NIVEL || 2,
                            LEFTNAV_ON: vistaData.LEFTNAV_ON || 0,
                            ID_TOP_GROUP: vistaData.ID_TOP_GROUP || '',
                            ARCHIVADO: vistaData.ARCHIVADO || 0
                        };
                        $('#modal_editar_vista').modal('show');
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: "No se pudieron cargar los datos de la vista",
                            icon: "error",
                            confirmButtonText: "Aceptar"
                        });
                    }
                })
                .catch(function(error) {
                    console.error('Error al cargar datos de vista:', error);
                    Swal.fire({
                        title: "Error",
                        text: "Error al cargar los datos de la vista",
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                });
        },
        
        // Métodos para cambiar padre agrupador
        cambiar_padre_agrupador: function(vista) {
            console.log('Abriendo modal para cambiar padre agrupador de vista:', vista);
            
            // Verificar que la vista tenga ID y sea de tipo Simple
            if (!vista.ID) {
                Swal.fire({
                    title: "Error",
                    text: "No se puede modificar una vista huérfana (sin ID en base de datos)",
                    icon: "error",
                    confirmButtonText: "Aceptar"
                });
                return;
            }
            
            if (vista.TIPO !== 'S') {
                Swal.fire({
                    title: "Error",
                    text: "Solo se puede cambiar el padre agrupador de vistas simples",
                    icon: "error",
                    confirmButtonText: "Aceptar"
                });
                return;
            }
            
            // Cargar datos completos de la vista
            let th = this;
            axios.get(GLOBAL_APISERVER + '/private/superadmin/vista/?id=' + vista.ID)
                .then(function(response) {
                    console.log('Datos de vista cargados para cambiar padre agrupador:', response.data);
                    if (response.data.response === "success" && response.data.data) {
                        let vistaData = response.data.data;
                        th.vista_padre_agrupador = {
                            ID: vistaData.ID || '',
                            NOMBRE: vistaData.NOMBRE || '',
                            SCRIPT: vistaData.SCRIPT || '',
                            ID_MODULO: vistaData.ID_MODULO || '',
                            ID_TOP_GROUP: vistaData.ID_TOP_GROUP || ''
                        };
                        
                        // Cargar agrupadores disponibles del mismo módulo
                        th.cargar_agrupadores_disponibles(vistaData.ID_MODULO);
                        
                        // Establecer el valor actual del padre agrupador
                        th.nuevo_padre_agrupador = vistaData.ID_TOP_GROUP;
                        
                        $('#modal_cambiar_padre_agrupador').modal('show');
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: "No se pudieron cargar los datos de la vista",
                            icon: "error",
                            confirmButtonText: "Aceptar"
                        });
                    }
                })
                .catch(function(error) {
                    console.error('Error al cargar datos de vista:', error);
                    Swal.fire({
                        title: "Error",
                        text: "Error al cargar los datos de la vista",
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                });
        },
        
        cargar_agrupadores_disponibles: function(id_modulo) {
            let th = this;
            console.log('Cargando agrupadores disponibles para módulo:', id_modulo);
            
            // Obtener todas las vistas del módulo que sean agrupadores
            axios.get(GLOBAL_APISERVER + '/private/superadmin/vista/agrupadores_modulo/?id_modulo=' + id_modulo)
                .then(function(response) {
                    console.log('Agrupadores disponibles:', response.data);
                    if (response.data.response === "success") {
                        th.agrupadores_disponibles = response.data.data || [];
                    } else {
                        th.agrupadores_disponibles = [];
                    }
                })
                .catch(function(error) {
                    console.error('Error al cargar agrupadores:', error);
                    th.agrupadores_disponibles = [];
                });
        },
        
        guardar_padre_agrupador: function() {
            let th = this;
            
            console.log('Guardando nuevo padre agrupador:', this.nuevo_padre_agrupador);
            
            // Mostrar loading
            Swal.fire({
                title: "Guardando...",
                text: "Actualizando padre agrupador",
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Preparar datos para enviar
            let datos = {
                ID: this.vista_padre_agrupador.ID,
                ID_TOP_GROUP: this.nuevo_padre_agrupador
            };
            
            // Llamar al endpoint específico para cambiar padre agrupador
            axios.put(GLOBAL_APISERVER + '/private/superadmin/vista/cambiar_padre_agrupador/', datos)
                .then(function(response) {
                    console.log('Respuesta del cambio de padre agrupador:', response.data);
                    if (response.data.response === "success") {
                        Swal.fire({
                            title: "¡Éxito!",
                            text: "Padre agrupador actualizado correctamente",
                            icon: "success",
                            confirmButtonText: "Aceptar"
                        }).then(() => {
                            $('#modal_cambiar_padre_agrupador').modal('hide');
                            // Recargar los datos de la instancia para reflejar los cambios
                            th.cargar_instancia();
                            // También recargar los módulos para actualizar la jerarquía de vistas
                            th.cargar_modulos();
                            // Forzar actualización de la vista
                            th.$forceUpdate();
                        });
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: response.data.message || "Error al actualizar el padre agrupador",
                            icon: "error",
                            confirmButtonText: "Aceptar"
                        });
                    }
                })
                .catch(function(error) {
                    console.error('Error al cambiar padre agrupador:', error);
                    Swal.fire({
                        title: "Error",
                        text: "Error al actualizar el padre agrupador",
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                });
        },
        
        limpiar_modal_padre_agrupador: function() {
            this.vista_padre_agrupador = {
                ID: '',
                NOMBRE: '',
                SCRIPT: '',
                ID_MODULO: '',
                ID_TOP_GROUP: ''
            };
            this.nuevo_padre_agrupador = null;
            this.agrupadores_disponibles = [];
        },
        
        guardar_vista: function() {
            let th = this;
            
            // Validaciones
            if (!this.vista_seleccionada.ID) {
                Swal.fire({
                    title: "Error",
                    text: "No se puede editar una vista sin ID",
                    icon: "error",
                    confirmButtonText: "Aceptar"
                });
                return;
            }
            
            if (!this.vista_seleccionada.NOMBRE || this.vista_seleccionada.NOMBRE.trim() === '') {
                Swal.fire({
                    title: "Error",
                    text: "El nombre de la vista es obligatorio",
                    icon: "error",
                    confirmButtonText: "Aceptar"
                });
                return;
            }
            
            // NO enviar ID_TOP_GROUP para evitar que se modifique accidentalmente
            // Ejecutar guardado directamente
            this.ejecutar_guardado_vista();
        },
        

        
        ejecutar_guardado_vista: function() {
            let th = this;
            
            console.log('Guardando vista:', this.vista_seleccionada);
            
            // Mostrar loading
            Swal.fire({
                title: "Guardando...",
                text: "Actualizando configuración de la vista",
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Crear una copia de los datos sin ID_TOP_GROUP para evitar modificarlo
            let datos_vista = {
                ID: this.vista_seleccionada.ID,
                NOMBRE: this.vista_seleccionada.NOMBRE,
                SCRIPT: this.vista_seleccionada.SCRIPT,
                ORDEN: this.vista_seleccionada.ORDEN,
                TIPO: this.vista_seleccionada.TIPO,
                NIVEL: this.vista_seleccionada.NIVEL,
                LEFTNAV_ON: this.vista_seleccionada.LEFTNAV_ON,
                ARCHIVADO: this.vista_seleccionada.ARCHIVADO
                // ID_TOP_GROUP se omite intencionalmente
            };
            
            axios.put(GLOBAL_APISERVER + '/private/superadmin/vista/', datos_vista)
                .then(function(response) {
                    console.log('Respuesta del servidor:', response.data);
                    if (response.data.response === "success") {
                        $('#modal_editar_vista').modal('hide');
                        th.limpiar_formulario_vista();
                        th.cargar_modulos(); // Recargar módulos
                        
                        Swal.fire({
                            title: "¡Éxito!",
                            text: "Vista actualizada correctamente",
                            icon: "success",
                            confirmButtonText: "Aceptar"
                        });
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: response.data.message || "Error al actualizar la vista",
                            icon: "error",
                            confirmButtonText: "Aceptar"
                        });
                    }
                })
                .catch(function(error) {
                    console.error('Error en la petición:', error);
                    let errorMessage = "Error al actualizar la vista";
                    
                    if (error.response && error.response.data && error.response.data.message) {
                        errorMessage = error.response.data.message;
                    } else if (error.response && error.response.status) {
                        errorMessage = `Error ${error.response.status}: ${errorMessage}`;
                    }
                    
                    Swal.fire({
                        title: "Error",
                        text: errorMessage,
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                });
        },
        
        limpiar_formulario_vista: function() {
            this.vista_seleccionada = {
                ID: '',
                NOMBRE: '',
                SCRIPT: '',
                ORDEN: 0,
                TIPO: '',
                NIVEL: 2,
                LEFTNAV_ON: 0,
                ID_TOP_GROUP: null,
                ARCHIVADO: 0
            };
        },
        
        limpiar_formulario_vista_huerfana: function() {
            this.vista_huerfana_seleccionada = {
                NOMBRE: '',
                SCRIPT: '',
                ORDEN: 0,
                TIPO: 'S',
                NIVEL: 2,
                LEFTNAV_ON: 0,
                ID_TOP_GROUP: null,
                archivo_php_existe: false,
                archivo_js_existe: false
            };
        },
        
        guardar_vista_huerfana: function() {
            let th = this;
            
            // Validaciones
            if (!this.vista_huerfana_seleccionada.NOMBRE || this.vista_huerfana_seleccionada.NOMBRE.trim() === '') {
                Swal.fire({
                    title: "Error",
                    text: "El nombre de la vista es obligatorio",
                    icon: "error",
                    confirmButtonText: "Aceptar"
                });
                return;
            }
            
            // NO enviar ID_TOP_GROUP para evitar que se modifique accidentalmente
            // Ejecutar creación directamente
            this.ejecutar_crear_vista();
        },
        

        
        ejecutar_crear_vista: function() {
            let th = this;
            
            console.log('Creando vista:', this.vista_huerfana_seleccionada);
            
            // Mostrar loading
            Swal.fire({
                title: "Creando...",
                text: "Registrando la vista en la base de datos",
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Preparar datos para enviar (sin ID_TOP_GROUP)
            let datos_vista = {
                ID_MODULO: this.vista_huerfana_seleccionada.ID_MODULO,
                NOMBRE: this.vista_huerfana_seleccionada.NOMBRE,
                SCRIPT: this.vista_huerfana_seleccionada.SCRIPT,
                ORDEN: this.vista_huerfana_seleccionada.ORDEN,
                TIPO: this.vista_huerfana_seleccionada.TIPO,
                NIVEL: this.vista_huerfana_seleccionada.NIVEL,
                LEFTNAV_ON: this.vista_huerfana_seleccionada.LEFTNAV_ON
                // ID_TOP_GROUP se omite intencionalmente
            };
            
            axios.post(GLOBAL_APISERVER + '/private/superadmin/vista/', datos_vista)
                .then(function(response) {
                    console.log('Respuesta del servidor:', response.data);
                    if (response.data.response === "success") {
                        $('#modal_crear_vista_huerfana').modal('hide');
                        th.limpiar_formulario_vista_huerfana();
                        th.cargar_modulos(); // Recargar módulos
                        
                        Swal.fire({
                            title: "¡Éxito!",
                            text: "Vista registrada correctamente en la base de datos",
                            icon: "success",
                            confirmButtonText: "Aceptar"
                        });
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: response.data.message || "Error al crear la vista",
                            icon: "error",
                            confirmButtonText: "Aceptar"
                        });
                    }
                })
                .catch(function(error) {
                    console.error('Error en la petición:', error);
                    let errorMessage = "Error al crear la vista";
                    
                    if (error.response && error.response.data && error.response.data.message) {
                        errorMessage = error.response.data.message;
                    } else if (error.response && error.response.status) {
                        errorMessage = `Error ${error.response.status}: ${errorMessage}`;
                    }
                    
                    Swal.fire({
                        title: "Error",
                        text: errorMessage,
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                });
        },
        
        confirmar_archivar_vista: function(vista) {
            let th = this;
            
            // Verificar que la vista tenga ID (no es huérfana)
            if (!vista.ID) {
                Swal.fire({
                    title: "Error",
                    text: "No se puede archivar una vista huérfana (sin ID en base de datos)",
                    icon: "error",
                    confirmButtonText: "Aceptar"
                });
                return;
            }
            
            // Verificar que la vista no esté ya archivada
            if (vista.ARCHIVADO == 1) {
                Swal.fire({
                    title: "Vista ya archivada",
                    text: "Esta vista ya está archivada",
                    icon: "info",
                    confirmButtonText: "Aceptar"
                });
                return;
            }
            
            // Mostrar confirmación
            Swal.fire({
                title: "¿Estás seguro?",
                text: `¿Deseas archivar la vista '${vista.NOMBRE || vista.SCRIPT}'? Esta acción no se puede deshacer.`,
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Sí, archivar",
                cancelButtonText: "Cancelar"
            }).then((result) => {
                if (result.isConfirmed) {
                    th.ejecutar_archivar_vista(vista);
                }
            });
        },
        
        archivar_vista: function(vista) {
            this.confirmar_archivar_vista(vista);
        },
        
        ejecutar_archivar_vista: function(vista) {
            let th = this;
            
            console.log('Archivando vista:', vista);
            
            // Mostrar loading
            Swal.fire({
                title: "Archivando...",
                text: "Procesando la solicitud",
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Preparar datos para enviar (solo el campo ARCHIVADO)
            let datos_archivar = {
                ID: vista.ID,
                ARCHIVADO: 1
            };
            
            axios.put(GLOBAL_APISERVER + '/private/superadmin/vista/', datos_archivar)
                .then(function(response) {
                    console.log('Respuesta del servidor:', response.data);
                    if (response.data.response === "success") {
                        // Recargar módulos para actualizar la lista
                        th.cargar_modulos();
                        
                        Swal.fire({
                            title: "¡Vista archivada!",
                            text: `La vista '${vista.NOMBRE || vista.SCRIPT}' ha sido archivada correctamente`,
                            icon: "success",
                            confirmButtonText: "Aceptar"
                        });
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: response.data.message || "Error al archivar la vista",
                            icon: "error",
                            confirmButtonText: "Aceptar"
                        });
                    }
                })
                .catch(function(error) {
                    console.error('Error en la petición:', error);
                    let errorMessage = "Error al archivar la vista";
                    
                    if (error.response && error.response.data && error.response.data.message) {
                        errorMessage = error.response.data.message;
                    } else if (error.response && error.response.status) {
                        errorMessage = `Error ${error.response.status}: ${errorMessage}`;
                    }
                    
                    Swal.fire({
                        title: "Error",
                        text: errorMessage,
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                });
        },
        
        desarchivar_vista: function(vista) {
            let th = this;
            
            // Verificar que la vista tenga ID (no es huérfana)
            if (!vista.ID) {
                Swal.fire({
                    title: "Error",
                    text: "No se puede desarchivar una vista huérfana (sin ID en base de datos)",
                    icon: "error",
                    confirmButtonText: "Aceptar"
                });
                return;
            }
            
            // Verificar que la vista esté archivada
            if (vista.ARCHIVADO == 0) {
                Swal.fire({
                    title: "Vista ya activa",
                    text: "Esta vista ya está activa",
                    icon: "info",
                    confirmButtonText: "Aceptar"
                });
                return;
            }
            
            this.ejecutar_desarchivar_vista(vista);
        },
        
        ejecutar_desarchivar_vista: function(vista) {
            let th = this;
            
            console.log('Desarchivando vista:', vista);
            
            // Mostrar loading
            Swal.fire({
                title: "Desarchivando...",
                text: "Procesando la solicitud",
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Preparar datos para enviar (solo el campo ARCHIVADO)
            let datos_desarchivar = {
                ID: vista.ID,
                ARCHIVADO: 0
            };
            
            axios.put(GLOBAL_APISERVER + '/private/superadmin/vista/', datos_desarchivar)
                .then(function(response) {
                    console.log('Respuesta del servidor:', response.data);
                    if (response.data.response === "success") {
                        // Recargar módulos para actualizar la lista
                        th.cargar_modulos();
                        
                        Swal.fire({
                            title: "¡Vista desarchivada!",
                            text: `La vista '${vista.NOMBRE || vista.SCRIPT}' ha sido desarchivada correctamente`,
                            icon: "success",
                            confirmButtonText: "Aceptar"
                        });
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: response.data.message || "Error al desarchivar la vista",
                            icon: "error",
                            confirmButtonText: "Aceptar"
                        });
                    }
                })
                .catch(function(error) {
                    console.error('Error en la petición:', error);
                    let errorMessage = "Error al desarchivar la vista";
                    
                    if (error.response && error.response.data && error.response.data.message) {
                        errorMessage = error.response.data.message;
                    } else if (error.response && error.response.status) {
                        errorMessage = `Error ${error.response.status}: ${errorMessage}`;
                    }
                    
                    Swal.fire({
                        title: "Error",
                        text: errorMessage,
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                });
        },
        
        crear_vista_huerfana: function(vista) {
            console.log('Creando registro para vista huérfana:', vista);
            
            // Extraer el módulo del script para asignar el ID_MODULO
            let partes = vista.SCRIPT.split('-');
            let modulo_key = partes[0];
            
            // Buscar el módulo correspondiente
            let modulo = this.modulos_asignados.find(m => m.KEY === modulo_key);
            
            if (!modulo) {
                Swal.fire({
                    title: "Error",
                    text: `No se encontró el módulo con carpeta: ${modulo_key}`,
                    icon: "error",
                    confirmButtonText: "Aceptar"
                });
                return;
            }
            
            // Inicializar el formulario con los datos de la vista huérfana
            this.vista_huerfana_seleccionada = {
                NOMBRE: vista.SCRIPT.replace(/-/g, ' ').replace(/\b\w/g, l => l.toUpperCase()), // Convertir script a nombre legible
                SCRIPT: vista.SCRIPT,
                ORDEN: 0,
                TIPO: 'S',
                NIVEL: 2,
                LEFTNAV_ON: 0,
                ID_TOP_GROUP: '',
                archivo_php_existe: vista.archivo_php_existe,
                archivo_js_existe: vista.archivo_js_existe,
                ID_MODULO: modulo.ID // Agregar el ID del módulo
            };
            
            $('#modal_crear_vista_huerfana').modal('show');
        },
        
        mostrar_info_vista_huerfana: function(vista) {
            let archivosInfo = '';
            if (vista.archivo_php_existe && vista.archivo_js_existe) {
                archivosInfo = '<div class="alert alert-success"><i class="fas fa-check-circle"></i> Ambos archivos existen (PHP y JS)</div>';
            } else if (vista.archivo_php_existe || vista.archivo_js_existe) {
                archivosInfo = '<div class="alert alert-warning"><i class="fas fa-exclamation-triangle"></i> Solo existe un archivo (PHP o JS)</div>';
            } else {
                archivosInfo = '<div class="alert alert-danger"><i class="fas fa-times-circle"></i> No existen los archivos</div>';
            }
            
            Swal.fire({
                title: "Vista Huérfana",
                html: `
                    <div class="text-left">
                        <p><strong>Script:</strong> ${vista.SCRIPT}</p>
                        <p><strong>Estado:</strong> Esta vista existe como archivo pero no está registrada en la base de datos.</p>
                        ${archivosInfo}
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> 
                            <strong>Para solucionar:</strong>
                            <ul class="text-left mt-2">
                                <li>Registra la vista en la base de datos</li>
                                <li>O elimina los archivos si no se necesitan</li>
                                <li>Contacta al administrador del sistema</li>
                            </ul>
                        </div>
                    </div>
                `,
                icon: "warning",
                confirmButtonText: "Entendido",
                confirmButtonColor: "#3085d6"
            });
        },
        
        validar_formulario_vista: function() {
            let vista = this.vista_seleccionada;
            let errores = [];
            
            // Validar nombre
            if (!vista.NOMBRE || vista.NOMBRE.trim() === '') {
                errores.push("El nombre de la vista es obligatorio");
            }
            
            // Validar orden
            if (vista.ORDEN < 0) {
                errores.push("El orden debe ser un número positivo");
            }
            
            // Actualizar estado del botón de guardar
            let botonGuardar = document.querySelector('#modal_editar_vista .btn-primary');
            if (botonGuardar) {
                if (errores.length > 0) {
                    botonGuardar.disabled = true;
                    botonGuardar.title = errores.join('; ');
                } else {
                    botonGuardar.disabled = false;
                    botonGuardar.title = "Guardar cambios";
                }
            }
            
            return errores.length === 0;
        },
        
        validar_formulario_vista_huerfana: function() {
            let vista = this.vista_huerfana_seleccionada;
            let errores = [];
            
            // Validar nombre
            if (!vista.NOMBRE || vista.NOMBRE.trim() === '') {
                errores.push("El nombre de la vista es obligatorio");
            }
            
            // Validar orden
            if (vista.ORDEN < 0) {
                errores.push("El orden debe ser un número positivo");
            }
            
            // Actualizar estado del botón de guardar
            let botonGuardar = document.querySelector('#modal_crear_vista_huerfana .btn-primary');
            if (botonGuardar) {
                if (errores.length > 0) {
                    botonGuardar.disabled = true;
                    botonGuardar.title = errores.join('; ');
                } else {
                    botonGuardar.disabled = false;
                    botonGuardar.title = "Crear registro";
                }
            }
            
            return errores.length === 0;
        },
        
        // Métodos para conectar módulos existentes
        buscar_modulos() {
            if (!this.busqueda_modulo || this.busqueda_modulo.trim().length < 2) {
                this.modulos_disponibles = [];
                return;
            }
            
            this.buscando_modulos = true;
            let th = this;
            
            axios.get(GLOBAL_APISERVER + '/private/superadmin/modulos/disponibles/?busqueda=' + encodeURIComponent(this.busqueda_modulo.trim()) + '&id_instancia=' + id_instancia)
                .then(function(response) {
                    if (response.data.response === "success") {
                        th.modulos_disponibles = response.data.data || [];
                    } else {
                        th.modulos_disponibles = [];
                    }
                })
                .catch(function(error) {
                    console.error('Error al buscar módulos:', error);
                    th.modulos_disponibles = [];
                })
                .finally(function() {
                    th.buscando_modulos = false;
                });
        },
        
        conectar_modulo(modulo) {
            this.ejecutar_conexion_modulo(modulo);
        },
        
        ejecutar_conexion_modulo(modulo) {
            let th = this;
            
            Swal.fire({
                title: "Conectando módulo...",
                text: "Por favor espera mientras se conecta el módulo",
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            axios.post(GLOBAL_APISERVER + '/private/superadmin/instancia/conectar_modulo/', {
                ID_INSTANCIA: id_instancia,
                ID_MODULO: modulo.ID
            })
            .then(function(response) {
                if (response.data.response === "success") {
                    Swal.fire({
                        title: "¡Módulo conectado!",
                        text: `El módulo "${modulo.NOMBRE}" ha sido conectado exitosamente a la instancia`,
                        icon: "success",
                        confirmButtonText: "Aceptar"
                    }).then(function() {
                        $('#modal_conectar_modulo').modal('hide');
                        th.limpiar_busqueda_modulos();
                        th.cargar_modulos(); // Recargar módulos
                    });
                } else {
                    Swal.fire({
                        title: "Error",
                        text: response.data.message || "Error al conectar el módulo",
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                }
            })
            .catch(function(error) {
                console.error('Error al conectar módulo:', error);
                Swal.fire({
                    title: "Error",
                    text: "Error al conectar el módulo",
                    icon: "error",
                    confirmButtonText: "Aceptar"
                });
            });
        },
        
        limpiar_busqueda_modulos() {
            this.busqueda_modulo = '';
            this.modulos_disponibles = [];
            this.buscando_modulos = false;
        },
        

        
        // Función para organizar vistas por jerarquía (para permisos)
        organizar_vistas_permisos: function(vistas) {
            console.log('=== organizar_vistas_permisos llamada ===');
            console.log('Stack trace:', new Error().stack);
            console.log('organizar_vistas_permisos llamada con:', vistas);
            if (!vistas || vistas.length === 0) {
                console.log('No hay vistas para organizar');
                return [];
            }
            
            // Separar agrupadores y vistas simples (solo activas)
            // Si TIPO es null, tratar como vista simple (asumiendo que son vistas normales)
            let agrupadores = vistas.filter(vista => vista.TIPO === 'A' && vista.ARCHIVADO == 0);
            let vistas_simples = vistas.filter(vista => (vista.TIPO === 'S' || vista.TIPO === null) && vista.ARCHIVADO == 0);
            
            console.log('Agrupadores encontrados:', agrupadores.length);
            console.log('Vistas simples encontradas:', vistas_simples.length);
            
            // Debug: Mostrar los valores de TIPO y ARCHIVADO de las primeras vistas
            console.log('Primeras 5 vistas con sus campos:');
            vistas.slice(0, 5).forEach((vista, index) => {
                console.log(`Vista ${index + 1}:`, {
                    NOMBRE: vista.NOMBRE,
                    TIPO: vista.TIPO,
                    ARCHIVADO: vista.ARCHIVADO,
                    CHECKED: vista.CHECKED
                });
            });
            
            // Debug: Contar por TIPO
            let countTipoA = vistas.filter(v => v.TIPO === 'A').length;
            let countTipoS = vistas.filter(v => v.TIPO === 'S').length;
            let countArchivado0 = vistas.filter(v => v.ARCHIVADO == 0).length;
            let countArchivado1 = vistas.filter(v => v.ARCHIVADO == 1).length;
            
            console.log('Conteos por TIPO:', { 'TIPO A': countTipoA, 'TIPO S': countTipoS });
            console.log('Conteos por ARCHIVADO:', { 'ARCHIVADO 0': countArchivado0, 'ARCHIVADO 1': countArchivado1 });
            
            // Crear array final
            let vistas_organizadas = [];
            
            // 1. Agregar agrupadores con sus vistas hijas
            agrupadores.forEach(agrupador => {
                // Buscar vistas hijas de este agrupador
                let vistas_hijas = vistas_simples.filter(vista => 
                    vista.ID_TOP_GROUP === agrupador.ID
                );
                
                vistas_organizadas.push({
                    ...agrupador,
                    es_agrupador: true,
                    vistas_hijas: vistas_hijas
                });
            });
            
            // 2. Agregar vistas simples que no tienen agrupador
            let vistas_sin_agrupador = vistas_simples.filter(vista => 
                !vista.ID_TOP_GROUP || vista.ID_TOP_GROUP == 0
            );
            
            vistas_sin_agrupador.forEach(vista => {
                vistas_organizadas.push({
                    ...vista,
                    es_agrupador: false,
                    vistas_hijas: []
                });
            });
            
            // Ordenar por ORDEN
            vistas_organizadas.sort((a, b) => (a.ORDEN || 0) - (b.ORDEN || 0));
            
            console.log('Vistas organizadas finales:', vistas_organizadas);
            return vistas_organizadas;
        },
        
        // Función para abrir modal de nueva vista
        abrir_modal_nueva_vista: function(modulo) {
            console.log('Abriendo modal nueva vista para módulo:', modulo);
            
            // Configurar el módulo seleccionado
            this.modulo_nueva_vista = {
                ID: modulo.ID,
                NOMBRE: modulo.NOMBRE,
                KEY: modulo.KEY
            };
            
            // Limpiar formulario
            this.limpiar_formulario_nueva_vista();
            
            // Configurar ID del módulo
            this.nueva_vista.ID_MODULO = modulo.ID;
            
            // Sugerir script basado en el KEY del módulo
            this.nueva_vista.SCRIPT = modulo.KEY + '-';
            
            // Abrir modal
            $('#modal_nueva_vista').modal('show');
        },
        
        // Función para limpiar formulario de nueva vista
        limpiar_formulario_nueva_vista: function() {
            this.nueva_vista = {
                NOMBRE: '',
                SCRIPT: '',
                ORDEN: 0,
                TIPO: 'S',
                NIVEL: 2,
                LEFTNAV_ON: 0,
                ID_TOP_GROUP: null,
                ID_MODULO: this.modulo_nueva_vista.ID || ''
            };
        },
        
        // Función para validar formulario de nueva vista
        validar_formulario_nueva_vista: function() {
            let vista = this.nueva_vista;
            let errores = [];
            
            // Validar nombre
            if (!vista.NOMBRE || vista.NOMBRE.trim() === '') {
                errores.push("El nombre de la vista es obligatorio");
            }
            
            // Validar script solo para vistas simples
            if (vista.TIPO === 'S') {
                if (!vista.SCRIPT || vista.SCRIPT.trim() === '') {
                    errores.push("El script de la vista es obligatorio");
                } else if (!/^[a-zA-Z0-9-_]+$/.test(vista.SCRIPT)) {
                    errores.push("El script solo puede contener letras, números, guiones y guiones bajos");
                }
            }
            
            // Validar orden
            if (vista.ORDEN < 0) {
                errores.push("El orden debe ser un número positivo");
            }
            
            // Actualizar estado del botón de guardar
            let botonGuardar = document.querySelector('#modal_nueva_vista .btn-primary');
            if (botonGuardar) {
                if (errores.length > 0) {
                    botonGuardar.disabled = true;
                    botonGuardar.title = errores.join('; ');
                } else {
                    botonGuardar.disabled = false;
                    botonGuardar.title = "Crear vista";
                }
            }
            
            return errores.length === 0;
        },
        
        // Función para crear nueva vista
        crear_nueva_vista: function() {
            let th = this;
            
            // Validar que el ID_MODULO esté presente
            if (!this.nueva_vista.ID_MODULO) {
                Swal.fire({
                    title: "Error",
                    text: "No se ha seleccionado un módulo válido",
                    icon: "error",
                    confirmButtonText: "Aceptar"
                });
                return;
            }
            
            // Validaciones
            if (!this.validar_formulario_nueva_vista()) {
                Swal.fire({
                    title: "Error",
                    text: "Por favor completa todos los campos requeridos",
                    icon: "error",
                    confirmButtonText: "Aceptar"
                });
                return;
            }
            
            // Verificar que el script no exista ya (solo para vistas simples)
            if (this.nueva_vista.TIPO === 'S') {
                let scriptExiste = false;
                this.modulos_asignados.forEach(modulo => {
                    if (modulo.vistas) {
                        modulo.vistas.forEach(vista => {
                            if (vista.SCRIPT === this.nueva_vista.SCRIPT) {
                                scriptExiste = true;
                            }
                        });
                    }
                });
                
                if (scriptExiste) {
                    Swal.fire({
                        title: "Error",
                        text: "Ya existe una vista con el script '" + this.nueva_vista.SCRIPT + "'",
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                    return;
                }
            }
            
            // Ejecutar creación directamente
            this.ejecutar_crear_nueva_vista();
        },
        

        
        // Función para ejecutar la creación de nueva vista
        ejecutar_crear_nueva_vista: function() {
            let th = this;
            
            console.log('Creando nueva vista:', this.nueva_vista);
            
            // Mostrar loading
            Swal.fire({
                title: "Creando...",
                text: "Registrando la vista en la base de datos",
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Para agrupadores, SCRIPT e ID_TOP_GROUP son null
            let scriptFinal = this.nueva_vista.SCRIPT;
            let idTopGroupFinal = this.nueva_vista.ID_TOP_GROUP;
            
            if (this.nueva_vista.TIPO === 'A') {
                // Los agrupadores no tienen SCRIPT ni ID_TOP_GROUP
                scriptFinal = null;
                idTopGroupFinal = null;
            }
            
            // Preparar datos para enviar
            let datos_vista = {
                ID_MODULO: this.nueva_vista.ID_MODULO,
                NOMBRE: this.nueva_vista.NOMBRE,
                SCRIPT: scriptFinal,
                ORDEN: this.nueva_vista.ORDEN,
                TIPO: this.nueva_vista.TIPO,
                NIVEL: this.nueva_vista.NIVEL,
                LEFTNAV_ON: this.nueva_vista.LEFTNAV_ON,
                ID_TOP_GROUP: idTopGroupFinal
            };
            
            console.log('Datos de la vista a enviar:', datos_vista);
            console.log('ID_MODULO:', datos_vista.ID_MODULO);
            console.log('Tipo de ID_MODULO:', typeof datos_vista.ID_MODULO);
            
            axios.post(GLOBAL_APISERVER + '/private/superadmin/vista/', datos_vista)
                .then(function(response) {
                    console.log('Respuesta del servidor:', response.data);
                    if (response.data.response === "success") {
                        $('#modal_nueva_vista').modal('hide');
                        th.limpiar_formulario_nueva_vista();
                        th.cargar_modulos(); // Recargar módulos
                        
                        let mensajeExito = "Vista registrada correctamente en la base de datos";
                        if (th.nueva_vista.TIPO === 'A') {
                            mensajeExito += `<br><br>Este agrupador aparecerá en el TopNav. Otras vistas simples pueden asignarse a este agrupador.`;
                        } else if (th.nueva_vista.ID_TOP_GROUP) {
                            let agrupadorPadre = th.agrupadores_del_modulo.find(a => a.id === th.nueva_vista.ID_TOP_GROUP);
                            if (agrupadorPadre) {
                                mensajeExito += `<br><br><strong>Asignada al agrupador:</strong> ${agrupadorPadre.nombre}`;
                            }
                        }
                        
                        Swal.fire({
                            title: "¡Éxito!",
                            html: mensajeExito,
                            icon: "success",
                            confirmButtonText: "Aceptar"
                        });
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: response.data.message || "Error al crear la vista",
                            icon: "error",
                            confirmButtonText: "Aceptar"
                        });
                    }
                })
                .catch(function(error) {
                    console.error('Error en la petición:', error);
                    let errorMessage = "Error al crear la vista";
                    
                    if (error.response && error.response.data && error.response.data.message) {
                        errorMessage = error.response.data.message;
                    } else if (error.response && error.response.status) {
                        errorMessage = `Error ${error.response.status}: ${errorMessage}`;
                    }
                    
                    Swal.fire({
                        title: "Error",
                        text: errorMessage,
                        icon: "error",
                        confirmButtonText: "Aceptar"
                    });
                });
        },

        //APARTADO DE ROLES
        // Normalizar texto
        _norm(t)
        {
            return (typeof t === 'string') ? t.replace(/\s+/g,' ').trim() : '';
        },

        // Nombre
        onNombreInput()
        {
            this.rol_dirty_nombre = (this._norm(this.rol_form.nombre) !== this.rol_original_nombre);
        },

        onNombreBlur()
        {
            this.rol_form.nombre = this._norm(this.rol_form.nombre);
            this.onNombreInput();
        },

        // Descripción
        onDescInput()
        {
            this.rol_dirty_descripcion = (this._norm(this.rol_form.descripcion) !== this.rol_original_descripcion);
        },

        onDescBlur()
        {
            this.rol_form.descripcion = (typeof this.rol_form.descripcion === 'string') ? this.rol_form.descripcion.replace(/\s+/g,' ').trim() : '';
            this.onDescInput();
        },

        // Listar roles
        listar_roles: async function ()
        {
            this.cargando_roles = true;

            const response = await axios.get(`${GLOBAL_APISERVER}/private/superadmin/roles/listar/?instancia=${id_instancia}&incluir_archivados=1&busqueda=`);

            if(!response?.data || response.data.response !== 'success')
            {
                const title = (response?.data && response.data.title) || 'No se pudo obtener la información';
                const text  = (response?.data && response.data.message) || 'No se pudieron obtener los roles.';
                await Swal.fire({ icon: 'error', title, html: text, confirmButtonText: '¡Entendido!' });

                this.roles = [];
                this.total_roles = 0;
                this.cargando_roles = false;
                return;
            }

            const lista = Array.isArray(response.data.data) ? response.data.data : [];

            const normalizar_flag = (v) =>
            {
                if(v === undefined || v === null) return 0;
                if(typeof v === 'number') return v ? 1 : 0;
                const s = String(v).trim().toLowerCase();
                if(['1','true','t','si','sí','s','y','yes'].includes(s)) return 1;
                return 0;
            };

            const roles_norm = lista.map(r =>
            {
                const arch = (r.ARCHIVADO !== undefined && r.ARCHIVADO !== null) ? normalizar_flag(r.ARCHIVADO) : (r.ACTIVO !== undefined ? (Number(r.ACTIVO) === 1 ? 0 : 1) : 0);
                return { ...r, ARCHIVADO: arch };
            });

            this.roles = roles_norm;
            this.total_roles = response.data.total_roles ?? roles_norm.length;
            this.cargando_roles = false;
        },

        // Abrir modal agregar rol
        abrir_modal_agregar_rol()
        {
            this.rol_form = { id: null, nombre: '', descripcion: '', activo: true };
            this.rol_original_nombre = '';
            this.rol_original_descripcion = '';
            this.rol_dirty_nombre = false;
            this.rol_dirty_descripcion = false;

            this.filtro_vistas = '';
            this.cargar_vistas_rol(0);
            $('#modal_agregar_rol').modal('show');
        },

        // Guardar rol
        guardar_rol: async function ()
        {

            const validacion = this._validar_form();
            if(!validacion.ok)
            {
                await Swal.fire({
                    icon: 'warning',
                    title: validacion.title || 'Validación',
                    text: validacion.message || 'Revisa la información.',
                    confirmButtonText: 'Entendido'
                });
                return;
            }

            this.guardando_rol = true;
            this._safe_bloquear(this.es_edicion ? 'Actualizando rol...' : 'Creando rol...');

            // CREAR
            if(!this.es_edicion)
            {
                const nombre = this._norm(this.rol_form?.nombre || '');
                const descripcion = this._norm(this.rol_form?.descripcion || '');
                const activo = !!this.rol_form?.activo;

                let respCrear = await axios.post(`${GLOBAL_APISERVER}/private/superadmin/roles/crear/?instancia=${id_instancia}`, { NOMBRE: nombre, DESCRIPCION: (descripcion || null), ARCHIVADO: (activo ? 0 : 1) }, { validateStatus: () => true });

                if(!respCrear?.data || respCrear.data.response !== 'success')
                {
                    const d = respCrear?.data || {};
                    const hasHTML = typeof d.message === 'string' && /<[^>]+>/.test(d.message);
                    await Swal.fire({
                        icon: 'error',
                        title: d.title || 'No se pudo crear el rol',
                        ...(hasHTML ? { html: d.message } : { text: d.message || 'Inténtalo de nuevo.' }),
                        confirmButtonText: 'Entendido'
                    });
                    this._safe_desbloquear();
                    this.guardando_rol = false;
                    return;
                }

                const id_rol_final = respCrear.data?.data?.id;
                if(!id_rol_final)
                {
                    await Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'El servidor no regresó el ID del rol.',
                        confirmButtonText: 'Entendido'
                    });
                    this._safe_desbloquear();
                    this.guardando_rol = false;
                    return;
                }

                const archivado_srv = Number(respCrear.data?.data?.inserted?.ARCHIVADO ?? (activo ? 0 : 1));
                if(archivado_srv === 1)
                {
                    await Swal.fire({
                        icon: 'success',
                        title: 'Rol creado inactivo',
                        text: 'Se agregó a la lista de desactivados.',
                        confirmButtonText: 'Entendido'
                    });
                    try { $('#modal_agregar_rol').modal('hide'); } catch(_) {}
                    await this.listar_roles();
                    this._safe_desbloquear();
                    this.guardando_rol = false;
                    return;
                }

                // Sincronizar vistas
                const vistas = this._ids_vistas_seleccionadas();
                let respSync = await axios.post(`${GLOBAL_APISERVER}/private/superadmin/roles/guardar_y_sincronizar/?instancia=${id_instancia}`, { id_instancia: id_instancia, id_rol: id_rol_final, vistas }, { validateStatus: () => true });

                if(!respSync?.data || respSync.data.response !== 'success')
                {
                    const d = respSync?.data || {};
                    const hasHTML = typeof d.message === 'string' && /<[^>]+>/.test(d.message);
                    await Swal.fire({
                        icon: 'error',
                        title: d.title || 'Operación fallida',
                        ...(hasHTML ? { html: d.message } : { text: d.message || 'No fue posible completar la operación.' }),
                        confirmButtonText: 'Entendido'
                    });
                    this._safe_desbloquear();
                    this.guardando_rol = false;
                    return;
                }

                await Swal.fire({
                    icon: 'success',
                    title: 'Rol creado',
                    text: 'Permisos sincronizados correctamente.',
                    confirmButtonText: 'Entendido'
                });
                try { $('#modal_agregar_rol').modal('hide'); } catch(_) {}
                await this.listar_roles();
                this._safe_desbloquear();
                this.guardando_rol = false;
                return;
            }

            // EDITAR
            const id_rol = Number(this.rol_form?.id || 0);
            const nombreE = this._norm(this.rol_form?.nombre || '');
            const descRaw = (typeof this.rol_form?.descripcion === 'string') ? this.rol_form.descripcion : '';
            const descripcionE = (this.rol_form?.descripcion !== undefined) ? (this._norm(descRaw) || null) : undefined;

            const vistasE = this._ids_vistas_seleccionadas();

            const bodyEdit = {
                id_instancia: id_instancia,
                id_rol,
                vistas: vistasE
            };
            if(nombreE) bodyEdit.nombre = nombreE;
            if(this.rol_form?.descripcion !== undefined) bodyEdit.descripcion = descripcionE;

            let respEdit = await axios.post(`${GLOBAL_APISERVER}/private/superadmin/roles/guardar_y_sincronizar/?instancia=${id_instancia}`, bodyEdit, { validateStatus: () => true });

            if(!respEdit?.data)
            {
                await Swal.fire({
                    icon: 'error',
                    title: 'Actualización fallida',
                    text: 'El servicio no regresó información.',
                    confirmButtonText: 'Entendido'
                });
                this._safe_desbloquear();
                this.guardando_rol = false;
                return;
            }

            if(respEdit.data.response !== 'success')
            {
                const d = respEdit.data;
                const hasHTML = typeof d.message === 'string' && /<[^>]+>/.test(d.message);
                await Swal.fire({
                    icon: 'error',
                    title: d.title || 'Actualización fallida',
                    ...(hasHTML ? { html: d.message } : { text: d.message || 'No fue posible actualizar el rol.' }),
                    confirmButtonText: 'Entendido'
                });
                this._safe_desbloquear();
                this.guardando_rol = false;
                return;
            }

            await Swal.fire({
                icon: 'success',
                title: 'Rol actualizado',
                text: 'Permisos sincronizados correctamente.',
                confirmButtonText: 'Entendido'
            });
            try { $('#modal_agregar_rol').modal('hide'); } catch(_) {}
            await this.listar_roles();
            this._safe_desbloquear();
            this.guardando_rol = false;
        },

        // Crear rol si es necesario
        async _crear_si_necesario()
        {
            if(this.es_edicion)
            {
                return { ok: true, id_rol: this.rol_form.id, archivado: (this.rol_form?.activo ? 0 : 1) };
            }

            const nombre      = this._norm(this.rol_form?.nombre || '');
            const descripcion = this._norm(this.rol_form?.descripcion || '');
            const activo      = !!this.rol_form?.activo;

            const response = await axios.post(`${GLOBAL_APISERVER}/private/superadmin/roles/crear/?instancia=${id_instancia}`, { NOMBRE: nombre, DESCRIPCION: (descripcion || null), ARCHIVADO: (activo ? 0 : 1) });

            if(!response?.data || response.data.response !== 'success')
            {
                return {
                    ok: false,
                    title:   response?.data?.title   || 'No se pudo crear el rol',
                    message: response?.data?.message || 'Inténtalo de nuevo.',
                    codigo_error: response?.data?.codigo_error
                };
            }

            const id_rol = response.data?.data?.id;
            if(!id_rol)
            {
                return { ok: false, title: 'Oops...', message: 'El servidor no regresó el ID del rol.' };
            }

            const archivado_srv = Number(response.data?.data?.inserted?.ARCHIVADO ?? (activo ? 0 : 1));
            return { ok: true, id_rol, archivado: archivado_srv };
        },

        // Editar rol
        editar_rol(rol)
        {
            this.rol_form = {
                id: rol.ID,
                nombre: rol.NOMBRE || '',
                descripcion: rol.DESCRIPCION || '',
                activo: (parseInt(rol.ARCHIVADO, 10) === 0)
            };

            this.rol_original_nombre = this._norm(this.rol_form.nombre);
            this.rol_original_descripcion = this._norm(this.rol_form.descripcion);
            this.rol_dirty_nombre = false;
            this.rol_dirty_descripcion = false;

            this.filtro_vistas = '';
            this.cargar_vistas_rol(rol.ID);
            $('#modal_agregar_rol').modal('show');
        },

        // Cargar vistas del rol
        cargar_vistas_rol: async function (id_rol = 0)
        {
            this.cargando_vistas_rol = true;

            const response = await axios.get(`${GLOBAL_APISERVER}/private/superadmin/roles/vistas/checked/byinstanciarol/?instancia=${id_instancia}&id_rol=${id_rol || 0}&incluir_archivadas=0&busqueda=${this.filtro_vistas || ''}`);

            if(!response?.data || response.data.response !== 'success')
            {
                this.vistas_rol = [];
                this.cargando_vistas_rol = false;

                const title = (response?.data?.title) || 'Error';
                const html  = (response?.data?.message) || 'No se pudieron cargar las vistas del rol.';
                await Swal.fire({ icon: 'error', title, html, confirmButtonText: 'Entendido' });
                return;
            }

            const payload     = response.data.data || {};
            const rol_srv     = payload.ROL || null;
            const modulos_srv = payload.MODULOS || [];

            if(rol_srv && rol_srv.ID != null)
            {
                this.rol_form = {
                    id: rol_srv.ID,
                    nombre: rol_srv.NOMBRE || '',
                    descripcion: rol_srv.DESCRIPCION || '',
                    activo: (parseInt(rol_srv.ARCHIVADO, 10) === 0)
                };

                this.rol_original_nombre = this._norm(this.rol_form.nombre);
                this.rol_original_descripcion = this._norm(this.rol_form.descripcion);
                this.rol_dirty_nombre = false;
                this.rol_dirty_descripcion = false;
            }

            this.vistas_rol = this._decorar_modulos(modulos_srv);
            this.cargando_vistas_rol = false;
        },

        // Decorar módulos
        _decorar_modulos(lista)
        {
            const modulos_decorados = (lista || []).map(m =>
            {
                const vistas_decoradas = Array.isArray(m.VISTAS) ? m.VISTAS.map(v => ({ ...v, CHECKED: !!v.CHECKED })) : [];
                const alguna_checked = vistas_decoradas.some(v => v.CHECKED);
                return { ...m, VISTAS: vistas_decoradas, CHECKED: alguna_checked, EXPANDIDO: alguna_checked };
            });
            return modulos_decorados;
        },

        // Contar vistas checkeadas
        contar_vistas_check(modulo)
        {
            const vistas = modulo.VISTAS || [];
            let total_checked = 0;
            for(let i = 0; i < vistas.length; i++)
            {
                if(vistas[i].CHECKED) total_checked++;
            }
            return total_checked;
        },

        // IDs de vistas seleccionadas
        _ids_vistas_seleccionadas()
        {
            const set_ids = new Set();
            (this.vistas_rol || []).forEach(m => (m.VISTAS || []).forEach(v =>
            {
                const id_vista = parseInt(v.ID, 10);
                if(v.CHECKED && Number.isInteger(id_vista)) set_ids.add(id_vista);
            }));
            return Array.from(set_ids);
        },

        // Validar formulario
        _validar_form()
        {
            const nombre = (this.rol_form?.nombre || '').trim();
            const descripcion = (this.rol_form?.descripcion || '').trim();
            if(!nombre) return { ok: false, title: 'Validación', message: 'El nombre es requerido.' };
            if(nombre.length > 120) return { ok: false, title: 'Validación', message: 'El nombre no debe exceder 120 caracteres.' };
            if(descripcion && descripcion.length > 100) return { ok: false, title: 'Validación', message: 'La descripción no debe exceder 100 caracteres.' };
            return { ok: true };
        },

        // Guardar y sincronizar
        async post_guardar_y_sincronizar(id_instancia_ref, id_rol_ref, vistas_ref)
        {
            const payload = {
                id_instancia: id_instancia_ref,
                id_rol: id_rol_ref,
                vistas: Array.isArray(vistas_ref) ? vistas_ref : []
            };

            if(this.es_edicion)
            {
                if(this.rol_dirty_nombre)
                {
                    const n = this._norm(this.rol_form.nombre);
                    if(n) payload.nombre = n;
                }
                if(this.rol_dirty_descripcion)
                {
                    payload.descripcion = (this.rol_form.descripcion ?? '');
                }
            }

            let response = await axios.post(`${GLOBAL_APISERVER}/private/superadmin/roles/guardar_y_sincronizar/?instancia=${id_instancia_ref}`, payload);
            if(response?.data?.response === 'success') return response;
        },

        // Bloquear elemento
        _safe_bloquear(texto)
        {
            if(typeof window.bloquear_elemento === 'function')
            {
                window.bloquear_elemento('body', '#000000', 0.2, null, texto || 'Procesando...');
            }
        },

        // Desbloquear elemento
        _safe_desbloquear()
        {
            if(typeof window.desbloquear_elemento === 'function')
            {
                window.desbloquear_elemento('body');
            }
        },

        // Fijar instancia
        async _fijar_instancia()
        {
            const url = `${GLOBAL_APISERVER}/private/superadmin/instancia/`;
            const cfg = { params: { id: id_instancia }, withCredentials: true, validateStatus: () => true, timeout: 15000 };
            let response = await axios.get(url, cfg);
            return response;
        },

        // Archivar rol
        archivar_rol(rol)
        {
            Swal.fire({
                title: '¿Archivar rol?',
                text: 'Si archivas este rol, se desactivarán los permisos de todos los usuarios que lo tengan asignado. ¿Deseas continuar?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, archivar',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33'
            }).then(async (result) =>
            {
                if(!result.isConfirmed) return;

                Swal.fire({
                    title: 'Procesando...',
                    html: 'Aplicando cambios al rol, por favor espera.',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => { Swal.showLoading(); }
                });

                const response = await axios.put(`${GLOBAL_APISERVER}/private/superadmin/roles/archivar/?instancia=${id_instancia}&id_rol=${rol.ID}`, {}, { withCredentials: true, validateStatus: () => true, timeout: 20000 });

                Swal.close();

                if(response?.data?.response === 'success')
                {
                    await Swal.fire({
                        title: response.data.title || 'Rol archivado',
                        html:  response.data.message || 'El rol fue archivado y se eliminaron los permisos de sus usuarios en la instancia.',
                        icon: 'success',
                        confirmButtonText: 'Entendido'
                    });
                    this.listar_roles();
                }
                else
                {
                    await global_crear_swalfire_sin_accion((response?.data?.title) || 'No se pudo archivar el rol', (response?.data?.message) || 'Código: <b>SOP-060199</b><br>Mensaje: <b>Error no especificado</b>', (response?.data?.response) || 'error', '¡Entendido!');
                }
            });
        },

        // Restaurar rol
        restaurar_rol(rol)
        {
            Swal.fire({
                title: '¿Reactivar rol?',
                text: 'Al reactivar este rol, se restaurarán los permisos correspondientes a los usuarios que lo tenían asignado. ¿Deseas continuar?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, reactivar',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33'
            }).then(async (result) =>
            {
                if(!result.isConfirmed) return;

                Swal.fire({
                    title: 'Procesando...',
                    html: 'Reactivando rol y restaurando permisos.',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => { Swal.showLoading(); }
                });

                const response = await axios.put(`${GLOBAL_APISERVER}/private/superadmin/roles/reactivar/?instancia=${id_instancia}&id_rol=${rol.ID}`, {}, { withCredentials: true, validateStatus: () => true, timeout: 20000 });

                Swal.close();

                if(response?.data?.response === 'success')
                {
                    await Swal.fire({
                        title: response.data.title || 'Rol reactivado correctamente',
                        html:  response.data.message || 'El rol fue reactivado y se restauraron los permisos de los usuarios en la instancia.',
                        icon: 'success',
                        confirmButtonText: 'Entendido'
                    });
                    this.listar_roles();
                }
                else
                {
                    await global_crear_swalfire_sin_accion((response?.data?.title) || 'No se pudo reactivar el rol', (response?.data?.message) || 'Código: <b>SOP-061199</b><br>Mensaje: <b>Error no especificado</b>', (response?.data?.response) || 'error', '¡Entendido!');
                }
            });
        },

    
    },
    computed: {
        roles_activos(){
            return (this.roles || []).filter(r => Number(r.ARCHIVADO) === 0);
        },
        roles_inactivos(){
            return (this.roles || []).filter(r => Number(r.ARCHIVADO) === 1);
        },
        total_roles_activos(){
            return this.roles_activos.length;
        },
        total_roles_inactivos(){
            return this.roles_inactivos.length;
        },
        rol_estado_texto() { return this.rol_form.activo ? 'Activo' : 'Inactivo'; },
        es_edicion() { return this.rol_form && this.rol_form.id != null; },
        titulo_modal_rol() { return this.es_edicion ? 'Editar rol' : 'Crear nuevo rol'; },
        texto_boton_rol() { return this.es_edicion ? 'Guardar cambios' : 'Crear rol'; },
        icono_boton_rol() { return this.es_edicion ? 'fa-save' : 'fa-plus'; },
        puede_guardar_rol() {
            const nombreOk = (this.rol_form.nombre || '').trim().length > 0;
            return nombreOk && !this.guardando_rol;
        },
        vistas_filtradas() {
            if (!this.filtro_vistas) return this.vistas_rol;
            const f = (this.filtro_vistas || '').toLowerCase();
            return (this.vistas_rol || [])
            .map(m => {
                const matchModulo = (m.NOMBRE_MODULO || '').toLowerCase().includes(f);
                const vistas = (m.VISTAS || []).filter(v =>
                (v.NOMBRE || '').toLowerCase().includes(f) || matchModulo
                );
                return { ...m, VISTAS: vistas };
            })
            .filter(m => (m.VISTAS && m.VISTAS.length) || (m.NOMBRE_MODULO || '').toLowerCase().includes(f));
        },
        modulos_disponibles_filtrados() { return []; },
        usuarios_disponibles_filtrados() { return []; },
        modulos_ordenados() {
            return this.modulos_asignados.sort(function(a, b) {
                const ordenA = a.ORDEN || 0;
                const ordenB = b.ORDEN || 0;
                return ordenA - ordenB;
            }).map(modulo => {
                // Crear una copia del módulo para no modificar el original
                const moduloCopia = { ...modulo };
                
                // Filtrar vistas según el estado del checkbox
                if (moduloCopia.vistas) {
                    if (this.mostrar_vistas_archivadas) {
                        // Mostrar todas las vistas (activas y archivadas)
                        moduloCopia.vistas = moduloCopia.vistas.filter(vista => {
                            // Incluir vistas con ID (registradas en BD) y vistas huérfanas
                            return vista.ID || vista.es_huerfano;
                        });
                    } else {
                        // Mostrar solo vistas activas (no archivadas)
                        moduloCopia.vistas = moduloCopia.vistas.filter(vista => {
                            // Incluir vistas activas (ARCHIVADO = 0) y vistas huérfanas
                            return (vista.ID && vista.ARCHIVADO == 0) || vista.es_huerfano;
                        });
                    }
                }
                
                return moduloCopia;
            });
        },
        // Estadísticas de vistas para el dropdown (solo vistas activas)
        total_vistas() {
            let total = 0;
            this.modulos_asignados.forEach(modulo => {
                if (modulo.vistas) {
                    total += modulo.vistas.length;
                }
            });
            return total;
        },
        vistas_leftnav() {
            let count = 0;
            this.modulos_asignados.forEach(modulo => {
                if (modulo.vistas) {
                    modulo.vistas.forEach(vista => {
                        if (vista.LEFTNAV_ON == 1) {
                            count++;
                        }
                    });
                }
            });
            return count;
        },
        vistas_topnav() {
            let count = 0;
            this.modulos_asignados.forEach(modulo => {
                if (modulo.vistas) {
                    modulo.vistas.forEach(vista => {
                        if (vista.NIVEL == 1) {
                            count++;
                        }
                    });
                }
            });
            return count;
        },
        vistas_agrupadas() {
            let count = 0;
            this.modulos_asignados.forEach(modulo => {
                if (modulo.vistas) {
                    modulo.vistas.forEach(vista => {
                        if (vista.TIPO == 'A') {
                            count++;
                        }
                    });
                }
            });
            return count;
        },
        // Nota: vistas_archivadas ahora siempre será 0 ya que filtramos las archivadas
        vistas_archivadas() {
            return 0; // Las vistas archivadas no se muestran en esta vista
        },
        
        // Agrupadores disponibles para el módulo actual
        agrupadores_del_modulo() {
            if (!this.modulo_nueva_vista.ID) return [];
            
            // Buscar el módulo actual
            let moduloActual = this.modulos_asignados.find(modulo => modulo.ID == this.modulo_nueva_vista.ID);
            if (!moduloActual || !moduloActual.vistas) return [];
            
            // Filtrar solo las vistas que son agrupadores (TIPO = 'A') del módulo actual
            return moduloActual.vistas
                .filter(vista => vista.TIPO === 'A' && !vista.es_huerfano && vista.ARCHIVADO == 0)
                .map(vista => ({
                    id: vista.ID, // Los agrupadores usan su propio ID como identificador
                    nombre: vista.NOMBRE,
                    script: vista.SCRIPT,
                    modulo_nombre: moduloActual.NOMBRE
                }));
        },
        
        // Obtener agrupadores del módulo de la vista que se está editando
        agrupadores_del_modulo_vista_editar() {
            // Buscar el módulo de la vista que se está editando
            let moduloVista = null;
            
            // Buscar en todos los módulos asignados
            for (let modulo of this.modulos_asignados) {
                if (modulo.vistas) {
                    let vistaEncontrada = modulo.vistas.find(vista => vista.ID == this.vista_seleccionada.ID);
                    if (vistaEncontrada) {
                        moduloVista = modulo;
                        break;
                    }
                }
            }
            
            if (!moduloVista || !moduloVista.vistas) return [];
            
            // Filtrar solo las vistas que son agrupadores (TIPO = 'A') del módulo de la vista
            return moduloVista.vistas
                .filter(vista => vista.TIPO === 'A' && !vista.es_huerfano && vista.ARCHIVADO == 0)
                .map(vista => ({
                    id: vista.ID,
                    nombre: vista.NOMBRE,
                    script: vista.SCRIPT,
                    modulo_nombre: moduloVista.NOMBRE
                }));
        },
        
        // Obtener agrupadores del módulo de la vista huérfana
        agrupadores_del_modulo_vista_huerfana() {
            if (!this.vista_huerfana_seleccionada.ID_MODULO) return [];
            
            // Buscar el módulo de la vista huérfana
            let moduloVista = this.modulos_asignados.find(modulo => modulo.ID == this.vista_huerfana_seleccionada.ID_MODULO);
            if (!moduloVista || !moduloVista.vistas) return [];
            
            // Filtrar solo las vistas que son agrupadores (TIPO = 'A') del módulo
            return moduloVista.vistas
                .filter(vista => vista.TIPO === 'A' && !vista.es_huerfano && vista.ARCHIVADO == 0)
                .map(vista => ({
                    id: vista.ID,
                    nombre: vista.NOMBRE,
                    script: vista.SCRIPT,
                    modulo_nombre: moduloVista.NOMBRE
                }));
        },
        
        // Organizar vistas por jerarquía (agrupadores y sus vistas simples)
        vistas_organizadas_por_jerarquia() {
            return this.modulos_ordenados.map(modulo => {
                if (!modulo.vistas || modulo.vistas.length === 0) {
                    return { ...modulo, vistas_organizadas: [] };
                }
                
                // Separar agrupadores y vistas simples
                // Manejar casos donde TIPO es null (tratarlos como vistas simples)
                let agrupadores = modulo.vistas.filter(vista => 
                    vista.TIPO === 'A' && !vista.es_huerfano && vista.ARCHIVADO == 0
                );
                
                let vistas_simples = modulo.vistas.filter(vista => 
                    (vista.TIPO === 'S' || vista.TIPO === null) && !vista.es_huerfano && vista.ARCHIVADO == 0
                );
                

                
                let vistas_huerfanas = modulo.vistas.filter(vista => 
                    vista.es_huerfano
                );
                
                let vistas_archivadas = modulo.vistas.filter(vista => 
                    vista.ARCHIVADO == 1
                );
                
                // Crear array con agrupadores y vistas independientes para ordenar (solo TopNav)
                let elementos_ordenables = [];
                
                // Agregar agrupadores que aparecen en TopNav (NIVEL == 1)
                agrupadores.filter(agrupador => agrupador.NIVEL == 1).forEach(agrupador => {
                    elementos_ordenables.push({
                        tipo: 'agrupador',
                        elemento: agrupador,
                        orden: agrupador.ORDEN || 0
                    });
                });
                
                // Agregar vistas independientes que aparecen en TopNav (NIVEL == 1)
                let vistas_independientes_topnav = vistas_simples.filter(vista_simple => 
                    !vista_simple.ID_TOP_GROUP && vista_simple.NIVEL == 1
                );
                
                vistas_independientes_topnav.forEach(vista_simple => {
                    elementos_ordenables.push({
                        tipo: 'vista_independiente',
                        elemento: vista_simple,
                        orden: vista_simple.ORDEN || 0
                    });
                });
                
                // Ordenar por ORDEN (como en TopNav)
                elementos_ordenables.sort((a, b) => a.orden - b.orden);
                
                // Construir la lista final respetando el orden
                let vistas_organizadas = [];
                
                elementos_ordenables.forEach(item => {
                    if (item.tipo === 'agrupador') {
                        // Buscar las vistas hijas de este agrupador
                        let vistas_hijas = vistas_simples.filter(vista_simple => 
                            vista_simple.ID_TOP_GROUP === item.elemento.ID
                        );
                        
                        vistas_organizadas.push({
                            ...item.elemento,
                            es_agrupador: true,
                            vistas_hijas: vistas_hijas
                        });
                    } else {
                        // Vista independiente
                        vistas_organizadas.push({
                            ...item.elemento,
                            es_agrupador: false,
                            vistas_hijas: []
                        });
                    }
                });
                
                // Agregar agrupadores que NO aparecen en TopNav al final
                agrupadores.filter(agrupador => agrupador.NIVEL != 1).forEach(agrupador => {
                    let vistas_hijas = vistas_simples.filter(vista_simple => 
                        vista_simple.ID_TOP_GROUP === agrupador.ID
                    );
                    
                    vistas_organizadas.push({
                        ...agrupador,
                        es_agrupador: true,
                        vistas_hijas: vistas_hijas
                    });
                });
                
                // Agregar vistas independientes que NO aparecen en TopNav al final
                let vistas_independientes_no_topnav = vistas_simples.filter(vista_simple => 
                    !vista_simple.ID_TOP_GROUP && vista_simple.NIVEL != 1
                );
                
                vistas_independientes_no_topnav.forEach(vista_simple => {
                    vistas_organizadas.push({
                        ...vista_simple,
                        es_agrupador: false,
                        vistas_hijas: []
                    });
                });
                
                // Agregar vistas huérfanas al final
                vistas_huerfanas.forEach(vista_huerfana => {
                    vistas_organizadas.push({
                        ...vista_huerfana,
                        es_agrupador: false,
                        vistas_hijas: []
                    });
                });
                
                // Agregar vistas archivadas al final (si se están mostrando)
                if (this.mostrar_vistas_archivadas) {
                    vistas_archivadas.forEach(vista_archivada => {
                        vistas_organizadas.push({
                            ...vista_archivada,
                            es_agrupador: false,
                            vistas_hijas: []
                        });
                    });
                }
                
                return {
                    ...modulo,
                    vistas_organizadas: vistas_organizadas
                };
            });
        },
        
        // Obtener todas las vistas agrupadas por ID_TOP_GROUP
        vistas_agrupadas_por_grupo() {
            let grupos = {};
            
            this.modulos_asignados.forEach(modulo => {
                if (modulo.vistas) {
                    modulo.vistas.forEach(vista => {
                        if (vista.ID_TOP_GROUP && vista.TIPO === 'S' && !vista.es_huerfano && vista.ARCHIVADO == 0) {
                            if (!grupos[vista.ID_TOP_GROUP]) {
                                grupos[vista.ID_TOP_GROUP] = [];
                            }
                            grupos[vista.ID_TOP_GROUP].push({
                                ...vista,
                                modulo_nombre: modulo.NOMBRE
                            });
                        }
                    });
                }
            });
            
            return grupos;
        },
        
        // Obtener todos los agrupadores disponibles
        agrupadores_disponibles() {
            let agrupadores = [];
            
            this.modulos_asignados.forEach(modulo => {
                if (modulo.vistas) {
                    modulo.vistas.forEach(vista => {
                        if (vista.TIPO === 'A' && vista.ID_TOP_GROUP && !vista.es_huerfano && vista.ARCHIVADO == 0) {
                            agrupadores.push({
                                id: vista.ID_TOP_GROUP,
                                nombre: vista.NOMBRE,
                                script: vista.SCRIPT,
                                modulo_nombre: modulo.NOMBRE,
                                vistas_agrupadas: this.vistas_agrupadas_por_grupo[vista.ID_TOP_GROUP] || []
                            });
                        }
                    });
                }
            });
            
            return agrupadores;
        },

    }
});

// Instancia Vue para el subheader, compartiendo la referencia de instancia
var appSubheader = new Vue({
    el: '#vue-app-subheader',
    data: {
        instancia: {}
    },
    mounted: function() {
        // Sincronizar con la instancia principal cuando se cargue
        this.$watch(() => app.instancia, (newVal) => {
            this.instancia = newVal;
        }, { deep: true, immediate: true });
    }
}); 