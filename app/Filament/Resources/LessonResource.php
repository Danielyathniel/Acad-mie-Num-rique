<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LessonResource\Pages;
use App\Models\Lesson;
use App\Models\Section;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class LessonResource extends Resource
{
    protected static ?string $model = Lesson::class;
    protected static ?string $navigationIcon = 'heroicon-o-play-circle';
    protected static ?string $navigationLabel = 'Leçons';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('section_id')
                    ->label('Section')
                    ->options(Section::with('course')->get()->mapWithKeys(fn($s) => [$s->id => $s->course->title . ' → ' . $s->title]))
                    ->required(),
                Forms\Components\TextInput::make('title')
                    ->label('Titre de la leçon')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('type')
                    ->label('Type')
                    ->options([
                        'video' => 'Vidéo',
                        'texte' => 'Texte',
                        'pdf'   => 'PDF',
                    ])
                    ->required(),
                Forms\Components\TextInput::make('video_url')
                    ->label('URL de la vidéo')
                    ->url()
                    ->nullable(),
                Forms\Components\RichEditor::make('content')
                    ->label('Contenu')
                    ->nullable(),
                Forms\Components\TextInput::make('duration')
                    ->label('Durée (minutes)')
                    ->numeric()
                    ->default(0),
                Forms\Components\TextInput::make('order')
                    ->label('Ordre')
                    ->numeric()
                    ->default(0),
                Forms\Components\Toggle::make('is_free')
                    ->label('Leçon gratuite'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('section.course.title')
                    ->label('Cours'),
                Tables\Columns\TextColumn::make('section.title')
                    ->label('Section'),
                Tables\Columns\TextColumn::make('title')
                    ->label('Leçon')
                    ->searchable(),
                Tables\Columns\TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'video' => 'info',
                        'texte' => 'success',
                        'pdf'   => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('duration')
                    ->label('Durée')
                    ->suffix(' min'),
                Tables\Columns\IconColumn::make('is_free')
                    ->label('Gratuit')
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
            'index'  => Pages\ListLessons::route('/'),
            'create' => Pages\CreateLesson::route('/create'),
            'edit'   => Pages\EditLesson::route('/{record}/edit'),
        ];
    }
}