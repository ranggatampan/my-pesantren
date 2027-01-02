<?php

namespace App\Http\Controllers;

use App\Enums\StatusDonasi;
use App\Models\Campaign;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DonationPortalController extends Controller
{
    public function __invoke(Request $request): View
    {
        $selectedCategory = trim((string) $request->query('kategori', ''));

        $baseQuery = Campaign::query()
            ->aktif()
            ->withCount([
                'donations as donors_count' => fn ($query) => $query->where('status', StatusDonasi::Terverifikasi->value),
                'reports',
            ])
            ->withSum('reports as disbursed_sum', 'nominal_tersalurkan');
            
        $categories = Campaign::query()
            ->aktif()
            ->whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori')
            ->values()
            ->all();

        $totalActiveCount = (clone $baseQuery)->count();

        if ($selectedCategory !== '' && in_array($selectedCategory, $categories, true)) {
            $baseQuery->where('kategori', $selectedCategory);
        } else {
            $selectedCategory = '';
        }

        $campaigns = $baseQuery
            ->latest()
            ->get()
            ->map(fn (Campaign $campaign): array => $campaign->toLandingCard())
            ->all();

        return view('donasi', [
            'pesantren' => config('pesantren'),
            'campaigns' => $campaigns,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
            'totalActiveCount' => $totalActiveCount,
        ]);
    }
}
