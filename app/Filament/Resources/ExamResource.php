<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExamResource\Pages;
use App\Models\Exam;
use App\Models\Course;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ExamResource extends Resource
{
    protected static ?string $model = Exam::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationLabel = 'Examens';

   public static function form(Form $form): Form
{
    return $form
        ->schema([
            Forms\Components\TextInput::make('title')
                ->label('Titre de l\'examen')
                ->required()
                ->maxLength(255),
            Forms\Components\Select::make('course_id')
                ->label('Cours')
                ->options(Course::pluck('title', 'id'))
                ->required(),
            Forms\Components\Select::make('user_id')
                ->label('Professeur')
                ->options(User::role('professeur')->pluck('name', 'id'))
                ->required(),
            Forms\Components\Textarea::make('description')
                ->label('Description')
                ->rows(3),
            Forms\Components\FileUpload::make('correction_pdf')
                ->label('Corrigé type (PDF)')
                ->acceptedFileTypes(['application/pdf'])
                ->directory('corrections')
                ->hint('Uploadez le corrigé type en PDF'),
            Forms\Components\Textarea::make('correction')
                ->label('Corrigé type (texte)')
                ->rows(5)
                ->hint('Vous pouvez aussi écrire le corrigé en texte'),
            Forms\Components\Repeater::make('bareme')
                ->label('Barème')
                ->schema([
                    Forms\Components\TextInput::make('question')
                        ->label('Question')
                        ->required(),
                    Forms\Components\TextInput::make('points')
                        ->label('Points')
                        ->numeric()
                        ->required(),
                ])
                ->hint('Définissez les points pour chaque question')
                ->columns(2),
            Forms\Components\TextInput::make('duration')
                ->label('Durée (minutes)')
                ->numeric()
                ->default(60),
            Forms\Components\TextInput::make('pass_score')
                ->label('Note de passage (/20)')
                ->numeric()
                ->default(10),
            Forms\Components\Toggle::make('is_published')
                ->label('Publié'),
        ]);
}

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Titre')
                    ->searchable(),
                Tables\Columns\TextColumn::make('course.title')
                    ->label('Cours'),
                Tables\Columns\TextColumn::make('instructor.name')
                    ->label('Professeur'),
                Tables\Columns\TextColumn::make('duration')
                    ->label('Durée')
                    ->suffix(' min'),
                Tables\Columns\TextColumn::make('pass_score')
                    ->label('Note de passage')
                    ->suffix('/20'),
                Tables\Columns\IconColumn::make('is_published')
                    ->label('Publié')
                    ->boolean(),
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
            'index'  => Pages\ListExams::route('/'),
            'create' => Pages\CreateExam::route('/create'),
            'edit'   => Pages\EditExam::route('/{record}/edit'),
        ];
    }
}