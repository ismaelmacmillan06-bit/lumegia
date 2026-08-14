<x-mail::message>
# Nueva solicitud de asesoría

Se recibió una nueva solicitud desde el formulario de contacto de LUMEGIA.

<x-mail::table>
| Campo | Detalle |
| :--- | :--- |
| Nombre | {{ $lead->nombre }} |
| Teléfono | {{ $lead->telefono }} |
| Correo | {{ $lead->correo }} |
| Trámite de interés | {{ $lead->tramite }} |
</x-mail::table>

@if ($lead->mensaje)
**Mensaje del cliente:**

{{ $lead->mensaje }}
@endif

<x-mail::button :url="'tel:'.$lead->telefono">
Llamar al cliente
</x-mail::button>

Recibido el {{ $lead->created_at->translatedFormat('d \d\e F \d\e Y, H:i') }}.

Gracias,<br>
{{ config('app.name') }}
</x-mail::message>
