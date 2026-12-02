<?php

namespace App\Filament\Books;

use App\Filament\Books\RetailQuoteGeneratorRecordResource\Pages;
use App\Models\RetailQuoteGeneratorRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RetailQuoteGeneratorRecordResource extends Resource
{
    protected static ?string $model = RetailQuoteGeneratorRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Retail Quote Generator';

    protected static ?string $modelLabel = 'Retail Quote Generator';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('quote_no')->label('Quote number')->required()->maxLength(180),
                Forms\Components\TextInput::make('prospect_name')->label('Prospect')->required()->maxLength(180),
                Forms\Components\DatePicker::make('valid_until')->label('Valid until'),
                Forms\Components\Select::make('quote_state')->label('Quote state')->options(['draft' => 'Draft', 'sent' => 'Sent', 'accepted' => 'Accepted', 'lost' => 'Lost'])->required(),
                Forms\Components\DatePicker::make('follow_up_on')->label('Follow up'),
                Forms\Components\Textarea::make('condition_note')->label('Condition')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('quote_no')->label('Quote number')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('prospect_name')->label('Prospect')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('valid_until')->label('Valid until')->date()->sortable(),
                Tables\Columns\TextColumn::make('quote_state')->label('Quote state')->badge()->searchable(),
                Tables\Columns\TextColumn::make('follow_up_on')->label('Follow up')->date()->sortable(),
                Tables\Columns\TextColumn::make('condition_note')->label('Condition')->limit(40)->toggleable(),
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
