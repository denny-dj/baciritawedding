<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\Package;
use App\Models\Portfolio;
use App\Models\Review;
use App\Models\Schedule;
use App\Models\SiteSetting;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HomeController extends Controller
{
    /** Cache daftar kolom per tabel selama satu request. */
    private array $columnCache = [];

    /** Kemungkinan nama kolom tanggal pada tabel schedules. */
    private const SCHEDULE_DATE_COLUMNS = ['date', 'event_date', 'schedule_date', 'tanggal'];

    /** Urutan prioritas status bila satu tanggal punya lebih dari satu baris jadwal. */
    private const STATUS_RANK = ['available' => 0, 'limited' => 1, 'booked' => 2];

    public function index(): View
    {
        // ---- Variabel lama (tetap dipertahankan) ----
        $packages   = $this->ordered($this->visible(Package::query(), (new Package)->getTable()), (new Package)->getTable())->get();
        $portfolios = $this->ordered($this->visible(Portfolio::query(), (new Portfolio)->getTable()), (new Portfolio)->getTable())->get();
        $schedules  = Schedule::query()->get();
        $reviews    = $this->ordered($this->visible(Review::query(), (new Review)->getTable()), (new Review)->getTable())->get();

        // ---- Variabel baru ----
        $setting = SiteSetting::first();

        // Data turunan yang sudah dinormalisasi agar Blade & JavaScript tetap bersih
        $portfolioItems      = $this->mapPortfolios($portfolios);
        $portfolioCategories = $portfolioItems->pluck('category')->filter()->unique()->values();
        $scheduleMap         = $this->mapSchedules($schedules);
        $reviewItems         = $this->mapReviews($reviews);
        $packageOptions      = $packages->map(fn (Package $p) => [
            'id'   => $p->getKey(),
            'name' => (string) $this->pick($p, ['name', 'title', 'package_name'], 'Paket #' . $p->getKey()),
        ])->values();

        return view('welcome', compact(
            'packages',
            'portfolios',
            'schedules',
            'reviews',
            'setting',
            'portfolioItems',
            'portfolioCategories',
            'scheduleMap',
            'reviewItems',
            'packageOptions',
        ));
    }

    /**
     * Simpan Soft-Hold tanggal ke tabel inquiries.
     * Hanya mengisi kolom yang memang ada di tabel inquiries (struktur lama tidak diubah).
     */
    public function storeInquiry(Request $request): RedirectResponse
    {
        // Honeypot anti-spam: field "website" harus kosong
        if (filled($request->input('website'))) {
            return redirect()->to(url('/'))->withFragment('kalender');
        }

        $packageModel = new Package;

        $validator = Validator::make($request->all(), [
            'name'        => ['required', 'string', 'max:120'],
            'phone'       => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s().]{8,30}$/'],
            'email'       => ['nullable', 'email', 'max:150'],
            'event_date'  => ['required', 'date', 'after_or_equal:today'],
            'guest_count' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'package_id'  => ['nullable', 'integer', 'exists:' . $packageModel->getTable() . ',' . $packageModel->getKeyName()],
            'message'     => ['nullable', 'string', 'max:2000'],
        ], [
            'name.required'             => 'Nama lengkap wajib diisi.',
            'phone.required'            => 'Nomor WhatsApp wajib diisi.',
            'phone.regex'               => 'Format nomor WhatsApp tidak valid.',
            'email.email'               => 'Format email tidak valid.',
            'event_date.required'       => 'Silakan pilih tanggal pada kalender terlebih dahulu.',
            'event_date.after_or_equal' => 'Tanggal yang dipilih sudah lewat.',
            'guest_count.integer'       => 'Jumlah tamu harus berupa angka.',
            'package_id.exists'         => 'Paket yang dipilih tidak ditemukan.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput()->withFragment('kalender');
        }

        $data = $validator->validated();
        $eventDate = Carbon::parse($data['event_date'])->toDateString();

        if ($this->isDateBooked($eventDate)) {
            return back()
                ->withErrors(['event_date' => 'Maaf, tanggal tersebut sudah terbooking. Silakan pilih tanggal lain.'])
                ->withInput()
                ->withFragment('kalender');
        }

        $packageName = null;
        if (! empty($data['package_id'])) {
            $package = Package::find($data['package_id']);
            $packageName = $package ? $this->pick($package, ['name', 'title', 'package_name']) : null;
        }

        $columns = $this->columns((new Inquiry)->getTable());

        // Pesan gabungan: detail yang tidak punya kolom sendiri tetap tercatat
        $details = array_filter([
            'Soft-Hold tanggal: ' . Carbon::parse($eventDate)->locale('id')->translatedFormat('l, d F Y'),
            ! in_array('email', $columns, true) && ! empty($data['email']) ? 'Email: ' . $data['email'] : null,
            ! array_intersect(['guest_count', 'guests', 'pax'], $columns) && ! empty($data['guest_count']) ? 'Perkiraan tamu: ' . $data['guest_count'] : null,
            ! in_array('package_id', $columns, true) && $packageName ? 'Paket diminati: ' . $packageName : null,
            ! empty($data['message']) ? 'Pesan: ' . $data['message'] : null,
        ]);
        $fullMessage = implode("\n", $details);

        // Kandidat nama kolom -> nilai. Hanya kolom yang ada di tabel yang disimpan.
        $candidates = [
            'name'         => $data['name'],
            'client_name'  => $data['name'],
            'full_name'    => $data['name'],
            'phone'        => $data['phone'],
            'whatsapp'     => $data['phone'],
            'phone_number' => $data['phone'],
            'email'        => $data['email'] ?? null,
            'event_date'   => $eventDate,
            'wedding_date' => $eventDate,
            'date'         => $eventDate,
            'guest_count'  => $data['guest_count'] ?? null,
            'guests'       => $data['guest_count'] ?? null,
            'pax'          => $data['guest_count'] ?? null,
            'package_id'   => $data['package_id'] ?? null,
            'message'      => $fullMessage,
            'notes'        => $fullMessage,
            'note'         => $fullMessage,
        ];

        $payload = array_intersect_key($candidates, array_flip($columns));

        $inquiry = new Inquiry;
        $inquiry->forceFill($payload)->save();

        return redirect()
            ->to(url('/'))
            ->withFragment('kalender')
            ->with('success', 'Terima kasih, ' . $data['name'] . '! Permintaan Soft-Hold untuk tanggal pilihan Anda sudah kami terima. Tim Bacirita akan segera menghubungi Anda untuk konfirmasi.');
    }

    /* =====================================================================
     |  Mapping data untuk tampilan
     * ===================================================================== */

    private function mapPortfolios(Collection $portfolios): Collection
    {
        return $portfolios->values()->map(function (Portfolio $p, int $index) {
            $gallery = $this->pick($p, ['gallery_images', 'gallery', 'images']);

            if (is_string($gallery)) {
                $decoded = json_decode($gallery, true);
                $gallery = is_array($decoded) ? $decoded : [$gallery];
            }

            $gallery = collect($gallery ?? [])
                ->flatten()
                ->filter(fn ($g) => is_string($g) && $g !== '')
                ->map(fn (string $g) => $this->mediaUrl($g))
                ->values()
                ->all();

            $description = $this->plainText($this->pick($p, ['description', 'story', 'content', 'body']));
            $date = $this->pick($p, ['event_date', 'wedding_date', 'date']);

            return [
                'index'       => $index,
                'title'       => (string) $this->pick($p, ['title', 'name', 'couple_name'], 'Tanpa Judul'),
                'category'    => trim((string) $this->pick($p, ['category', 'type', 'theme'], 'Lainnya')),
                'cover'       => $this->mediaUrl($this->pick($p, ['cover_image', 'cover', 'image', 'thumbnail', 'photo'])),
                'gallery'     => $gallery,
                'description' => $description,
                'excerpt'     => Str::limit($description, 220),
                'location'    => $this->pick($p, ['location', 'venue', 'city']),
                'date'        => $this->formatDate($date),
            ];
        });
    }

    /**
     * Hasil: ['2026-12-12' => 'booked', '2026-12-19' => 'limited', ...]
     */
    private function mapSchedules(Collection $schedules): array
    {
        $map = [];

        foreach ($schedules as $schedule) {
            $rawDate = $this->pick($schedule, self::SCHEDULE_DATE_COLUMNS);

            if (! $rawDate) {
                continue;
            }

            try {
                $key = Carbon::parse($rawDate)->toDateString();
            } catch (\Throwable) {
                continue;
            }

            $status = $this->normalizeStatus($this->pick($schedule, ['status', 'availability'], 'available'));

            if (! isset($map[$key]) || self::STATUS_RANK[$status] > self::STATUS_RANK[$map[$key]]) {
                $map[$key] = $status;
            }
        }

        ksort($map);

        return $map;
    }

    private function mapReviews(Collection $reviews): Collection
    {
        return $reviews->values()->map(function (Review $r) {
            $platformRaw = Str::lower((string) $this->pick($r, ['platform', 'source', 'channel'], ''));
            $isInstagram = Str::contains($platformRaw, ['instagram', 'ig']);
            $content = $this->plainText($this->pick($r, ['content', 'review', 'comment', 'body', 'message', 'testimonial']));
            $rating = $this->pick($r, ['rating', 'stars']);

            return [
                'name'           => (string) $this->pick($r, ['client_name', 'name', 'reviewer_name', 'couple_name'], 'Klien Bacirita'),
                'group'          => $isInstagram ? 'instagram' : 'directory',
                'platform_label' => $this->platformLabel($platformRaw),
                'content'        => $content,
                'excerpt'        => Str::limit($content, 240),
                'image'          => $this->mediaUrl($this->pick($r, ['screenshot', 'image', 'photo', 'screenshot_image', 'thumbnail'])),
                'url'            => $this->pick($r, ['source_url', 'url', 'link']),
                'rating'         => $rating !== null ? max(0, min(5, (int) round((float) $rating))) : null,
                'date'           => $this->formatDate($this->pick($r, ['review_date', 'date', 'created_at'])),
            ];
        });
    }

    /* =====================================================================
     |  Helper
     * ===================================================================== */

    /**
     * Ambil nilai atribut pertama yang terisi dari daftar kemungkinan nama kolom.
     * Aman walau Model::shouldBeStrict() aktif (tidak mengakses atribut yang tidak ada).
     */
    private function pick(Model $model, array $keys, mixed $default = null): mixed
    {
        $attributes = $model->getAttributes();

        foreach ($keys as $key) {
            if (array_key_exists($key, $attributes) && filled($attributes[$key])) {
                return $attributes[$key];
            }
        }

        return $default;
    }

    private function columns(string $table): array
    {
        return $this->columnCache[$table] ??= Schema::getColumnListing($table);
    }

    /** Tampilkan hanya data yang dipublikasikan, bila tabel punya kolom penanda. */
    private function visible(Builder $query, string $table): Builder
    {
        foreach (['is_published', 'is_active', 'is_visible'] as $column) {
            if (in_array($column, $this->columns($table), true)) {
                $query->where($column, true);
            }
        }

        return $query;
    }

    /** Urutkan berdasarkan kolom urutan manual bila ada, lalu data terbaru. */
    private function ordered(Builder $query, string $table): Builder
    {
        foreach (['sort_order', 'order', 'position'] as $column) {
            if (in_array($column, $this->columns($table), true)) {
                $query->orderBy($column);
                break;
            }
        }

        if (in_array('created_at', $this->columns($table), true)) {
            $query->latest();
        }

        return $query;
    }

    private function isDateBooked(string $date): bool
    {
        $table = (new Schedule)->getTable();
        $dateColumn = collect(self::SCHEDULE_DATE_COLUMNS)
            ->first(fn ($c) => in_array($c, $this->columns($table), true));

        if (! $dateColumn) {
            return false;
        }

        return Schedule::query()
            ->whereDate($dateColumn, $date)
            ->get()
            ->contains(fn (Schedule $s) => $this->normalizeStatus($this->pick($s, ['status', 'availability'], 'available')) === 'booked');
    }

    private function normalizeStatus(mixed $status): string
    {
        $status = Str::lower(trim((string) $status));

        return match (true) {
            in_array($status, ['booked', 'penuh', 'full', 'terbooking', 'unavailable', 'closed'], true) => 'booked',
            in_array($status, ['limited', 'terbatas', 'partial', 'hold', 'soft_hold', 'soft-hold', 'pending'], true) => 'limited',
            default => 'available',
        };
    }

    private function platformLabel(string $platformRaw): string
    {
        return match (true) {
            Str::contains($platformRaw, 'story') && Str::contains($platformRaw, ['instagram', 'ig']) => 'Instagram Story',
            Str::contains($platformRaw, 'feed') && Str::contains($platformRaw, ['instagram', 'ig']) => 'Instagram Feed',
            Str::contains($platformRaw, ['instagram', 'ig']) => 'Instagram',
            Str::contains($platformRaw, 'bridestory') => 'Bridestory',
            Str::contains($platformRaw, 'google') => 'Google Review',
            $platformRaw !== '' => Str::title($platformRaw),
            default => 'Ulasan Klien',
        };
    }

    /** Path FileUpload Filament (disk public) -> URL publik. URL penuh dibiarkan apa adanya. */
    private function mediaUrl(mixed $path): ?string
    {
        if (! is_string($path) || trim($path) === '') {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '//', 'data:'])) {
            return $path;
        }

        $path = ltrim($path, '/');

        if (Str::startsWith($path, 'storage/')) {
            return asset($path);
        }

        return asset('storage/' . $path);
    }

    /** HTML dari RichEditor -> teks biasa dengan baris baru antar paragraf. */
    private function plainText(mixed $html): string
    {
        if (! is_string($html) || $html === '') {
            return '';
        }

        $text = preg_replace(['/<br\s*\/?>/i', '/<\/(p|div|li|h[1-6])>/i'], "\n", $html);
        $text = html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace("/\n{3,}/", "\n\n", $text);

        return trim($text);
    }

    private function formatDate(mixed $date): ?string
    {
        if (blank($date)) {
            return null;
        }

        try {
            return Carbon::parse($date)->locale('id')->translatedFormat('d F Y');
        } catch (\Throwable) {
            return null;
        }
    }
}
