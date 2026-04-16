<?php

namespace App\Filament\Resources;

use App\Enums\ClientStatus;
use App\Filament\Resources\ClientResource\Pages;
use App\Models\Client;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ClientResource extends Resource
{
    protected static ?string $model = Client::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'Gestión';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'Cliente';

    protected static ?string $pluralModelLabel = 'Clientes';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Información Principal')
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->label('Nombre / Razón Social')
                        ->required()
                        ->maxLength(255)
                        ->columnSpan(2),

                    Forms\Components\Select::make('document_type')
                        ->label('Tipo de Documento')
                        ->options([
                            'CC'  => 'Cédula de Ciudadanía',
                            'NIT' => 'NIT',
                            'CE'  => 'Cédula de Extranjería',
                            'PP'  => 'Pasaporte',
                        ])
                        ->required(),

                    Forms\Components\TextInput::make('document_number')
                        ->label('Número de Documento')
                        ->required()
                        ->maxLength(50),

                    Forms\Components\Select::make('status')
                        ->label('Estado')
                        ->options(ClientStatus::class)
                        ->required()
                        ->default(ClientStatus::Active),
                ])
                ->columns(2),

            Forms\Components\Section::make('Información de Contacto')
                ->schema([
                    Forms\Components\TextInput::make('email')
                        ->label('Correo Electrónico')
                        ->email()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('phone')
                        ->label('Teléfono')
                        ->tel()
                        ->maxLength(20),

                    Forms\Components\TextInput::make('mobile')
                        ->label('Celular')
                        ->tel()
                        ->maxLength(20),

                    Forms\Components\TextInput::make('contact_name')
                        ->label('Nombre del Contacto')
                        ->maxLength(255),

                    Forms\Components\TextInput::make('contact_phone')
                        ->label('Teléfono del Contacto')
                        ->tel()
                        ->maxLength(20),
                ])
                ->columns(2),

            Forms\Components\Section::make('Ubicación')
                ->schema([
                    Forms\Components\Textarea::make('address')
                        ->label('Dirección')
                        ->rows(2)
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make('city')
                        ->label('Ciudad')
                        ->maxLength(100),

                    Forms\Components\TextInput::make('department')
                        ->label('Departamento')
                        ->maxLength(100),
                ])
                ->columns(2),

            Forms\Components\Section::make('Notas')
                ->schema([
                    Forms\Components\Textarea::make('notes')
                        ->label('Notas')
                        ->rows(3)
                        ->columnSpanFull(),
                ])
                ->collapsed(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nombre')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('document_type')
                    ->label('Tipo Doc.')
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('document_number')
                    ->label('Documento')
                    ->searchable(),

                Tables\Columns\TextColumn::make('email')
                    ->label('Correo')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('phone')
                    ->label('Teléfono')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('city')
                    ->label('Ciudad')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Estado')
                    ->badge(),

                Tables\Columns\TextColumn::make('services_count')
                    ->label('Servicios')
                    ->counts('services')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Creado')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Estado')
                    ->options(ClientStatus::class),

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
            ->defaultSort('name');
    }

    public static function getRelations(): array
    {
        return [
            // ClientResource\RelationManagers\ServicesRelationManager::class,
            // ClientResource\RelationManagers\InvoicesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListClients::route('/'),
            'create' => Pages\CreateClient::route('/create'),
            'view'   => Pages\ViewClient::route('/{record}'),
            'edit'   => Pages\EditClient::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([SoftDeletingScope::class]);
    }
}
