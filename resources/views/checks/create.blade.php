@extends('checks.layout')

@section('content')
<div class="card card-custom p-4 bg-white">
    <h4 class="fw-bold mb-3">New Allergen Check</h4>

    <form action="{{ route('checks.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-bold">Your Food Allergies *</label>
            <input type="text" name="food_allergies" class="form-control" placeholder="e.g. peanuts, tree nuts, milk, eggs, wheat, soy" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Explanation Language *</label>
            <select name="language" class="form-select">
                <option value="English">English</option>
                <option value="Bahasa Melayu">Bahasa Melayu</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Ingredients Label Picture (Optional)</label>
            <input type="file" name="label_image" class="form-control" accept="image/*">
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Ingredient Label Text (Optional)</label>
            <textarea name="ingredient_text" rows="4" class="form-control" placeholder="Paste the full ingredient list here, including any Contains or May contain warnings" required></textarea>
        </div>

        <button type="submit" class="btn btn-lime">Analyze & Save Record</button>
        <a href="{{ route('checks.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
