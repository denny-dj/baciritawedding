<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\Package;
use App\Models\Portfolio;
use App\Models\Review;
use App\Models\Schedule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $packages = Package::active()
            ->orderBy('sort_order')
            ->orderBy('price_start')
            ->get();

        $portfolios = Portfolio::published()
            ->orderBy('sort_order')
            ->orderByDesc('event_date')
            ->get();

        $reviews = Review::published()
            ->with('package:id,name')
            ->orderBy('sort_order')
            ->latest('posted_at')
            ->get();

        // Background Hero: sampul portofolio "featured" terbaru, fallback ke file statis
        $heroImage = Portfolio::published()->where('is_featured', true)->latest('updated_at')->first()?->cover_url
            ?? asset('images/hero.jpg');

        // Data kalender: HANYA tanggal + status. internal_note tidak pernah dikirim ke browser.
        $schedules = Schedule::published()
            ->whereBetween('event_date', [
                now()->startOfMonth()->toDateString(),
                now()->addMonths(config('wedding.calendar_months_ahead'))->endOfMonth()->toDateString(),
            ])
            ->get(['event_date', 'status'])
            ->mapWithKeys(fn (Schedule $s) => [$s->event_date->format('Y-m-d') => $s->status]);

        // Payload ringkas untuk Alpine.js
        $portfolioData = $portfolios->map(fn (Portfolio $p) => [
            'id'       => $p->id,
            'couple'   => $p->couple_name,
            'category' => $p->category,
            'label'    => $p->category_label,
            'date'     => $p->event_date?->translatedFormat('d F Y'),
            'venue'    => $p->venue,
            'concept'  => $p->concept,
            'cover'    => $p->cover_url,
            'gallery'  => array_values(array_filter(array_merge([$p->cover_url], $p->gallery_urls))),
        ])->values();

        $packageOptions = $packages->map(fn (Package $p) => [
            'id'    => $p->id,
            'name'  => $p->name,
            'price' => $p->formatted_price,
        ])->values();

        return view('welcome', [
            'packages'       => $packages,
            'portfolios'     => $portfolios,
            'reviews'        => $reviews,
            'heroImage'      => $heroImage,
            'categories'     => Portfolio::CATEGORIES,
            'portfolioData'  => $portfolioData,
            'packageOptions' => $packageOptions,
            'calendar'       => [
                'schedules'           => $schedules,
                'monthsAhead'         => config('wedding.calendar_months_ahead'),
                'emptyIsAvailable'    => config('wedding.empty_date_is_available'),
                'whatsapp'            => config('wedding.whatsapp'),
                'brand'               => config('wedding.brand_name'),
                'holdHours'           => config('wedding.soft_hold_hours'),
            ],
        ]);
    }

    /**
     * Soft-hold tanggal dari kalender publik / form reservasi (dipanggil via fetch Alpine.js).
     */
    public function storeInquiry(Request $request): JsonResponse
    {
        // Honeypot anti-spam: field "website" harus kosong
        if (filled($request->input('website'))) {
            return response()->json(['message' => 'Terima kasih!'], 200);
        }

        $data = $request->validate([
            'couple_name'    => ['required', 'string', 'max:120'],
            'whatsapp'       => ['required', 'string', 'regex:/^(\+?62|0)8[0-9]{7,12}$/'],
            'preferred_date' => ['required', 'date', 'after_or_equal:today'],
            'package_id'     => ['nullable', 'integer', 'exists:packages,id'],
            'message'        => ['nullable', 'string', 'max:1000'],
        ], [
            'whatsapp.regex'                => 'Format WhatsApp tidak valid. Contoh: 081234567890',
            'preferred_date.after_or_equal' => 'Tanggal tidak boleh di masa lalu.',
        ]);

        $schedule = Schedule::whereDate('event_date', $data['preferred_date'])->first();

        if ($schedule && ! $schedule->isBookable()) {
            return response()->json([
                'message' => 'Maaf, tanggal ini sudah penuh. Silakan pilih tanggal lain atau hubungi kami via WhatsApp.',
            ], 422);
        }

        if (! $schedule && ! config('wedding.empty_date_is_available')) {
            return response()->json([
                'message' => 'Tanggal ini belum dibuka untuk reservasi. Silakan hubungi kami via WhatsApp.',
            ], 422);
        }

        $inquiry = Inquiry::create([
            ...$data,
            'status'          => 'soft_hold',
            'hold_expires_at' => now()->addHours(config('wedding.soft_hold_hours')),
            'ip_address'      => $request->ip(),
        ]);

        return response()->json([
            'message'    => 'Tanggal berhasil di-hold sementara! Tim kami akan menghubungi Anda via WhatsApp.',
            'hold_until' => $inquiry->hold_expires_at->translatedFormat('l, d F Y H:i'),
        ], 201);
    }
}
