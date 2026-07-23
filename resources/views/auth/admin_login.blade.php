<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrador</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fa;
            overflow-x: hidden;
        }

        .blur-effect {
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        .login-container {
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .login-image {
            background-image: url('https://images.unsplash.com/photo-1576091160550-2173dba999ef?q=80&w=2940');
            background-size: cover;
            background-position: center;
        }

        .form-input:focus {
            transition: all 0.3s ease;
            transform: translateY(-2px);
        }

        .login-button {
            transition: all 0.3s ease;
        }

        .login-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 124, 255, 0.2);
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

        .delay-100 {
            animation-delay: 0.1s;
        }

        .delay-200 {
            animation-delay: 0.2s;
        }

        .delay-300 {
            animation-delay: 0.3s;
        }

        .admin-badge {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        }

        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .loading-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 4px solid #fee2e2;
            border-top-color: #ef4444;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .btn-loading {
            opacity: 0.7;
            cursor: not-allowed !important;
            transform: none !important;
        }

        .btn-loading:hover {
            transform: none !important;
            box-shadow: none !important;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="login-container w-full max-w-5xl bg-white rounded-2xl flex overflow-hidden">
        <div class="login-image hidden md:block md:w-1/2 relative">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-500/40 to-indigo-600/40"></div>
            <div class="absolute bottom-0 left-0 right-0 p-10 blur-effect bg-white/10 rounded-tr-3xl">
                <h2 class="text-white text-3xl font-bold mb-2">Painel Administrativo</h2>
                <p class="text-white/80">Gerencie todos os laudos de forma centralizada</p>
            </div>
        </div>

        <div class="w-full md:w-1/2 p-8 md:p-12">
            <div class="animate-fadeIn opacity-0">
                <div class="flex justify-center mb-8">
                    <div class="h-14 w-14 rounded-full admin-badge flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                </div>
                <div class="text-center mb-8">
                    <h2 class="text-3xl font-bold text-gray-800">Área Administrativa</h2>
                    <p class="text-gray-500 mt-2">Faça login para continuar</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.login') }}" class="space-y-6">
                @csrf

                @if (session('message'))
                    <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg animate-fadeIn opacity-0">
                        {{ session('message') }}
                    </div>
                @endif

                <div class="animate-fadeIn opacity-0 delay-100">
                    <label class="block text-gray-700 text-sm font-medium mb-2">Usuário</label>
                    <input
                        type="text"
                        name="username"
                        class="form-input w-full px-4 py-3.5 rounded-xl bg-gray-50 border border-gray-200 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 transition duration-300"
                        required
                        autocomplete="username"
                    >
                </div>

                <div class="animate-fadeIn opacity-0 delay-200">
                    <label class="block text-gray-700 text-sm font-medium mb-2">Senha</label>
                    <input
                        type="password"
                        name="password"
                        class="form-input w-full px-4 py-3.5 rounded-xl bg-gray-50 border border-gray-200 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 transition duration-300"
                        required
                        autocomplete="current-password"
                    >
                </div>

                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg animate-fadeIn opacity-0">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="animate-fadeIn opacity-0 delay-300">
                    <button
                        type="submit"
                        id="loginBtn"
                        class="login-button w-full bg-gradient-to-r from-red-500 to-red-600 text-white py-3.5 rounded-xl hover:from-red-600 hover:to-red-700 font-medium text-sm shadow-lg flex items-center justify-center gap-2"
                    >
                        <span id="btnText">Entrar como Administrador</span>
                        <svg id="btnSpinner" class="hidden w-5 h-5 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </button>
                </div>

                <div class="animate-fadeIn opacity-0 delay-300 text-center mt-6">
                    <a href="{{ route('login.show') }}" class="text-sm text-blue-500 hover:text-blue-600">
                        ← Voltar para login de usuário
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Overlay de carga -->
    <div id="loadingOverlay" class="loading-overlay">
        <div class="flex flex-col items-center gap-4">
            <div class="spinner"></div>
            <p class="text-gray-700 font-medium">Iniciando sessão...</p>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const loginBtn = document.getElementById('loginBtn');
            const btnText = document.getElementById('btnText');
            const btnSpinner = document.getElementById('btnSpinner');
            const loadingOverlay = document.getElementById('loadingOverlay');

            form.addEventListener('submit', function(e) {
                // Deshabilitar el botón
                loginBtn.disabled = true;
                loginBtn.classList.add('btn-loading');

                // Cambiar texto y mostrar spinner
                btnText.textContent = 'Iniciando sessão...';
                btnSpinner.classList.remove('hidden');

                // Mostrar overlay
                loadingOverlay.classList.add('active');
            });
        });
    </script>
</body>
</html>