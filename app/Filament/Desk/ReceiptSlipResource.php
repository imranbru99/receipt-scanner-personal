<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ReceiptSlipResource\Pages;
use App\Models\ReceiptSlip;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ReceiptSlipResource extends Resource
{
    protected static ?string $model = ReceiptSlip::class;

    protected static ?string $navigationIcon = 'heroicon-o-receipt-percent';

    protected static ?string $navigationLabel = 'Slips';

    protected static ?string $modelLabel = 'Receipt Scanner Personal';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('merchant')->label('Merchant')->required()->maxLength(180),
                Forms\Components\TextInput::make('total')->label('Total')->numeric(),
                Forms\Components\DatePicker::make('bought_on')->label('Date'),
                Forms\Components\Textarea::make('bought')->label('What you bought')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('merchant')->label('Merchant')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('total')->label('Total')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('bought_on')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('bought')->label('What you bought')->limit(40)->toggleable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
