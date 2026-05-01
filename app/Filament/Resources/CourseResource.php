<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CourseResource\Pages;
use App\Models\Course;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CourseResource extends Resource
{
    protected static ?string $model = Course::class;
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationLabel = 'Cours';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Titre du cours')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('description')
                    ->label('Description')
                    ->rows(4),
                Forms\Components\Select::make('user_id')
                    ->label('Professeur')
                    ->options(
                        User::role('professeur')->pluck('name', 'id')
                    )
                    ->required(),
                Forms\Components\Select::make('level')
                    ->label('Niveau')
                    ->options([
                        'debutant'      => 'Débutant',
                        'intermediaire' => 'Intermédiaire',
                        'avance'        => 'Avancé',
                    ])
                    ->required(),
                Forms\Components\TextInput::make('price')
                    ->label('Prix (FCFA)')
                    ->numeric()
                    ->default(0),
                Forms\Components\Toggle::make('is_published')
                    ->label('Publié'),
                Forms\Components\FileUpload::make('thumbnail')
                    ->label('Image de couverture')
                    ->image()
                    ->directory('thumbnails'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('thumbnail')
                    ->label('Image'),
                Tables\Columns\TextColumn::make('title')
                    ->label('Titre')
                    ->searchable(),
                Tables\Columns\TextColumn::make('instructor.name')
                    ->label('Professeur'),
                Tables\Columns\TextColumn::make('level')
                    ->label('Niveau')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'debutant'      => 'success',
                        'intermediaire' => 'warning',
                        'avance'        => 'danger',
                        default         => 'gray',
                    }),
                Tables\Columns\TextColumn::make('price')
                    ->label('Prix')
                    ->suffix(' FCFA'),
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
            'index'  => Pages\ListCourses::route('/'),
            'create' => Pages\CreateCourse::route('/create'),
            'edit'   => Pages\EditCourse::route('/{record}/edit'),
        ];
    }
}