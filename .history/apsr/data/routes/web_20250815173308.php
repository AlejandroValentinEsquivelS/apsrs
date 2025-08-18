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

Route::get('/', 'ClientesController@inicioClientes')->name('inicioClientes')->middleware('auth');
/*cronometro*/

Route::get('/cronometro/{id_filtro}', 'CronometroController@mostrarCronometro')->name('cronometro.mostrar')->middleware('auth');
/*hora inicio*/
Route::get('/cronometroGuardar/{id_tarea}', 'CronometroController@guardarTiempos')->name('cronometro.guardar');
Route::get('/cronometroGuardarRevision/{id_tarea}', 'CronometroController@guardarTiemposRevision')->name('cronometro.guardar');
Route::get('/detalleTarea/{id_tarea}', 'CronometroController@mostrarDetalleTarea')->name('detalle_Tarea.mostrar')->middleware('auth');

/* vista de utilidad */
Route::get('/detalleUtilidadProyecto/{id_proyecto}', 'CronometroController@mostrarDetalleUtilidad')->name('detalle_Utilidad.mostrar')->middleware('auth');
/*hora pausa*/
Route::get('/cronometroActualizar/{id_tarea}/{accion}', 'CronometroController@ActualizarTiempos')->name('cronometro.actualizar');
Route::get('/cronometroActualizarRevision/{id_tarea}/{accion}', 'CronometroController@ActualizarTiemposRevision')->name('cronometro.actualizar');
Route::get('/cronometroActualizarSinRevision/{id_tarea}/{accion}', 'CronometroController@ActualizarTiemposSinRevision')->name('cronometro.actualizar');


/*Revision de tareas*/
Route::get('/tareasRevisar/{id_filtro}', 'CronometroController@tareasRevisar')->name('tareas.revisar');

/*poyecto estrella*/
Route::get('/proyectoEstrella/', 'CronometroController@mostrarProyectoEstrella')->name('proyectoEstrella.mostrar')->middleware('auth');

/*finaliza cronometro*/

/*vistas*/
Route::get('/clientes', 'ClientesController@agregarClientes')->name('cliente.agregar')->middleware('auth');
Route::get('/clientesModificar/{id_cliente}', 'ClientesController@modificarClientes')->name('cliente.modificar')->middleware('auth');
Route::get('/login', 'LoginController@login')->name('login');
Route::get('/homeAdmin', 'HomeAdministradorController@getAdministrador')->name('home.administrador')->middleware('auth');
Route::get('/homeEmpleado', 'HomeEmpleadoController@getEmpleado')->name('home.empleado')->middleware('auth');
Route::get('/loginOut', 'LoginController@sendLoginOut')->name('loginOut');
Route::get('/recuperarPassword', 'LoginController@recuperarContrasena')->name('recuperar');

Route::get('/empleados', 'EmpleadosController@inicioEmpleados')->name('inicioEmpleados')->middleware('auth');

/**Vistas de proyecto */
Route::get('/proyectos', 'ProyectosController@inicioProyecto')->name('proyecto.inicio')->middleware('auth');
Route::get('/agregarProyecto', 'ProyectosController@agregarProyecto')->name('proyecto.agregar')->middleware('auth');
Route::get('/modificarProyecto/{id_proyecto}', 'ProyectosController@modificarProyecto')->name('proyecto.modificar')->middleware('auth');
Route::get('/detalleProyecto/{id_proyecto}', 'ProyectosController@detalleProyecto')->name('proyecto.detalle')->middleware('auth');
Route::get('/proyectosLider', 'ProyectosController@consultarProyectoLider')->name('consultar.proyecto.lider')->middleware('auth');

/**Acciones de proyecto */
Route::post('/registrarProyecto', 'ProyectosController@registrarProyecto');
Route::post('/actualizarProyecto', 'ProyectosController@actualizarProyecto');
Route::post('/registrarDetalleProyecto', 'ProyectosController@registrarDetalleProyecto');

/**Vistas de contactos*/
Route::get('/contactosInicio/{id_cliente}', 'ContactosController@contactosInicio')->name('contactos.inicio');
Route::get('/agregarContactos/{id_cliente}', 'ContactosController@agregarContactos')->name('contactos.agregar');
Route::get('/modificcarContactos/{id_contacto}', 'ContactosController@modificcarContactos')->name('contactos.modificar');

/*vistas de cliente*/
Route::get('/clientes', 'ClientesController@agregarClientes')->name('cliente.agregar')->middleware('auth');
Route::get('/clientesModificar/{id_cliente}', 'ClientesController@modificarClientes')->name('cliente.modificar')->middleware('auth');

/*Vistas de empleados */
Route::get('/agregarEmpleado', 'EmpleadosController@agregarEmpleado')->name('empleado.agregar')->middleware('auth');
Route::get('/eliminarEmpleado/{id_empleado}', 'EmpleadosController@eliminarEmpleado')->name('empleado.eliminar')->middleware('auth');
Route::get('/modificarEmpleado/{id_empleado}', 'EmpleadosController@modificarEmpleado')->name('empleado.modificar')->middleware('auth');

/** Vistas de tareas */
Route::get('/inicioTarea/{id_proyecto}', 'TareasController@inicioTarea')->name('tarea.inicio')->middleware('auth');
Route::get('/agregarTarea/{id_proyecto}', 'TareasController@agregarTarea')->name('tarea.agregar')->middleware('auth');
Route::get('/modificarTarea/{id_tarea}', 'TareasController@modificarTarea')->name('tarea.modificar')->middleware('auth');
Route::get('/consultarTareas/{id_proyecto}', 'TareasController@consultarTareaLider')->name('tarea.consultar.lider')->middleware('auth');
Route::get('/lider/agregarTarea/{id_proyecto}', 'TareasController@agregarTareaLider')->name('tarea.agregar.lider')->middleware('auth');
Route::get('/lider/modificarTarea/{id_tarea}', 'TareasController@modificarTareaLider')->name('tarea.modificar.lider')->middleware('auth');

/** Acciones en la base de empleados */
Route::post('/registrarEmpleado', 'EmpleadosController@registrarEmpleado');
Route::post('/actualizarEmpleado', 'EmpleadosController@actualizarEmpleado');
Route::get('/deshabilitarEmpleado/{id_empleado}', 'EmpleadosController@deshabilitarEmpleado');
Route::get('/habilitarEmpleado/{id_empleado}', 'EmpleadosController@habilitarEmpleado');

/* Acciones en la base de clientes*/
Route::post('/registrarClientes','ClientesController@insertarClientes');
Route::post('/actualizarClientes','ClientesController@actualizarClientes');
Route::get('/clientesEliminar/{id_cliente}', 'ClientesController@eliminarClientes')->name('cliente.eliminar');
Route::post('/login', 'LoginController@sendLogin')->name('prueba');
Route::post('/recuperarPassword', 'LoginController@recuperarPassword')->name('recuperar.password');
Route::get('/habilitarCliente/{id_cliente}', 'ClientesController@habilitarCliente')->name('cliente.habilitar');

/** Acciones en la base de tareas */
Route::post('/registrarTarea', 'TareasController@registrarTarea');
Route::post('/actualizarTarea', 'TareasController@actualizarTarea');
Route::post('/registrarTareaLider', 'TareasController@registrarTareaLider');
Route::post('/actualizarTareaLider', 'TareasController@actualizarTareaLider');


Route::get('/grafica', function (){
    return view('grafica');
});

Route::get('/grafica2', function (){
    return view('graficaGoogle');
});

/** Acciones de contactos del clientes */
Route::post('/registrarContacto', 'ContactosController@registrarContacto');
Route::post('/modificarContacto', 'ContactosController@modificarContacto');
Route::get('/deshabilitarContacto/{id_contacto}/{id_cliente}', 'ContactosController@deshabilitarContacto');
Route::get('/habilitarContacto/{id_contacto}/{id_clilente}', 'ContactosController@habilitarContacto');
/**Subir imagen */
Route::post('/subir','Controller@subirArchivo')->name('subir');

/** Vistas de reportes PDF */
Route::get('/reporteClientes', 'ReportesController@reporteClientes')->name('reporte.clientes')->middleware('auth');
Route::get('/reporteEmpleados/{id_empleado}', 'ReportesController@reporteEmpleados')->name('reporte.empleados')->middleware('auth');
Route::get('/reporteProyectosTareas', 'ReportesController@reporteProyectosTareas')->name('reporte.tareas')->middleware('auth');
Route::get('/reporteProyectosDetalles', 'ReportesController@reporteProyectosDetalles')->name('reporte.detalles')->middleware('auth');
Route::get('/reporteProyectosUtilidades', 'ReportesController@reporteProyectosUtilidades')->name('reporte.utilidades')->middleware('auth');
Route::get('/eliminarDetalle/{id_detalle_proyecto}/{id_proyecto}', 'ProyectosController@eliminarDetalle')->name('eliminarDetalle');







// Agrega estas rutas a tu archivo routes/web.php

// Dashboard principal del empleado
Route::get('/dashboard', [HomeEmpleadoController::class, 'index'])->name('dashboard');
Route::get('/home', [HomeEmpleadoController::class, 'index'])->name('home');

// API para datos del dashboard (AJAX)
Route::get('/dashboard/data', [HomeEmpleadoController::class, 'getDashboardData'])->name('dashboard.data');

<?php

// Agrega estas rutas a tu archivo routes/web.php

// Dashboard principal del empleado
Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
Route::get('/home', [HomeController::class, 'index'])->name('home');

// API para datos del dashboard (AJAX)
Route::get('/dashboard/data', [HomeController::class, 'getDashboardData'])->name('dashboard.data');

// Rutas existentes que necesitas mantener (asegúrate de que estas existan)

// Cronómetro
Route::get('/cronometro/{id_filtro}', [CronometroController::class, 'mostrarCronometro'])->name('cronometro.mostrar');

// Tareas
Route::get('/tareas/inicio/{id_proyecto}', [TareasController::class, 'inicioTarea'])->name('tareas.inicio');

// Reportes
Route::get('/reportes/empleados/{id_empleado}', [ReportesController::class, 'reporteEmpleados'])->name('reportes.empleados');

// Proyectos
Route::get('/proyectos/consultar-lider', [ProyectosController::class, 'consultarProyectoLider'])->name('proyectos.consultar.lider');