<?php

namespace App\Http\Controllers;

use App\Models\Setor;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function index(): View
    {
        $this->authorize('admin-access');

        return view('usuarios.index', [
            'usuarios' => User::query()
                ->with('setor:id,nome')
                ->orderBy('nome')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        $this->authorize('admin-access');

        return view('usuarios.create', [
            'setores' => Setor::query()
                ->where('ativo', true)
                ->orderBy('nome')
                ->get(['id', 'nome']),
            'perfis' => ['admin', 'protocolo', 'setor', 'consulta'],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('admin-access');

        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'senha' => ['required', 'string', 'min:8'],
            'setor_id' => ['required', Rule::exists('setores', 'id')->where('ativo', true)],
            'perfil' => ['required', Rule::in(['admin', 'protocolo', 'setor', 'consulta'])],
        ]);

        User::create([
            'nome' => $validated['nome'],
            'email' => $validated['email'],
            'senha' => $validated['senha'],
            'setor_id' => $validated['setor_id'],
            'ativo' => true,
            'perfil' => $validated['perfil'],
        ]);

        AuditService::registrar('usuario_criado', $request->user(), [
            'usuario_email' => $validated['email'],
            'perfil' => $validated['perfil'],
        ], null, $request->ip(), $request->userAgent());

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuario cadastrado com sucesso.');
    }

    public function edit(User $usuario): View
    {
        $this->authorize('admin-access');

        return view('usuarios.edit', [
            'usuario' => $usuario,
            'setores' => Setor::query()
                ->orderBy('nome')
                ->get(['id', 'nome']),
            'perfis' => ['admin', 'protocolo', 'setor', 'consulta'],
        ]);
    }

    public function update(Request $request, User $usuario): RedirectResponse
    {
        $this->authorize('admin-access');

        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:120', Rule::unique('users', 'email')->ignore($usuario->id)],
            'senha' => ['nullable', 'string', 'min:8'],
            'setor_id' => ['required', Rule::exists('setores', 'id')],
            'ativo' => ['nullable', 'boolean'],
            'perfil' => ['required', Rule::in(['admin', 'protocolo', 'setor', 'consulta'])],
        ]);

        $usuario->nome = $validated['nome'];
        $usuario->email = $validated['email'];
        $usuario->setor_id = $validated['setor_id'];
        $usuario->ativo = $request->boolean('ativo');
        $usuario->perfil = $validated['perfil'];

        if (! empty($validated['senha'])) {
            $usuario->senha = $validated['senha'];
        }

        $usuario->save();

        AuditService::registrar('usuario_atualizado', $request->user(), [
            'usuario_email' => $usuario->email,
            'perfil' => $usuario->perfil,
        ], $usuario, $request->ip(), $request->userAgent());

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuario atualizado com sucesso.');
    }

    public function ativar(User $usuario): RedirectResponse
    {
        $this->authorize('admin-access');

        $usuario->update(['ativo' => true]);

        AuditService::registrar('usuario_ativado', request()->user(), [
            'usuario_email' => $usuario->email,
        ], $usuario, request()->ip(), request()->userAgent());

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuario ativado com sucesso.');
    }

    public function inativar(User $usuario): RedirectResponse
    {
        $this->authorize('admin-access');

        $usuario->update(['ativo' => false]);

        AuditService::registrar('usuario_inativado', request()->user(), [
            'usuario_email' => $usuario->email,
        ], $usuario, request()->ip(), request()->userAgent());

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuario inativado com sucesso.');
    }
}
