<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EventResource\Pages;
use App\Filament\Resources\EventResource\RelationManagers;
use App\Models\Event;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class EventResource extends Resource
{
    protected static ?string $model = Event::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Event & Kunjungannya';

    public static function form(Form $form): Form
    {
        $user = auth()->user();

        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_event')
                    ->label('Nama Event')
                    ->required()
                    ->disabled($user->role === 'register'),

                Forms\Components\Textarea::make('deskripsi')
                    ->disabled($user->role === 'register'),

                Forms\Components\DatePicker::make('tanggal_mulai')
                    ->disabled($user->role === 'register'),

                Forms\Components\DatePicker::make('tanggal_selesai')
                    ->disabled($user->role === 'register'),

                Forms\Components\Hidden::make('slug'),
                Forms\Components\Hidden::make('link_form'),

                Forms\Components\Toggle::make('is_active')
                    ->label('Event Aktif')
                    ->default(true)
                    ->disabled($user->role === 'register'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('no')
                    ->label('No')
                    ->rowIndex(),
                Tables\Columns\TextColumn::make('nama_event')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('tanggal_mulai')->date(),
                Tables\Columns\TextColumn::make('tanggal_selesai')->date(),
                Tables\Columns\TextColumn::make('link_form')
                    ->label('Link Form')
                    ->url(fn ($record) => $record->link_form)
                    ->copyable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Lihat Pengunjung & Edit Event'),
            ])

            ->bulkActions([
                    Tables\Actions\BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\PermohonansRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEvents::route('/'),
            'create' => Pages\CreateEvent::route('/create'),
            'edit' => Pages\EditEvent::route('/{record}/edit'),
            'view-kunjungan' => Pages\ViewPermohonans::route('/{record}/kunjungan'),
        ];
    }
}
