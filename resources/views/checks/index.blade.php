@extends('checks.layout')

@section('content')
<div class="card card-custom p-4 bg-white">
    <h4 class="fw-bold mb-3">Allergen Analysis History</h4>
    <p class="text-muted">Smart Food Allergy Alert System — Manage and review your food safety checks.</p>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Your Food Allergies</th>
                    <th>Language</th>
                    <th>Label Image</th>
                    <th>Analysis Result</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($checks as $check)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $check->food_allergies }}</td>
                    <td>{{ $check->language }}</td>
                    <td class="text-center" style="width: 120px;">
                        @if($check->label_image)
                            <img src="{{ asset('storage/' . $check->label_image) }}" alt="Label Image" class="img-thumbnail" style="max-height: 70px; max-width: 100px; object-fit: cover;">
                        @else
                            <span class="text-muted small">No image</span>
                        @endif
                    </td>
                    <td>{{ $check->analysis_result }}</td>
                    <td style="width: 210px;">
                        <a href="{{ route('checks.show', $check->id) }}" class="btn btn-info btn-sm">View</a>
                        <a href="{{ route('checks.edit', $check->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('checks.destroy', $check->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this record?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">No records found. Click "+ New Allergy Check" to start.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection