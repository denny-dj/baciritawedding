<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InvitationResource\Pages;
use App\Filament\Resources\InvitationResource\RelationManagers\RsvpsRelationManager;
use App\Models\Invitation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class InvitationResource extends Resource
{
    protected static ?string $model = Invitation::class;

    protected static ?string $navigationIcon = 'heroicon-o-envelope-open';

    protected static ?string $navigationLabel = 'Undangan Digital';
    protected static ?string $navigationGroup = 'Booking & Klien';

    protected static ?string $modelLabel = 'Undangan Digital';

    protected static ?string $pluralModelLabel = 'Undangan Digital';

    protected static ?string $slug = 'undangan-digital';

    protected static ?string $recordTitleAttribute = 'slug';

    protected static ?int $navigationSort = 3;

    // ==================================================================
    // FORM
    // ==================================================================

    public static function form(Form $form): Form
    {
        // Slug otomatis dari nama panggilan mempelai (hanya saat membuat baru).
        $autoSlug = function (Get $get, Set $set, string $operation): void {
            if ($operation !== 'create') {
                return;
            }

            $set('slug', Str::slug(trim(($get('groom_name') ?? '') . ' ' . ($get('bride_name') ?? ''))));
        };

        return $form->schema([
            Forms\Components\Tabs::make('Data Undangan')
                ->columnSpanFull()
                ->persistTabInQueryString()
                ->tabs([

                    // ---------------------------------------------------
                    Forms\Components\Tabs\Tab::make('1. Pengaturan & Tema')
                        ->icon('heroicon-o-cog-6-tooth')
                        ->schema([
                            Forms\Components\TextInput::make('slug')
                                ->label('Slug / Alamat Undangan')
                                ->prefix('/u/')
                                ->required()
                                ->maxLength(100)
                                ->alphaDash()
                                ->unique(ignoreRecord: true)
                                ->dehydrateStateUsing(fn (?string $state) => Str::slug((string) $state))
                                ->helperText('Terisi otomatis dari nama mempelai, contoh: raka-nadya → ' . url('/u/raka-nadya')),

                            Forms\Components\Select::make('theme')
                                ->label('Tema Undangan')
                                ->options(Invitation::THEMES)
                                ->default('classic-islamic')
                                ->required()
                                ->live()
                                ->native(false)
                                ->helperText('Warna, font & section bisa disesuaikan lagi di tab "5. Kustomisasi Tampilan".'),

                            Forms\Components\Select::make('timezone')
                                ->label('Zona Waktu Acara')
                                ->options([
                                    'Asia/Jakarta' => 'WIB (Asia/Jakarta)',
                                    'Asia/Makassar' => 'WITA (Asia/Makassar)',
                                    'Asia/Jayapura' => 'WIT (Asia/Jayapura)',
                                ])
                                ->default(Invitation::DEFAULT_TIMEZONE)
                                ->required()
                                ->native(false)
                                ->helperText('Dipakai untuk hitung mundur & Google Calendar.'),

                            Forms\Components\Toggle::make('is_active')
                                ->label('Undangan Aktif (bisa diakses publik)')
                                ->default(true)
                                ->inline(false),
                        ])
                        ->columns(2),

                    // ---------------------------------------------------
                    Forms\Components\Tabs\Tab::make('2. Data Mempelai')
                        ->icon('heroicon-o-heart')
                        ->schema([
                            Forms\Components\Section::make('Mempelai Pria')
                                ->schema([
                                    Forms\Components\TextInput::make('groom_name')
                                        ->label('Nama Panggilan')
                                        ->required()
                                        ->maxLength(80)
                                        ->live(onBlur: true)
                                        ->afterStateUpdated($autoSlug),
                                    Forms\Components\TextInput::make('groom_full_name')
                                        ->label('Nama Lengkap & Gelar')
                                        ->maxLength(150),
                                    Forms\Components\Textarea::make('groom_parents')
                                        ->label('Keterangan Orang Tua')
                                        ->placeholder('Putra pertama dari Bapak ... & Ibu ...')
                                        ->rows(2)
                                        ->columnSpanFull(),
                                    Forms\Components\FileUpload::make('groom_photo')
                                        ->label('Foto Mempelai Pria')
                                        ->disk('public')
                                        ->directory('invitations/couples')
                                        ->visibility('public')
                                        ->image()
                                        ->imageEditor()
                                        ->imageEditorAspectRatios(['3:4', '1:1'])
                                        ->maxSize(4096)
                                        ->columnSpanFull(),
                                ])
                                ->columns(2)
                                ->collapsible(),

                            Forms\Components\Section::make('Mempelai Wanita')
                                ->schema([
                                    Forms\Components\TextInput::make('bride_name')
                                        ->label('Nama Panggilan')
                                        ->required()
                                        ->maxLength(80)
                                        ->live(onBlur: true)
                                        ->afterStateUpdated($autoSlug),
                                    Forms\Components\TextInput::make('bride_full_name')
                                        ->label('Nama Lengkap & Gelar')
                                        ->maxLength(150),
                                    Forms\Components\Textarea::make('bride_parents')
                                        ->label('Keterangan Orang Tua')
                                        ->placeholder('Putri kedua dari Bapak ... & Ibu ...')
                                        ->rows(2)
                                        ->columnSpanFull(),
                                    Forms\Components\FileUpload::make('bride_photo')
                                        ->label('Foto Mempelai Wanita')
                                        ->disk('public')
                                        ->directory('invitations/couples')
                                        ->visibility('public')
                                        ->image()
                                        ->imageEditor()
                                        ->imageEditorAspectRatios(['3:4', '1:1'])
                                        ->maxSize(4096)
                                        ->columnSpanFull(),
                                ])
                                ->columns(2)
                                ->collapsible(),

                            Forms\Components\Section::make('Kutipan Doa')
                                ->schema([
                                    Forms\Components\TextInput::make('quote_title')
                                        ->label('Sumber Kutipan')
                                        ->default(Invitation::DEFAULT_QUOTE_TITLE)
                                        ->maxLength(255),
                                    Forms\Components\Textarea::make('quote_text')
                                        ->label('Isi Kutipan')
                                        ->default(Invitation::DEFAULT_QUOTE_TEXT)
                                        ->rows(4),
                                ])
                                ->collapsible(),
                        ]),

                    // ---------------------------------------------------
                    Forms\Components\Tabs\Tab::make('3. Waktu & Lokasi Acara')
                        ->icon('heroicon-o-map-pin')
                        ->schema([
                            Forms\Components\Section::make('Akad Nikah')
                                ->schema([
                                    Forms\Components\DatePicker::make('akad_date')
                                        ->label('Tanggal Akad')
                                        ->required()
                                        ->native(false)
                                        ->displayFormat('d F Y')
                                        ->closeOnDateSelection(),
                                    Forms\Components\TimePicker::make('akad_time')
                                        ->label('Jam Mulai')
                                        ->seconds(false)
                                        ->required(),
                                    Forms\Components\TextInput::make('akad_venue')
                                        ->label('Nama Tempat')
                                        ->placeholder('Masjid Raya ...')
                                        ->maxLength(255)
                                        ->columnSpanFull(),
                                    Forms\Components\Textarea::make('akad_address')
                                        ->label('Alamat Lengkap')
                                        ->rows(2)
                                        ->columnSpanFull(),
                                    Forms\Components\TextInput::make('akad_maps_url')
                                        ->label('Link Google Maps')
                                        ->url()
                                        ->placeholder('https://maps.app.goo.gl/...')
                                        ->helperText('Kosongkan untuk memakai pencarian otomatis dari nama tempat & alamat.')
                                        ->columnSpanFull(),
                                ])
                                ->columns(2),

                            Forms\Components\Section::make('Resepsi (opsional)')
                                ->schema([
                                    Forms\Components\DatePicker::make('resepsi_date')
                                        ->label('Tanggal Resepsi')
                                        ->native(false)
                                        ->displayFormat('d F Y')
                                        ->closeOnDateSelection(),
                                    Forms\Components\TimePicker::make('resepsi_time')
                                        ->label('Jam Mulai')
                                        ->seconds(false)
                                        ->requiredWith('resepsi_date'),
                                    Forms\Components\TextInput::make('resepsi_venue')
                                        ->label('Nama Tempat')
                                        ->maxLength(255)
                                        ->columnSpanFull(),
                                    Forms\Components\Textarea::make('resepsi_address')
                                        ->label('Alamat Lengkap')
                                        ->rows(2)
                                        ->columnSpanFull(),
                                    Forms\Components\TextInput::make('resepsi_maps_url')
                                        ->label('Link Google Maps')
                                        ->url()
                                        ->placeholder('https://maps.app.goo.gl/...')
                                        ->columnSpanFull(),
                                ])
                                ->columns(2)
                                ->collapsible(),
                        ]),

                    // ---------------------------------------------------
                    Forms\Components\Tabs\Tab::make('4. Galeri, Musik & Amplop Digital')
                        ->icon('heroicon-o-photo')
                        ->schema([
                            Forms\Components\Section::make('Foto Sampul & Galeri')
                                ->schema([
                                    Forms\Components\FileUpload::make('cover_image')
                                        ->label('Foto Sampul (Cover)')
                                        ->helperText('Disarankan foto potret (vertikal), maks. 4 MB.')
                                        ->disk('public')
                                        ->directory('invitations/covers')
                                        ->visibility('public')
                                        ->image()
                                        ->imageEditor()
                                        ->imageResizeMode('contain')
                                        ->imageResizeTargetWidth('1600')
                                        ->maxSize(4096),
                                    Forms\Components\FileUpload::make('gallery_images')
                                        ->label('Galeri Foto Prewedding')
                                        ->helperText('Bisa pilih banyak sekaligus & diurutkan dengan drag. Maks. 24 foto.')
                                        ->disk('public')
                                        ->directory('invitations/gallery')
                                        ->visibility('public')
                                        ->image()
                                        ->multiple()
                                        ->reorderable()
                                        ->appendFiles()
                                        ->panelLayout('grid')
                                        ->imageResizeMode('contain')
                                        ->imageResizeTargetWidth('1600')
                                        ->maxFiles(24)
                                        ->maxSize(4096),
                                ]),

                            Forms\Components\Section::make('Musik Latar')
                                ->schema([
                                    Forms\Components\FileUpload::make('audio_file')
                                        ->label('File Musik (MP3, opsional)')
                                        ->helperText('Diputar otomatis saat tamu menekan "Buka Undangan". Maks. 10 MB.')
                                        ->disk('public')
                                        ->directory('invitations/audio')
                                        ->visibility('public')
                                        ->acceptedFileTypes(['audio/mpeg', 'audio/mp3', 'audio/mp4', 'audio/x-m4a', 'audio/ogg', 'audio/wav'])
                                        ->maxSize(10240),
                                ]),

                            Forms\Components\Section::make('Amplop Digital')
                                ->schema([
                                    Forms\Components\Repeater::make('bank_accounts')
                                        ->label('Rekening Bank / E-Wallet')
                                        ->schema([
                                            Forms\Components\TextInput::make('bank_name')
                                                ->label('Bank / E-Wallet')
                                                ->placeholder('BSI, BCA, Mandiri, DANA, GoPay ...')
                                                ->datalist(['BSI', 'BCA', 'BRI', 'BNI', 'Mandiri', 'Bank SulutGo', 'DANA', 'GoPay', 'OVO', 'ShopeePay'])
                                                ->required()
                                                ->maxLength(50),
                                            Forms\Components\TextInput::make('account_number')
                                                ->label('Nomor Rekening / HP')
                                                ->required()
                                                ->maxLength(40),
                                            Forms\Components\TextInput::make('account_holder')
                                                ->label('Atas Nama')
                                                ->required()
                                                ->maxLength(100),
                                        ])
                                        ->columns(3)
                                        ->defaultItems(0)
                                        ->reorderable()
                                        ->collapsible()
                                        ->itemLabel(fn (array $state): ?string => filled($state['bank_name'] ?? null)
                                            ? trim(($state['bank_name'] ?? '') . ' — ' . ($state['account_holder'] ?? ''), ' —')
                                            : null)
                                        ->addActionLabel('Tambah Rekening / E-Wallet'),
                                ]),
                        ]),

                    // ---------------------------------------------------
                    // Fitur 3 — Kustomisasi per undangan (kolom JSON custom_settings)
                    Forms\Components\Tabs\Tab::make('5. Kustomisasi Tampilan')
                        ->icon('heroicon-o-swatch')
                        ->schema([
                            Forms\Components\Section::make('Warna')
                                ->description('Kosongkan untuk memakai warna bawaan tema. Perubahan langsung berlaku setelah disimpan.')
                                ->schema([
                                    Forms\Components\ColorPicker::make('custom_settings.bg_color')
                                        ->label('Warna Latar Utama')
                                        ->hex()
                                        ->helperText(fn (Get $get) => 'Bawaan tema: ' . (Invitation::THEME_COLORS[$get('theme')]['bg'] ?? '-')),
                                    Forms\Components\ColorPicker::make('custom_settings.accent_color')
                                        ->label('Warna Aksen (tombol, ornamen)')
                                        ->hex()
                                        ->helperText(fn (Get $get) => 'Bawaan tema: ' . (Invitation::THEME_COLORS[$get('theme')]['accent'] ?? '-')),
                                    Forms\Components\ColorPicker::make('custom_settings.text_color')
                                        ->label('Warna Teks')
                                        ->hex()
                                        ->helperText(fn (Get $get) => 'Bawaan tema: ' . (Invitation::THEME_COLORS[$get('theme')]['text'] ?? '-')),
                                ])
                                ->columns(3),

                            Forms\Components\Section::make('Tipografi')
                                ->schema([
                                    Forms\Components\Select::make('custom_settings.font_pair')
                                        ->label('Pasangan Font (Judul Serif + Teks Sans)')
                                        ->options(collect(Invitation::FONT_PAIRS)->map(fn (array $f) => $f['label'])->all())
                                        ->placeholder('Ikuti bawaan tema')
                                        ->native(false)
                                        ->helperText(fn (Get $get) => 'Bawaan tema: ' . (Invitation::FONT_PAIRS[Invitation::THEME_FONTS[$get('theme')] ?? 'bodoni-jost']['label'] ?? '-')),
                                ]),

                            Forms\Components\Section::make('Tampilkan / Sembunyikan Section')
                                ->description('Section yang dimatikan tidak muncul di halaman undangan tamu.')
                                ->schema(
                                    collect(Invitation::TOGGLEABLE_SECTIONS)
                                        ->map(fn (string $label, string $key) => Forms\Components\Toggle::make('custom_settings.' . $key)
                                            ->label($label)
                                            ->default(true)
                                            ->formatStateUsing(fn ($state) => $state === null ? true : (bool) $state)
                                            ->inline(false))
                                        ->values()
                                        ->all()
                                )
                                ->columns(3),
                        ]),
                ]),
        ]);
    }

    // ==================================================================
    // TABLE
    // ==================================================================

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('cover_image')
                    ->label('Sampul')
                    ->disk('public')
                    ->square()
                    ->size(48),

                Tables\Columns\TextColumn::make('couple')
                    ->label('Mempelai')
                    ->state(fn (Invitation $record) => $record->couple_names)
                    ->description(fn (Invitation $record) => '/u/' . $record->slug)
                    ->searchable(['groom_name', 'bride_name', 'slug'])
                    ->weight('medium')
                    ->copyable()
                    ->copyableState(fn (Invitation $record) => $record->guestUrl())
                    ->copyMessage('Link undangan disalin'),

                Tables\Columns\TextColumn::make('theme')
                    ->label('Tema')
                    ->badge()
                    ->formatStateUsing(fn (?string $state) => Str::before(Invitation::THEMES[$state] ?? (string) $state, ' ('))
                    ->color(fn (?string $state) => match ($state) {
                        'monochrome-editorial' => 'gray',
                        'classic-islamic' => 'success',
                        'sage-botanical' => 'info',
                        'royal-gold' => 'primary',
                        default => 'warning',
                    }),

                Tables\Columns\TextColumn::make('akad_date')
                    ->label('Tanggal Akad')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('rsvps_count')
                    ->label('RSVP')
                    ->counts('rsvps')
                    ->badge()
                    ->color('info')
                    ->alignCenter(),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Aktif'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('akad_date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('theme')
                    ->label('Tema')
                    ->options(Invitation::THEMES),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status Aktif'),
            ])
            ->actions([
                Tables\Actions\Action::make('bukaUndangan')
                    ->label('Buka Undangan')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('gray')
                    ->url(fn (Invitation $record) => $record->guestUrl())
                    ->openUrlInNewTab(),

                static::guestLinkTableAction(),

                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Belum ada undangan digital')
            ->emptyStateDescription('Klik "Buat Undangan Digital" untuk membuat undangan klien pertama.');
    }

    // ==================================================================
    // GENERATOR LINK TAMU (dipakai di tabel & halaman Edit)
    // ==================================================================

    public static function guestLinkTableAction(): Tables\Actions\Action
    {
        return Tables\Actions\Action::make('buatLinkTamu')
            ->label('Buat Link Tamu')
            ->icon('heroicon-o-link')
            ->color('primary')
            ->modalHeading(fn (Invitation $record) => 'Buat Link Tamu — ' . $record->couple_names)
            ->modalDescription('Tulis nama tamu, link personal & pesan WhatsApp akan dibuat otomatis.')
            ->modalIcon('heroicon-o-link')
            ->modalWidth('3xl')
            ->modalSubmitAction(false)
            ->modalCancelActionLabel('Tutup')
            ->form(fn (Invitation $record) => static::guestLinkSchema($record));
    }

    /** Skema form modal "Buat Link Tamu". */
    public static function guestLinkSchema(Invitation $record): array
    {
        return [
            Forms\Components\Textarea::make('guest_names')
                ->label('Daftar Nama Tamu')
                ->placeholder("Satu tamu per baris. Nomor WA opsional, pisahkan dengan tanda |\n\nBapak H. Ahmad & Keluarga | 081234567890\nIbu Siti Rahma\nKeluarga Besar Pak Yusuf | +62 812 9876 5432")
                ->rows(6)
                ->live(debounce: 500)
                ->helperText('Kosongkan untuk membuat link umum tanpa nama. Bisa juga tempel langsung 2 kolom (Nama, Nomor) dari Excel. Maks. 200 tamu sekali buat.'),

            Forms\Components\Placeholder::make('generated_links')
                ->hiddenLabel()
                ->content(fn (Get $get): HtmlString => static::renderGuestLinks($record, (string) $get('guest_names'))),
        ];
    }

    /** Daftar link tamu + tombol Salin & Kirim via WhatsApp (dirender di modal). */
    protected static function renderGuestLinks(Invitation $record, string $raw): HtmlString
    {
        $guests = collect(preg_split('/\R/u', $raw) ?: [])
            ->map(function (string $line) {
                $parts = preg_split('/\s*[|\t;]\s*/u', trim($line), 2);
                $name = trim(preg_replace('/\s+/u', ' ', $parts[0] ?? ''));

                return ['name' => $name, 'phone' => trim($parts[1] ?? '')];
            })
            ->filter(fn (array $guest) => $guest['name'] !== '')
            ->unique('name')
            ->take(200)
            ->values();

        if ($guests->isEmpty()) {
            $guests = collect([['name' => null, 'phone' => '']]);
        }

        $items = $guests->map(fn (array $guest) => [
            'name' => $guest['name'],
            'phone' => Invitation::normalizePhone($guest['phone']),
            'url' => $record->guestUrl($guest['name']),
            'wa' => $record->whatsappShareUrl($guest['name'], $guest['phone']),
        ]);

        $copyAll = $items
            ->map(fn (array $item) => ($item['name'] ? $item['name'] . ': ' : '') . $item['url'])
            ->implode("\n");

        $border = 'border:1px solid rgba(127,127,127,.25);border-radius:12px;';

        $html = '<div style="display:flex;flex-direction:column;gap:10px;">';
        $html .= '<div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">'
            . '<span style="font-size:13px;opacity:.75;">' . e($items->count() . ' link siap dibagikan') . '</span>'
            . static::copyButton($copyAll, 'Salin Semua Link')
            . '</div>';

        foreach ($items as $item) {
            $label = $item['name'] ?? 'Link umum (tanpa nama tamu)';
            $waLabel = $item['phone'] ? 'Kirim ke ' . $item['phone'] : 'Kirim via WhatsApp';

            $html .= '<div style="' . $border . 'padding:10px 12px;display:flex;align-items:center;gap:10px;flex-wrap:wrap;">'
                . '<div style="min-width:0;flex:1 1 260px;">'
                . '<div style="font-size:14px;font-weight:600;">' . e($label) . '</div>'
                . '<div style="font-size:12px;opacity:.7;word-break:break-all;">' . e($item['url']) . '</div>'
                . '</div>'
                . '<div style="display:flex;gap:8px;flex-shrink:0;">'
                . static::copyButton($item['url'], 'Salin Link')
                . '<a href="' . e($item['wa']) . '" target="_blank" rel="noopener" '
                . 'style="display:inline-flex;align-items:center;gap:6px;padding:6px 12px;border-radius:8px;background:#16a34a;color:#fff;font-size:12px;font-weight:600;text-decoration:none;white-space:nowrap;">'
                . '<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.06 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.48.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35zM12.04 21.5h-.01a9.43 9.43 0 0 1-4.8-1.31l-.35-.2-3.57.93.95-3.48-.22-.36a9.41 9.41 0 0 1-1.45-5.03c0-5.2 4.24-9.44 9.45-9.44 2.52 0 4.89.98 6.67 2.77a9.37 9.37 0 0 1 2.76 6.68c0 5.2-4.24 9.44-9.43 9.44zm8.03-17.47A11.3 11.3 0 0 0 12.04.7C5.78.7.68 5.8.68 12.06c0 2 .52 3.95 1.52 5.67L.58 23.3l5.7-1.5a11.33 11.33 0 0 0 5.75 1.47h.01c6.26 0 11.36-5.1 11.36-11.36 0-3.03-1.18-5.89-3.33-8.03z"/></svg>'
                . e($waLabel) . '</a>'
                . '</div>'
                . '</div>';
        }

        $html .= '</div>';

        return new HtmlString($html);
    }

    /** Tombol salin ke clipboard (Alpine.js bawaan Filament, dengan fallback non-HTTPS). */
    protected static function copyButton(string $text, string $label): string
    {
        $onClick = "const t = \$el.dataset.copy; const done = () => { copied = true; setTimeout(() => copied = false, 1600) }; "
            . "if (navigator.clipboard && window.isSecureContext) { navigator.clipboard.writeText(t).then(done) } "
            . "else { const a = document.createElement('textarea'); a.value = t; a.style.position = 'fixed'; a.style.opacity = '0'; "
            . "document.body.appendChild(a); a.select(); document.execCommand('copy'); a.remove(); done() }";

        return '<button type="button" x-data="{ copied: false }" data-copy="' . e($text) . '" x-on:click="' . e($onClick) . '" '
            . 'style="display:inline-flex;align-items:center;padding:6px 12px;border-radius:8px;border:1px solid rgba(127,127,127,.35);background:transparent;font-size:12px;font-weight:600;cursor:pointer;white-space:nowrap;">'
            . '<span x-text="copied ? \'Tersalin ✓\' : \'' . e($label) . '\'">' . e($label) . '</span>'
            . '</button>';
    }

    // ==================================================================

    public static function getRelations(): array
    {
        return [
            RsvpsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInvitations::route('/'),
            'create' => Pages\CreateInvitation::route('/create'),
            'edit' => Pages\EditInvitation::route('/{record}/edit'),
        ];
    }
}
