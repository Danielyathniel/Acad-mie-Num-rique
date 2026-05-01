<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QuestionResource\Pages;
use App\Models\Question;
use App\Models\Exam;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class QuestionResource extends Resource
{
    protected static ?string $model = Question::class;
    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';
    protected static ?string $navigationLabel = 'Questions';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('exam_id')
                    ->label('Examen')
                    ->options(Exam::pluck('title', 'id'))
                    ->required(),
                Forms\Components\Textarea::make('question')
                    ->label('Question')
                    ->required()
                    ->rows(3),
                Forms\Components\Select::make('type')
                    ->label('Type de question')
                    ->options([
                        'ouverte'   => 'Question ouverte',
                        'qcm'       => 'QCM',
                        'vrai_faux' => 'Vrai / Faux',
                    ])
                    ->required()
                    ->live(),
                Forms\Components\TagsInput::make('options')
                    ->label('Options (pour QCM)')
                    ->hint('Appuyez sur Entrée après chaque option')
                    ->visible(fn (Forms\Get $get) => $get('type') === 'qcm'),
                Forms\Components\TextInput::make('correct_answer')
                    ->label('Bonne réponse (pour QCM et Vrai/Faux)')
                    ->visible(fn (Forms\Get $get) => in_array($get('type'), ['qcm', 'vrai_faux'])),
                Forms\Components\TextInput::make('points')
                    ->label('Points')
                    ->numeric()
                    ->default(1),
                Forms\Components\TextInput::make('order')
                    ->label('Ordre')
                    ->numeric()
                    ->default(0),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('exam.title')
                    ->label('Examen')
                    ->searchable(),
                Tables\Columns\TextColumn::make('question')
                    ->label('Question')
                    ->limit(50),
                Tables\Columns\TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'ouverte'   => 'info',
                        'qcm'       => 'success',
                        'vrai_faux' => 'warning',
                        default     => 'gray',
                    }),
                Tables\Columns\TextColumn::make('points')
                    ->label('Points'),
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
            'index'  => Pages\ListQuestions::route('/'),
            'create' => Pages\CreateQuestion::route('/create'),
            'edit'   => Pages\EditQuestion::route('/{record}/edit'),
        ];
    }
}