<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Str;
use App\Mail\ResetPasswordMail;

class AuthController extends Controller
{
    use HasApiTokens;

    /**
     * Register a new user with the "Visitante" role.
     */
    public function register(Request $request)
    {
        try {
            \Log::info('Datos recibidos en el registro:', $request->all());

            $validatedData = $request->validate([
                'nombres' => 'required|string|max:255',
                'apellidos' => 'required|string|max:255',
                'rut' => 'required|string|unique:users',
                'fotografia' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'region_id' => 'required|exists:regions,id',
                'comuna_id' => 'required|exists:comunas,id',
                'direccion' => 'nullable|string|max:255',
                'telefono' => 'nullable|string|max:20',
                'cargo' => 'nullable|string|max:100',
                'descripcion' => 'nullable|string',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8|confirmed',
            ]);

            \Log::info('Datos validados:', $validatedData);

            if ($request->hasFile('fotografia')) {
                $validatedData['fotografia'] = $request->file('fotografia')->store('fotografias', 'public');
                \Log::info('Imagen guardada correctamente en: ' . $validatedData['fotografia']);
            }

            $user = User::create(array_merge(
                $validatedData,
                ['password' => Hash::make($validatedData['password']), 'role_id' => 4]
            ));

            \Log::info('Usuario creado exitosamente:', $user->toArray());

            return response()->json(['message' => 'Usuario registrado con éxito'], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::warning('Error de validación en el registro:', $e->errors());
            return response()->json([
                'message' => 'Errores de validación',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Error en el registro:', [
                'exception' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'message' => 'Error al registrar usuario',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Login an existing user and return a token.
     */
    public function login(Request $request)
    {
        Log::info('Datos recibidos en el login:', [
            'email' => $request->email,
        ]);

        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            Log::warning('Credenciales incorrectas para el usuario:', ['email' => $request->email]);
            return response()->json([
                'message' => 'Las credenciales proporcionadas son incorrectas.'
            ], 422);
        }

        $token = $user->createToken('user-token')->plainTextToken;

        Log::info('Inicio de sesión exitoso para:', ['email' => $request->email, 'role' => $user->role]);

        return response()->json([
            'token' => $token,
            'role' => $user->role,
        ], 200);
    }

    /**
     * Logout the user by deleting the current access token.
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Cierre de sesión exitoso']);
    }

    /**
     * Handle forgot password requests.
     */
    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email']);
    
        // Generar un token único
        $token = Str::random(64);
    
        // Almacenar el token en la tabla `password_reset_tokens`
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'token' => Hash::make($token),
                'created_at' => now(),
            ]
        );
    
        // Generar el enlace de restablecimiento (apuntando al frontend)
        $resetUrl = env('FRONTEND_URL') . "/reset-password?token=$token";
    
        // Enviar el correo
        Mail::to($request->email)->send(new ResetPasswordMail($resetUrl));
    
        return response()->json(['message' => 'Se ha enviado un correo para restaurar tu contraseña.'], 200);
    }

    public function resetPassword(Request $request)
    {
        \Log::info('Petición de restablecimiento de contraseña recibida', $request->all());
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'token' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);
    
        $passwordReset = DB::table('password_reset_tokens')->where([
            'email' => $request->email,
        ])->first();
    
        if (!$passwordReset || !Hash::check($request->token, $passwordReset->token)) {
            \Log::warning('Token inválido o expirado', ['email' => $request->email]);
            return response()->json(['message' => 'Token inválido o expirado.'], 400);
        }
    
        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();
    
        DB::table('password_reset_tokens')->where(['email' => $request->email])->delete();
    
        \Log::info('Contraseña restablecida con éxito', ['email' => $request->email]);
    
        return response()->json(['message' => 'Contraseña restablecida con éxito.'], 200);
    }
}
