<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaymentResource\Pages;
use App\Models\Payment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationGroup = 'Facturación';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'Pago';

    protected static ?string $pluralModelLabel = 'Pagos';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Información del Pago')
                ->schema([
                    Forms\Components\Select::make('invoice_id')
                        ->label('Factura')
                        ->relationship('invoice', 'invoice_number')
                        ->searchable()
                        ->preload()
                        ->required()
                        ->getOptionLabelFromRecordUsing(fn ($record) =>
                            "{$record->invoice_number} — {$record->client->name} — $".number_format($record->total, 2)
                        ),

                    Forms\Components\TextInput::make('amount')
                        ->label('Monto')
                        ->numeric()
                        ->prefix('$')
                        ->required()
                        ->minValue(0.01),

                    Forms\Components\DatePicker::make('payment_date')
                        ->label('Fecha de Pago')
                        ->required()
                        ->default(now()),

                    Forms\Components\Select::make('payment_method')
                        ->label('Método de Pago')
                        ->options([
                            'cash'         => 'Efectivo',
                            'transfer'     => 'Transferencia Bancaria',
                            'card'         => 'Tarjeta',
                            'check'        => 'Cheque',
                            'nequi'        => 'Nequi',
                            'daviplata'    => 'Daviplata',
                            'other'        => 'Otro',
                        ])
                        ->required(),

                    Forms\Components\TextInput::make('reference')
                        ->label('Referencia / Comprobante')
                        ->maxLength(100)
                        ->placeholder('Número de transacción, cheque, etc.'),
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
                Tables\Columns\TextColumn::make('invoice.invoice_number')
                    ->label('N° Factura')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('invoice.client.name')
                    ->label('Cliente')
                    ->searchable(),

                Tables\Columns\TextColumn::make('payment_date')
                    ->label('Fecha')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('amount')
                    ->label('Monto')
                    ->money('COP')
                    ->sortable(),

                Tables\Columns\TextColumn::make('payment_method')
                    ->label('Método')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'cash'      => 'Efectivo',
                        'transfer'  => 'Transferencia',
                        'card'      => 'Tarjeta',
                        'check'     => 'Cheque',
                        'nequi'     => 'Nequi',
                        'daviplata' => 'Daviplata',
                        default     => 'Otro',
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'cash'     => 'success',
                        'transfer' => 'info',
                        'card'     => 'warning',
                        default    => 'gray',
                    }),

                Tables\Columns\TextColumn::make('reference')
                    ->label('Referencia')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Registrado')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('payment_method')
                    ->label('Método de Pago')
                    ->options([
                        'cash'      => 'Efectivo',
                        'transfer'  => 'Transferencia',
                        'card'      => 'Tarjeta',
                        'check'     => 'Cheque',
                        'nequi'     => 'Nequi',
                        'daviplata' => 'Daviplata',
                        'other'     => 'Otro',
                    ]),

                Tables\Filters\Filter::make('payment_date')
                    ->form([
                        Forms\Components\DatePicker::make('from')->label('Desde'),
                        Forms\Components\DatePicker::make('until')->label('Hasta'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['from'], fn ($q, $date) => $q->whereDate('payment_date', '>=', $date))
                            ->when($data['until'], fn ($q, $date) => $q->whereDate('payment_date', '<=', $date));
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('payment_date', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPayments::route('/'),
            'create' => Pages\CreatePayment::route('/create'),
            'view'   => Pages\ViewPayment::route('/{record}'),
            'edit'   => Pages\EditPayment::route('/{record}/edit'),
        ];
    }
}
