<?php

namespace App\Services;

use Illuminate\Support\Collection;

class ProductCatalog
{
    /**
     * Get all product categories.
     *
     * @return Collection<int, array{slug: string, name: string, summary: string}>
     */
    public function categories(): Collection
    {
        return collect(config('gunova_products.categories', []));
    }

    /**
     * Get all products ordered by default catalog priority.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function all(): Collection
    {
        return collect(config('gunova_products.products', []))
            ->sortBy('sort_order')
            ->values();
    }

    /**
     * Get products showcased on the home page catalog section.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function featuredForHome(): Collection
    {
        return $this->all()
            ->where('is_featured_home', true)
            ->values();
    }

    /**
     * Get curated portfolio & project items grouped cleanly by factual status.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function portfolioProjects(): Collection
    {
        return collect(config('gunova_products.portfolio_projects', []))->values();
    }

    /**
     * Get the primary spotlight/featured product for the editorial navy section.
     *
     * @return array<string, mixed>|null
     */
    public function spotlight(): ?array
    {
        return $this->all()->firstWhere('is_spotlight', true) ?? $this->all()->first();
    }

    /**
     * Find a single product by slug.
     *
     * @return array<string, mixed>|null
     */
    public function findBySlug(string $slug): ?array
    {
        return $this->all()->firstWhere('slug', $slug);
    }

    /**
     * Filter and sort catalog products based on search query, category, price bracket, and sort key.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function filter(
        ?string $search = null,
        ?string $category = null,
        ?string $priceRange = null,
        ?string $sort = 'unggulan'
    ): Collection {
        $items = $this->all();

        if ($search !== null && trim($search) !== '') {
            $needle = mb_strtolower(trim($search));
            $items = $items->filter(function (array $product) use ($needle): bool {
                $haystack = mb_strtolower(implode(' ', [
                    $product['name'],
                    $product['tagline'],
                    $product['category_name'],
                    $product['short_description'],
                    implode(' ', $product['tech_stack'] ?? []),
                ]));

                return str_contains($haystack, $needle);
            });
        }

        if ($category !== null && $category !== '' && $category !== 'semua') {
            $items = $items->filter(function (array $product) use ($category): bool {
                $slugs = $product['category_slugs'] ?? [$product['category_slug']];

                return in_array($category, $slugs, true);
            });
        }

        if ($priceRange !== null && $priceRange !== '' && $priceRange !== 'semua') {
            $items = $items->filter(function (array $product) use ($priceRange): bool {
                $price = (int) $product['price'];

                return match ($priceRange) {
                    'under-750k' => $price < 750000,
                    '750k-1500k' => $price >= 750000 && $price <= 1500000,
                    'above-1500k' => $price > 1500000,
                    default => true,
                };
            });
        }

        $items = match ($sort) {
            'harga-terendah' => $items->sortBy('price'),
            'harga-tertinggi' => $items->sortByDesc('price'),
            'nama-az' => $items->sortBy('name'),
            default => $items->sortBy('sort_order'),
        };

        return $items->values();
    }

    /**
     * Get related products excluding the given slug.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function related(string $excludeSlug, int $limit = 3): Collection
    {
        $current = $this->findBySlug($excludeSlug);
        $others = $this->all()->where('slug', '!=', $excludeSlug);

        if ($current !== null) {
            $sameCategory = $others->where('category_slug', $current['category_slug']);
            $differentCategory = $others->where('category_slug', '!=', $current['category_slug']);

            return $sameCategory->concat($differentCategory)->take($limit)->values();
        }

        return $others->take($limit)->values();
    }

    /**
     * Format an integer amount into clean Indonesian Rupiah notation.
     */
    public static function formatRupiah(int $amount): string
    {
        return 'Rp '.number_format($amount, 0, ',', '.');
    }
}
