@php
    $labels = [
        'pending' => 'Menunggu',
        'washing' => 'Dicuci',
        'drying' => 'Dikeringkan',
        'ironing' => 'Disetrika',
        'ready_pickup' => 'Siap Diambil',
        'completed' => 'Selesai',
    ];
@endphp
<span class="badge badge-{{ $status }}">{{ $labels[$status] ?? ucfirst($status) }}</span>
