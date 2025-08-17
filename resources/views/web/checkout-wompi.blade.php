@extends('web.plantilla')
@section('contenido')
<div class="container d-flex flex-column justify-content-center align-items-center" style="min-height: 60vh; margin-bottom: 100px;">
    @if(isset($wompiRespuesta))
        <div class="alert alert-info mt-3 text-break" style="word-break:break-all;">
            <strong>Respuesta completa de Wompi:</strong>
            <pre>{{ json_encode($wompiRespuesta, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
            @if(isset($wompiRespuesta['error']))
                <div class="alert alert-danger mt-2">
                    <strong>Error:</strong> {{ $wompiRespuesta['error'] }}
                    @if(isset($wompiRespuesta['trace']))
                        <details><summary>Ver traza</summary><pre>{{ $wompiRespuesta['trace'] }}</pre></details>
                    @endif
                </div>
            @endif
            @if(isset($wompiRespuesta['data']['payment_link_url']))
                <a href="{{ $wompiRespuesta['data']['payment_link_url'] }}" target="_blank" class="btn btn-primary mt-2">Ir a Wompi</a>
            @endif
            @if(isset($wompiRespuesta['data']['checkout_url']))
                <a href="{{ $wompiRespuesta['data']['checkout_url'] }}" target="_blank" class="btn btn-success mt-2">Ir a checkout Wompi</a>
            @endif
        </div>
    @endif
    <div class="row w-100 justify-content-center">
        <div class="col-md-8">
            <div class="card shadow border-success">
                <div class="card-header bg-success text-white fw-bold">
                    Pago seguro con Wompi
                </div>
                <div class="card-body text-center">
                    <button id="wompi-button" class="btn btn-success btn-lg">Pagar ahora</button>
                </div>
            </div>
        </div>
    </div>
</div>


@if (app()->environment('production'))
<script src="https://checkout.wompi.co/widget.js"></script>
@else
<script src="https://checkout.sandbox.wompi.co/widget.js"></script>
@endif
<script>
console.log("Wompi publicKey:", "{{ $public_key }}");
</script>
@php
$customerData = [
    'email' => $customer_email ?? null
];
if (!empty($customer_full_name)) $customerData['fullName'] = $customer_full_name;
if (!empty($customer_phone)) {
    $customerData['phoneNumber'] = $customer_phone;
    $customerData['phoneNumberPrefix'] = '+57';
}
if (!empty($customer_legal_id)) $customerData['legalId'] = $customer_legal_id;
if (!empty($customer_legal_id_type)) $customerData['legalIdType'] = $customer_legal_id_type;

$options = [
    'currency' => 'COP',
    'amountInCents' => $amount_in_cents,
    'reference' => $reference,
    'publicKey' => $public_key,
    'signature' => [ 'integrity' => $signature ],
    'redirectUrl' => route('wompi.resultado'),
    'customerData' => $customerData
];
if (!empty($expirationTime)) $options['expirationTime'] = $expirationTime;
if (!empty($taxInCents)) $options['taxInCents'] = $taxInCents;
$shippingAddress = [];
if (!empty($shipping_address_line1)) $shippingAddress['addressLine1'] = $shipping_address_line1;
if (!empty($shipping_city)) $shippingAddress['city'] = $shipping_city;
if (!empty($shipping_phone)) $shippingAddress['phoneNumber'] = $shipping_phone;
if (!empty($shipping_region)) $shippingAddress['region'] = $shipping_region;
if (!empty($shippingAddress)) $shippingAddress['country'] = 'CO';
if (!empty($shippingAddress)) $options['shippingAddress'] = $shippingAddress;
@endphp

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('wompi-button').onclick = function() {
        var options = @json($options, JSON_UNESCAPED_UNICODE);
        if (typeof WidgetCheckout !== 'undefined') {
            var checkout = new WidgetCheckout(options);
            checkout.open(function(response) {
                // Manejo de respuesta
                if (response && response.transaction && response.transaction.status === 'APPROVED') {
                    alert('¡Pago aprobado!');
                } else if (response && response.transaction && response.transaction.status === 'DECLINED') {
                    alert('Pago rechazado. Intenta con otro método.');
                }
            });
        } else {
            alert('No se pudo cargar el widget de Wompi. Intenta recargar la página.');
        }
    };
});
</script>
@endsection
