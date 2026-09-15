<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UsuarioController extends Controller
{
    /**
     * Muestra la interfaz principal (SPA).
     */
    public function index()
    {
        return view('index');
    }

    /**
     * Retorna el listado completo de usuarios en formato JSON.
     */
    public function list()
    {
        try {
            $usuarios = Usuario::orderBy('id', 'desc')->get();
            return response()->json([
                'status' => 'success',
                'data' => $usuarios
            ]);
        } catch (\Exception $e) {
            Log::error('Error al listar usuarios: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Error al obtener la lista de usuarios: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Registra un nuevo usuario en la base de datos.
     */
    public function store(Request $request)
    {
        try {
            // Validaciones básicas
            $request->validate([
                'nombre' => 'required|string|max:255',
                'telefono' => 'required|string|max:50',
                'seccion' => 'required|string|max:100',
            ]);

            $nombre = trim($request->nombre);
            $telefono = trim($request->telefono);
            $seccion = trim($request->seccion);

            // Verificar si el usuario ya existe (insensible a mayúsculas/minúsculas)
            $existe = Usuario::whereRaw('LOWER(TRIM(nombre)) = ?', [strtolower($nombre)])->exists();
            if ($existe) {
                return response()->json([
                    'status' => 'duplicate',
                    'message' => "El usuario '$nombre' ya se encuentra registrado en la base de datos."
                ]);
            }

            // Crear el registro
            $usuario = Usuario::create([
                'nombre' => $nombre,
                'telefono' => $telefono,
                'seccion' => $seccion,
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Usuario registrado exitosamente.',
                'data' => $usuario
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Los datos provistos no son válidos: ' . implode(', ', $e->errors())
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error al registrar usuario: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Error interno del servidor: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualiza un usuario existente.
     */
    public function update(Request $request, Usuario $usuario)
    {
        try {
            // Validaciones básicas
            $request->validate([
                'nombre' => 'required|string|max:255',
                'telefono' => 'required|string|max:50',
                'seccion' => 'required|string|max:100',
            ]);

            $nombre = trim($request->nombre);
            $telefono = trim($request->telefono);
            $seccion = trim($request->seccion);

            // Verificar si otro usuario ya tiene ese nombre (insensible a mayúsculas/minúsculas)
            $existe = Usuario::whereRaw('LOWER(TRIM(nombre)) = ?', [strtolower($nombre)])
                ->where('id', '!=', $usuario->id)
                ->exists();
            if ($existe) {
                return response()->json([
                    'status' => 'duplicate',
                    'message' => "Ya existe otro usuario registrado con el nombre '$nombre'."
                ]);
            }

            // Actualizar datos
            $usuario->update([
                'nombre' => $nombre,
                'telefono' => $telefono,
                'seccion' => $seccion,
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Usuario actualizado correctamente.'
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Los datos provistos no son válidos.'
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error al actualizar usuario: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Error interno al actualizar: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Elimina un usuario de la base de datos.
     */
    public function destroy(Usuario $usuario)
    {
        try {
            $usuario->delete();
            return response()->json([
                'status' => 'success',
                'message' => 'Usuario eliminado correctamente de la base de datos.'
            ]);
        } catch (\Exception $e) {
            Log::error('Error al eliminar usuario: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'No se pudo eliminar al usuario: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Importa en bloque múltiples usuarios desde un listado JSON.
     */
    public function import(Request $request)
    {
        try {
            $users = $request->input('users', []);

            if (!is_array($users) || empty($users)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No se recibieron datos de usuarios válidos para importar.'
                ], 400);
            }

            $imported = 0;
            $skipped = 0;

            // Iniciar transacción de base de datos para alta velocidad y atomicidad
            DB::beginTransaction();

            foreach ($users as $userItem) {
                // Adaptar posibles diferencias en nombres de columnas del Excel
                $nombre = trim($userItem['Nombre Completo'] ?? $userItem['Nombre'] ?? $userItem['nombre'] ?? $userItem['NOMBRE'] ?? '');
                $telefono = trim($userItem['Teléfono'] ?? $userItem['Telefono'] ?? $userItem['telefono'] ?? $userItem['TELEFONO'] ?? '');
                $seccion = trim($userItem['Sección'] ?? $userItem['Seccion'] ?? $userItem['seccion'] ?? $userItem['SECCION'] ?? '');

                if (empty($nombre)) {
                    continue;
                }

                // Verificar duplicado
                $existe = Usuario::whereRaw('LOWER(TRIM(nombre)) = ?', [strtolower($nombre)])->exists();
                if ($existe) {
                    $skipped++;
                    continue;
                }

                // Insertar registro
                Usuario::create([
                    'nombre' => $nombre,
                    'telefono' => $telefono,
                    'seccion' => $seccion,
                ]);

                $imported++;
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Importación de Excel finalizada.',
                'imported' => $imported,
                'skipped' => $skipped
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error durante la importación: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Error en el servidor durante la importación: ' . $e->getMessage()
            ], 500);
        }
    }
}
