<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function vista()
    {
        return view('index');
    }

    public function index()
    {
        $usuarios = Usuario::orderBy('id', 'asc')->get()->map(function ($u) {
            return [
                'id' => $u->id,
                'nombre' => $u->nombre,
                'apellidoPaterno' => $u->apellido_paterno,
                'apellidoMaterno' => $u->apellido_materno,
                'direccion' => $u->direccion,
                'telefono' => $u->telefono,
                'seccion' => $u->seccion,
                'localidad' => $u->localidad,
                'confirmado' => (bool) $u->confirmado,
            ];
        });

        return response()->json($usuarios);
    }

    public function store(Request $request)
    {
        $usuario = Usuario::create([
            'nombre' => trim($request->nombre ?? ''),
            'apellido_paterno' => trim($request->apellidoPaterno ?? ''),
            'apellido_materno' => trim($request->apellidoMaterno ?? ''),
            'direccion' => trim($request->direccion ?? ''),
            'telefono' => trim((string) ($request->telefono ?? '')),
            'seccion' => trim((string) ($request->seccion ?? '')),
            'localidad' => trim($request->localidad ?? ''),
            'confirmado' => true,
        ]);

        return response()->json(['success' => true, 'id' => $usuario->id]);
    }

    public function update(Request $request, $id)
    {
        $usuario = Usuario::findOrFail($id);
        $usuario->update([
            'nombre' => trim($request->nombre ?? ''),
            'apellido_paterno' => trim($request->apellidoPaterno ?? ''),
            'apellido_materno' => trim($request->apellidoMaterno ?? ''),
            'direccion' => trim($request->direccion ?? ''),
            'telefono' => trim((string) ($request->telefono ?? '')),
            'seccion' => trim((string) ($request->seccion ?? '')),
            'localidad' => trim($request->localidad ?? ''),
            'confirmado' => true,
        ]);

        return response()->json(['success' => true]);
    }

    public function toggleConfirmado($id)
    {
        $usuario = Usuario::findOrFail($id);
        $usuario->confirmado = !$usuario->confirmado;
        $usuario->save();

        return response()->json([
            'success' => true,
            'confirmado' => (bool) $usuario->confirmado,
        ]);
    }

    public function destroy($id)
    {
        $usuario = Usuario::findOrFail($id);
        $usuario->delete();

        return response()->json(['success' => true]);
    }

    public function importar(Request $request)
    {
        $registros = $request->input('registros', []);
        $reemplazar = $request->boolean('reemplazar', false);

        if ($reemplazar) {
            Usuario::query()->delete();
        }

        $agregados = 0;
        $actualizados = 0;

        foreach ($registros as $item) {
            $nombre = trim($item['nombre'] ?? '');
            $apPat = trim($item['apellidoPaterno'] ?? $item['apellido_paterno'] ?? '');
            $apMat = trim($item['apellidoMaterno'] ?? $item['apellido_materno'] ?? '');
            $tel = trim((string) ($item['telefono'] ?? ''));

            if ($nombre === '' && $tel === '') {
                continue;
            }

            $existente = null;
            if (!$reemplazar) {
                $existente = Usuario::where(function ($q) use ($nombre, $apPat, $apMat, $tel) {
                    if ($nombre !== '' && $apPat !== '') {
                        $q->where('nombre', $nombre)
                          ->where('apellido_paterno', $apPat)
                          ->where('apellido_materno', $apMat);
                    }
                    if ($tel !== '') {
                        $q->orWhere('telefono', $tel);
                    }
                })->first();
            }

            $confirmado = isset($item['confirmado']) ? (bool) $item['confirmado'] : true;

            if ($existente) {
                $existente->update([
                    'direccion' => trim($item['direccion'] ?? '') ?: $existente->direccion,
                    'telefono' => $tel ?: $existente->telefono,
                    'seccion' => trim((string) ($item['seccion'] ?? '')) ?: $existente->seccion,
                    'localidad' => trim($item['localidad'] ?? '') ?: $existente->localidad,
                    'confirmado' => $confirmado,
                ]);
                $actualizados++;
            } else {
                Usuario::create([
                    'nombre' => $nombre,
                    'apellido_paterno' => $apPat,
                    'apellido_materno' => $apMat,
                    'direccion' => trim($item['direccion'] ?? ''),
                    'telefono' => $tel,
                    'seccion' => trim((string) ($item['seccion'] ?? '')),
                    'localidad' => trim($item['localidad'] ?? ''),
                    'confirmado' => $confirmado,
                ]);
                $agregados++;
            }
        }

        return response()->json([
            'success' => true,
            'agregados' => $agregados,
            'actualizados' => $actualizados,
        ]);
    }
}