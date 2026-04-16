<?php

namespace App\Filament\Resources;

use App\Enums\ServiceStatus;
use App\Enums\ServiceType;
use App\Filament\Resources\ServiceResource\Pages;
use App\Models\Service;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;

    protected static ?string $navigationIcon = 'heroicon-o-wrench-screwdriver';

    protected static ?string $navigationGroup = 'Gestión';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'Servicio';

    protected static ?string $pluralModelLabel = 'Servicios';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Información del Servicio')
                ->schema([
                    Forms\Components\Select::make('client_id')
                        ->label('Cliente')
                        ->relationship('client', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),

                    Forms\Components\TextInput::make('name')
                        ->label('Nombre del Servicio')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\Select::make('type')
                        ->label('Tipo de Servicio')
                        ->options(ServiceType::class)
                        ->required(),

                    Forms\Components\Select::make('status')
                        ->label('Estado')
                        ->options(ServiceStatus::class)
                        ->required()
                        ->default(ServiceStatus::Active),

                    Forms\Components\TextInput::make('assigned_personnel')
                        ->label('Personal Asignado')
                        ->maxLength(255),

                    Forms\Components\TextInput::make('monthly_value')
                        ->label('Valor Mensual')
                        ->numeric()
                        ->prefix('$')
                        ->required()
                        ->minValue(0),
                ])
                ->columns(2),

            Forms\Components\Section::make('Vigencia y Ubicación')
                ->schema([
                    Forms\Components\DatePicker::make('start_date')
                        ->label('Fecha de Inicio')
                        ->required(),

                    Forms\Components\DatePicker::make('end_date')
                        ->label('Fecha de Finalización')
                        ->nullable()
                        ->after('start_date'),

                    Forms\Components\TextInput::make('location')
                        ->label('Ubicación / Sede')
                        ->maxLength(255)
                        ->columnSpan(2),
                ])
                ->columns(2),

            Forms\Components\Section::make('Descripción')
                ->schema([
                    Forms\Components\Textarea::make('description')
                        ->label('Descripción del Servicio')
                        ->rows(4)
                        ->columnSpanFull(),
                ])
                ->collapsed(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('client.name')
                    ->label('Cliente')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Servicio')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('type')
                    ->label('Tipo')
                    ->badge(),

                Tables\Columns\TextColumn::make('assigned_personnel')
                    ->label('Personal')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('monthly_value')
                    ->label('Valor/Mes')
                    ->money('COP')
                    ->sortable(),

                Tables\Columns\TextColumn::make('start_date')
                    ->label('Inicio')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('end_date')
                    ->label('Fin')
                    ->date('d/m/Y')
                    ->placeholder('Indefinido')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('location')
                    ->label('Ubicación')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Estado')
                    ->badge(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Estado')
                    ->options(ServiceStatus::class),

                Tables\Filters\SelectFilter::make('type')
                    ->label('Tipo')
                    ->options(ServiceType::class),

                Tables\Filters\SelectFilter::make('client_id')
                    ->label('Cliente')
                    ->relationship('client', 'name')
                    ->searchable()
                    ->preload(),

                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            // ServiceResource\RelationManagers\InvoicesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListServices::route('/'),
            'create' => Pages\CreateService::route('/create'),
            'view'   => Pages\ViewService::route('/{record}'),
            'edit'   => Pages\EditService::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([SoftDeletingScope::class]);
    }
}
