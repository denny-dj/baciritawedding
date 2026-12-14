<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SiteSettingResource\Pages;
use App\Models\SiteSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;

class SiteSettingResource extends Resource
{
    protected static ?string $model = SiteSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static ?string $navigationGroup = 'Pengaturan Situs';

    protected static ?string $navigationLabel = 'Konfigurasi Umum & WhatsApp';

    protected static ?string $modelLabel = 'Pengaturan Situs';

    protected static ?string $pluralModelLabel = 'Pengaturan Situs';

    protected static ?string $slug = 'pengaturan-whatsapp';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Tombol WhatsApp')
                    ->description('Mengatur nomor, teks tombol, dan pesan awal untuk semua tombol WhatsApp di halaman depan.')
                    ->icon('heroicon-o-chat-bubble-oval-left-ellipsis')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Toggle::make('is_whatsapp_active')
                            ->label('Aktifkan tombol WhatsApp di website')
                            ->helperText('Jika dimatikan, tombol mengambang dan semua tombol konsultasi WA di halaman depan disembunyikan.')
                            ->onColor('success')
                            ->default(true)
                            ->inline(false)
                            ->live()
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('whatsapp_number')
                            ->label('Nomor WhatsApp')
                            ->tel()
                            ->placeholder('0812 3456 7890')
                            ->prefixIcon('heroicon-o-phone')
                            ->helperText('Boleh diawali 08, 62, atau +62. Sistem otomatis mengubahnya ke format 628xxx.')
                            ->maxLength(30)
                            ->regex('/^[0-9+\-\s().]+$/')
                            ->required(fn (Get $get): bool => (bool) $get('is_whatsapp_active'))
                            ->validationMessages([
                                'required' => 'Nomor WhatsApp wajib diisi saat tombol WhatsApp diaktifkan.',
                                'regex'    => 'Nomor hanya boleh berisi angka, spasi, tanda +, -, atau kurung.',
                            ])
                            ->live(onBlur: true),

                        Forms\Components\TextInput::make('whatsapp_button_text')
                            ->label('Teks Tombol')
                            ->placeholder('Konsultasi via WhatsApp')
                            ->default('Konsultasi via WhatsApp')
                            ->required()
                            ->maxLength(60),

                        Forms\Components\Textarea::make('whatsapp_default_message')
                            ->label('Template Pesan Awal')
                            ->placeholder('Halo Bacirita Wedding, saya ingin konsultasi mengenai rencana pernikahan saya.')
                            ->helperText('Pesan ini otomatis terisi saat klien membuka WhatsApp. Untuk tombol konsep galeri dan tanggal kalender, detail konsep/tanggal ditambahkan otomatis di bawah pesan ini.')
                            ->rows(4)
                            ->maxLength(1000)
                            ->live(onBlur: true)
                            ->columnSpanFull(),

                        Forms\Components\Placeholder::make('whatsapp_preview')
                            ->label('Pratinjau Link')
                            ->content(function (Get $get): HtmlString|string {
                                $number = SiteSetting::normalizePhone($get('whatsapp_number'));

                                if (! $number) {
                                    return 'Isi nomor WhatsApp untuk melihat pratinjau link.';
                                }

                                $message = trim((string) $get('whatsapp_default_message'));
                                $url = 'https://wa.me/' . $number . ($message !== '' ? '?text=' . rawurlencode($message) : '');

                                return new HtmlString(
                                    '<a href="' . e($url) . '" target="_blank" rel="noopener" '
                                    . 'style="text-decoration:underline;font-weight:600">wa.me/' . e($number) . '</a>'
                                    . ' <span style="opacity:.6">— klik untuk uji coba</span>'
                                );
                            })
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Media Sosial')
                    ->description('Digunakan pada strip Instagram dan footer halaman depan.')
                    ->icon('heroicon-o-camera')
                    ->schema([
                        Forms\Components\TextInput::make('instagram_url')
                            ->label('URL Instagram')
                            ->url()
                            ->placeholder('https://instagram.com/nama_akun')
                            ->prefixIcon('heroicon-o-link')
                            ->maxLength(255),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('whatsapp_number')
                    ->label('Nomor WA')
                    ->placeholder('Belum diisi'),

                Tables\Columns\TextColumn::make('formatted_whatsapp')
                    ->label('Format wa.me')
                    ->placeholder('-')
                    ->copyable(),

                Tables\Columns\TextColumn::make('whatsapp_button_text')
                    ->label('Teks Tombol'),

                Tables\Columns\ToggleColumn::make('is_whatsapp_active')
                    ->label('Aktif'),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Terakhir Diubah')
                    ->dateTime('d M Y H:i'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->paginated(false);
    }

    /**
     * Pengaturan bersifat tunggal (single record).
     */
    public static function canCreate(): bool
    {
        return SiteSetting::query()->doesntExist();
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListSiteSettings::route('/'),
            'create' => Pages\CreateSiteSetting::route('/create'),
            'edit'   => Pages\EditSiteSetting::route('/{record}/edit'),
        ];
    }
}
