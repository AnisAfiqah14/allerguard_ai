@extends('checks.layout')

@section('content')
<div class="card card-custom p-4 bg-white">
    <h4 class="fw-bold mb-3">Allergen Analysis Details</h4>
    <p><strong>Food Allergies:</strong> {{ $check->food_allergies }}</p>
    <p><strong>Language:</strong> {{ $check->language }}</p>
    <p><strong>Ingredient List:</strong> {{ $check->ingredient_text ?? 'N/A' }}</p>

    <div class="p-3 rounded mb-3" style="background-color: #b4f82e; border: 1px solid #1a1a1a;">
        <strong>Allergen Analysis Result:</strong><br>
        {{ $check->analysis_result }}
    </div>

    @if($check->label_image)
        <div class="mb-3">
            <strong>Uploaded Label Image:</strong><br>
            <img src="{{ asset('storage/' . $check->label_image) }}" alt="Label" class="img-fluid rounded border mt-2" style="max-height: 300px;">
        </div>
    @endif

    <a href="{{ route('checks.index') }}" class="btn btn-dark">Back to List</a>
</div>
@endsection