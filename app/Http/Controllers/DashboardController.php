<?php

namespace App\Http\Controllers;

use App\Services\FirebaseService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    private $firebaseService;
    private const PER_PAGE = 20; // Número de items por página

    public function __construct(FirebaseService $firebaseService)
    {
        $this->firebaseService = $firebaseService;
    }

    private function normalizeString($string)
    {
        if (empty($string)) return '';
        $string = mb_strtolower($string, 'UTF-8');
        $string = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $string);
        $string = preg_replace('/[^a-z0-9\s]/', '', $string);
        return trim($string);
    }

    public function index(Request $request)
    {
        if (session('id_clinica') == "") {
            return redirect()->route('login.show')->with('message', 'Sessão fechada por inatividade');
        }

        $searchTerm = $request->input('search', '');
        $id_clinica = session('id_clinica');
        $currentPage = $request->get('page', 1);

        // Obtener nombre de la clínica
        $clinica = $this->firebaseService->getClinicaById($id_clinica);
        $nombre_clinica = $clinica['nombre'] ?? '';
        session([
            'nombre_clinica' => $nombre_clinica
        ]);

        // Obtener todos los laudos
        $allLaudos = $this->firebaseService->getLaudos($id_clinica);

        // Convertir a Collection para usar métodos de Laravel
        $laudosCollection = collect($allLaudos);

        // Filtrar laudos si hay término de búsqueda
        if (!empty($searchTerm)) {
            $normalizedSearch = $this->normalizeString($searchTerm);
            $laudosCollection = $laudosCollection->filter(function ($laudo) use ($normalizedSearch) {
                $normalizedNombre = $this->normalizeString($laudo['nombres'] ?? '');
                $normalizedDocumento = $this->normalizeString($laudo['documento'] ?? '');
                return
                    stripos($normalizedDocumento, $normalizedSearch) !== false ||
                    stripos($normalizedNombre, $normalizedSearch) !== false;
            });
        }

        // Ordenar los laudos por fecha de estudio (asumiendo que existe el campo)
        $laudosCollection = $laudosCollection->sortBy('fecha_estudio');

        // Crear paginador manual
        $total = $laudosCollection->count();
        $start = ($currentPage - 1) * self::PER_PAGE;

        // Obtener solo los items de la página actual
        $laudosForCurrentPage = $laudosCollection->slice($start, self::PER_PAGE)->values();

        // Crear instancia de LengthAwarePaginator
        $laudos = new LengthAwarePaginator(
            $laudosForCurrentPage,
            $total,
            self::PER_PAGE,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query()
            ]
        );

        return view('dashboard', compact('laudos', 'id_clinica'));
    }

    public function verPDF($id_clinica, $id_laudo)
    {
        // Obtener nombre de la clínica
        $clinica = $this->firebaseService->getClinicaById($id_clinica);
        $nombre_clinica = $clinica['nombre'] ?? '';

        // Generar URL del PDF en Firebase Storage
        $pdfUrl = $this->firebaseService->getPDFUrl($nombre_clinica, $id_laudo);
        return view('ver_pdf', compact('pdfUrl'));
    }

    /**
     * Descarga directamente un PDF sin visualización previa
     *
     * @param string $id_clinica ID de la clínica
     * @param string $id_laudo ID del laudo a descargar
     * @return \Illuminate\Http\Response
     */
    public function downloadPDF($id_clinica, $id_laudo)
    {
        // Obtener nombre de la clínica
        $clinica = $this->firebaseService->getClinicaById($id_clinica);
        $nombre_clinica = $clinica['nombre'] ?? '';

        // Generar URL del PDF en Firebase Storage
        $pdfUrl = $this->firebaseService->getPDFUrl($nombre_clinica, $id_laudo);
        
        // Obtener el contenido del PDF
        $pdfContent = file_get_contents($pdfUrl);
        
        // Generar respuesta para descarga directa
        return response($pdfContent)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="laudo-'.$id_laudo.'.pdf"');
    }

    /**
     * Helper method to create paginator for arrays or collections
     *
     * @param Collection|array $items
     * @param int $perPage
     * @param int|null $page
     * @param array $options
     * @return LengthAwarePaginator
     */
    private function paginate($items, $perPage = self::PER_PAGE, $page = null, $options = [])
    {
        $page = $page ?: (request()->get('page', 1));

        $items = $items instanceof Collection ? $items : Collection::make($items);

        return new LengthAwarePaginator(
            $items->forPage($page, $perPage),
            $items->count(),
            $perPage,
            $page,
            $options
        );
    }

    public function showProfile()
    {
        if (session('id_clinica') == "") {
            return redirect()->route('login.show')->with('message', 'Sessão fechada por inatividade');
        }

        $userId = session('user_id');
        $user = $this->firebaseService->getUsuarioById($userId);

        if (!$user) {
            return redirect()->route('dashboard')->with('error', 'Usuário não encontrado');
        }

        return view('perfil', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        if (session('id_clinica') == "") {
            return redirect()->route('login.show')->with('message', 'Sessão fechada por inatividade');
        }

        $userId = session('user_id');
        $user = $this->firebaseService->getUsuarioById($userId);

        if (!$user) {
            return redirect()->route('dashboard')->with('error', 'Usuário não encontrado');
        }

        $data = $request->validate([
            'NOMBRES' => 'required|string',
            'APELLIDOS' => 'required|string',
            'USUARIO' => 'required|string',
            'current_password' => 'required|string',
            'PASSWORD' => 'nullable|string|min:6|confirmed',
        ]);

        if (!\Illuminate\Support\Facades\Hash::check($data['current_password'], $user['PASSWORD'])) {
            return back()->with('error', 'Senha atual incorreta');
        }

        $allUsers = $this->firebaseService->getAllUsuarios();
        foreach ($allUsers as $existingUser) {
            if ($existingUser['USUARIO'] === $data['USUARIO'] && $existingUser['id'] !== $userId) {
                return back()->with('error', 'Nome de usuário já está em uso');
            }
        }

        $updateData = [
            'NOMBRES' => $data['NOMBRES'],
            'APELLIDOS' => $data['APELLIDOS'],
            'USUARIO' => $data['USUARIO'],
            'ID_CLINICA' => $user['ID_CLINICA'],
        ];

        if (!empty($data['PASSWORD'])) {
            $updateData['PASSWORD'] = $data['PASSWORD'];
        }

        $result = $this->firebaseService->updateUsuario($userId, $updateData);

        if ($result) {
            session([
                'nombres' => $data['NOMBRES'],
                'apellidos' => $data['APELLIDOS'],
                'usuario' => $data['USUARIO'],
            ]);

            return redirect()->route('perfil')->with('success', 'Perfil atualizado com sucesso');
        }

        return back()->with('error', 'Erro ao atualizar perfil');
    }
}
