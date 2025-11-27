<?php

namespace App\Filament\Resources\EventResource\RelationManagers;

use Filament\Forms;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Resources\RelationManagers\RelationManager;
use App\Exports\PermohonanExport;
use Maatwebsite\Excel\Facades\Excel;
use Filament\Tables\Actions\Action;

class PermohonansRelationManager extends RelationManager
{
    protected static string $relationship = 'permohonans';
    protected static ?string $title = 'Daftar Kunjungan';
    protected static ?string $recordTitleAttribute = 'nama';
    protected static ?string $pluralModelLabel = 'Kunjungan';
    protected static bool $useTabs = false;

    protected function getFormSchema(): array
    {
        return [
            Forms\Components\TextInput::make('nama')->label('Nama')->disabled(),
            Forms\Components\TextInput::make('akun_sosmed')->label('Akun Sosmed')->disabled(),
            Forms\Components\TextInput::make('nomor_hp')->label('Nomor HP')->disabled(),
            Forms\Components\Textarea::make('alamat')->label('Alamat')->disabled(),
            Forms\Components\TextInput::make('pekerjaan')->label('Pekerjaan')->disabled(),

            Forms\Components\Select::make('status')
                ->label('Status')
                ->options([
                    'belum diverifikasi' => 'Belum Diverifikasi',
                    'sudah diverifikasi' => 'Sudah Diverifikasi',
                ])
                ->disabled(fn () => auth()->user()->role !== 'register')
                ->required(),
        ];
    }

    public function form(Forms\Form $form): Forms\Form
    {
        return $form->schema($this->getFormSchema());
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('no')
                    ->label('No')
                    ->rowIndex(),
                Tables\Columns\TextColumn::make('nama')->label('Nama')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('nomor_hp')->label('Nomor HP')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('pekerjaan')->label('Pekerjaan')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('status')->label('Status')
                    ->badge()
                    ->colors([
                        'danger' => 'belum diverifikasi',
                        'success' => 'sudah diverifikasi',
                    ])
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')->label('Dibuat Pada')->dateTime()->sortable(),
            ])

            ->headerActions([
                Action::make('exportExcel')
                    ->label('Export Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->action(function () {
                        $event = $this->getOwnerRecord();

                        return Excel::download(
                            new PermohonanExport($event->id),
                            'kunjungan-' . str_replace(' ', '-', strtolower($event->nama_event)) . '.xlsx'
                        );
                    }),
            ])

            ->actions([
                Tables\Actions\ViewAction::make()
                    ->modalHeading('Detail Peserta Kunjungan')
                    ->modalDescription('Informasi lengkap data ini')
                    ->color('primary')
                    ->icon('heroicon-o-eye'),

                Tables\Actions\EditAction::make()
                    ->visible(fn () => auth()->user()->role === 'register'),
            ]);
    }
}
