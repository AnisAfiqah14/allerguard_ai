<?php

namespace App\Http\Controllers;

use App\Models\AllergyCheck;
use App\Models\AllergyType;
use Illuminate\Http\Request;

class AllergyCheckController extends Controller
{
    public function index()
    {
        $checks = AllergyCheck::latest()->get();
        return view('checks.index', compact('checks'));
    }

    public function create()
    {
        return view('checks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'food_allergies' => 'required|string|max:255',
            'language' => 'required|string',
            'ingredient_text' => 'required|string',
            'label_image' => 'nullable|image|mimes:jpg,png,jpeg,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('label_image')) {
            $imagePath = $request->file('label_image')->store('labels', 'public');
        }

        $result = $this->analyzeWithDatabase(
            $request->food_allergies,
            $request->ingredient_text ?? '',
            $request->language
        );

        AllergyCheck::create([
            'food_allergies' => $request->food_allergies,
            'language' => $request->language,
            'ingredient_text' => $request->ingredient_text,
            'label_image' => $imagePath,
            'analysis_result' => $result,
        ]);

        return redirect()->route('checks.index')->with('success', 'Allergen analysis saved successfully!');
    }

    public function show(AllergyCheck $check)
    {
        return view('checks.show', compact('check'));
    }

    public function edit(AllergyCheck $check)
    {
        return view('checks.edit', compact('check'));
    }

    public function update(Request $request, AllergyCheck $check)
    {
        $request->validate([
            'food_allergies' => 'required|string|max:255',
            'language' => 'required|string',
            'ingredient_text' => 'required|string',
            'label_image' => 'nullable|image|mimes:jpg,png,jpeg,webp|max:2048',
        ]);

        $imagePath = $check->label_image;
        if ($request->hasFile('label_image')) {
            $imagePath = $request->file('label_image')->store('labels', 'public');
        }

        $result = $this->analyzeWithDatabase(
            $request->food_allergies,
            $request->ingredient_text ?? '',
            $request->language
        );

        $check->update([
            'food_allergies' => $request->food_allergies,
            'language' => $request->language,
            'ingredient_text' => $request->ingredient_text,
            'label_image' => $imagePath,
            'analysis_result' => $result,
        ]);

        return redirect()->route('checks.index')->with('success', 'Record updated successfully!');
    }

    public function destroy(AllergyCheck $check)
    {
        $check->delete();
        return redirect()->route('checks.index')->with('success', 'Record deleted successfully!');
    }

    private function analyzeWithDatabase($allergiesInput, $ingredientsInput, $language)
    {
        $ingredientsText = strtolower($ingredientsInput);

        if (trim($ingredientsText) === '') {
            return $language === 'Bahasa Melayu'
                ? 'AMARAN: Sila masukkan teks senarai bahan untuk semakan.'
                : 'WARNING: Please enter ingredient label text to check.';
        }

        $allergyNames = array_values(array_filter(array_map(
            fn ($item) => strtolower(trim($item)),
            explode(',', $allergiesInput)
        )));

        $matchedTerms = [];

        foreach ($allergyNames as $allergyName) {
            if ($allergyName === '') {
                continue;
            }

            if (str_contains($ingredientsText, $allergyName)) {
                $matchedTerms[] = $allergyName;
            }

            $allergyType = AllergyType::with('ingredients')
                ->whereRaw('LOWER(TRIM(name)) = ?', [$allergyName])
                ->first();

            if ($allergyType) {
                foreach ($allergyType->ingredients as $ingredient) {
                    $term = strtolower(trim($ingredient->ingredient_name));
                    if ($term !== '' && str_contains($ingredientsText, $term)) {
                        $matchedTerms[] = $ingredient->ingredient_name . ' (' . $allergyType->name . ')';
                    }
                }
            }
        }

        $matchedTerms = array_values(array_unique($matchedTerms));

        if ($language === 'Bahasa Melayu') {
            return count($matchedTerms) > 0
                ? 'BAHAYA! Bahan berkaitan alahan dikesan: ' . implode(', ', $matchedTerms) . '.'
                : 'SELAMAT: Tiada bahan berkaitan alahan (' . $allergiesInput . ') dikesan dalam senarai bahan.';
        }

        return count($matchedTerms) > 0
            ? 'DANGER! Potential allergen-related ingredients detected: ' . implode(', ', $matchedTerms) . '.'
            : 'SAFE: No allergen-related ingredients for (' . $allergiesInput . ') detected in the ingredient list.';
    }
}