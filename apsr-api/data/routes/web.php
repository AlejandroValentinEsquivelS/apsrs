<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


/**Consulta de datos */
Route::get('/clientes/', 'ClientesController@getClientes')->name('clientes');
Route::get('/empleados/', 'EmpleadosController@getEmpleados')->name('empleados');
Route::get('/proyectos/', 'ProyectosController@getProyectos')->name('proyectos');
Route::get('/estatus', 'EstatusController@getEstatus')->name('estatus');
Route::get('/estatusRevision', 'EstatusController@getEstatusRevision')->name('estatusRevision');

/** Operaciones de empleados */
Route::get('/consultarEmpleado/{idEmpleado}', 'EmpleadosController@consultarEmpleado')->name('consultarEmpleado');
Route::get('/registrarEmpleado/{nombre}/{apPaterno}/{apMaterno}/{correo}/{telefono}/{costoHr}/{puesto}/{area}', 'EmpleadosController@registrarEmpleado')->name('registrarEmpleado');
Route::get('/actualizarEmpleado/{idEmpleado}/{nombre}/{apPaterno}/{apMaterno}/{correo}/{telefono}/{costoHr}/{puesto}/{area}', 'EmpleadosController@actualizarEmpleado')->name('actualizarEmpleado');
Route::get('/deshabilitarEmpleado/{idEmpleado}', 'EmpleadosController@deshabilitarEmpleado')->name('deshabilitarEmpleado');
Route::get('/habilitarEmpleado/{idEmpleado}', 'EmpleadosController@habilitarEmpleado')->name('habilitarEmpleado');
Route::get('/consultarDetalleEmpleado/{id_empleado}', 'DetalleEmpleadoController@consultarDetalleEmpleado')->name('consultarDetalleEmpleado');

Route::get('/insertarClientes/{nombre}/{razonSocial}/{pertenece}', 'ClientesController@insertarClientes')->name('clientesInsretar');
Route::get('/consultarClienteEspecifico/{id_cliente}', 'ClientesController@consultarClienteEspecifico')->name('consultarClienteEspecifico');
/*consulta datos*/
Route::get('/modificarClientes/{idCliente}', 'ClientesController@modificarClientes')->name('clientesModificar');
/*modificacion de datos*/
Route::get('/actualizacionClientes/{nombre}/{razonSocial}/{idCliente}/{pertenece}', 'ClientesController@actualizacionClientes')->name('actualizacionClientes');
Route::get('/eliminacionClientes/{idCliente}', 'ClientesController@eliminacionClientes')->name('eliminacionClientes');
Route::get('/habilitarCliente/{idCliente}', 'ClientesController@habilitarCliente')->name('habilitarCliente');

 /**Inicio de sesion */
Route::post('/login', 'UsuarioController@login')->name('login');
Route::get('/habilitarCliente/{idCliente}', 'ClientesController@habilitarCliente')->name('habilitarCliente');
Route::post('/recuperarContrasena', 'UsuarioController@recuperarContrasena')->name('recuperar.password');

/** Operaciones de proyectos */
Route::get('/consultarProyecto/{id_proyecto}', 'ProyectosController@consultarProyecto')->name('consultarProyecto');
Route::get('/registrarProyecto/{nombre}/{descripcion}/{costo}/{id_cliente}/{id_estatus}/{periodicidad}/{estadoPago}', 'ProyectosController@registrarProyecto')->name('registrarProyecto');
Route::get('/actualizarProyecto/{id_empleado}/{nombre}/{descripcion}/{costo}/{id_cliente}/{id_estatus}/{periodicidad}/{estadoPago}', 'ProyectosController@actualizarProyecto')->name('actualizarProyecto');

/** Operaciones detalleProyecto */
Route::get('/consultarDetalleProyecto/{id_proyecto}/{rol_empleado}', 'DetalleProyectoController@consultarDetalleProyecto')->name('consultarDetalleProyecto');
Route::get('/detalleEmpleadoProyecto/{id_empleado}', 'DetalleProyectoController@detalleEmpleadoProyecto')->name('detalleEmpleadoProyecto');
Route::get('/detalleProyecto/{id_proyecto}', 'DetalleProyectoController@detalleProyecto')->name('detalleProyecto');
Route::get('/registrarDetalleProyecto/{rol_empleado}/{id_proyecto}/{id_empleado}', 'DetalleProyectoController@registrarDetalleProyecto')->name('registrarDetalleProyecto');
Route::get('/eliminarDetalleProyecto/{id_detalle_proyecto}', 'DetalleProyectoController@eliminarDetalleProyecto')->name('eliminarDetalleProyecto');

/** Operaciones Tarea */
Route::get('/consultarTarea/{id_proyecto}', 'TareasController@consultarTarea')->name('consultarTarea');
Route::get('/tareaEspecifico/{id_tarea}', 'TareasController@tareaEspecifico')->name('tareaEspecifico');
Route::get('/registrarTarea/{nombre}/{descripcion}/{id_proyecto}/{id_empleado}', 'TareasController@registrarTarea')->name('registrarTarea');
Route::get('/actualizarTarea/{id_tarea}/{nombre}/{descripcion}/{id_proyecto}/{id_empleado}/{id_estatus}/{id_estatusRevision}', 'TareasController@actualizarTarea')->name('actualizarTarea');

/*api para cronometro horas por empleado*/
Route::get('/detalleTareas/{idUsuario}', 'EmpleadosHorasController@mostrarDetalle')->name('mostrarDetalleTareas');
Route::get('/detalleTareasReporte/{id_empleado}', 'EmpleadosHorasController@detalleTareasReporte')->name('mostrarDetalleTareas');
Route::get('/detalleTareas/{idUsuario}/{estatus}', 'EmpleadosHorasController@mostrarDetalleFiltro')->name('mostrarDetalleFiltro');
/*guardar hora Inicio*/
Route::get('/guardarHoraInicio/{horaInicio}/{idTarea}/{id_empleado}', 'EmpleadosHorasController@guardarHoraInicio')->name('guardarHoraInicio');
/*modificar el estatus de la tarea*/
Route::get('/modificarEstatusTarea/{idTarea}/{idEstatus}', 'EmpleadosHorasController@modificarEstatusTarea')->name('modificarEstatusTarea');
/*modificar estatus tarea revision*/
Route::get('/modificarEstatusTareaRevision/{idTarea}/{idEstatus}', 'EmpleadosHorasController@modificarEstatusTareaRevision')->name('modificarEstatusTareaRevision');

/*consultar ultimo regsitro por tarea*/
Route::get('/ultimoRegistroTarea/{idTarea}', 'EmpleadosHorasController@ultimoRegistroTarea')->name('consultarUltimoRegistroTarea');
/*modificacion de datos horaFin*/
Route::get('/actualizacionHoraFin/{horaFin}/{id_detalle_tarea}/{diferencia}', 'EmpleadosHorasController@actualizacionHoraFin')->name('actualizacionClientes');

Route::get('/detalleTarea/{idTarea}', 'EmpleadosHorasController@detalleTarea')->name('detalleTarea');

/*identiicacion de usuario*/

Route::get('/consultarEmeplado/{idUsuario}', 'EmpleadosHorasController@consultarEmpleado')->name('consultarEmpleado');

Route::get('/detalleTareasTerminadas/{idEmpleado}', 'EmpleadosHorasController@detalleTareasTerminadas')->name('detalleTareasTerminadas');
Route::get('/detalleTareasTerminadas/{idEmpleado}/{statusRevision} ', 'EmpleadosHorasController@filtroTareas')->name('filtroTareas');
/*api para utilidad*/

Route::get('/detalleUtilidad/{id_proyecto}', 'EmpleadosHorasController@detalleUtilidad')->name('detalleUtilidad');
Route::get('/detalleUtilidadEmpleado/{id_proyecto}/{id_empleado}', 'EmpleadosHorasController@detalleUtilidadEmpleado')->name('detalleUtilidadEmpleado');

Route::get('/consultarUtilidadProyecto/{id_proyecto}', 'EmpleadosHorasController@consultarUtilidad')->name('consultarUtilidadProyecto');

Route::get('/insertarUtilidadProyecto/{id_proyecto}/{costo}/{utilidad}', 'EmpleadosHorasController@insertarUtilidad')->name('insertarUtilidadProyecto');

Route::get('/actualizarUtilidadProyecto/{id_proyecto}/{costo}/{utilidad}', 'EmpleadosHorasController@actualizarUtilidad')->name('actualizarUtilidadProyecto');

Route::get('/mostrarUtilidadProyectos/', 'EmpleadosHorasController@mostrarUtilidadProyectos')->name('mostrarUtilidadProyectos');

Route::get('/consultarProyectoTareea/{id_tarea}', 'EmpleadosHorasController@mostrarProyectoPorTarea')->name('mostrarProyectoPorTarea');

Route::get('/consultarAvanceProyecto/{id_proyecto}', 'EmpleadosHorasController@consultarAvanceProyecto')->name('consultarAvanceProyecto');


/*finaliza api de control de horas*/

/** Consultas de Areas y Puestos */
Route::get('/areas', 'AreaController@consultarAreas')->name('consultarAreas');
Route::get('/puestos', 'PuestoController@consultarPuestos')->name('consultarPuestos');

/** Consultas y funciones de contactos del cliente */
Route::get('/consultarContactos/{id_cliente}','ContactosController@consultarContactos')->name('consultarContactos');
Route::get('/conContacto/{id_contacto}','ContactosController@conContacto')->name('conContacto');
Route::get('/consultarTodosContactos','ContactosController@consultarTodosContactos')->name('consultarTodosContactos');
Route::get('/registrarContacto/{id_cliente}/{nombre}/{puesto}/{correo}/{telefono}/{tel_oficina}', 'ContactosController@registrarContacto')->name('registrarContacto');
Route::get('/modificarContacto/{id_contacto}/{id_cliente}/{nombre}/{puesto}/{correo}/{telefono}/{tel_oficina}', 'ContactosController@modificarContacto')->name('modificarContacto');
Route::get('/deshabilitarContacto/{id_contacto}', 'ContactosController@deshabilitarContacto')->name('deshabilitarContacto');
Route::get('/habilitarContacto/{id_contacto}', 'ContactosController@habilitarContacto')->name('habilitarContacto');

/**Consultar proyectos asignados de un empleado lider de proyectos */
Route::get('/proyectos/empleado/{idUsuario}', 'ProyectosController@getProyectosPorEmpleado')->name('getProyectosPorEmpleado');
/**Consultar usuario */
Route::get('/usuario/{idUsuario}', 'UsuarioController@consultarUsuario')->name('consultarUsuario');
/**Consultar el número de proyectos en el que esta un empleado lider de proyecto */
Route::get('/empleado/lider/proyectos/{id_usuario}', 'DetalleProyectoController@consultarProyectosEmpleadoLider')->name('consultarProyectosEmpleadoLider');
/**Subir imagen*/
Route::post('/subir/imagen', 'ImagenController@subirArchivo')->name('subirArchivo');
/**Consultar empleados de un proyecto con su costo total */
Route::get('/grafica/detalle/utilidad/{idProyecto}', 'DetalleProyectoController@empleadosCostoTotalProyecto')->name('empleadosCostoTotalProyecto');
// Consultar los 10 proyectos con mayor detalleUtilidad
Route::get('/grafica/proyectos/utilidad', 'UtilidadController@getProyectosMayorUtilidad')->name('getProyectosMayorUtilidad');
// Consultar estatus de revision de las tareas
Route::get('/estatus/revision/consultar', 'StatusRevisionController@consultar')->name('consultarStatusRevision');
// Consultar estatus de las tareas
Route::get('/estatus/consultar', 'EstatusController@consultarStatus')->name('consultarStatus');