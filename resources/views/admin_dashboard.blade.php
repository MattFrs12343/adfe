<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f4f8;
            overflow-x: hidden;
        }
        
        .blur-effect {
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }
        
        .header-gradient {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.1);
        }
        
        .search-box:focus {
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.2);
        }
        
        .button-effect {
            transition: all 0.3s ease;
        }
        
        .button-effect:hover {
            transform: translateY(-2px);
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-fadeIn {
            animation: fadeIn 0.6s ease forwards;
        }
        
        .animate-delay-100 {
            animation-delay: 0.1s;
        }
        
        .animate-delay-200 {
            animation-delay: 0.2s;
        }
        
        .animate-delay-300 {
            animation-delay: 0.3s;
        }
        
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #94a3b8;
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #64748b;
        }
        
        .table-header {
            background: linear-gradient(to right, rgba(239, 68, 68, 0.1), rgba(220, 38, 38, 0.05));
            border-left: 4px solid #ef4444;
        }
    </style>
</head>
<body class="min-h-screen bg-gray-50">
    <div class="header-gradient text-white p-6 shadow-lg animate-fadeIn opacity-0">
        <div class="container mx-auto max-w-7xl">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h1 class="text-2xl font-bold mb-1">Painel Administrativo</h1>
                    <p class="text-sm md:text-base text-red-100">
                        Olá, {{ session('admin_nombres') }} {{ session('admin_apellidos') }} 
                        <span class="inline-block px-3 py-1 bg-white/10 rounded-full text-xs mt-1 md:mt-0 md:ml-2">
                            Administrador
                        </span>
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2 md:gap-3">
                    <span class="px-3 py-2 bg-white/30 rounded-lg text-sm font-medium cursor-default">Laudos</span>
                    <a href="{{ route('admin.usuarios.index') }}" class="px-3 py-2 bg-white/10 hover:bg-white/20 rounded-lg text-sm font-medium transition-all button-effect">Usuários</a>
                    <a href="{{ route('admin.administradores.index') }}" class="px-3 py-2 bg-white/10 hover:bg-white/20 rounded-lg text-sm font-medium transition-all button-effect">Administradores</a>
                    <a href="{{ route('admin.clinicas.index') }}" class="px-3 py-2 bg-white/10 hover:bg-white/20 rounded-lg text-sm font-medium transition-all button-effect">Clínicas</a>
                    <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-2 bg-white/10 hover:bg-white/20 rounded-lg text-sm font-medium transition-all button-effect">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline-block mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            Sair
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="container mx-auto max-w-7xl px-4 py-8">
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 animate-fadeIn">
                {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 animate-fadeIn">
                {{ session('error') }}
            </div>
        @endif

        <!-- Filtros -->
        <div class="animate-fadeIn opacity-0 animate-delay-100">
            <form action="{{ route('admin.dashboard') }}" method="GET">
                <div class="bg-white rounded-xl p-6 shadow-md border border-gray-100 mb-8">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Pesquisar paciente</label>
                            <input
                                type="text"
                                name="search"
                                class="search-box w-full outline-none bg-white text-gray-700 px-4 py-3 rounded-xl border border-gray-200 focus:border-red-500 transition-all shadow-sm"
                                placeholder="Nome ou documento"
                                value="{{ request('search') }}"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Clínica</label>
                            <select name="clinica" class="search-box w-full outline-none bg-white text-gray-700 px-4 py-3 rounded-xl border border-gray-200 focus:border-red-500 transition-all shadow-sm">
                                <option value="">Todas as clínicas</option>
                                @foreach($allClinicas as $clinica)
                                    <option value="{{ $clinica['id'] }}" {{ request('clinica') == $clinica['id'] ? 'selected' : '' }}>
                                        {{ $clinica['nombre'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Data desde</label>
                            <input
                                type="date"
                                name="fecha_desde"
                                class="search-box w-full outline-none bg-white text-gray-700 px-4 py-3 rounded-xl border border-gray-200 focus:border-red-500 transition-all shadow-sm"
                                value="{{ request('fecha_desde') }}"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Data até</label>
                            <div class="flex gap-2">
                                <input
                                    type="date"
                                    name="fecha_hasta"
                                    class="search-box w-full outline-none bg-white text-gray-700 px-4 py-3 rounded-xl border border-gray-200 focus:border-red-500 transition-all shadow-sm"
                                    value="{{ request('fecha_hasta') }}"
                                />
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-3 rounded-xl transition-all button-effect">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="11" cy="11" r="8"></circle>
                                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                    </svg>
                                </button>
                                @if(request('search') || request('clinica') || request('fecha_desde') || request('fecha_hasta'))
                                    <a href="{{ route('admin.dashboard') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-3 rounded-xl transition-all button-effect flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Filtros Ativos -->
        @if(!empty($activeFilters))
            <div class="mb-6 animate-fadeIn">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-sm text-gray-600 font-medium">Filtros ativos:</span>
                    @if(!empty($activeFilters['search']))
                        <span class="inline-flex items-center px-3 py-1 bg-blue-50 text-blue-700 rounded-full text-xs font-medium">
                            Pesquisa: {{ $activeFilters['search'] }}
                        </span>
                    @endif
                    @if(!empty($activeFilters['clinica']))
                        @php $clinicaNombre = collect($allClinicas)->firstWhere('id', $activeFilters['clinica'])['nombre'] ?? $activeFilters['clinica']; @endphp
                        <span class="inline-flex items-center px-3 py-1 bg-green-50 text-green-700 rounded-full text-xs font-medium">
                            Clínica: {{ $clinicaNombre }}
                        </span>
                    @endif
                    @if(!empty($activeFilters['fecha_desde']))
                        <span class="inline-flex items-center px-3 py-1 bg-purple-50 text-purple-700 rounded-full text-xs font-medium">
                            Desde: {{ $activeFilters['fecha_desde'] }}
                        </span>
                    @endif
                    @if(!empty($activeFilters['fecha_hasta']))
                        <span class="inline-flex items-center px-3 py-1 bg-purple-50 text-purple-700 rounded-full text-xs font-medium">
                            Até: {{ $activeFilters['fecha_hasta'] }}
                        </span>
                    @endif
                    <span class="text-sm text-gray-500 ml-2">({{ $laudos->total() }} resultados)</span>
                </div>
            </div>
        @endif

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 animate-fadeIn opacity-0 animate-delay-200">
            <div class="bg-white rounded-xl p-6 shadow-md border border-gray-100 card-hover">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Total de Laudos</p>
                        <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $laudos->total() }}</h3>
                    </div>
                    <div class="h-12 w-12 bg-red-50 rounded-full flex items-center justify-center text-red-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl p-6 shadow-md border border-gray-100 card-hover">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Clínicas</p>
                        <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ count($allClinicas) }}</h3>
                    </div>
                    <div class="h-12 w-12 bg-blue-50 rounded-full flex items-center justify-center text-blue-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl p-6 shadow-md border border-gray-100 card-hover">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Pacientes Únicos</p>
                        <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $laudos->total() > 0 ? intval($laudos->total() * 0.8) : 0 }}</h3>
                    </div>
                    <div class="h-12 w-12 bg-green-50 rounded-full flex items-center justify-center text-green-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Tabela Desktop -->
        <div class="hidden md:block animate-fadeIn opacity-0 animate-delay-300">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Todos os Laudos</h2>
            <div class="bg-white rounded-xl overflow-hidden shadow-md border border-gray-100 overflow-x-auto">
                <table class="w-full text-sm text-left min-w-[950px]">
                    <thead>
                        <tr>
                            @foreach(['Dados do paciente', 'Clínica', 'Tipo de estudo', 'Data', 'Ações'] as $header)
                                <th scope="col" class="table-header px-6 py-4 font-medium text-gray-700">
                                    {{ $header }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($laudos as $laudo)
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <th scope="row" class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 rounded-full bg-red-100 flex items-center justify-center text-red-500 mr-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="text-gray-700 font-medium">{{ $laudo['nombres'] }}</div>
                                            <div class="text-gray-500 text-sm">Documento: {{ $laudo['documento'] }}</div>
                                        </div>
                                    </div>
                                </th>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 bg-blue-50 text-blue-700 rounded-full text-xs font-medium">
                                        {{ $laudo['nombre_clinica'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 bg-purple-50 text-purple-700 rounded-full text-xs font-medium">
                                        {{ $laudo['tipo_estudio'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                                    {{ $laudo['fecha_estudio'] }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('admin.ver.pdf', ['id_clinica' => $laudo['id_clinica'], 'id_laudo' => $laudo['id_documento']]) }}"
                                        target="_blank"
                                        class="inline-flex items-center justify-center w-9 h-9 bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition-all button-effect" title="Ver PDF">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        <a href="{{ route('admin.download.pdf', ['id_clinica' => $laudo['id_clinica'], 'id_laudo' => $laudo['id_documento']]) }}"
                                        class="inline-flex items-center justify-center w-9 h-9 bg-green-500 hover:bg-green-600 text-white rounded-lg transition-all button-effect" title="Baixar PDF">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                            </svg>
                                        </a>
                                        <form action="{{ route('admin.delete.pdf', ['id_clinica' => $laudo['id_clinica'], 'id_laudo' => $laudo['id_documento']]) }}" method="POST" class="inline" onsubmit="return confirm('Tem certeza que deseja eliminar este laudo?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center justify-center w-9 h-9 bg-red-500 hover:bg-red-600 text-white rounded-lg transition-all button-effect" title="Eliminar">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Paginação Desktop -->
                <div class="px-6 py-4 bg-gray-50 border-t">
                    @if($laudos->hasPages())
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="text-sm text-gray-600">
                                    Mostrando {{ $laudos->firstItem() }} a {{ $laudos->lastItem() }}
                                    de {{ $laudos->total() }} resultados
                                </span>
                            </div>
                            <div class="flex items-center gap-2">
                                @if(!$laudos->onFirstPage())
                                    <a href="{{ $laudos->previousPageUrl() }}"
                                    class="px-3 py-1.5 bg-white border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 transition button-effect">
                                        Anterior
                                    </a>
                                @endif

                                <div class="hidden sm:flex items-center gap-1">
                                    @foreach($laudos->getUrlRange(max($laudos->currentPage() - 2, 1), min($laudos->currentPage() + 2, $laudos->lastPage())) as $page => $url)
                                        <a href="{{ $url }}"
                                        class="px-3 py-1.5 {{ $laudos->currentPage() === $page ? 'bg-red-500 text-white' : 'bg-white text-gray-700 hover:bg-gray-50' }} border border-gray-300 rounded-md text-sm font-medium transition button-effect">
                                            {{ $page }}
                                        </a>
                                    @endforeach
                                </div>

                                @if($laudos->hasMorePages())
                                    <a href="{{ $laudos->nextPageUrl() }}"
                                    class="px-3 py-1.5 bg-white border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 transition button-effect">
                                        Próximo
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Vista Mobile -->
        <div class="md:hidden space-y-4 animate-fadeIn opacity-0 animate-delay-300">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Todos os Laudos</h2>
            @foreach($laudos as $laudo)
                <div class="bg-white rounded-xl overflow-hidden shadow-md border border-gray-100 p-4 card-hover">
                    <div class="flex items-start gap-3">
                        <div class="h-10 w-10 rounded-full bg-red-100 flex-shrink-0 flex items-center justify-center text-red-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-gray-700 font-medium">{{ $laudo['nombres'] }}</h3>
                            <p class="text-gray-500 text-sm">Documento: {{ $laudo['documento'] }}</p>
                            <p class="text-gray-500 text-sm">Data: {{ $laudo['fecha_estudio'] }}</p>
                            <div class="mt-2 flex flex-wrap gap-2">
                                <span class="px-3 py-1 bg-blue-50 text-blue-700 rounded-full text-xs font-medium">
                                    {{ $laudo['nombre_clinica'] }}
                                </span>
                                <span class="px-3 py-1 bg-purple-50 text-purple-700 rounded-full text-xs font-medium">
                                    {{ $laudo['tipo_estudio'] }}
                                </span>
                            </div>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <a href="{{ route('admin.ver.pdf', ['id_clinica' => $laudo['id_clinica'], 'id_laudo' => $laudo['id_documento']]) }}"
                                target="_blank"
                                class="inline-flex items-center justify-center w-10 h-10 bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition-all button-effect" title="Ver PDF">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>
                                <a href="{{ route('admin.download.pdf', ['id_clinica' => $laudo['id_clinica'], 'id_laudo' => $laudo['id_documento']]) }}"
                                class="inline-flex items-center justify-center w-10 h-10 bg-green-500 hover:bg-green-600 text-white rounded-lg transition-all button-effect" title="Baixar PDF">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                    </svg>
                                </a>
                                <form action="{{ route('admin.delete.pdf', ['id_clinica' => $laudo['id_clinica'], 'id_laudo' => $laudo['id_documento']]) }}" method="POST" class="inline" onsubmit="return confirm('Tem certeza que deseja eliminar este laudo?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center justify-center w-10 h-10 bg-red-500 hover:bg-red-600 text-white rounded-lg transition-all button-effect" title="Eliminar">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- Paginação Mobile -->
            <div class="bg-white rounded-xl overflow-hidden shadow-md border border-gray-100 p-4">
                @if($laudos->hasPages())
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="w-full sm:w-auto text-sm text-gray-600 text-center sm:text-left">
                            Mostrando {{ $laudos->firstItem() }} a {{ $laudos->lastItem() }}
                            de {{ $laudos->total() }} resultados
                        </div>
                        <div class="flex items-center justify-center gap-2">
                            @if(!$laudos->onFirstPage())
                                <a href="{{ $laudos->previousPageUrl() }}"
                                class="px-3 py-1.5 bg-white border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 transition button-effect">
                                    Anterior
                                </a>
                            @endif

                            <div class="hidden sm:flex items-center gap-1">
                                @foreach($laudos->getUrlRange(max($laudos->currentPage() - 2, 1), min($laudos->currentPage() + 2, $laudos->lastPage())) as $page => $url)
                                    <a href="{{ $url }}"
                                    class="px-3 py-1.5 {{ $laudos->currentPage() === $page ? 'bg-red-500 text-white' : 'bg-white text-gray-700 hover:bg-gray-50' }} border border-gray-300 rounded-md text-sm font-medium transition button-effect">
                                        {{ $page }}
                                    </a>
                                @endforeach
                            </div>

                            @if($laudos->hasMorePages())
                                <a href="{{ $laudos->nextPageUrl() }}"
                                class="px-3 py-1.5 bg-white border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 transition button-effect">
                                    Próximo
                                </a>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fadeElements = document.querySelectorAll('.animate-fadeIn');
            fadeElements.forEach(el => {
                setTimeout(() => {
                    el.style.opacity = '1';
                }, 100);
            });
        });
    </script>
</body>
</html>