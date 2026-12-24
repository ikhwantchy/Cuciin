<div class="price-grid">
    @foreach($services->groupBy(fn ($service) => $service->category ?: 'Lainnya') as $category => $group)
        <div class="price-card">
            <h3>{{ $category }}</h3>
            @foreach($group as $service)
                <a class="price-row" href="{{ route('order.form', ['service' => $service->id]) }}">
                    <span>
                        <span class="price-name">{{ $service->name }}</span>
                        <small>{{ $service->description }}</small>
                        <small>Estimasi {{ lcfirst($service->estimate) }}</small>
                    </span>
                    <span class="price-value">
                        @if($service->price_from)<small>mulai dari</small><br>@endif
                        Rp {{ number_format($service->price, 0, ',', '.') }}
                    </span>
                </a>
            @endforeach
        </div>
    @endforeach
</div>
