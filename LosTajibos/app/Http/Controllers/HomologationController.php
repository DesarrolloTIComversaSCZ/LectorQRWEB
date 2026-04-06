<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\Homologations\HomologationService;
use App\Helpers\Responses\TransactionResponse;

class HomologationController extends Controller
{
    protected $homologationService;

    public function __construct(HomologationService $homologationService)
    {
        $this->homologationService = $homologationService;
    }
    public function index()
    {
        try {
            session(['view' => 'homologations']);
            return view('homologations.index', [
                'homologations' => (new HomologationService)->getHomologations()
            ]);
        } catch (\Exception $e) {
            return TransactionResponse::ERROR($e->getMessage(), $e);
        }
    }
    /**
     * Muestra la vista para crear una nueva homologación.
     */
    public function create()
    {
        session(['view' => 'homologations']);
        return view('homologations.create');
    }

    /**
     * Guarda una nueva homologación en la base de datos.
     */
    public function store(Request $request)
    {

        try {
            // Validación de los datos obligatorios
            $validated = $request->validate([
                'provider_sku' => 'required|string',
                'provider_name' => "nullable|string",
                'provider_nit' => 'required|string',
                'sap_sku' => 'required|string',
                'provider_description' => 'nullable|string',
            ]);

            return $this->homologationService->storeHomologation($validated);
        } catch (\Exception $e) {
            return TransactionResponse::ERROR("Oops! Algo salió mal.", $e);
        }
    }

    /**
     * Muestra la vista de edición de una homologación.
     */
    public function edit($id)
    {
        try {
            session(['view' => 'homologations']);
            $product = (object)$this->homologationService->getHomologationById($id);
            if (!$product) {
                return redirect()->back()->with('error', 'Homologación no encontrada.');
            }
            return view('homologations.create', compact('product'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al obtener homologación: ' . $e->getMessage());
        }
    }

    /**
     * Actualiza una homologación existente.
     */
    public function update(Request $request)
    {
        try {
            // Validar entrada
            $validated = $request->validate([
                'id' => "required",
                'provider_sku' => 'required|string',
                'provider_nit' => 'required|string',
                "provider_name" => "nullable|string",
                'sap_sku' => 'required|string',
                'provider_description' => 'nullable|string',
            ]);
            return $this->homologationService->updateHomologation($validated,  $request->id);
        } catch (\Exception $e) {
            return TransactionResponse::ERROR("Oops! Algo salió mal.", $e);
        }
    }

    /**
     * Elimina una homologación.
     */
    public function delete(Request $request)
    {
        try {
            return $this->homologationService->deleteHomologation($request->id);
        } catch (\Exception $e) {
            return TransactionResponse::ERROR("Oops! Algo salió mal.", $e);
        }
    }
}