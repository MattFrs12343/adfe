<?php

namespace App\Http\Controllers;

use App\Services\FirebaseService;
use Illuminate\Http\Request;

class ClinicaManagementController extends Controller
{
    private $firebaseService;

    public function __construct(FirebaseService $firebaseService)
    {
        $this->firebaseService = $firebaseService;
    }

    private function checkAdmin()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login.show')->with('message', 'Sessão fechada por inatividade');
        }
        return null;
    }

    public function index()
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;

        $clinicas = $this->firebaseService->getAllClinicas();
        return view('admin.clinicas.index', compact('clinicas'));
    }

    public function create()
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;

        return view('admin.clinicas.create');
    }

    public function store(Request $request)
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;

        $data = $request->validate([
            'NOMBRE' => 'required|string',
        ]);

        $result = $this->firebaseService->createClinica($data);

        if ($result) {
            return redirect()->route('admin.clinicas.index')->with('success', 'Clínica criada com sucesso');
        }

        return back()->with('error', 'Erro ao criar clínica');
    }

    public function edit($id)
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;

        $clinica = $this->firebaseService->getClinicaById($id);
        return view('admin.clinicas.edit', compact('clinica'));
    }

    public function update(Request $request, $id)
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;

        $data = $request->validate([
            'NOMBRE' => 'required|string',
        ]);

        $result = $this->firebaseService->updateClinica($id, $data);

        if ($result) {
            return redirect()->route('admin.clinicas.index')->with('success', 'Clínica atualizada com sucesso');
        }

        return back()->with('error', 'Erro ao atualizar clínica');
    }

    public function destroy($id)
    {
        $redirect = $this->checkAdmin();
        if ($redirect) return $redirect;

        $result = $this->firebaseService->deleteClinica($id);

        if ($result) {
            return redirect()->route('admin.clinicas.index')->with('success', 'Clínica eliminada com sucesso');
        }

        return redirect()->route('admin.clinicas.index')->with('error', 'Erro ao eliminar clínica');
    }
}