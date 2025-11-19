<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PermohonanResource\Pages;
use App\Models\Permohonan;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

use Filament\Tables\Actions\Action;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PermohonanResource extends Resource
{
    protected static ?string $model = Permohonan::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Kunjungan';
    protected static ?string $modelLabel = 'Kunjungan';
    protected static ?string $pluralModelLabel = 'Kunjungan';
    protected static ?string $slug = 'kunjungan';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama')
                    ->label('Nama')
                    ->required()
                    ->disabled()
                    ->maxLength(255),

                Forms\Components\TextInput::make('akun_sosmed')
                    ->label('Akun Sosmed')
                    ->required()
                    ->disabled()
                    ->maxLength(255),

                Forms\Components\TextInput::make('nomor_hp')
                    ->label('Nomor HP')
                    ->required()
                    ->disabled()
                    ->rule('numeric'),

                Forms\Components\Textarea::make('alamat')
                    ->label('Alamat')
                    ->rows(3)
                    ->disabled()
                    ->required(),

                Forms\Components\TextInput::make('pekerjaan')
                    ->label('Pekerjaan')
                    ->required()
                    ->disabled()
                    ->maxLength(255),

                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options([
                        'belum diverifikasi' => 'Belum Diverifikasi',
                        'sudah diverifikasi' => 'Sudah Diverifikasi',
                    ])
                    ->default('belum diverifikasi')
                    ->disabled(fn () => auth()->user()->role !== 'register')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            
            ->columns([
                Tables\Columns\TextColumn::make('no')
                    ->label('No')
                    ->rowIndex(),
        
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('akun_sosmed')
                    ->label('Akun Sosmed')
                    ->searchable(),

                Tables\Columns\TextColumn::make('nomor_hp')
                    ->label('Nomor HP')
                    ->searchable(),

                Tables\Columns\TextColumn::make('alamat')
                    ->label('Alamat')
                    ->wrap()
                    ->limit(50)
                    ->tooltip(fn ($record) => $record->alamat)
                    ->searchable(),

                Tables\Columns\TextColumn::make('pekerjaan')
                    ->label('Pekerjaan')
                    ->searchable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->colors([
                        'danger' => 'belum diverifikasi',
                        'success' => 'sudah diverifikasi',
                    ])
                    ->searchable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime()
                    ->sortable(),
            ])
            
            ->headerActions([
                Action::make('exportCsv')
                    ->label('Export Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->action(function (Table $table) {
    
                        $records = static::getEloquentQuery()->get();
    
                        return new StreamedResponse(function () use ($records) {
                            $file = fopen('php://output', 'w');
    
                            // Header CSV
                            fputcsv($file, [
                                'No',
                                'Nama',
                                'Akun Sosmed',
                                'Nomor HP',
                                'Alamat',
                                'Pekerjaan',
                                'Status',
                                'Dibuat Pada',
                            ],';');
    
                            $no = 1;
    
                            foreach ($records as $item) {
                                fputcsv($file, [
                                    $no++,
                                    $item->nama,
                                    $item->akun_sosmed,
                                    "'" . $item->nomor_hp, // diberi ' supaya Excel tidak mengubah format
                                    $item->alamat,
                                    $item->pekerjaan,
                                    $item->status === 'belum diverifikasi'
                                        ? 'Belum Diverifikasi'
                                        : 'Sudah Diverifikasi',
                                    $item->created_at
                                        ? $item->created_at->format('d/m/Y H:i')
                                        : '',
                                ],';');
                            }
    
                            fclose($file);
                        }, 200, [
                            "Content-Type"        => "text/csv",
                            "Content-Disposition" => "attachment; filename=kunjungan-export.csv",
                        ]);
                    })
            ])
        
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->modalHeading('Detail Peserta Kunjungan')
                    ->modalDescription('Informasi lengkap data ini')
                    ->color('primary')
                    ->icon('heroicon-o-eye'),
                Tables\Actions\EditAction::make()
                    ->visible(fn () => auth()->user()->role === 'register'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPermohonans::route('/'),
            'create' => Pages\CreatePermohonan::route('/create'),
            'edit' => Pages\EditPermohonan::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery();
    }

public static function canCreate(): bool
{
    return auth()->user()->role === 'register'; // hanya register yang boleh create
}

public static function canEdit($record): bool
{
    return auth()->user()->role === 'register'; // hanya register yang bisa edit (khusus status)
}

public static function canDelete($record): bool
{
    return auth()->user()->role === 'register'; // hanya register yang bisa edit (khusus status)
}

}
