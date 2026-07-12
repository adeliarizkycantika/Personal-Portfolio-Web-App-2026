<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\ProjectResource\Pages;
use App\Models\Project;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    protected static ?string $navigationGroup = 'Portfolio Management';

    protected static ?string $navigationLabel = 'Projects';

    protected static ?string $modelLabel = 'Project';

    protected static ?string $pluralModelLabel = 'Projects';

    protected static ?int $navigationSort = 3;

    public static function shouldRegisterNavigation(): bool
    {
        return true;
    }

    public static function canViewAny(): bool
    {
        return true;
    }

    public static function canCreate(): bool
    {
        return true;
    }

    public static function canEdit($record): bool
    {
        return true;
    }

    public static function canDelete($record): bool
    {
        return true;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Project')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Judul Project')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (string $operation, $state, Forms\Set $set): void {
                                if ($operation === 'create') {
                                    $set('slug', Str::slug($state));
                                }
                            }),

                        Forms\Components\TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),

                        Forms\Components\TextInput::make('summary')
                            ->label('Ringkasan')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(8)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Gambar Project')
                    ->description('Upload gambar thumbnail project langsung dari komputer. Tidak perlu link URL.')
                    ->schema([
                        Forms\Components\FileUpload::make('project_image')
                            ->label('Upload Gambar Project')
                            ->image()
                            ->disk('public')
                            ->directory('project-images')
                            ->visibility('public')
                            ->acceptedFileTypes([
                                'image/png',
                                'image/jpg',
                                'image/jpeg',
                                'image/webp',
                            ])
                            ->maxSize(4096)
                            ->imagePreviewHeight('260')
                            ->downloadable()
                            ->openable()
                            ->helperText('Format PNG, JPG, JPEG, atau WEBP. Maksimal 4MB.')
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Rencana Perancangan Diagram')
                    ->description('Upload ERD dan Flowchart dalam bentuk gambar agar langsung tampil di website.')
                    ->schema([
                        Forms\Components\TextInput::make('diagram_title')
                            ->label('Judul Diagram')
                            ->placeholder('Contoh: ERD & Flowchart Project Meal Plan')
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Forms\Components\FileUpload::make('erd_image')
                            ->label('Upload ERD')
                            ->image()
                            ->disk('public')
                            ->directory('project-diagrams')
                            ->visibility('public')
                            ->acceptedFileTypes([
                                'image/png',
                                'image/jpg',
                                'image/jpeg',
                                'image/webp',
                            ])
                            ->maxSize(4096)
                            ->imagePreviewHeight('260')
                            ->downloadable()
                            ->openable()
                            ->helperText('Upload gambar ERD. Format PNG, JPG, JPEG, atau WEBP. Maksimal 4MB.')
                            ->columnSpanFull(),

                        Forms\Components\FileUpload::make('flowchart_image')
                            ->label('Upload Flowchart')
                            ->image()
                            ->disk('public')
                            ->directory('project-diagrams')
                            ->visibility('public')
                            ->acceptedFileTypes([
                                'image/png',
                                'image/jpg',
                                'image/jpeg',
                                'image/webp',
                            ])
                            ->maxSize(4096)
                            ->imagePreviewHeight('220')
                            ->downloadable()
                            ->openable()
                            ->helperText('Upload gambar flowchart. Format PNG, JPG, JPEG, atau WEBP. Maksimal 4MB.')
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('diagram_notes')
                            ->label('Keterangan Diagram')
                            ->placeholder('Jelaskan isi ERD dan Flowchart secara singkat.')
                            ->rows(5)
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Progress')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'planned' => 'Planned',
                                'in_progress' => 'In Progress',
                                'completed' => 'Completed',
                            ])
                            ->default('planned')
                            ->required()
                            ->native(false),

                        Forms\Components\TextInput::make('progress')
                            ->label('Progress')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->suffix('%')
                            ->default(0)
                            ->required(),

                        Forms\Components\Toggle::make('featured')
                            ->label('Featured Project')
                            ->default(false),

                        Forms\Components\TextInput::make('sort_order')
                            ->label('Urutan')
                            ->numeric()
                            ->default(0)
                            ->required(),
                    ])
                    ->columns(4),

                Forms\Components\Section::make('Tech Stack & Link Project')
                    ->schema([
                        Forms\Components\TagsInput::make('tech_stack')
                            ->label('Tech Stack')
                            ->placeholder('Laravel')
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('demo_url')
                            ->label('Demo URL')
                            ->url()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('repository_url')
                            ->label('Repository URL')
                            ->url()
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Tanggal')
                    ->schema([
                        Forms\Components\DatePicker::make('started_at')
                            ->label('Tanggal Mulai'),

                        Forms\Components\DatePicker::make('finished_at')
                            ->label('Tanggal Selesai'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                Tables\Columns\ImageColumn::make('project_image')
                    ->label('Gambar')
                    ->disk('public')
                    ->square(),

                Tables\Columns\TextColumn::make('title')
                    ->label('Project')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'planned' => 'Planned',
                        'in_progress' => 'In Progress',
                        'completed' => 'Completed',
                        default => 'Unknown',
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'planned' => 'warning',
                        'in_progress' => 'info',
                        'completed' => 'success',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('progress')
                    ->label('Progress')
                    ->suffix('%')
                    ->sortable(),

                Tables\Columns\IconColumn::make('featured')
                    ->label('Featured')
                    ->boolean(),

                Tables\Columns\IconColumn::make('erd_image')
                    ->label('ERD')
                    ->boolean()
                    ->getStateUsing(fn (Project $record): bool => filled($record->erd_image)),

                Tables\Columns\IconColumn::make('flowchart_image')
                    ->label('Flowchart')
                    ->boolean()
                    ->getStateUsing(fn (Project $record): bool => filled($record->flowchart_image)),

                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Update Terakhir')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'planned' => 'Planned',
                        'in_progress' => 'In Progress',
                        'completed' => 'Completed',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label('Lihat Website')
                    ->url(fn (Project $record): string => route('projects.show', $record))
                    ->openUrlInNewTab(),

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
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
        ];
    }
}