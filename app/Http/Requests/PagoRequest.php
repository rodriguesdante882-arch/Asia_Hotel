<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Valida importe, método, clave de solicitud y referencia cuando el cobro se hace por Yape. */
class PagoRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()->can('operar'); }

    public function rules(): array
    {
        return [
            'clave_solicitud' => 'required|uuid', 'monto' => 'required|numeric|decimal:0,2|gt:0|max:99999999.99',
            'metodo' => 'required|in:EFECTIVO,YAPE', 'referencia' => 'nullable|required_if:metodo,YAPE|string|max:60',
        ];
    }
}
