<?php

namespace App\Http\Controllers;

use App\Mail\NuevaSolicitudCotizacion;
use App\Models\QuoteRequest;
use App\Services\DimensionesBridaService;
use App\Services\DimensionesOriginalesJuntaService;
use App\Services\SolicitudEspecialJuntaService;
use App\Services\HubspotLeadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class QuoteRequestController extends Controller
{
    /**
     * Guarda una solicitud de "COTIZA ESTA JUNTA" (punto 4 + punto 6 del plan JEX)
     * y avisa por correo al equipo comercial. No genera PDF: eso lo sigue haciendo
     * CotizacionController de forma independiente, como hasta ahora.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            // Configuración de la junta, ya elegida en pasos anteriores del flujo.
            'modelo' => 'required|string|in:1110,2210,111C,111E,1120,1130',
            'materiales' => 'nullable|string|max:100',
            'materiales2' => 'nullable|string|max:100',
            'refuerzo' => 'nullable|string|max:150',
            'tipos_arco' => 'nullable|string|max:100',
            'normativas_brida' => 'required|string|max:100',
            'fabricacion_especial' => 'nullable|boolean',
            'material_bridas' => 'nullable|string|max:100',
            'tipo_brida' => 'nullable|string|max:100',
            'temperatura_info' => 'nullable|string|max:100',
            'temperatura_info2' => 'nullable|string|max:100',
            'resultado' => 'nullable|string|max:2000',
            'encabezados_tabla' => 'nullable|string|max:2000',

            // Punto 6: información que hace falta para cotizar de verdad.
            'diametro_tuberia' => 'required|string|max:100',
            'largo_total' => 'required|string|max:100',
            'fluido_manejar' => 'required|string|max:150',
            'temperatura_manejar' => 'required|string|max:100',

            // Punto 4: datos comerciales.
            'nombre' => 'required|string|max:150',
            'empresa' => 'nullable|string|max:150',
            'correo' => 'required|email|max:150',
            'whatsapp' => 'required|string|max:30',
        ]);

        $modelo = (string) $datos['modelo'];
        $normativa = (string) $datos['normativas_brida'];
        if (!SolicitudEspecialJuntaService::normativaPermitida($normativa)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'normativas_brida' => 'La conexion solicitada no esta entre las opciones originales.',
            ]);
        }

        $especialSolicitada = $request->boolean('fabricacion_especial');
        $tieneCatalogoDeBrida = in_array($modelo, ['1110', '2210'], true);
        $dimensiones = explode(',', (string) ($datos['resultado'] ?? ''));

        if ($tieneCatalogoDeBrida) {
            $nps = trim((string) ($dimensiones[0] ?? ''));
            $original = DimensionesOriginalesJuntaService::buscar($modelo, $nps);
            if ($original === null) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'resultado' => 'La medida solicitada no existe en el catalogo del fabricante.',
                ]);
            }
            $dimensiones = $original;
        }

        $catalogada = DimensionesBridaService::combinacionDisponible(
            $dimensiones, $modelo, $normativa
        );

        if (!$especialSolicitada
            && (($tieneCatalogoDeBrida && !$catalogada)
                || DimensionesBridaService::normativaPendiente($normativa))) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'normativas_brida' => 'Debes confirmar la solicitud de fabricacion especial.',
            ]);
        }

        $datos['fabricacion_especial'] = SolicitudEspecialJuntaService::esEspecial(
            $modelo, $dimensiones, $normativa, $especialSolicitada
        );

        if ($tieneCatalogoDeBrida) {
            $datos['resultado'] = implode(',', $datos['fabricacion_especial']
                ? SolicitudEspecialJuntaService::sinGeometriaNormativa($dimensiones, $modelo)
                : DimensionesBridaService::aplicar($dimensiones, $modelo, $normativa)
            );
        }

        $quoteRequest = QuoteRequest::create($datos);

        $destinatarios = config('quotes.notify_emails', []);

        if (!empty($destinatarios)) {
            try {
                Mail::to($destinatarios)->send(new NuevaSolicitudCotizacion($quoteRequest));
            } catch (\Throwable $e) {
                // Si el correo falla (p. ej. SMTP no configurado todavía en el servidor),
                // la solicitud igual queda guardada en la base de datos y no rompemos
                // la experiencia del cliente que la está enviando.
                Log::warning('No se pudo enviar la notificación de nueva cotización: ' . $e->getMessage());
            }
        }

        // Registrar el lead en HubSpot (contacto + nota) para las campañas de mailing
        // semanales de seguimiento. Si HUBSPOT_ACCESS_TOKEN no está configurado, no hace nada.
        app(HubspotLeadService::class)->registrarSolicitud($quoteRequest);

        return response()->json([
            'ok' => true,
            'message' => '¡Gracias! Recibimos tu solicitud, un asesor de BSH te contactará muy pronto.',
        ]);
    }
}
