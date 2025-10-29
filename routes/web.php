<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoriaMarcaController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\PDFController;


Route::get('/', StartController::class);

Route::controller(StartController::class)->group(function(){
    Route::get('sesion', 'sesion')->name('login')->middleware('guest');
    Route::post('sesion', 'login')->name('sesion_start');
    Route::get('registro', 'registro')->name('registro')->middleware('guest');
    Route::post('registro', 'guardar_registro')->name('guardar_registro');
    Route::get('cerrar_sesion', 'close')->name('cerrar_sesion');
    Route::get('recuperar_contrasena', 'recuperarContrasena')->name('recuperar_contrasena')->middleware('guest');
    Route::post('enviar_enlace_recuperacion', 'enviarEnlaceRecuperacion')->name('enviar_enlace_recuperacion');
    Route::get('resetear_contrasena/{token}', 'resetearContrasena')->name('resetear_contrasena');
    Route::post('actualizar_contrasena', 'actualizarContrasena')->name('actualizar_contrasena');
    Route::get('home/perfil', 'perfil')->name('vista_perfil')->middleware('auth');
    Route::put('home/perfil/{id_usuario}', 'perfil_update')->name('uptade_perfil');
});

Route::controller(HomeController::class)->group(function (){
    Route::get('home', 'inicio')->name('vista_inicio')->middleware('auth');
    Route::get('home/ventas', 'ventas')->name('vista_ventas')->middleware('auth');
    Route::get('home/inventario', 'inventario')->name('vista_inventario')->middleware('auth');
    Route::get('home/actualizar', 'actualizar')->name('vista_actualizar')->middleware('auth');
    Route::get('home/registros', 'registros')->name('vista_registros')->middleware('auth');
    Route::get('home/actualizar/ventas/{id_venta}', 'actualizar_ventas')->name('vista_actualizar_ventas')->middleware('auth');
    Route::put('home/actualizar/ventas/{id_detalles_venta}', 'updateVentas')->name('actualizar_venta');
    Route::post('home/actualizar', 'guardar')->name('productos.guardar');
    Route::put('home/actualizar/{producto}', 'update')->name('actualizar');
    Route::delete('home/actualizar/{tipo}/{id}', 'eliminar_producto')->name('eliminar_producto');
    Route::put('home/actualizar/ventas/eliminar/{id_detalles_venta}', 'desactivarDetallesVenta')->name('eliminar_venta');
    Route::get('home/contacto', 'contacto')->name('vista_contacto')->middleware('auth');
});

Route::controller(CategoriaMarcaController::class)->group(function(){
    Route::get('home/actualizar/categorias&marcas', 'categoriasYmarcas')->name('vista_categoriasYmarcas')->middleware('auth');
    Route::post('home/actualizar/categorias&marcas', 'guardar_categoria')->name('categorias.guardar');
    Route::put('home/actualizar/categorias&marcas/{id}', 'update_categoria')->name('actualizar_categorias');
    Route::delete('home/actualizar/categorias&marcas/{tipo}/{id}', 'eliminar')->name('eliminar');
});

Route::controller(VentaController::class)->group(function(){
    Route::get('home/ventas', 'ventas')->name('vista_ventas')->middleware('auth');
    Route::get('home/ventas_manual', 'ventas_manual')->name('vista_ventas_manual')->middleware('auth');
    Route::post('home/ventas', 'guardar_ventas')->name('guardar_ventas');
    Route::post('home/ventas-manual', 'guardar_ventas_manual')->name('guardar_ventas_manual');
}); 

Route::get('/generar-reporte-mensual', [PDFController::class, 'generarPDF'])->name('generar.reporte.mensual');