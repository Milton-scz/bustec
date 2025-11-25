<?php

use App\Http\Controllers\AsientoController;
use App\Http\Controllers\CallBackAdminController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ChoferController;
use App\Http\Controllers\ConsultarAdminController;
use App\Http\Controllers\DestinoController;
use App\Http\Controllers\EspecieController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LoteController;
use App\Http\Controllers\PageViewsController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\PagoFacilController;
use App\Http\Controllers\PasajeController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\ProductorController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PropiedadController;
use App\Http\Controllers\RazaController;
use App\Http\Controllers\RemateController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\RutaController;
use App\Http\Controllers\TipoController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VehiculoController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\ViajeController;
use App\Models\Asiento;
use App\Models\Chofer;
use App\Models\Destino;
use App\Models\Pasaje;
use App\Models\Vehiculo;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', LandingController::class)->name('landing');
// web.php (o routes/web.php)
Route::get('/landing/search', [LandingController::class, 'search'])->name('landing.viajes.search');

Route::get('/landing/register', [LandingController::class, 'registerUser'])->name('landing.user.register');

Route::post('/landing/store', [LandingController::class, 'storeUser'])->name('landing.user.store');

// Mostrar un viaje específico (antes remates/{id})
Route::get('/landing/viajes/{id}', [LandingController::class, 'showViaje'])->name('landing.viajes.show');

// Mostrar todos los viajes (antes remates)
Route::get('/landing/viajes', [LandingController::class, 'showAllViajes'])->name('landing.viajes.all');

Route::get('/landing/historial', [LandingController::class, 'historial'])->name('landing.historial');


// routes/api.php (para APIs)
Route::post('/landing/viajes/{id}/comprar', [ViajeController::class, 'comprar'])->middleware('auth:sanctum');

Route::get('/api/viajes/{id}', [ViajeController::class, 'show']);



Route::get('/dashboard', function () {
    $user = Auth::user();

    // Si es 'customer', redirige a otra ruta
    if ($user->roles->contains('name', 'customer')) {
        return redirect()->route('landing');
    }

    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

// GESTIONAR CHOFERES
    Route::get('/admin/choferes', [ChoferController::class, 'index'])->name('admin.choferes');
    Route::get('/admin/choferes/create', [ChoferController::class, 'create'])->name('admin.choferes.create');
    Route::post('/admin/choferes/register', [ChoferController::class, 'store'])->name('admin.choferes.store');
    Route::get('/admin/choferes/edit/{user}', [ChoferController::class, 'edit'])->name('admin.choferes.edit');
    Route::post('/admin/choferes/edit/{user}', [ChoferController::class, 'update'])->name('admin.choferes.update');
    Route::delete('/admin/choferes/{user}', [ChoferController::class, 'destroy'])->name('admin.choferes.destroy');

      // GESTIONAR ROLES
      Route::get('/admin/roles', [RoleController::class, 'index'])->name('admin.roles');
      Route::get('/admin/roles/create', [RoleController::class, 'create'])->name('admin.roles.create');
      Route::post('/admin/roles/register', [RoleController::class, 'store'])->name('admin.roles.store');
      Route::get('/admin/roles/edit/{role}', [RoleController::class, 'edit'])->name('admin.roles.edit');
      Route::post('/admin/roles/edit/{role}', [RoleController::class, 'update'])->name('admin.roles.update');
      Route::delete('/admin/roles/{role}', [RoleController::class, 'destroy'])->name('admin.roles.destroy');
      Route::post('admin/roles/{role}/assignPermissions', [RoleController::class, 'assignPermissions'])->name('admin.roles.assignPermissions');
      Route::post('adin/roles/{role}/remove-permissions', [RoleController::class, 'removePermissions'])->name('admin.roles.removePermissions');

      // GESTIONAR PERMISOS
      Route::get('/admin/permisos', [PermissionController::class, 'index'])->name('admin.permisos');
      Route::get('/admin/permisos/create', [PermissionController::class, 'create'])->name('admin.permisos.create');
      Route::post('/admin/permisos/register', [PermissionController::class, 'store'])->name('admin.permisos.store');
      Route::get('/admin/permisos/edit/{permission}', [PermissionController::class, 'edit'])->name('admin.permisos.edit');
      Route::post('/admin/permisos/edit/{permission}', [PermissionController::class, 'update'])->name('admin.permisos.update');
      Route::delete('/admin/permisos/{permission}', [PermissionController::class, 'destroy'])->name('admin.permisos.destroy');

      // GESTIONAR USUARIOS
      Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users');
      Route::get('/admin/users/create', [UserController::class, 'create'])->name('admin.users.create');
      Route::post('/admin/users/register', [UserController::class, 'store'])->name('admin.users.store');
      Route::get('/admin/users/edit/{user}', [UserController::class, 'edit'])->name('admin.users.edit');
      Route::post('/admin/users/edit/{user}', [UserController::class, 'update'])->name('admin.users.update');
      Route::delete('/admin/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');

       // GESTIONAR VEHICULOS
      Route::get('/admin/vehiculos', [VehiculoController::class, 'index'])->name('admin.vehiculos');
        Route::get('/admin/vehiculos/create', [VehiculoController::class, 'create'])->name('admin.vehiculos.create');
        Route::post('/admin/vehiculos/register', [VehiculoController::class, 'store'])->name('admin.vehiculos.store');
        Route::get('/admin/vehiculos/edit/{vehiculo}', [VehiculoController::class, 'edit'])->name('admin.vehiculos.edit');
        Route::post('/admin/vehiculos/edit/{vehiculo}', [VehiculoController::class, 'update'])->name('admin.vehiculos.update');
        Route::delete('/admin/vehiculos/{vehiculo}', [VehiculoController::class, 'destroy'])->name('admin.vehiculos.destroy');


//GESTIONAR ASIENTOS
       Route::get('/admin/asientos', [AsientoController::class, 'index'])->name('admin.asientos');
       Route::get('/admin/asientos/create', [AsientoController::class, 'create'])->name('admin.asientos.create');
       Route::post('/admin/asientos/register', [AsientoController::class, 'store'])->name('admin.asientos.store');
       Route::get('/admin/asientos/edit/{asiento}', [AsientoController::class, 'edit'])->name('admin.asientos.edit');
         Route::post('/admin/asientos/edit/{asiento}', [AsientoController::class, 'update'])->name('admin.asientos.update');
         Route::delete('/admin/asientos/{asiento}', [AsientoController::class, 'destroy'])->name('admin.asientos.destroy');

         // GESTIONAR RUTAS
       Route::get('/admin/rutas', [RutaController::class, 'index'])->name('admin.rutas');
       Route::get('/admin/rutas/create', [RutaController::class, 'create'])->name('admin.rutas.create');
       Route::post('/admin/rutas/register', [RutaController::class, 'store'])->name('admin.rutas.store');
         Route::get('/admin/rutas/edit/{ruta}', [RutaController::class, 'edit'])->name('admin.rutas.edit');
            Route::post('/admin/rutas/edit/{ruta}', [RutaController::class, 'update'])->name('admin.rutas.update');
            Route::delete('/admin/rutas/{ruta}', [RutaController::class, 'destroy'])->name('admin.rutas.destroy');

            // GESTIONAR DESTINOS
       Route::get('/admin/destinos', [DestinoController::class, 'index'])->name('admin.destinos');
       Route::get('/admin/destinos/create', [DestinoController::class, 'create'])->name('admin.destinos.create');
       Route::post('/admin/destinos/register', [DestinoController::class, 'store'])->name('admin.destinos.store');
         Route::get('/admin/destinos/edit/{destino}', [DestinoController::class, 'edit'])->name('admin.destinos.edit');
            Route::post('/admin/destinos/edit/{destino}', [DestinoController::class, 'update'])->name('admin.destinos.update');
            Route::delete('/admin/destinos/{destino}', [DestinoController::class, 'destroy'])->name('admin.destinos.destroy');

            // GESTIONAR VIAJES
         Route::get('/admin/viajes', [ViajeController::class, 'index'])->name('admin.viajes');
            Route::get('/admin/viajes/create', [ViajeController::class, 'create'])->name('admin.viajes.create');
            Route::post('/admin/viajes/register', [ViajeController::class, 'store'])->name('admin.viajes.store');
            Route::get('/admin/viajes/edit/{viaje}', [ViajeController::class, 'edit'])->name('admin.viajes.edit');
            Route::post('/admin/viajes/edit/{viaje}', [ViajeController::class, 'update'])->name('admin.viajes.update');
            Route::delete('/admin/viajes/{viaje}', [ViajeController::class, 'destroy'])->name('admin.viajes.destroy');

            //GESTIONAR PASAJES
            Route::get('/admin/pasajes', [PasajeController::class, 'index'])->name('admin.pasajes');
            Route::get('/admin/pasajes/create', [PasajeController::class, 'create'])->name('admin.pasajes.create');
            Route::post('/admin/pasajes/register', [PasajeController::class, 'store'])->name('admin.pasajes.store');
            Route::get('/admin/pasajes/edit/{pasaje}', [PasajeController::class, 'edit'])->name('admin.pasajes.edit');
            Route::post('/admin/pasajes/edit/{pasaje}', [PasajeController::class, 'update'])->name('admin.pasajes.update');
            Route::delete('/admin/pasajes/{pasaje}', [PasajeController::class, 'destroy'])->name('admin.pasajes.destroy');




            // GESTIONAR VENTAS
            Route::get('/admin/ventas', [VentaController::class, 'index'])->name('admin.ventas');
            Route::get('/admin/ventas/create', [VentaController::class, 'create'])->name('admin.ventas.create');
            Route::post('/admin/ventas/register', [VentaController::class, 'store'])->name('admin.ventas.store');
            Route::get('/admin/ventas/edit/{venta}', [VentaController::class, 'edit'])->name('admin.ventas.edit');
            Route::post('/admin/ventas/edit/{venta}', [VentaController::class, 'update'])->name('admin.ventas.update');
            Route::delete('/admin/ventas/{venta}', [VentaController::class, 'destroy'])->name('admin.ventas.destroy');
       Route::get('/ventas/{venta}/recibo', [VentaController::class, 'recibo'])
    ->name('admin.ventas.recibo');

              //GESTIONAR REPORTES Y ESTADISTICAS
          Route::get('/admin/reportes',[ReporteController::class, 'index'])->name('admin.reportes');
          Route::get('/admin/reportes/rango',[ReporteController::class, 'ventasPorRango'])->name('admin.reportes.rango');
         Route::get('/admin/reportes/pdf', [ReporteController::class, 'generarPDF'])->name('admin.reportes.pdf');


            //GESTIONAR VIEWS
            Route::get('/admin/views',[PageViewsController::class, 'index'])->name('admin.views');


            //GESTIONAR PAGOS
            Route::get('/admin/pagos', [PagoController::class, 'index'])->name('admin.pagos');
            Route::get('/admin/pagos/create/{remate}', [PagoController::class, 'create'])->name('admin.pagos.create');
            Route::post('/admin/pagos/register', [PagoController::class, 'store'])->name('admin.pagos.store');
            Route::get('/admin/pagos/edit/{pago}', [PagoController::class, 'edit'])->name('admin.pagos.edit');
            Route::post('/admin/pagos/edit/{pago}', [PagoController::class, 'update'])->name('admin.pagos.update');
            Route::delete('/admin/pagos/{pago}', [PagoController::class, 'destroy'])->name('admin.pagos.destroy');
            Route::get('/admin/pagos/pendientes', [PagoController::class, 'pagosPendientes'])->name('admin.pagos.pendientes');

            Route::post('/admin/pagos/generarCobro', [PagoFacilController::class, 'generarCobro'])->name('admin.pagos.generarCobro');
            Route::post('/admin/pagos/callback', CallBackAdminController::class)->name('admin.pagos.callback');
           Route::get('/admin/pagos/consultar',[PagoFacilController::class, 'consultar'])->name('admin.pagos.consultar');

});



//LANDING PAGE
  Route::get('/productor/register', [RazaController::class, 'index'])->name('admin.razas');

require __DIR__.'/auth.php';
