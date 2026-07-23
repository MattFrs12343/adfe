<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuário</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Poppins', sans-serif; background-color: #f0f4f8; }
        .header-gradient { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); }
        .button-effect { transition: all 0.3s ease; }
        .button-effect:hover { transform: translateY(-2px); }
        .form-input:focus { box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.2); }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fadeIn { animation: fadeIn 0.6s ease forwards; }
    </style>
</head>
<body class="min-h-screen bg-gray-50">
    <div class="header-gradient text-white p-6 shadow-lg animate-fadeIn opacity-0">
        <div class="container mx-auto max-w-3xl">
            <h1 class="text-2xl font-bold">Editar Usuário</h1>
            <p class="text-red-100 text-sm">Atualize os dados do usuário</p>
        </div>
    </div>

    <div class="container mx-auto max-w-3xl px-4 py-8 animate-fadeIn opacity-0">
        <div class="bg-white rounded-xl p-8 shadow-md border border-gray-100">
            <form action="{{ route('admin.usuarios.update', $usuario['id']) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg">{{ $errors->first() }}</div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nomes</label>
                        <input type="text" name="NOMBRES" required class="form-input w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:border-red-500 focus:outline-none transition-all" value="{{ old('NOMBRES', $usuario['NOMBRES'] ?? '') }}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Apelidos</label>
                        <input type="text" name="APELLIDOS" required class="form-input w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:border-red-500 focus:outline-none transition-all" value="{{ old('APELLIDOS', $usuario['APELLIDOS'] ?? '') }}">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Usuário</label>
                        <input type="text" name="USUARIO" required class="form-input w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:border-red-500 focus:outline-none transition-all" value="{{ old('USUARIO', $usuario['USUARIO'] ?? '') }}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nova Senha <span class="text-gray-400 text-xs">(deixe em branco para manter)</span></label>
                        <input type="password" name="PASSWORD" minlength="6" class="form-input w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:border-red-500 focus:outline-none transition-all">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Confirmar Nova Senha</label>
                    <input type="password" name="PASSWORD_confirmation" minlength="6" class="form-input w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:border-red-500 focus:outline-none transition-all">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Clínica</label>
                    <select name="ID_CLINICA" required class="form-input w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:border-red-500 focus:outline-none transition-all">
                        <option value="">Selecione uma clínica</option>
                        @foreach($clinicas as $clinica)
                            <option value="{{ $clinica['id'] }}" {{ (old('ID_CLINICA', $usuario['ID_CLINICA'] ?? '') == $clinica['id']) ? 'selected' : '' }}>{{ $clinica['nombre'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <a href="{{ route('admin.usuarios.index') }}" class="px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-xl text-sm font-medium transition-all button-effect">Cancelar</a>
                    <button type="submit" class="px-6 py-3 bg-red-500 hover:bg-red-600 text-white rounded-xl text-sm font-medium transition-all button-effect">Atualizar Usuário</button>
                </div>
            </form>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.animate-fadeIn').forEach(el => { el.style.opacity = '1'; });
        });
    </script>
</body>
</html>