<div class="space-y-4">
    <div>
        <strong>Superusuario:</strong> {{ $name ?? '' }} ({{ $email ?? '' }})
    </div>
    <div>
        <strong>Negocio:</strong> {{ $business_name ?? '' }}
    </div>
    @if(!empty($location_name))
    <div>
        <strong>Ubicación:</strong> {{ $location_name ?? '' }}
    </div>
    @endif
</div>
