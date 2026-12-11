<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\InvitationRsvp;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InvitationController extends Controller
{
    public const DEFAULT_GUEST = 'Tamu Undangan';

    public function show(Request $request, string $slug): View
    {
        $invitation = $this->findInvitation($slug);

        $guestName = $this->guestName($request->query('to'));

        $wishes = $invitation->rsvps()
            ->approved()
            ->latest()
            ->limit(200)
            ->get();

        $theme = array_key_exists($invitation->theme, Invitation::THEMES) ? $invitation->theme : 'classic-islamic';
        $akadStart = $invitation->eventStart('akad');
        $gallery = $invitation->gallery_urls;
        $coverUrl = $invitation->cover_url ?? ($gallery[0] ?? null);

        $events = collect(['akad' => 'Akad Nikah', 'resepsi' => 'Resepsi'])
            ->map(function (string $label, string $type) use ($invitation) {
                $start = $invitation->eventStart($type);

                if (! $start) {
                    return null;
                }

                return [
                    'type' => $type,
                    'label' => $label,
                    'day' => $start->translatedFormat('l'),
                    'date' => $start->translatedFormat('d F Y'),
                    'time' => $start->format('H.i') . ' ' . $invitation->timezone_label . ' – Selesai',
                    'venue' => $invitation->getAttribute("{$type}_venue"),
                    'address' => $invitation->getAttribute("{$type}_address"),
                    'maps_url' => $invitation->mapsUrl($type),
                    'calendar_url' => $invitation->googleCalendarUrl($type),
                ];
            })
            ->filter()
            ->values();

        $banks = collect($invitation->bank_accounts ?? [])
            ->filter(fn ($bank) => is_array($bank) && filled($bank['account_number'] ?? null))
            ->values();

        $config = [
            'guestName' => $guestName,
            'prefillName' => $guestName === self::DEFAULT_GUEST ? '' : $guestName,
            'countdownTarget' => $akadStart?->toIso8601String(),
            'eventEnd' => $invitation->eventEnd()?->toIso8601String(),
            'gallery' => $gallery,
            'rsvpUrl' => route('invitations.rsvp', ['slug' => $invitation->slug]),
            'wishes' => $wishes->map->toPublicArray()->values(),
            'skipCover' => session()->has('rsvp_success'),
        ];

        return view('invitations.show', [
            'invitation' => $invitation,
            'guestName' => $guestName,
            'theme' => $theme,
            'coverUrl' => $coverUrl,
            'akadDateText' => $akadStart?->translatedFormat('l, d F Y'),
            'akadDateShort' => $akadStart?->format('d . m . Y'),
            'events' => $events,
            'gallery' => $gallery,
            'banks' => $banks,
            'audioUrl' => $invitation->audio_url,
            'config' => $config,
            // Fitur 3 — kustomisasi per undangan (custom_settings)
            'fonts' => Invitation::FONT_PAIRS[$invitation->fontPairKey()],
            'customCss' => $invitation->customCssVariables(),
            'show' => collect(array_keys(Invitation::TOGGLEABLE_SECTIONS))
                ->mapWithKeys(fn (string $key) => [str_replace('show_', '', $key) => $invitation->sectionVisible($key)])
                ->all(), // ['countdown' => true, 'quote' => true, 'gallery' => true, 'gift' => true, 'rsvp' => true]
        ]);
    }

    public function storeRsvp(Request $request, string $slug): JsonResponse|RedirectResponse
    {
        $invitation = $this->findInvitation($slug);

        // Honeypot anti-spam: bot biasanya mengisi field tersembunyi "website".
        if ($request->filled('website')) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Terima kasih atas konfirmasi dan doanya.', 'rsvp' => null], 201)
                : back();
        }

        $data = $request->validate(
            [
                'guest_name' => ['required', 'string', 'max:100'],
                'attendance' => ['required', Rule::in(array_keys(InvitationRsvp::ATTENDANCE))],
                'guest_count' => ['nullable', 'integer', 'min:1', 'max:10'],
                'message' => ['nullable', 'string', 'max:1000'],
            ],
            [
                'guest_name.required' => 'Nama wajib diisi.',
                'guest_name.max' => 'Nama maksimal 100 karakter.',
                'attendance.required' => 'Silakan pilih konfirmasi kehadiran.',
                'attendance.in' => 'Pilihan kehadiran tidak valid.',
                'guest_count.integer' => 'Jumlah tamu harus berupa angka.',
                'guest_count.min' => 'Jumlah tamu minimal 1 orang.',
                'guest_count.max' => 'Jumlah tamu maksimal 10 orang.',
                'message.max' => 'Ucapan maksimal 1.000 karakter.',
            ]
        );

        $rsvp = $invitation->rsvps()->create([
            'guest_name' => Str::squish(strip_tags($data['guest_name'])),
            'attendance' => $data['attendance'],
            'guest_count' => $data['attendance'] === 'tidak_hadir' ? 0 : (int) ($data['guest_count'] ?? 1),
            'message' => filled($data['message'] ?? null) ? trim(strip_tags($data['message'])) : null,
            // is_approved mengikuti default (true). Admin bisa menyembunyikan dari CMS.
        ]);

        $message = 'Terima kasih, konfirmasi & doa Anda telah terkirim.';

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'rsvp' => $rsvp->is_approved ? $rsvp->fresh()->toPublicArray() : null,
            ], 201);
        }

        // Fallback tanpa JavaScript.
        $to = $this->guestName($request->input('to'));

        return redirect()
            ->to($invitation->guestUrl($to === self::DEFAULT_GUEST ? null : $to) . '#rsvp')
            ->with('rsvp_success', $message);
    }

    /** Undangan non-aktif tetap bisa di-preview oleh admin yang sedang login. */
    protected function findInvitation(string $slug): Invitation
    {
        return Invitation::query()
            ->where('slug', $slug)
            ->when(! auth()->check(), fn ($query) => $query->where('is_active', true))
            ->firstOrFail();
    }

    protected function guestName(mixed $raw): string
    {
        $name = is_string($raw) ? Str::of($raw)->stripTags()->squish()->limit(80, '')->toString() : '';

        return $name !== '' ? $name : self::DEFAULT_GUEST;
    }
}
