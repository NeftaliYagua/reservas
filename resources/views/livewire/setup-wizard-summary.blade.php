<div class="space-y-4">
    <div>
        <strong>Superusuario:</strong> {{ $data['name'] ?? '' }} ({{ $data['email'] ?? '' }})
    </div>
    <div>
        <strong>Negocio:</strong> {{ $data['business_name'] ?? '' }}
    </div>
    @if(!empty($data['location_name']))
    <div>
        <strong>Ubicación:</strong> {{ $data['location_name'] ?? '' }}
    </div>
    @endif
</div>
