@extends('miPortal.layout')

@section('contenido')
    <h1>Política de cookies</h1>
    <p>Según el artículo 22.2 de la LSSI-CE, informamos de las cookies que utiliza este sitio. Una cookie es un pequeño
        archivo que el sitio guarda en el navegador del usuario.</p>
    <table>
        <thead><tr><th>Cookie</th><th>Tipo</th><th>Finalidad</th><th>Duración</th></tr></thead>
        <tbody>
            <tr><td>laravel_session</td><td>Técnica, propia</td><td>Mantener la sesión iniciada y el carrito de la compra</td><td>2 horas</td></tr>
            <tr><td>XSRF-TOKEN</td><td>Técnica, propia</td><td>Proteger los formularios frente a ataques CSRF</td><td>2 horas</td></tr>
            <tr><td>Cookies de PayPal</td><td>Técnica, de terceros</td><td>Procesar el pago de forma segura (solo en la página de pago)</td><td>Según PayPal</td></tr>
        </tbody>
    </table>
    <p>Todas son cookies técnicas, necesarias para que el sitio funcione, por lo que no requieren consentimiento.
        No usamos cookies de análisis ni de publicidad. El usuario puede borrarlas o bloquearlas desde la configuración
        de su navegador, aunque entonces no podrá iniciar sesión ni comprar.</p>
@endsection