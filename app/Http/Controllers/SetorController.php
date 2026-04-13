<?php

namespace App\Http\Controllers;

use App\Models\Setor;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SetorController extends Controller
{
    public function index(): View
    {
        $this->authorize('admin-access');

        return view('setores.index', [
            'setores' => Setor::query()
                ->orderBy('nome')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        $this->authorize('admin-access');

        return view('setores.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('admin-access');

        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:100', 'unique:setores,nome'],
        ]);

        Setor::create([
            'nome' => $validated['nome'],
            'ativo' => true,
        ]);

        AuditService::registrar('setor_criado', $request->user(), [
            'nome' => $validated['nome'],
        ], null, $request->ip(), $request->userAgent());

        return redirect()
            ->route('setores.index')
            ->with('success', 'Setor cadastrado com sucesso.');
    }

    public function edit(Setor $setor): View
    {
        $this->authorize('admin-access');

        return view('setores.edit', [
            'setor' => $setor,
        ]);
    }

    public function update(Request $request, Setor $setor): RedirectResponse
    {
        $this->authorize('admin-access');

        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:100', Rule::unique('setores', 'nome')->ignore($setor->id)],
            'ativo' => ['nullable', 'boolean'],
        ]);

        $setor->nome = $validated['nome'];
        $setor->ativo = $request->boolean('ativo');
        $setor->save();

        AuditService::registrar('setor_atualizado', $request->user(), [
            'nome' => $setor->nome,
            'ativo' => $setor->ativo,
        ], $setor, $request->ip(), $request->userAgent());

        return redirect()
            ->route('setores.index')
            ->with('success', 'Setor atualizado com sucesso.');
    }

    public function ativar(Setor $setor): RedirectResponse
    {
        $this->authorize('admin-access');

        $setor->update(['ativo' => true]);

        AuditService::registrar('setor_ativado', request()->user(), [
            'nome' => $setor->nome,
        ], $setor, request()->ip(), request()->userAgent());

        return redirect()
            ->route('setores.index')
            ->with('success', 'Setor ativado com sucesso.');
    }

    public function inativar(Setor $setor): RedirectResponse
    {
        $this->authorize('admin-access');

        $setor->update(['ativo' => false]);

        AuditService::registrar('setor_inativado', request()->user(), [
            'nome' => $setor->nome,
        ], $setor, request()->ip(), request()->userAgent());

        return redirect()
            ->route('setores.index')
            ->with('success', 'Setor inativado com sucesso.');
    }
}
