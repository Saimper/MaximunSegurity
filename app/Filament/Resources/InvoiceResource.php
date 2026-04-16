<?php

namespace App\Filament\Resources;

use App\Enums\InvoiceStatus;
use App\Filament\Resources\InvoiceResource\Pages;
use App\Models\Invoice;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class InvoiceResource extends Resource
{
    protected static ?string $model = Invoice::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'Facturación';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'Factura';

    protected static ?string $pluralModelLabel = 'Facturas';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Datos de la Factura')
                ->schema([
                    Forms\Components\TextInput::make('invoice_number')
                        ->label('Número de Factura')
                        ->disabled()
                        ->placeholder('Se genera automáticamente')
                        ->dehydrated(false),

                    Forms\Components\Select::make('status')
                        ->label('Estado')
                        ->options(InvoiceStatus::class)
                        ->required()
                        ->default(InvoiceStatus::Pending),

                    Forms\Components\Select::make('client_id')
                        ->label('Cliente')
                        ->relationship('client', 'name')
                        ->searchable()
                        ->preload()
                        ->required()
                        ->reactive()
                        ->afterStateUpdated(fn ($set) => $set('service_id', null)),

                    Forms\Components\Select::make('service_id')
                        ->label('Servicio')
                        ->relationship(
                            'service',
                            'name',
                            fn (Builder $query, Forms\Get $get) =>
                                $query->where('client_id', $get('client_id'))
                        )
                        ->searchable()
                        ->preload()
                        ->nullable(),
                ])
                ->columns(2),

            Forms\Components\Section::make('Fechas')
                ->schema([
                    Forms\Components\DatePicker::make('issue_date')
                        ->label('Fecha de Emisión')
                        ->required()
                        ->default(now()),

                    Forms\Components\DatePicker::make('due_date')
                        ->label('Fecha de Vencimiento')
                        ->required()
                        ->after('issue_date'),

                    Forms\Components\DatePicker::make('paid_date')
                        ->label('Fecha de Pago')
                        ->nullable(),
                ])
                ->columns(3),

            Forms\Components\Section::make('Valores')
                ->schema([
                    Forms\Components\TextInput::make('subtotal')
                        ->label('Subtotal')
                        ->numeric()
                        ->prefix('$')
                        ->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated(function ($state, Forms\Set $set, Forms\Get $get) {
                            $taxRate = (float) ($get('tax_rate') ?? 0);
                            $taxAmount = ($state * $taxRate) / 100;
                            $set('tax_amount', round($taxAmount, 2));
                            $set('total', round($state + $taxAmount, 2));
                        }),

                    Forms\Components\TextInput::make('tax_rate')
                        ->label('Tasa de IVA (%)')
                        ->numeric()
                        ->suffix('%')
                        ->default(19)
                        ->live(onBlur: true)
                        ->afterStateUpdated(function ($state, Forms\Set $set, Forms\Get $get) {
                            $subtotal = (float) ($get('subtotal') ?? 0);
                            $taxAmount = ($subtotal * $state) / 100;
                            $set('tax_amount', round($taxAmount, 2));
                            $set('total', round($subtotal + $taxAmount, 2));
                        }),

                    Forms\Components\TextInput::make('tax_amount')
                        ->label('Valor IVA')
                        ->numeric()
                        ->prefix('$')
                        ->disabled()
                        ->dehydrated(),

                    Forms\Components\TextInput::make('total')
                        ->label('Total')
                        ->numeric()
                        ->prefix('$')
                        ->required()
                        ->disabled()
                        ->dehydrated(),

                    Forms\Components\TextInput::make('amount_paid')
                        ->label('Monto Pagado')
                        ->numeric()
                        ->prefix('$')
                        ->default(0)
                        ->disabled(),
                ])
                ->columns(3),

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
                Tables\Columns\TextColumn::make('invoice_number')
                    ->label('N° Factura')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('client.name')
                    ->label('Cliente')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('service.name')
                    ->label('Servicio')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('issue_date')
                    ->label('Emisión')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('due_date')
                    ->label('Vencimiento')
                    ->date('d/m/Y')
                    ->sortable()
                    ->color(fn (Invoice $record): string =>
                        $record->isOverdue() ? 'danger' : 'gray'
                    ),

                Tables\Columns\TextColumn::make('total')
                    ->label('Total')
                    ->money('COP')
                    ->sortable(),

                Tables\Columns\TextColumn::make('amount_paid')
                    ->label('Pagado')
                    ->money('COP')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Estado')
                    ->badge(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Estado')
                    ->options(InvoiceStatus::class),

                Tables\Filters\SelectFilter::make('client_id')
                    ->label('Cliente')
                    ->relationship('client', 'name')
                    ->searchable()
                    ->preload(),

                Tables\Filters\Filter::make('overdue')
                    ->label('Vencidas')
                    ->query(fn (Builder $query) => $query
                        ->where('status', InvoiceStatus::Pending)
                        ->where('due_date', '<', now())
                    ),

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
            ->defaultSort('issue_date', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            // InvoiceResource\RelationManagers\PaymentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListInvoices::route('/'),
            'create' => Pages\CreateInvoice::route('/create'),
            'view'   => Pages\ViewInvoice::route('/{record}'),
            'edit'   => Pages\EditInvoice::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([SoftDeletingScope::class]);
    }
}
