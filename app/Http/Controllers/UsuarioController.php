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
        return response()->json(
            Usuario::orderBy('id', 'asc')->get()
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'apellidoPaterno' => ['required', 'string', 'max:255'],
            'apellidoMaterno' => ['nullable', 'string', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'seccion' => ['required', 'string', 'max:50'],
            'localidad' => ['required', 'string', 'max:255'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'confirmado' => ['nullable', 'boolean'],
        ]);

        $validated['apellidoMaterno'] = $validated['apellidoMaterno'] ?? '';
        $validated['direccion'] = $validated['direccion'] ?? '';
        $validated['telefono'] = preg_replace('/\D+/', '', (string) ($validated['telefono'] ?? ''));
        $validated['confirmado'] = $request->boolean('confirmado');

        if (! $request->boolean('forzar_duplicado')) {
            $duplicado = $this->buscarDuplicado($validated);

            if ($duplicado) {
                return response()->json([
                    'duplicado' => true,
                    'message' => "Ya existe un registro similar: {$duplicado->nombre} {$duplicado->apellidoPaterno} (Sección {$duplicado->seccion}, Tel: {$duplicado->telefono}).",
                    'registro' => $duplicado,
                ], 409);
            }
        }

        $usuario = Usuario::create($validated);

        return response()->json($usuario, 201);
    }

    public function update(Request $request, $id)
    {
        $usuario = Usuario::findOrFail($id);

        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'apellidoPaterno' => ['required', 'string', 'max:255'],
            'apellidoMaterno' => ['nullable', 'string', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'seccion' => ['required', 'string', 'max:50'],
            'localidad' => ['required', 'string', 'max:255'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'confirmado' => ['nullable', 'boolean'],
        ]);

        $validated['apellidoMaterno'] = $validated['apellidoMaterno'] ?? '';
        $validated['direccion'] = $validated['direccion'] ?? '';
        $validated['telefono'] = preg_replace('/\D+/', '', (string) ($validated['telefono'] ?? ''));
        $validated['confirmado'] = $request->boolean('confirmado');

        $usuario->update($validated);

        return response()->json($usuario);
    }

    public function destroy($id)
    {
        $usuario = Usuario::findOrFail($id);
        $usuario->delete();

        return response()->json(['ok' => true]);
    }

    public function toggleConfirmado(Usuario $usuario)
    {
        $usuario->confirmado = ! (bool) $usuario->confirmado;
        $usuario->save();

        return response()->json([
            'ok' => true,
            'id' => $usuario->id,
            'confirmado' => (bool) $usuario->confirmado,
        ]);
    }

    public function importar(Request $request)
    {
        $filas = $request->input('registros', []);

        if (! is_array($filas) || count($filas) === 0) {
            return response()->json([
                'ok' => false,
                'message' => 'El archivo no contiene filas válidas para importar.',
            ], 422);
        }

        $insertados = 0;
        $duplicados = 0;
        $omitidos = 0;

        foreach ($filas as $fila) {
            if (! is_array($fila)) {
                $omitidos++;
                continue;
            }

            $nombre = mb_strtoupper(trim((string) ($fila['nombre'] ?? '')));
            $paterno = mb_strtoupper(trim((string) ($fila['apellidoPaterno'] ?? '')));
            $materno = mb_strtoupper(trim((string) ($fila['apellidoMaterno'] ?? '')));
            $seccion = trim((string) ($fila['seccion'] ?? ''));
            $localidad = trim((string) ($fila['localidad'] ?? '')) ?: 'Tlanalapa';
            $direccion = trim((string) ($fila['direccion'] ?? ''));
            $telefono = preg_replace('/\D+/', '', (string) ($fila['telefono'] ?? ''));
            $confirmado = filter_var($fila['confirmado'] ?? false, FILTER_VALIDATE_BOOLEAN);

            if ($nombre === '' || $paterno === '' || $seccion === '') {
                $omitidos++;
                continue;
            }

            $datos = [
                'nombre' => $nombre,
                'apellidoPaterno' => $paterno,
                'apellidoMaterno' => $materno,
                'telefono' => $telefono,
                'seccion' => $seccion,
                'localidad' => $localidad,
                'direccion' => $direccion,
                'confirmado' => $confirmado,
            ];

            if ($this->buscarDuplicado($datos)) {
                $duplicados++;
                continue;
            }

            Usuario::create($datos);
            $insertados++;
        }

        return response()->json([
            'ok' => true,
            'insertados' => $insertados,
            'duplicados' => $duplicados,
            'omitidos' => $omitidos,
        ]);
    }

    private function buscarDuplicado(array $datos, ?int $ignorarId = null): ?Usuario
    {
        $nombreCompleto = mb_strtolower(trim(preg_replace('/\s+/', ' ', implode(' ', [
            $datos['nombre'] ?? '',
            $datos['apellidoPaterno'] ?? '',
            $datos['apellidoMaterno'] ?? '',
        ]))));

        $telefono = preg_replace('/\D+/', '', (string) ($datos['telefono'] ?? ''));

        if ($nombreCompleto === '' && $telefono === '') {
            return null;
        }

        return Usuario::query()
            ->when($ignorarId, fn ($q) => $q->where('id', '!=', $ignorarId))
            ->where(function ($query) use ($nombreCompleto, $telefono) {
                if ($nombreCompleto !== '') {
                    $query->whereRaw(
                        "LOWER(TRIM(REPLACE(CONCAT_WS(' ', COALESCE(nombre, ''), COALESCE(apellidoPaterno, ''), COALESCE(apellidoMaterno, '')), '  ', ' '))) = ?",
                        [$nombreCompleto]
                    );
                }

                if ($telefono !== '') {
                    $query->orWhereRaw("REGEXP_REPLACE(COALESCE(telefono, ''), '[^0-9]', '') = ?", [$telefono]);
                }
            })
            ->first();
    }
}