<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OtResource\Pages;
use App\Filament\Resources\OtResource\RelationManagers;
use App\Models\Ot;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class OtResource extends Resource
{
    protected static ?string $model = Ot::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard';
    protected static ?string $navigationGroup = 'Management';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('ot_number')
                    ->label('OT Number')
                    ->numeric()
                    ->mask('999999')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('description')
                    ->label('Description')
                    ->required()
                    ->maxLength(1000),
                Forms\Components\Select::make('contract_id')
                    ->label('Contract')
                    ->relationship('contract', 'contract_number')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->placeholder('Select a contract')
                    ->createOptionForm([
                        Forms\Components\TextInput::make('contract_number')
                            ->label('Contract Number')
                            ->numeric()
                            ->mask('9999')
                            ->required(),
                        Forms\Components\Select::make('customer_id')
                            ->label('Customer')
                            ->relationship('customer', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->placeholder('Select a customer')
                            ->createOptionForm([
                                Forms\Components\TextInput::make('name')
                                    ->label('Customer Name')
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('type')
                                    ->label('Customer Type')
                                    ->maxLength(255),
                                ]),
                    ]),
                Forms\Components\Select::make('user_id_contract_manager')
                    ->label('Contract Manager')
                    ->relationship('userContractManager', 'name')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->placeholder('Select a contract manager'),
                Forms\Components\Select::make('user_id_project_manager')
                    ->label('Project Manager')
                    ->relationship('userProjectManager', 'name')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->placeholder('Select a project manager'),
                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'in_progress' => 'In Progress',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ])
                    ->default('pending')
                    ->required(),
                Forms\Components\DatePicker::make('date')
                    ->label('Date')
                    ->placeholder('Select a date'),
                Forms\Components\DatePicker::make('start_date')
                    ->label('Start Date')
                    ->placeholder('Select a start date'),
                Forms\Components\DatePicker::make('end_date')
                    ->label('End Date')
                    ->placeholder('Select an end date'),
                Forms\Components\DatePicker::make('internal_date')
                    ->label('Internal Date')
                    ->placeholder('Select an internal date'),
                Forms\Components\MarkdownEditor::make('task')
                    ->label('Task')
                    ->nullable()
                    ->maxLength(1000),
                Forms\Components\Hidden::make('user_id_created_by')
                    ->default(auth()->user()->id),
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('contract.contract_number')
                    ->label('CON')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('ot_number')
                    ->label('OT')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('contract.customer.name')
                    ->label('Cliente')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('userContractManager.name')
                    ->label('Contract Manager')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('userProjectManager.name')
                    ->label('Project Manager')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->searchable()
                    ->sortable(),
                /* Tables\Columns\TextColumn::make('date')
                    ->label('Date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('start_date')
                    ->label('Start Date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('end_date')
                    ->label('End Date')
                    ->date()
                    ->sortable(), */
                Tables\Columns\TextColumn::make('internal_date')
                    ->label('Internal Date')
                    ->date()
                    ->sortable(),
                //
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make()->label(''),
                Tables\Actions\EditAction::make()->label(''),
                Tables\Actions\DeleteAction::make()->label(''),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOts::route('/'),
            'create' => Pages\CreateOt::route('/create'),
            'edit' => Pages\EditOt::route('/{record}/edit'),
        ];
    }
}
