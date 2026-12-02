<?php

namespace App\Http\Controllers;

use App\Models\Flower;
use Illuminate\Http\Request;

class RecommendationController extends Controller
{
    public function recommend(Request $request)
    {
        $validated = $request->validate([
            'occasion'  => ['nullable', 'string'],
            'color'     => ['nullable', 'string'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'query'     => ['nullable', 'string', 'max:255'],
        ]);

        $flowers = Flower::with(['primaryImage', 'variants', 'occasions', 'colors', 'tags', 'category'])
            ->whereIn('status', ['active', 'sold_out'])
            ->get();

        $keywords = collect(preg_split('/[\s,]+/', strtolower($validated['query'] ?? ''), -1, PREG_SPLIT_NO_EMPTY))
            ->filter(fn ($w) => mb_strlen($w) >= 2);

        $scored = $flowers->map(function (Flower $flower) use ($validated, $keywords) {
            $effectivePrice = $flower->variants->min('price')
                ?? $flower->discount_price
                ?? $flower->price;

            $score = 0;
            $reasons = [];

            if (!empty($validated['occasion']) && $flower->occasions->contains('id', $validated['occasion'])) {
                $score += 40;
                $reasons[] = 'sesuai acara';
            }

            if (!empty($validated['color']) && $flower->colors->contains('id', $validated['color'])) {
                $score += 30;
                $reasons[] = 'warna cocok';
            }

            if (!empty($validated['max_price'])) {
                if ((float) $effectivePrice <= (float) $validated['max_price']) {
                    $score += 30;
                    $reasons[] = 'masuk budget';
                }
            }

            if ($keywords->isNotEmpty()) {
                $tagNames = $flower->tags->pluck('name')->implode(' ');
                $categoryName = $flower->category?->name ?? '';
                $haystack = strtolower($flower->name . ' ' . $flower->description . ' ' . $categoryName . ' ' . $tagNames);

                $matched = $keywords->filter(fn ($word) => str_contains($haystack, $word));
                if ($matched->isNotEmpty()) {
                    $score += min(30, $matched->count() * 15);
                    $reasons[] = 'cocok dengan "' . $matched->implode(', ') . '"';
                }
            }

            // Sedikit prioritas untuk produk yang sedang tidak sold_out
            if ($flower->status === 'active') {
                $score += 5;
            }

            $cleanPath = $flower->primaryImage
                ? str_replace(['public/', 'storage/'], '', $flower->primaryImage->path)
                : null;

            return [
                'id'              => $flower->id,
                'name'            => $flower->name,
                'price_formatted' => 'Rp ' . number_format((float) $effectivePrice, 0, ',', '.'),
                'image'           => $cleanPath ? asset('storage/' . $cleanPath) : '',
                'url'             => route('flower.show', $flower->slug),
                'score'           => $score,
                'reason'          => count($reasons)
                    ? 'Cocok karena: ' . implode(', ', $reasons)
                    : 'Rekomendasi terbaik di katalog',
            ];
        })
        ->sortByDesc('score')
        ->take(4)
        ->values();

        return response()->json([
            'recommendations' => $scored,
        ]);
    }
}