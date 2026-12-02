<?php

namespace App\Filament\Desk;

use App\Filament\Desk\PujaBellResource\Pages;
use App\Models\PujaBell;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PujaBellResource extends Resource
{
    protected static ?string $model = PujaBell::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationLabel = 'Reminders';

    protected static ?string $modelLabel = 'Puja Reminder';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('puja_name')->label('Puja')->required()->maxLength(180),
                Forms\Components\DateTimePicker::make('next_on')->label('Next'),
                Forms\Components\TextInput::make('deity')->label('Deity')->required()->maxLength(180),
                Forms\Components\TextInput::make('lamp_person')->label('Who lights the lamp')->required()->maxLength(180),
                Forms\Components\Toggle::make('weekly')->label('Weekly'),
                Forms\Components\TextInput::make('home_name')->label('Home')->required()->maxLength(180),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('puja_name')->label('Puja')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('next_on')->label('Next')->date()->sortable(),
                Tables\Columns\TextColumn::make('deity')->label('Deity')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('lamp_person')->label('Who lights the lamp')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('weekly')->label('Weekly')->boolean(),
                Tables\Columns\TextColumn::make('home_name')->label('Home')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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
