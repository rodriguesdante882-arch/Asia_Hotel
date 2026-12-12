<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Valida los datos de la reserva antes de que el controlador llame al servicio. */
class ReservaRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()->can('operar'); }

    public function rules(): array
    {
        $comunes = [
            'habitacion_id' => 'required|integer|exists:habitaciones,id',
            'entrada' => 'required|date_format:Y-m-d|after_or_equal:today',
            'salida' => 'required|date_format:Y-m-d|after:entrada',
            'cantidad_personas' => 'required|integer|min:1|max:99',
        ];
        if ($this->isMethod('put')) {
            return $comunes + ['motivo' => 'required|string|min:4|max:200'];
        }
        $conAdelanto = is_numeric($this->input('adelanto')) && (float) $this->input('adelanto') > 0;
        return $comunes + [
            'tipo_documento' => 'required|in:DNI,CE,PASAPORTE',
            'numero_documento' => ['required', 'string', $this->input('tipo_documento') === 'DNI' ? 'regex:/^\d{8}$/' : 'regex:/^[A-Za-z0-9-]{3,20}$/'],
            'nombres' => 'required|string|max:80',
            'apellidos' => 'required|string|max:80',
            'telefono' => ['nullable', 'string', 'max:20', 'regex:/^[+0-9() .-]{6,20}$/'],
            'clave_solicitud' => 'required|uuid',
            'adelanto' => 'nullable|numeric|decimal:0,2|min:0|max:99999999.99',
            'metodo' => [Rule::requiredIf($conAdelanto),'nullable', Rule::in(['EFECTIVO', 'YAPE'])],
            'referencia' => [Rule::requiredIf($conAdelanto && $this->input('metodo') === 'YAPE'),'nullable', 'string', 'max:60'],
        ];
    }
}
