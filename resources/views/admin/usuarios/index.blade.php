<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Usuários</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Poppins', sans-serif; background-color: #f0f4f8; overflow-x: hidden; }
        .header-gradient { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 12px 20px rgba(0, 0, 0, 0.1); }
        .button-effect { transition: all 0.3s ease; }
        .button-effect:hover { transform: translateY(-2px); }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fadeIn { animation: fadeIn 0.6s ease forwards; }
        .table-header { background: linear-gradient(to right, rgba(239, 68, 68, 0.1), rgba(220, 38, 38, 0.05)); border-left: 4px solid #ef4444; }
    </style>
</head>
<body class="min-h-screen bg-gray-50">
    <div class="header-gradient text-white p-6 shadow-lg animate-fadeIn opacity-0">
        <div class="container mx-auto max-w-7xl">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h1 class="text-2xl font-bold mb-1">Painel Administrativo</h1>
                    <p class="text-sm text-red-100">Gerenciar Usuários</p>
                </div>
                <div class="flex flex-wrap items-center gap-2 md:gap-3">
                    <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 bg-white/10 hover:bg-white/20 rounded-lg text-sm font-medium transition-all button-effect">Laudos</a>
                    <span class="px-3 py-2 bg-white/30 rounded-lg text-sm font-medium cursor-default">Usuários</span>
                    <a href="{{ route('admin.administradores.index') }}" class="px-3 py-2 bg-white/10 hover:bg-white/20 rounded-lg text-sm font-medium transition-all button-effect">Administradores</a>
                    <a href="{{ route('admin.clinicas.index') }}" class="px-3 py-2 bg-white/10 hover:bg-white/20 rounded-lg text-sm font-medium transition-all button-effect">Clínicas</a>
                    <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-2 bg-white/10 hover:bg-white/20 rounded-lg text-sm font-medium transition-all button-effect">Sair</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="container mx-auto max-w-7xl px-4 py-8">
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 animate-fadeIn">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 animate-fadeIn">{{ session('error') }}</div>
        @endif

        <div class="flex justify-between items-center mb-6 animate-fadeIn opacity-0">
            <h2 class="text-xl font-semibold text-gray-800">Usuários</h2>
            <a href="{{ route('admin.usuarios.create') }}" class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg text-sm font-medium transition-all button-effect">+ Novo Usuário</a>
        </div>

        <div class="bg-white rounded-xl overflow-hidden shadow-md border border-gray-100 animate-fadeIn opacity-0">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr>
                            @foreach(['Nome', 'Apelido', 'Usuário', 'Clínica', 'Ações'] as $header)
                                <th class="table-header px-6 py-4 font-medium text-gray-700">{{ $header }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($usuarios as $usuario)
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="px-6 py-4 whitespace-nowrap text-gray-700">{{ $usuario['NOMBRES'] ?? '' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-700">{{ $usuario['APELLIDOS'] ?? '' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-700">{{ $usuario['USUARIO'] ?? '' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 bg-blue-50 text-blue-700 rounded-full text-xs font-medium">
                                        {{ $clinicasMap[$usuario['ID_CLINICA'] ?? ''] ?? 'Sem clínica' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('admin.usuarios.edit', $usuario['id']) }}" class="inline-flex items-center px-3 py-1.5 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg text-sm transition-all button-effect">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            Editar
                                        </a>
                                        <form action="{{ route('admin.usuarios.destroy', $usuario['id']) }}" method="POST" class="inline" onsubmit="return confirm('Tem certeza que deseja eliminar este usuário?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-red-500 hover:bg-red-600 text-white rounded-lg text-sm transition-all button-effect">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">Nenhum usuário encontrado</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.animate-fadeIn').forEach(el => { el.style.opacity = '1'; });
        });
    </script>
</body>
</html>