<?php

namespace App\Http\Controllers;

use App\Constants\ErrorMessagesConstant;
use App\Logging\Logger;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class Controller extends BaseController
{
    use Logger;

    public function error($status = 400, $errorMessage = ErrorMessagesConstant::SERVER_ERROR)
    {
        return response()->json([
            'message' => $errorMessage,
            'success' => false,
        ], $status);
    }

    public function jsonResponse($responseData, $status = 200, $options = JSON_NUMERIC_CHECK)
    {
        return response()->json($responseData, $status, [], $options);
    }

    public function successResponse($status = 200)
    {
        return $this->jsonResponse([
            'success' => true,
        ], $status);
    }

    protected function validateWithCaptcha(Request $request, $rules)
    {
        $secret = config('services.recaptcha.secret');
        $enabled = config('services.recaptcha.enabled');

        if (empty($secret) && $enabled) {
            $this->logDebug('Recaptcha: no secret configured — skipping verification');
        }

        if (!app()->environment('testing') && $enabled && !empty($secret)) {
            $token = $request->input('g-recaptcha-response') ?? $request->input('recaptcha');

            if (empty($token)) {
                $this->logDebug('Recaptcha: no token in request. Input keys: '.implode(',', array_keys($request->all())));
                throw ValidationException::withMessages([
                    'recaptcha' => ['The recaptcha field is required.'],
                ]);
            }

            $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $secret,
                'response' => $token,
                'remoteip' => $request->ip(),
            ]);

            $result = $response->json();
            $this->logDebug('Recaptcha: google response: '.json_encode($result));

            // reCAPTCHA v2 responses carry no "score" (v3 only) — check it only when present.
            if (!($result['success'] ?? false) || (isset($result['score']) && $result['score'] < 0.5)) {
                throw ValidationException::withMessages([
                    'recaptcha' => ['Recaptcha verification failed.'],
                ]);
            }
        }

        return $request->validate($rules);
    }
}
