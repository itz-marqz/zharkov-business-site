<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\ReviewResource\Pages;
use App\Models\Review;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ReviewResource extends Resource
{
    protected static ?string $model = Review::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('author_name')
                    ->label('Ім\'я автора')
                    ->required(),
                Forms\Components\FileUpload::make('avatar')
                    ->label('Фото автора')
                    ->image()
                    ->disk('public')
                    ->directory('reviews'),
                Forms\Components\TextInput::make('source_image')
                    ->label('Скан відгуку — шлях у public/')
                    ->placeholder('frontend/img/reviews/muk-testimonial.jpg')
                    ->helperText('Для другого аркуша використайте наступне поле. Файл має бути у папці public.'),
                Forms\Components\TextInput::make('source_image_2')
                    ->label('Другий аркуш скану — шлях у public/'),
                Forms\Components\TextInput::make('source_caption')
                    ->label('Підпис до скану'),
                Forms\Components\TextInput::make('rating')
                    ->label('Оцінка')
                    ->required()
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(5)
                    ->default(5),
                Forms\Components\Toggle::make('is_published')
                    ->label('Опублікувати')
                    ->required(),

                Forms\Components\Tabs::make('Переклади')
                    ->columnSpanFull()
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('🇺🇦 Українська')
                            ->schema([
                                Forms\Components\TextInput::make('author_title')
                                    ->label('Посада / компанія (UK)'),
                                Forms\Components\Textarea::make('content')
                                    ->label('Текст відгуку (UK)')
                                    ->required()
                                    ->columnSpanFull(),
                            ]),
                        Forms\Components\Tabs\Tab::make('🇷🇺 Русский')
                            ->schema([
                                Forms\Components\TextInput::make('author_title_ru')
                                    ->label('Должность / компания (RU)'),
                                Forms\Components\Textarea::make('content_ru')
                                    ->label('Текст отзыва (RU)')
                                    ->columnSpanFull(),
                            ]),
                        Forms\Components\Tabs\Tab::make('🇬🇧 English')
                            ->schema([
                                Forms\Components\TextInput::make('author_title_en')
                                    ->label('Position / company (EN)'),
                                Forms\Components\Textarea::make('content_en')
                                    ->label('Review text (EN)')
                                    ->columnSpanFull(),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('author_name')
                    ->label('Автор')
                    ->searchable(),
                Tables\Columns\TextColumn::make('author_title')
                    ->label('Посада / компанія')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('avatar')->disk('public'),
                Tables\Columns\TextColumn::make('rating')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_published')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReviews::route('/'),
            'create' => Pages\CreateReview::route('/create'),
            'edit' => Pages\EditReview::route('/{record}/edit'),
        ];
    }
}
