@extends('checks.layout')

@section('content')
<div class="card card-custom p-4 bg-white">
    <h4 class="fw-bold mb-3">Edit Allergen Check</h4>

    <form action="{{ route('checks.update', $check->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-bold">Your Food Allergies *</label>
            <input type="text" name="food_allergies" class="form-control" value="{{ $check->food_allergies }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Explanation Language *</label>
            <select name="language" class="form-select">
                <option value="English" {{ $check->language == 'English' ? 'selected' : '' }}>English</option>
                <option value="Bahasa Melayu" {{ $check->language == 'Bahasa Melayu' ? 'selected' : '' }}>Bahasa Melayu</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Update Ingredients Label Picture (Optional)</label>
            <input type="file" name="label_image" class="form-control" accept="image/*">
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Ingredient Label Text</label>
            <textarea name="ingredient_text" rows="4" class="form-control">{{ $check->ingredient_text }}</textarea>
        </div>

        <button type="submit" class="btn btn-lime">Update Record</button>
        <a href="{{ route('checks.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection