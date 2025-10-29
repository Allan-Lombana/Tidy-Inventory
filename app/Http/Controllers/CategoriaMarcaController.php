<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;
use App\Models\Marca;
use Illuminate\Support\Facades\Auth;

class CategoriaMarcaController extends Controller
{
    //Función para cargar la vista de actualización de marcas y categorías

    public function categoriasYmarcas()
    {
        $usuario = Auth::user();
        $id_usuario = $usuario->id_usuario;
        $categorias = Categoria::where('codigoCU', $id_usuario)->where('estado', 'activo')->get();
        $marcas = Marca::where('codigoMU', $id_usuario)->where('estado', 'activo')->get();
        return view('home.actualizar2', compact('categorias', 'marcas'));
    }

    //Función para guardar registros de categorías y marcas por el método post

    public function guardar_categoria(Request $request)
    {
        $usuario = Auth::user();
        $id_usuario = $usuario->id_usuario;
        $tipoFormulario = $request->input('tipo_formulario');

        if ($tipoFormulario === 'categorias')
        {
            $categoria = new Categoria();
            $categoria->codigoCU = $id_usuario;
            $categoria->nombre_categoria = $request->input('categoria');
            $categoria->estado = "activo";

            if ($request->hasFile('imagen_categoria')) {
                $imagen = $request->file('imagen_categoria');
                $categoria->imagen_categoria = file_get_contents($imagen->getRealPath());
            } else {
                $ImagenPorDefectoCategoria = public_path('img/defecto2.jpg');
                $categoria->imagen_categoria = file_get_contents($ImagenPorDefectoCategoria);
            }

            $categoria->save();

            return redirect('/home/actualizar/categorias&marcas')->with('success5', 'Categoria guardada correctamente.');

        } elseif ($tipoFormulario === 'marcas')
        {
            $usuario = Auth::user();
            $id_usuario = $usuario->id_usuario;

            $marca = new Marca();
            $marca->codigoMU = $id_usuario;
            $marca->nombre_marca = $request->input('marca');
            $marca->estado = "activo";

            if ($request->hasFile('imagen_marca')) {
                $imagen = $request->file('imagen_marca');
                $marca->imagen_marca = file_get_contents($imagen->getRealPath());
            } else {
                $ImagenPorDefectoMarca = public_path('img/defecto2.jpg');
                $marca->imagen_marca = file_get_contents($ImagenPorDefectoMarca);
            }

            $marca->save();

            return redirect('/home/actualizar/categorias&marcas')->with('success5', 'Marca guardada correctamente.');
        }
    }

    //Función para actualizar registros de categorías y marcas por el método post

    public function update_categoria(Request $request, $id)
    {
        $tipoFormulario = $request->input('tipo_formulario');
        
        if ($tipoFormulario === 'categorias') {
            $categoria = Categoria::findOrFail($id);

            $categoria->nombre_categoria = $request->input('nombre_categoria');

            if ($request->hasFile('imagen_categoria')) {
                $imagen = $request->file('imagen_categoria');
                $categoria->imagen_categoria = file_get_contents($imagen->getRealPath());
            }

            $categoria->save();

            return redirect('/home/actualizar/categorias&marcas')->with('success3', 'Categoría actualizada correctamente.');
            
        } elseif ($tipoFormulario === 'marcas') {
            $marca = Marca::findOrFail($id);

            $marca->nombre_marca = $request->input('nombre_marca');

            if ($request->hasFile('imagen_marca')) {
                $imagen = $request->file('imagen_marca');
                $marca->imagen_marca = file_get_contents($imagen->getRealPath());
            }

            $marca->save();

            return redirect('/home/actualizar/categorias&marcas')->with('success4', 'Marca actualizada correctamente.');
        }
    }


    //Función para desactivar registros de categorías y marcas por el método delete

    public function eliminar($tipo, $id)
    {
        if ($tipo === 'categoria') {
            $categoria = Categoria::findOrFail($id);
            $categoria->estado = 'inactivo'; 
            $categoria->save();  
            return redirect()->back()->with('success', 'Categoría eliminada correctamente');
        } elseif ($tipo === 'marca') {
            $marca = Marca::findOrFail($id);
            $marca->estado = 'inactivo'; 
            $marca->save();
            return redirect()->back()->with('success', 'Marca eliminada correctamente');
        }
    }

}
