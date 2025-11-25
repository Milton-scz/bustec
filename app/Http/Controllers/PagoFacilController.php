<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
class PagoFacilController extends Controller
{
    /**
     * Generar QR MasterQR con datos estáticos
     */
   public function generarCobro(Request $request)
    {
        try {
            // ============================
            // 1️⃣ LOGIN para obtener el token
            // ============================
            $client = new Client();

            $headersLogin = [
                'tcTokenService' => '51247fae280c20410824977b0781453df59fad5b23bf2a0d14e884482f91e09078dbe5966e0b970ba696ec4caf9aa5661802935f86717c481f1670e63f35d504a62547a9de71bfc76be2c2ae01039ebcb0f74a96f0f1f56542c8b51ef7a2a6da9ea16f23e52ecc4485b69640297a5ec6a701498d2f0e1b4e7f4b7803bf5c2eba',
                'tcTokenSecret'  => '0C351C6679844041AA31AF9C',
                'Accept'         => 'application/json',
            ];

            $responseLogin = $client->post('https://masterqr.pagofacil.com.bo/api/services/v2/login', [
                'headers' => $headersLogin
            ]);

            $loginData = json_decode($responseLogin->getBody()->getContents(), true);

            Log::info('🔍 Respuesta de login PagoFácil:', $loginData);

            $bearerToken = $loginData['values']['accessToken'] ?? null;

            if (!$bearerToken) {
                throw new \Exception('Error al obtener token de PagoFácil MasterQR');
            }

            Log::info('✅ Token obtenido correctamente', ['token' => $bearerToken]);

            // ============================
            // 2️⃣ PREPARAR DATOS ESTÁTICOS PARA GENERAR EL QR
            // ============================
            $headersQR = [
                'Content-Type'  => 'application/json',
                'Authorization' => 'Bearer ' . $bearerToken,
            ];
 $paymentNumber = "PAGO" . rand(1000, 9999);
            $bodyQR = [
               "paymentMethod" => 4,
                "clientName"    => $request->tcRazonSocial ?? 'Cliente',
                "documentType"  => 1,
                "documentId"    => $request->tcCiNit ?? "123456",
                "phoneNumber"   => $request->tnTelefono ?? "75540850",
                "email"         => $request->tcCorreo ?? "correo@ejemplo.com",
                "paymentNumber" => $paymentNumber,
                "amount"        => (float)($request->tnMonto ?? 0.1),
                "currency"      => 2,
               "clientCode" => strval($request->pago_id ?? "123456"),

                "callbackUrl"   => "https://mi-dominio.com/callback",
                "orderDetail"   => [
                    [
                        "serial"   => 1,
                        "product"  => "Cobro QR " . ($request->tcRazonSocial ?? 'Cliente'),
                        "quantity" => 1,
                        "price"    => (float)($request->tnMonto ?? 0.1),
                        "discount" => 0,
                        "total"    => (float)($request->tnMonto ?? 0.1),
                    ]
                ]
            ];

            Log::info('📦 Datos enviados a generate-qr:', $bodyQR);

            $responseQR = $client->post('https://masterqr.pagofacil.com.bo/api/services/v2/generate-qr', [
                'headers' => $headersQR,
                'json'    => $bodyQR,
            ]);

            $dataQR = json_decode($responseQR->getBody()->getContents(), true);

            Log::info('🔍 Respuesta generate-qr:', $dataQR);

          $qrBase64 = $dataQR['values']['qrBase64'] ?? null;
          $transactionId = $dataQR['values']['transactionId'] ?? null;

                if (!$qrBase64) {
                    throw new \Exception('No se pudo generar el QR: ' . ($dataQR['message'] ?? 'Sin mensaje'));
                }

                return response()->json([
                    'qrImage'       => "data:image/png;base64," . $qrBase64,
                    'transactionId' => $transactionId,
                    'status'        => 'success',
                ]);


        } catch (\Throwable $th) {
            Log::error('❌ Error en generarCobro MasterQR:', [
                'mensaje' => $th->getMessage(),
                'linea'   => $th->getLine()
            ]);

            return response()->json([
                'status'  => 'error',
                'message' => $th->getMessage()
            ], 500);
        }
    }

      public function consultar(Request $request)
    {

        try {

            $client = new Client();

            // ============================
            // 1️⃣ LOGIN para obtener token
            // ============================
            $headersLogin = [
                'tcTokenService' => '51247fae280c20410824977b0781453df59fad5b23bf2a0d14e884482f91e09078dbe5966e0b970ba696ec4caf9aa5661802935f86717c481f1670e63f35d504a62547a9de71bfc76be2c2ae01039ebcb0f74a96f0f1f56542c8b51ef7a2a6da9ea16f23e52ecc4485b69640297a5ec6a701498d2f0e1b4e7f4b7803bf5c2eba',
                'tcTokenSecret'  => '0C351C6679844041AA31AF9C',
                'Accept'         => 'application/json',
            ];

            $responseLogin = $client->post('https://masterqr.pagofacil.com.bo/api/services/v2/login', [
                'headers' => $headersLogin
            ]);

            $loginData = json_decode($responseLogin->getBody()->getContents(), true);
            $bearerToken = $loginData['values']['accessToken'] ?? null;

            if (!$bearerToken) {
                throw new \Exception('Error al obtener token de PagoFácil MasterQR');
            }

            // ============================
            // 2️⃣ CONSULTAR TRANSACCIÓN
            // ============================
            $headersQuery = [
                'Content-Type'  => 'application/json',
                'Authorization' => 'Bearer ' . $bearerToken,
            ];
 Log::info('🔍 id de transaccion:', ['transactionId' => $request->nroTransaccion]);

            $bodyQuery = [
                'pagofacilTransactionId' => $request->nroTransaccion,
            ];

            $responseQuery = $client->post('https://masterqr.pagofacil.com.bo/api/services/v2/query-transaction', [
                'headers' => $headersQuery,
                'json'    => $bodyQuery,
            ]);

            $dataQuery = json_decode($responseQuery->getBody()->getContents(), true);

            $estado = $dataQuery['values']['paymentStatusDescription'] ?? 'Desconocido';
            $metodoPago = $dataQuery['values']['paymentMethodId'] ?? 'Desconocido';
            if ($estado == "En Proceso") {
                Log::info('✅ Estado de la transacción:', ['estado' => $estado]);
$pago = Pago::find($dataQuery['values']['clientCompanyCode'] ?? null);
                if ($pago) {
                    $pago->estado = 2; // Marcamos como pagado
                    $pago->metodopago = $metodoPago;
                    $pago->save();
                    Log::info('✅ Pago marcado como pagado en la base de datos', ['pago_id' => $pago->id]);
                    // Obtenemos la venta asociada al pago
                    $venta = $pago->venta;

                    if ($venta) {
                        // Contar los pagos pendientes de esta venta
                        $pagosPendientes = $venta->pagos()->where('estado', 0)->count();

                        if ($pagosPendientes === 0) {
                            // Todos los pagos están pagados, marcamos la venta como pagada
                            $venta->estado = 2; // 2 = Pagada
                            $venta->save();

                            Log::info('✅ Venta marcada como pagada en la base de datos', ['venta_id' => $venta->id]);
                        } else {
                            Log::info('ℹ️ La venta aún tiene pagos pendientes', [
                                'venta_id' => $venta->id,
                                'pagos_pendientes' => $pagosPendientes
                            ]);
                        }
                    } else {
                        Log::warning('⚠️ No se encontró la venta asociada al pago', ['pago_id' => $pago->id]);
                    }


                } else {
                    Log::warning('⚠️ No se encontró el pago con ID proporcionado', ['pago_id' => $request->pago_id]);
                }

            } else {
                Log::warning('⚠️ No se pudo obtener el estado de la transacción');
            }

            return response()->json([
                'status' => 'success',
                'data'   => $dataQuery
            ]);

        } catch (\Throwable $th) {
            Log::error('❌ Error en consultarTransaccion MasterQR:', [
                'mensaje' => $th->getMessage(),
                'linea'   => $th->getLine()
            ]);

            return response()->json([
                'status'  => 'error',
                'message' => $th->getMessage()
            ], 500);
        }
    }
}
