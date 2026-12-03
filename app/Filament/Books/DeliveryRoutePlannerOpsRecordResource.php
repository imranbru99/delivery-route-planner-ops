<?php

namespace App\Filament\Books;

use App\Filament\Books\DeliveryRoutePlannerOpsRecordResource\Pages;
use App\Models\DeliveryRoutePlannerOpsRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DeliveryRoutePlannerOpsRecordResource extends Resource
{
    protected static ?string $model = DeliveryRoutePlannerOpsRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Delivery Route Planner';

    protected static ?string $modelLabel = 'Delivery Route Planner';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('stop_name')->label('Stop')->required()->maxLength(180),
                Forms\Components\TextInput::make('route_code')->label('Route')->required()->maxLength(180),
                Forms\Components\TextInput::make('stop_seq')->label('Sequence')->numeric(),
                Forms\Components\TextInput::make('trip_cost')->label('Trip cost')->numeric(),
                Forms\Components\DateTimePicker::make('departed_at')->label('Departed'),
                Forms\Components\Textarea::make('condition_note')->label('Condition')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('stop_name')->label('Stop')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('route_code')->label('Route')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('stop_seq')->label('Sequence')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('trip_cost')->label('Trip cost')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('departed_at')->label('Departed')->date()->sortable(),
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
