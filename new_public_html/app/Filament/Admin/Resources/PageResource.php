<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\PageResource\Pages;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('slug')
                    ->label('URL slug')
                    ->required()
                    ->unique(ignoreRecord: true),
                Forms\Components\Toggle::make('is_active')
                    ->label('Активна')
                    ->required(),

                Forms\Components\Tabs::make('Переклади')
                    ->columnSpanFull()
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('🇺🇦 Українська')
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->label('Назва сторінки (UK)')
                                    ->required(),
                                Forms\Components\Textarea::make('caption')
                                    ->label('Підзаголовок (UK)')
                                    ->rows(2),
                                Forms\Components\RichEditor::make('body')
                                    ->label('Вміст (UK)')
                                    ->columnSpanFull(),
                            ]),
                        Forms\Components\Tabs\Tab::make('🇷🇺 Русский')
                            ->schema([
                                Forms\Components\TextInput::make('name_ru')
                                    ->label('Название страницы (RU)'),
                                Forms\Components\Textarea::make('caption_ru')
                                    ->label('Подзаголовок (RU)')
                                    ->rows(2),
                                Forms\Components\RichEditor::make('body_ru')
                                    ->label('Содержимое (RU)')
                                    ->columnSpanFull(),
                            ]),
                        Forms\Components\Tabs\Tab::make('🇬🇧 English')
                            ->schema([
                                Forms\Components\TextInput::make('name_en')
                                    ->label('Page name (EN)'),
                                Forms\Components\Textarea::make('caption_en')
                                    ->label('Subtitle (EN)')
                                    ->rows(2),
                                Forms\Components\RichEditor::make('body_en')
                                    ->label('Content (EN)')
                                    ->columnSpanFull(),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Назва')
                    ->searchable(),
                Tables\Columns\TextColumn::make('slug')
                    ->searchable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable(),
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
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}
