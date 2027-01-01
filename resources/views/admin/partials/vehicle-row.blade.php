{{-- One showroom vehicle row. Expects $car; optional $showImages (bool). --}}
<tr>
    <td class="adm-td-main">
        <div class="adm-vehicle">
            <a href="{{ route('admin.cars.edit', $car->id) }}" class="adm-thumb" tabindex="-1" aria-hidden="true">
                <img src="{{ $car->featured_image_url }}" alt="" loading="lazy">
            </a>
            <div class="min-w-0">
                <a href="{{ route('admin.cars.edit', $car->id) }}" class="adm-vehicle__title">{{ $car->title }}</a>
                <div class="adm-vehicle__meta">
                    <span><i class="bi bi-calendar3 me-1"></i>{{ $car->year }}</span>
                    <span><i class="bi bi-speedometer2 me-1"></i>{{ $car->formatted_mileage }}</span>
                    <span><i class="bi bi-fuel-pump me-1"></i>{{ $car->fuel_type }}</span>
                    @if($car->trim)<span class="d-none d-xxl-inline">{{ $car->trim }}</span>@endif
                </div>
            </div>
        </div>
    </td>
    <td class="d-none d-xxl-table-cell">
        <span class="adm-brand-tag">{{ $car->brand }}</span>
        <div class="text-secondary small mt-1">{{ $car->model }}</div>
    </td>
    <td class="adm-td-price"><span class="adm-price">{{ $car->formatted_price }}</span></td>
    @if(!empty($showImages))
        <td class="d-none d-xxl-table-cell">
            <span class="adm-count"><i class="bi bi-images"></i> {{ $car->images->count() }}</span>
        </td>
    @endif
    <td>
        {{-- Quick Status Toggle Form --}}
        <form action="{{ route('admin.cars.status', $car->id) }}" method="POST" class="d-inline m-0">
            @csrf
            @method('PATCH')
            <select name="status" class="adm-status-select" data-status="{{ $car->status }}" aria-label="Change status for {{ $car->title }}" onchange="this.form.submit()">
                <option value="Active" {{ $car->status === 'Active' ? 'selected' : '' }}>Active</option>
                <option value="Sold" {{ $car->status === 'Sold' ? 'selected' : '' }}>Sold</option>
                <option value="Hidden" {{ $car->status === 'Hidden' ? 'selected' : '' }}>Hidden</option>
            </select>
        </form>
    </td>
    <td class="text-nowrap d-none d-xxl-table-cell"><span class="text-secondary small">{{ $car->created_at->format('M d, Y') }}</span></td>
    <td class="text-end">
        <div class="adm-actions">
            <a href="{{ route('cars.show', $car->id) }}" target="_blank" rel="noopener" class="btn btn-ghost btn-icon btn-sm" data-tip="View on website" aria-label="View on website">
                <i class="bi bi-box-arrow-up-right"></i>
            </a>
            <a href="{{ route('admin.cars.edit', $car->id) }}" class="btn btn-ghost btn-icon btn-sm" data-tip="Edit vehicle & images" aria-label="Edit vehicle">
                <i class="bi bi-pencil-square"></i>
            </a>
            <button type="button" class="btn btn-outline-danger btn-icon btn-sm" data-tip="Delete vehicle" aria-label="Delete vehicle"
                    data-bs-toggle="modal"
                    data-bs-target="#deleteConfirmModal"
                    data-delete-url="{{ route('admin.cars.destroy', $car->id) }}"
                    data-vehicle-title="{{ $car->title }} ({{ $car->brand }} {{ $car->model }} - {{ $car->year }})">
                <i class="bi bi-trash3"></i>
            </button>
        </div>
    </td>
</tr>
