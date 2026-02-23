<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarbieController;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| 1. ROTA PÚBLICA: Gerar Token (Login)
|--------------------------------------------------------------------------
*/
Route::post('/login', function (Request $request) {
    $user = User::firstOrCreate(
        ['email' => 'ana@teste.com'],
        ['name' => 'Ana Julia', 'password' => bcrypt('123456')]
    );

    $token = $user->createToken('token-da-ana')->plainTextToken;

    return response()->json([
        'message' => 'Autenticação realizada!',
        'token' => $token
    ]);
});

/*
|--------------------------------------------------------------------------
| 2. ROTAS PROTEGIDAS: O Cadeado da Barbie
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    // Aqui dentro as Barbies só entram com Token!
    Route::apiResource('barbies', BarbieController::class);
});

/*
|--------------------------------------------------------------------------
| 3. CORREÇÃO DO ERRO 500: Redirecionamento de Segurança
|--------------------------------------------------------------------------
*/
// Esta rota impede que o Laravel dê erro 500 quando você não envia o token.
// Ela força a API a responder "401 Unauthorized" de forma bonita.
Route::get('/login', function () {
    return response()->json(['error' => 'Não autorizado. Envie o Bearer Token.'], 401);
})->name('login');