<?php

namespace App\Http\Controllers;

use App\Models\RecuperacaoSenha;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function showRecuperarSenha(): View
    {
        return view('auth.recuperar-senha');
    }

    public function solicitarRecuperacaoSenha(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::query()
            ->where('email', $validated['email'])
            ->where('ativo', true)
            ->first();

        if ($user) {
            RecuperacaoSenha::query()
                ->where('user_id', $user->id)
                ->where('usado', false)
                ->update(['usado' => true]);

            $token = Str::random(64);

            RecuperacaoSenha::create([
                'user_id' => $user->id,
                'token' => $token,
                'expira_em' => now()->addMinutes(30),
                'usado' => false,
            ]);

            Mail::raw(
                "Para redefinir sua senha, acesse: " . route('senha.reset.form', ['token' => $token]),
                static function ($message) use ($user): void {
                    $message->to($user->email)
                        ->subject('Recuperacao de senha SisProt');
                }
            );

            AuditService::registrar('senha_recuperacao_solicitada', $user, [
                'email' => $user->email,
            ], null, $request->ip(), $request->userAgent());
        }

        return back()->with('status', 'Se o email existir em nossa base, um link de redefinicao foi enviado.');
    }

    public function showRedefinirSenha(string $token): View|RedirectResponse
    {
        $recuperacao = RecuperacaoSenha::query()
            ->where('token', $token)
            ->where('usado', false)
            ->where('expira_em', '>=', now())
            ->first();

        if (! $recuperacao) {
            return redirect()
                ->route('login')
                ->withErrors(['token' => 'Token invalido ou expirado.']);
        }

        return view('auth.redefinir-senha', [
            'token' => $token,
        ]);
    }

    public function redefinirSenha(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'senha' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $recuperacao = RecuperacaoSenha::query()
            ->where('token', $validated['token'])
            ->where('usado', false)
            ->where('expira_em', '>=', now())
            ->first();

        if (! $recuperacao) {
            return back()->withErrors(['token' => 'Token invalido ou expirado.']);
        }

        DB::transaction(function () use ($recuperacao, $validated): void {
            $user = $recuperacao->user;
            $user->forceFill([
                'senha' => $validated['senha'],
            ])->save();

            $recuperacao->forceFill([
                'usado' => true,
            ])->save();

            AuditService::registrar('senha_redefinida', $user, [
                'token' => $recuperacao->token,
            ], $recuperacao, request()->ip(), request()->userAgent());
        });

        return redirect()
            ->route('login')
            ->with('status', 'Senha redefinida com sucesso.');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'senha' => ['required', 'string'],
        ]);

        $user = User::query()
            ->where('email', $credentials['email'])
            ->where('ativo', true)
            ->first();

        $senhaValida = false;

        if ($user) {
            try {
                $senhaValida = Hash::check($credentials['senha'], $user->senha);
            } catch (RuntimeException) {
                $senhaValida = false;
            }

            // Compatibilidade com bases legadas que ainda possuem senha em texto puro.
            if (! $senhaValida && hash_equals((string) $user->senha, $credentials['senha'])) {
                $senhaValida = true;
                $user->forceFill([
                    'senha' => $credentials['senha'],
                ])->save();
            }
        }

        if (! $user || ! $senhaValida) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Credenciais invalidas.']);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        AuditService::registrar('login_sucesso', $user, [
            'email' => $user->email,
        ], null, $request->ip(), $request->userAgent());

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        AuditService::registrar('logout', $request->user(), [], null, $request->ip(), $request->userAgent());

        return redirect()->route('consulta.form');
    }
}
