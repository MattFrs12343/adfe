<?php

namespace App\Http\Controllers;

use App\Services\FirebaseService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class AdminDashboardController extends Controller
{
    private $firebaseService;
    private const PER_PAGE = 20;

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

    private function normalizeDate($dateString)
    {
        if (empty($dateString)) return null;

        $dateString = trim($dateString);

        // Intentar formatos comunes: Y-m-d, d/m/Y, d-m-Y, Y/m/d
        $formats = ['Y-m-d', 'd/m/Y', 'd-m-Y', 'Y/m/d', 'Y-m-d H:i:s', 'd/m/Y H:i:s'];

        foreach ($formats as $format) {
            $date = \DateTime::createFromFormat($format, $dateString);
            if ($date && $date->format($format) === $dateString) {
                return $date->format('Y-m-d');
            }
        }

        // Fallback a strtotime para timestamps ISO 8601 y otros formatos
        $timestamp = strtotime($dateString);
        if ($timestamp !== false) {
            return date('Y-m-d', $timestamp);
        }

        // Si nada funciona, intentar extraer fecha con regex (YYYY-MM-DD o DD/MM/YYYY)
        if (preg_match('/(\d{4})-(\d{2})-(\d{2})/', $dateString, $matches)) {
            return $matches[1] . '-' . $matches[2] . '-' . $matches[3];
        }
        if (preg_match('/(\d{2})\/(\d{2})\/(\d{4})/', $dateString, $matches)) {
            return $matches[3] . '-' . $matches[2] . '-' . $matches[1];
        }

        return null;
    }

    public function index(Request $request)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login.show')->with('message', 'Sessão fechada por inatividade');
        }

        $searchTerm = $request->input('search', '');
        $clinicaFilter = $request->input('clinica', '');
        $fechaDesde = $request->input('fecha_desde', '');
        $fechaHasta = $request->input('fecha_hasta', '');
        $currentPage = $request->get('page', 1);

        $allLaudos = $this->firebaseService->getAllLaudos();
        $allClinicas = $this->firebaseService->getAllClinicas();

        $laudosCollection = collect($allLaudos);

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

        if (!empty($clinicaFilter)) {
            $laudosCollection = $laudosCollection->filter(function ($laudo) use ($clinicaFilter) {
                return $laudo['id_clinica'] === $clinicaFilter;
            });
        }

        $normalizedFechaDesde = $this->normalizeDate($fechaDesde);
        $normalizedFechaHasta = $this->normalizeDate($fechaHasta);

        if ($normalizedFechaDesde) {
            $laudosCollection = $laudosCollection->filter(function ($laudo) use ($normalizedFechaDesde) {
                $laudoDate = $this->normalizeDate($laudo['fecha_estudio'] ?? '');
                return $laudoDate && $laudoDate >= $normalizedFechaDesde;
            });
        }

        if ($normalizedFechaHasta) {
            $laudosCollection = $laudosCollection->filter(function ($laudo) use ($normalizedFechaHasta) {
                $laudoDate = $this->normalizeDate($laudo['fecha_estudio'] ?? '');
                return $laudoDate && $laudoDate <= $normalizedFechaHasta;
            });
        }

        $laudosCollection = $laudosCollection->sortBy('fecha_estudio');

        $total = $laudosCollection->count();
        $start = ($currentPage - 1) * self::PER_PAGE;
        $laudosForCurrentPage = $laudosCollection->slice($start, self::PER_PAGE)->values();

        $laudos = new LengthAwarePaginator(
            $laudosForCurrentPage,
            $total,
            self::PER_PAGE,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->except('page')
            ]
        );

        $activeFilters = [];
        if (!empty($searchTerm)) $activeFilters['search'] = $searchTerm;
        if (!empty($clinicaFilter)) $activeFilters['clinica'] = $clinicaFilter;
        if (!empty($fechaDesde)) $activeFilters['fecha_desde'] = $fechaDesde;
        if (!empty($fechaHasta)) $activeFilters['fecha_hasta'] = $fechaHasta;

        return view('admin_dashboard', compact('laudos', 'allClinicas', 'activeFilters'));
    }

    public function verPDF($id_clinica, $id_laudo)
    {
        $clinica = $this->firebaseService->getClinicaById($id_clinica);
        $nombre_clinica = $clinica['nombre'] ?? '';

        $pdfUrl = $this->firebaseService->getPDFUrl($nombre_clinica, $id_laudo);
        return view('ver_pdf', compact('pdfUrl'));
    }

    public function downloadPDF($id_clinica, $id_laudo)
    {
        $clinica = $this->firebaseService->getClinicaById($id_clinica);
        $nombre_clinica = $clinica['nombre'] ?? '';

        $pdfUrl = $this->firebaseService->getPDFUrl($nombre_clinica, $id_laudo);

        $pdfContent = file_get_contents($pdfUrl);

        return response($pdfContent)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="laudo-' . $id_laudo . '.pdf"');
    }

    public function deleteLaudo(Request $request, $id_clinica, $id_laudo)
    {
        $result = $this->firebaseService->deleteLaudo($id_clinica, $id_laudo);

        if ($result) {
            return redirect()->back()->with('success', 'Laudo eliminado com sucesso');
        }

        return redirect()->back()->with('error', 'Erro ao eliminar laudo');
    }
}