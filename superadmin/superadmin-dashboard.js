// Configuración de headers para axios
axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

// Variables globales para las gráficas
var chartTopInstancias = null;
var chartTopModulos = null;
var chartSesiones30Dias = null;
var chartSesionesVistas30Dias = null;

// Instancia principal de Vue
var app = new Vue({
    el: '#vue-app',
    data: {
        estadisticas: {
            total_instancias: 0,
            total_usuarios: 0,
            total_sesiones: 0,
            total_modulos: 0,
            total_vistas: 0,
            total_visitas: 0
        },
        top_instancias: [],
        top_usuarios: [],
        top_modulos: [],
        top_vistas: [],
        actividad_reciente: [],
        top_instancias_sesiones: [],
        sesiones_30_dias: [],
        sesiones_vistas_30_dias: [],
        filtro_periodo: 7,
        loading: false
    },
    mounted: function() {
        this.cargar_datos();
        // Inicializar tooltips
        this.$nextTick(() => {
            $('[data-toggle="tooltip"]').tooltip();
            // Ocultar el loader cuando Vue.js esté listo
            $('#clevercloud-loading').hide();
        });
        // Actualizar datos cada 5 minutos
        setInterval(() => {
            this.cargar_datos();
        }, 300000);
    },
    methods: {
        cargar_datos: async function() {
            this.loading = true;
            // Mostrar loader durante la carga
            $('#clevercloud-loading').show();
            
            try {
                // Cargar datos reales del API
                await this.cargar_estadisticas_generales();
                await this.cargar_top_instancias();
                await this.cargar_top_usuarios();
                await this.cargar_top_modulos();
                await this.cargar_top_vistas();
                await this.cargar_actividad_reciente();
                await this.cargar_sesiones_30_dias();
                await this.cargar_sesiones_vistas_30_dias();
                
                // Crear/actualizar gráficas
                this.crear_graficas();
                
                // Inicializar tooltips después de cargar datos
                this.$nextTick(() => {
                    $('[data-toggle="tooltip"]').tooltip();
                });
                
            } catch (error) {
                console.error('Error al cargar datos:', error);
                // Si falla el API, usar datos dummy
                this.cargar_datos_dummy();
            } finally {
                this.loading = false;
                // Ocultar loader cuando termine la carga
                $('#clevercloud-loading').hide();
            }
        },
        
        cargar_datos_dummy: async function() {
            // Datos dummy como fallback
            await this.cargar_estadisticas_generales();
            await this.cargar_top_instancias();
            await this.cargar_top_usuarios();
            await this.cargar_top_modulos();
            await this.cargar_top_vistas();
            await this.cargar_actividad_reciente();
            await this.cargar_sesiones_30_dias();
            await this.cargar_sesiones_vistas_30_dias();
            
            setTimeout(() => {
                this.crear_graficas();
                // Inicializar tooltips después de cargar datos dummy
                this.$nextTick(() => {
                    $('[data-toggle="tooltip"]').tooltip();
                });
            }, 100);
        },
        
        cargar_estadisticas_generales: async function() {
            try {
                let response = await axios.get(GLOBAL_APISERVER + '/private/superadmin/dashboard/estadisticas_generales/');
                if (response.data.response === "success") {
                    this.estadisticas = response.data.data;
                }
            } catch (error) {
                console.error('Error al cargar estadísticas:', error);
                // Datos de prueba para desarrollo como fallback
                this.estadisticas = {
                    total_instancias: 156,
                    total_usuarios: 1247,
                    total_sesiones: 1234,
                    total_modulos: 45,
                    total_vistas: 678,
                    total_visitas: 5678
                };
            }
        },
        
        cargar_top_instancias: async function() {
            try {
                let response = await axios.get(GLOBAL_APISERVER + `/private/superadmin/dashboard/top_instancias_sesiones/?periodo=${this.filtro_periodo}`);
                console.log('Respuesta top instancias:', response.data);
                if (response.data.response === "success") {
                    this.top_instancias_sesiones = response.data.data.map(item => ({
                        ID: item.ID,
                        NOMBRE: item.NOMBRE,
                        TITULO: item.TITULO,
                        HASH: item.HASH,
                        ACTIVO: item.ACTIVO,
                        total_sesiones: parseInt(item.total_sesiones)
                    }));
                    console.log('Top instancias procesadas:', this.top_instancias_sesiones);
                }
            } catch (error) {
                console.error('Error al cargar top instancias:', error);
                // Datos de prueba para desarrollo como fallback
                this.top_instancias_sesiones = [
                    { ID: 1, NOMBRE: "kubotix", TITULO: "Kubotix ERP", HASH: "test_hash_1", ACTIVO: 1, total_sesiones: 2341 },
                    { ID: 2, NOMBRE: "clever", TITULO: "Clever Cloud", HASH: "test_hash_2", ACTIVO: 1, total_sesiones: 1892 },
                    { ID: 3, NOMBRE: "supersoya", TITULO: "Super Soya", HASH: "test_hash_3", ACTIVO: 0, total_sesiones: 1456 },
                    { ID: 4, NOMBRE: "vindgroup", TITULO: "Vind Group", HASH: "test_hash_4", ACTIVO: 1, total_sesiones: 1234 },
                    { ID: 5, NOMBRE: "nodum", TITULO: "Nodum", HASH: "test_hash_5", ACTIVO: 0, total_sesiones: 987 }
                ];
            }
        },
        
        cargar_top_usuarios: async function() {
            try {
                let response = await axios.get(GLOBAL_APISERVER + `/private/superadmin/dashboard/top_usuarios/?periodo=${this.filtro_periodo}`);
                if (response.data.response === "success") {
                    this.top_usuarios = response.data.data;
                }
            } catch (error) {
                console.error('Error al cargar top usuarios:', error);
                // Datos de prueba para desarrollo como fallback
                this.top_usuarios = [
                    { NOMBRE: "Juan Pérez", EMAIL: "juan@ejemplo.com", total_sesiones: 45, ultima_actividad: "2024-01-15 14:30:00", instancias: "kubotix, clever" },
                    { NOMBRE: "María García", EMAIL: "maria@ejemplo.com", total_sesiones: 38, ultima_actividad: "2024-01-15 13:45:00", instancias: "supersoya, vindgroup" },
                    { NOMBRE: "Carlos López", EMAIL: "carlos@ejemplo.com", total_sesiones: 32, ultima_actividad: "2024-01-15 12:20:00", instancias: "nodum, kubotix" },
                    { NOMBRE: "Ana Martínez", EMAIL: "ana@ejemplo.com", total_sesiones: 28, ultima_actividad: "2024-01-15 11:15:00", instancias: "clever" },
                    { NOMBRE: "Luis Rodríguez", EMAIL: "luis@ejemplo.com", total_sesiones: 25, ultima_actividad: "2024-01-15 10:30:00", instancias: "supersoya" }
                ];
            }
        },
        
        cargar_top_modulos: async function() {
            try {
                let response = await axios.get(GLOBAL_APISERVER + `/private/superadmin/dashboard/top_modulos/?periodo=${this.filtro_periodo}`);
                if (response.data.response === "success") {
                    this.top_modulos = response.data.data;
                }
            } catch (error) {
                console.error('Error al cargar top módulos:', error);
                // Datos de prueba para desarrollo como fallback
                this.top_modulos = [
                    { NOMBRE: "Ventas", total_instancias: 45 },
                    { NOMBRE: "Inventario", total_instancias: 38 },
                    { NOMBRE: "Compras", total_instancias: 32 },
                    { NOMBRE: "Contabilidad", total_instancias: 28 },
                    { NOMBRE: "Clientes", total_instancias: 25 },
                    { NOMBRE: "Reportes", total_instancias: 22 },
                    { NOMBRE: "Configuración", total_instancias: 18 },
                    { NOMBRE: "Usuarios", total_instancias: 15 }
                ];
            }
        },
        
        cargar_top_vistas: async function() {
            try {
                let response = await axios.get(GLOBAL_APISERVER + `/private/superadmin/dashboard/top_vistas/?periodo=${this.filtro_periodo}`);
                if (response.data.response === "success") {
                    this.top_vistas = response.data.data;
                }
            } catch (error) {
                console.error('Error al cargar top vistas:', error);
                // Datos de prueba para desarrollo como fallback
                this.top_vistas = [
                    { NOMBRE: "Dashboard", SCRIPT: "dashboard", modulo_nombre: "General", total_visitas: 1234 },
                    { NOMBRE: "Lista de productos", SCRIPT: "productos", modulo_nombre: "Inventario", total_visitas: 987 },
                    { NOMBRE: "Ventas", SCRIPT: "ventas", modulo_nombre: "Ventas", total_visitas: 876 },
                    { NOMBRE: "Clientes", SCRIPT: "clientes", modulo_nombre: "Clientes", total_visitas: 765 },
                    { NOMBRE: "Reportes", SCRIPT: "reportes", modulo_nombre: "Reportes", total_visitas: 654 },
                    { NOMBRE: "Compras", SCRIPT: "compras", modulo_nombre: "Compras", total_visitas: 543 },
                    { NOMBRE: "Configuración", SCRIPT: "configuracion", modulo_nombre: "Configuración", total_visitas: 432 },
                    { NOMBRE: "Usuarios", SCRIPT: "usuarios", modulo_nombre: "Usuarios", total_visitas: 321 }
                ];
            }
        },
        
        cargar_actividad_reciente: async function() {
            try {
                let response = await axios.get(GLOBAL_APISERVER + '/private/superadmin/dashboard/actividad_reciente/');
                if (response.data.response === "success") {
                    this.actividad_reciente = response.data.data;
                }
            } catch (error) {
                console.error('Error al cargar actividad reciente:', error);
                // Datos de prueba para desarrollo como fallback
                this.actividad_reciente = [
                    { usuario_nombre: "Juan Pérez", vista_nombre: "Dashboard", modulo_nombre: "General", FECHA_HORA: "2024-01-15 14:30:00" },
                    { usuario_nombre: "María García", vista_nombre: "Productos", modulo_nombre: "Inventario", FECHA_HORA: "2024-01-15 14:25:00" },
                    { usuario_nombre: "Carlos López", vista_nombre: "Ventas", modulo_nombre: "Ventas", FECHA_HORA: "2024-01-15 14:20:00" },
                    { usuario_nombre: "Ana Martínez", vista_nombre: "Clientes", modulo_nombre: "Clientes", FECHA_HORA: "2024-01-15 14:15:00" },
                    { usuario_nombre: "Luis Rodríguez", vista_nombre: "Reportes", modulo_nombre: "Reportes", FECHA_HORA: "2024-01-15 14:10:00" }
                ];
            }
        },
        
        cargar_sesiones_30_dias: async function() {
            try {
                let response = await axios.get(GLOBAL_APISERVER + `/private/superadmin/dashboard/sesiones_30_dias/?periodo=${this.filtro_periodo}`);
                if (response.data.response === "success") {
                    this.sesiones_30_dias = response.data.data.map(item => ({
                        fecha: item.fecha,
                        sesiones: parseInt(item.total_sesiones)
                    }));
                }
            } catch (error) {
                console.error('Error al cargar sesiones 30 días:', error);
                // Datos de prueba para desarrollo como fallback
                this.sesiones_30_dias = [];
                const today = new Date();
                for (let i = this.filtro_periodo - 1; i >= 0; i--) {
                    const date = new Date(today);
                    date.setDate(date.getDate() - i);
                    this.sesiones_30_dias.push({
                        fecha: date.toISOString().split('T')[0],
                        sesiones: Math.floor(Math.random() * 50) + 10
                    });
                }
            }
        },
        
        cargar_sesiones_vistas_30_dias: async function() {
            try {
                let response = await axios.get(GLOBAL_APISERVER + `/private/superadmin/dashboard/sesiones_vistas_30_dias/?periodo=${this.filtro_periodo}`);
                if (response.data.response === "success") {
                    this.sesiones_vistas_30_dias = response.data.data.map(item => ({
                        fecha: item.fecha,
                        vistas: parseInt(item.total_vistas)
                    }));
                }
            } catch (error) {
                console.error('Error al cargar sesiones vistas 30 días:', error);
                // Datos de prueba para desarrollo como fallback
                this.sesiones_vistas_30_dias = [];
                const today = new Date();
                for (let i = this.filtro_periodo - 1; i >= 0; i--) {
                    const date = new Date(today);
                    date.setDate(date.getDate() - i);
                    this.sesiones_vistas_30_dias.push({
                        fecha: date.toISOString().split('T')[0],
                        vistas: Math.floor(Math.random() * 200) + 50
                    });
                }
            }
        },
        

        
        crear_graficas: function() {
            console.log('Iniciando creación de gráficas...');
            console.log('ApexCharts disponible:', typeof ApexCharts !== 'undefined');
            
            this.crear_grafica_top_instancias();
            this.crear_grafica_top_modulos();
            this.crear_grafica_sesiones_30_dias();
        },
        
        crear_grafica_top_instancias: function() {
            const element = document.getElementById('chart-top-instancias');
            console.log('Elemento chart-top-instancias:', element);
            if (!element) {
                console.error('No se encontró el elemento chart-top-instancias');
                return;
            }
            
            // Destruir gráfica existente si existe
            if (chartTopInstancias) {
                chartTopInstancias.destroy();
            }
            
            const labels = this.top_instancias.map(item => item.NOMBRE);
            const data = this.top_instancias.map(item => item.total_vistas_visitadas);
            console.log('Datos para gráfica top instancias:', { labels, data });
            
            const options = {
                series: [{
                    name: 'Visitas',
                    data: data
                }],
                chart: {
                    type: 'bar',
                    height: 300,
                    toolbar: {
                        show: false
                    }
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '55%',
                        endingShape: 'rounded'
                    },
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ['transparent']
                },
                xaxis: {
                    categories: labels,
                    labels: {
                        style: {
                            colors: '#6c757d'
                        }
                    }
                },
                yaxis: {
                    title: {
                        text: 'Visitas',
                        style: {
                            color: '#6c757d'
                        }
                    },
                    labels: {
                        style: {
                            colors: '#6c757d'
                        }
                    }
                },
                fill: {
                    opacity: 1,
                    colors: ['#3699FF', '#1BC5BD', '#F64E60', '#FFA800', '#8950FC']
                },
                tooltip: {
                    y: {
                        formatter: function (val) {
                            return val + " visitas"
                        }
                    }
                }
            };
            
            chartTopInstancias = new ApexCharts(element, options);
            chartTopInstancias.render();
            console.log('Gráfica top instancias creada exitosamente');
        },
        
        crear_grafica_top_modulos: function() {
            const element = document.getElementById('chart-top-modulos');
            console.log('Elemento chart-top-modulos:', element);
            if (!element) {
                console.error('No se encontró el elemento chart-top-modulos');
                return;
            }
            
            // Destruir gráfica existente si existe
            if (chartTopModulos) {
                chartTopModulos.destroy();
            }
            
            const labels = this.top_modulos.map(item => item.NOMBRE);
            const data = this.top_modulos.map(item => item.total_visitas);
            console.log('Datos para gráfica top módulos:', { labels, data });
            
            const options = {
                series: data,
                chart: {
                    type: 'donut',
                    height: 300
                },
                labels: labels,
                colors: ['#3699FF', '#1BC5BD', '#F64E60', '#FFA800', '#8950FC', '#E1F0FF', '#C9F7F5', '#FFE2E5', '#FFF4DE', '#EEE5FF'],
                plotOptions: {
                    pie: {
                        donut: {
                            size: '65%'
                        }
                    }
                },
                dataLabels: {
                    enabled: false
                },
                legend: {
                    position: 'bottom',
                    labels: {
                        colors: '#6c757d'
                    }
                },
                tooltip: {
                    y: {
                        formatter: function (val) {
                            return val + " visitas"
                        }
                    }
                }
            };
            
            chartTopModulos = new ApexCharts(element, options);
            chartTopModulos.render();
            console.log('Gráfica top módulos creada exitosamente');
        },
        
        crear_grafica_sesiones_30_dias: function() {
            const element = document.getElementById('chart-sesiones-30-dias');
            console.log('Elemento chart-sesiones-30-dias:', element);
            if (!element) {
                console.error('No se encontró el elemento chart-sesiones-30-dias');
                return;
            }
            
            // Destruir gráfica existente si existe
            if (chartSesiones30Dias) {
                chartSesiones30Dias.destroy();
            }
            
            const labels = this.sesiones_30_dias.map(item => this.formatear_fecha_corta(item.fecha));
            const dataSesiones = this.sesiones_30_dias.map(item => item.sesiones);
            const dataVistas = this.sesiones_vistas_30_dias.map(item => item.vistas);
            console.log('Datos para gráfica sesiones 30 días:', { labels, dataSesiones, dataVistas });
            
            const options = {
                series: [
                    {
                        name: 'Sesiones iniciadas',
                        data: dataSesiones
                    },
                    {
                        name: 'Sesiones vistas',
                        data: dataVistas
                    }
                ],
                chart: {
                    type: 'area',
                    height: 300,
                    toolbar: {
                        show: false
                    }
                },
                stroke: {
                    curve: 'smooth',
                    width: 3
                },
                colors: ['#0D4BB3', '#FC9F00'], // Azul Clever y Naranja Clever
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.8,
                        opacityTo: 0.1,
                        stops: [0, 90, 100]
                    }
                },
                xaxis: {
                    categories: labels,
                    labels: {
                        style: {
                            colors: '#6c757d'
                        }
                    }
                },
                yaxis: {
                    title: {
                        text: 'Cantidad',
                        style: {
                            color: '#6c757d'
                        }
                    },
                    labels: {
                        style: {
                            colors: '#6c757d'
                        }
                    }
                },
                tooltip: {
                    y: {
                        formatter: function (val) {
                            return val + " registros"
                        }
                    }
                },
                dataLabels: {
                    enabled: false
                },
                legend: {
                    position: 'top',
                    horizontalAlign: 'right',
                    labels: {
                        colors: '#6c757d'
                    }
                }
            };
            
            chartSesiones30Dias = new ApexCharts(element, options);
            chartSesiones30Dias.render();
            console.log('Gráfica sesiones 30 días creada exitosamente');
        },
        
        calcular_porcentaje: function(valor) {
            if (this.top_vistas.length === 0) return 0;
            const maximo = Math.max(...this.top_vistas.map(v => v.total_visitas));
            return Math.round((valor / maximo) * 100);
        },
        
        calcular_porcentaje_sesiones: function(valor) {
            if (this.top_instancias_sesiones.length === 0) return 0;
            const maximo = Math.max(...this.top_instancias_sesiones.map(v => v.total_sesiones));
            return Math.round((valor / maximo) * 100);
        },
        
        calcular_porcentaje_modulos: function(valor) {
            if (this.top_modulos.length === 0) return 0;
            const maximo = Math.max(...this.top_modulos.map(v => v.total_instancias));
            return Math.round((valor / maximo) * 100);
        },


        
        formatear_fecha_corta: function(fecha) {
            if (!fecha) return '';
            const fecha_obj = new Date(fecha);
            return fecha_obj.toLocaleDateString('es-ES', {
                day: '2-digit',
                month: '2-digit'
            });
        },
        
        crear_grafica_sesiones_vistas_30_dias: function() {
            const element = document.getElementById('chart-sesiones-vistas-30-dias');
            console.log('Elemento chart-sesiones-vistas-30-dias:', element);
            if (!element) {
                console.error('No se encontró el elemento chart-sesiones-vistas-30-dias');
                return;
            }
            
            // Destruir gráfica existente si existe
            if (chartSesionesVistas30Dias) {
                chartSesionesVistas30Dias.destroy();
            }
            
            const labels = this.sesiones_vistas_30_dias.map(item => item.fecha);
            const data = this.sesiones_vistas_30_dias.map(item => item.vistas);
            console.log('Datos para gráfica sesiones vistas 30 días:', { labels, data });
            
            const options = {
                series: [{
                    name: 'Vistas',
                    data: data
                }],
                chart: {
                    type: 'area',
                    height: 300,
                    toolbar: {
                        show: false
                    }
                },
                stroke: {
                    curve: 'smooth',
                    width: 3
                },
                colors: ['#FC9F00'], // Color naranja Clever
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.8,
                        opacityTo: 0.1,
                        stops: [0, 90, 100],
                        colorStops: [
                            {
                                offset: 0,
                                color: '#FC9F00',
                                opacity: 0.8
                            },
                            {
                                offset: 100,
                                color: '#FC9F00',
                                opacity: 0.1
                            }
                        ]
                    }
                },
                xaxis: {
                    categories: labels,
                    labels: {
                        style: {
                            colors: '#6c757d'
                        }
                    }
                },
                yaxis: {
                    title: {
                        text: 'Vistas',
                        style: {
                            color: '#6c757d'
                        }
                    },
                    labels: {
                        style: {
                            colors: '#6c757d'
                        }
                    }
                },
                tooltip: {
                    y: {
                        formatter: function (val) {
                            return val + " vistas"
                        }
                    }
                }
            };
            
            chartSesionesVistas30Dias = new ApexCharts(element, options);
            chartSesionesVistas30Dias.render();
            console.log('Gráfica sesiones vistas 30 días creada exitosamente');
        },
        
        formatear_fecha: function(fecha) {
            if (!fecha) return 'N/A';
            const fecha_obj = new Date(fecha);
            return fecha_obj.toLocaleDateString('es-ES', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        },
        
        formatear_hora: function(fecha) {
            if (!fecha) return 'N/A';
            const fecha_obj = new Date(fecha);
            return fecha_obj.toLocaleTimeString('es-ES', {
                hour: '2-digit',
                minute: '2-digit'
            });
        },
        
        exportar_datos: function() {
            Swal.fire({
                title: "Exportar datos",
                text: "¿En qué formato deseas exportar los datos?",
                icon: "question",
                showCancelButton: true,
                showDenyButton: true,
                confirmButtonText: "CSV",
                denyButtonText: "PDF",
                cancelButtonText: "Cancelar"
            }).then((result) => {
                if (result.isConfirmed) {
                    this.exportar_csv();
                } else if (result.isDenied) {
                    this.exportar_pdf();
                }
            });
        },
        
        exportar_csv: function() {
            // Implementar exportación CSV
            Swal.fire({
                title: "Exportación CSV",
                text: "Funcionalidad en desarrollo",
                icon: "info",
                confirmButtonText: "Aceptar"
            });
        },
        
        exportar_pdf: function() {
            // Implementar exportación PDF
            Swal.fire({
                title: "Exportación PDF",
                text: "Funcionalidad en desarrollo",
                icon: "info",
                confirmButtonText: "Aceptar"
            });
        }
    }
});

// Instancia del subheader
var appSubheader = new Vue({
    el: '#vue-app-subheader',
    data: {
        estadisticas: {
            total_instancias: 0
        },
        filtro_periodo: 7
    },
    mounted: function() {
        // Sincronizar con la instancia principal
        this.$watch('filtro_periodo', function(newVal) {
            app.filtro_periodo = newVal;
            app.cargar_datos();
        });
        // Inicializar tooltips
        this.$nextTick(() => {
            $('[data-toggle="tooltip"]').tooltip();
        });
    },
    methods: {
        cargar_datos: function() {
            app.cargar_datos();
        },
        exportar_datos: function() {
            app.exportar_datos();
        }
    }
});

// Sincronizar datos entre instancias
app.$watch('estadisticas', function(newVal) {
    appSubheader.estadisticas = newVal;
}, { deep: true }); 