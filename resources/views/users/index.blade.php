@extends('layouts.admin')

@section('content')
    <div class="card mt-4 mb-4 shadow" style="background: #1e293b; border: 1px solid rgba(255,255,255,0.1); border-radius: 16px;">

        <div class="card-header hstack gap-2 py-3" style="background: transparent; border-bottom: 1px solid rgba(255,255,255,0.08); color: #f1f5f9;">
            <span class="fw-medium fs-5">Listar Usuários</span>

            <span class="ms-auto">
                <a href="{{ route('user.create') }}" class="btn btn-sm px-3 py-2 fw-medium text-white" style="background: #6366f1; border: none;">
                    + Cadastrar
                </a>
            </span>
        </div>

        <div class="card-body p-4">

            <x-alert />

            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0" style="--bs-table-bg: #1e293b; --bs-table-hover-bg: rgba(255,255,255,0.03); color: #f1f5f9;">
                    <thead>
                        <tr style="border-bottom: 2px solid rgba(255,255,255,0.08);">
                            <th scope="col" style="color: #94a3b8; font-size: 13px; font-weight: 600; padding: 12px;">ID</th>
                            <th scope="col" style="color: #94a3b8; font-size: 13px; font-weight: 600; padding: 12px;">Nome</th>
                            <th scope="col" style="color: #94a3b8; font-size: 13px; font-weight: 600; padding: 12px;">E-mail</th>
                            <th scope="col" class="text-center" style="color: #94a3b8; font-size: 13px; font-weight: 600; padding: 12px;">Ações</th>
                        </tr>
                    </thead>
                    <tbody>

                        @forelse ($users as $user)
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                <th scope="row" style="padding: 14px 12px; color: #94a3b8;">{{ $user->id }}</th>
                                <td style="padding: 14px 12px; font-weight: 500;">{{ $user->name }}</td>
                                <td style="padding: 14px 12px; color: #cbd5e1;">{{ $user->email }}</td>
                                <td class="text-center" style="padding: 14px 12px;">

                                    <a href="{{ route('user.show', ['user' => $user->id]) }}"
                                        class="btn btn-sm text-white me-1" style="background: #38bdf8; border: none; font-size: 12px;">Visualizar</a>

                                    <a href="{{ route('user.edit', ['user' => $user->id]) }}"
                                        class="btn btn-sm text-dark me-1" style="background: #fbbf24; border: none; font-weight: 500; font-size: 12px;">Editar</a>

                                    <form method="POST" action="{{ route('user.destroy', ['user' => $user->id]) }}"
                                        class="d-inline">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-sm text-white" style="background: #f43f5e; border: none; font-size: 12px;"
                                            onclick="return confirm('Tem certeza que deseja apagar este registro?')">Apagar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4" style="color: #475569;">Nenhum usuário encontrado.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
