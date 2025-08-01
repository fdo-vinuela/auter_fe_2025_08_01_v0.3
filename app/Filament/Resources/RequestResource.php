<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RequestResource\Pages;
use App\Filament\Resources\RequestResource\RelationManagers;
use App\Models\Request;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Section;
use Filament\Support\Enums\Alignment;

class RequestResource extends Resource
{
    protected static ?string $model = Request::class;

    protected static ?string $navigationIcon = 'heroicon-o-square-2-stack';
    protected static ?string $navigationLabel = 'Requerimientos';
    protected static ?string $navigationGroup = 'Management';
    protected static ?int $navigationSort = 5;


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
                Section::make('Información general')
                    ->description('Información general')
                    ->schema([
                        Forms\Components\Select::make('priority')
                            ->required()
                            ->label('Prioridad')
                            ->default('low')
                            ->searchable()
                            ->preload()
                            ->options([
                                'low' => 'Baja',
                                'medium' => 'Media',
                                'high' => 'Alta',
                                'critical' => 'Crítica',
                            ]),
                        Forms\Components\Select::make('ot_id')
                            ->label('OT')
                            ->relationship('ot', 'ot_number')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->createOptionForm([
                                Section::make('OT')
                                    ->description('')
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
                                        Forms\Components\Hidden::make('user_id_created_by')
                                            ->default(auth()->user()->id),
                                    ])->columns(2),
                                Section::make('Descripción')
                                    ->schema([
                                        Forms\Components\MarkdownEditor::make('task')
                                            ->label('Descripción')
                                            ->placeholder('Provisión de unidad UPS 1 [KVA], 4 baterias 44 [A/hr] (mínimo 5 horas deautonomía) y gabinete tipo mochila unidad 40')
                                            ->required(),
                                    ])
                            ]),
                        Forms\Components\MarkdownEditor::make('equipment')
                            ->label('Equipos')
                            ->placeholder('Baterias de 55 AH/12 V. 160 Unidades'),
                        Forms\Components\MarkdownEditor::make('comment')
                            ->label('Comentario')
                            ->placeholder('Entregadas 20 con gabinete y en fabricación 20 '),
                        Forms\Components\DatePicker::make('date_contract_manager')
                            ->label('Fecha de solicitud por administrador de contrato'),
                        Forms\Components\DatePicker::make('date_planned_delivery')
                            ->label('Fecha de entrega planificada'),
                        Forms\Components\Select::make('status')
                            ->required()
                            ->label('Estado Requerimiento')
                            ->default('Generado')
                            ->options([
                                'Generado' => 'Generado',
                                'Formalizado' => 'Formalizado',
                                'Pendiente' => 'Pendiente',
                                'En proceso' => 'En proceso',
                                'Terminado' => 'Terminado',
                                'Despachado' => 'Despachado',
                                'Cancelado' => 'Cancelado',
                            ]),
                        Forms\Components\TextInput::make('dispatch')
                            ->numeric()
                            ->label('En despacho')
                            ->default(0),
                        Forms\Components\TextInput::make('type_controller')
                            ->label('Tipo de controlador'),
                        Forms\Components\Hidden::make('user_id_created_by')
                            ->default(auth()->user()->id),
                    ])->columns(2),
                Section::make('Equipos y licencias')
                    ->description('Equipos y licencias')
                    ->schema([
                        Forms\Components\TextInput::make('controller')
                            ->numeric()
                            ->label('Controlador')
                            ->mask('999'),
                        Forms\Components\TextInput::make('license')
                            ->numeric()
                            ->label('Licencia')
                            ->mask('999'),
                        Forms\Components\TextInput::make('otu')
                            ->numeric()
                            ->label('OTU')
                            ->mask('999'),
                        Forms\Components\TextInput::make('ups')
                            ->numeric()
                            ->label('UPS')
                            ->mask('999'),
                        Forms\Components\TextInput::make('daps')
                            ->numeric()
                            ->label('DAPS')
                            ->mask('999'),
                        Forms\Components\TextInput::make('cctv')
                            ->label('CCTV')
                            ->numeric()
                            ->mask('999'),
                    ])->columns(6),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('ot.ot_number')
                    ->label('OT')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('ot.contract.customer.name')
                    ->label('Cliente')
                    ->sortable()
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('ot.userContractManager.name')
                    ->label('Admin. Cont.')
                    ->badge()
                    ->color('gray')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Generado' => 'gray',
                        'Pendiente' => 'warning',
                        'En proceso' => 'primary',
                        'Terminado' => 'info',
                        'Despachado' => 'success',
                        'Cancelado' => 'danger',
                    })
                    ->sortable()
                    ->searchable(),                
                Tables\Columns\TextColumn::make('ot.description')
                    ->label('Descripción')
                    ->sortable()
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('ot.date')
                    ->label('Fecha de OT')
                    ->sortable(),
                Tables\Columns\TextColumn::make('controller')
                    ->label('Controlador')
                    ->badge()
                    ->alignment(Alignment::Center)
                    ->color('gray')                   
                    ->numeric()
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('license')
                    ->label('Licencia')
                    ->badge()
                    ->alignment(Alignment::Center)
                    ->color('gray')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('otu')
                    ->label('OTU')
                    ->badge()
                    ->alignment(Alignment::Center)
                    ->color('gray')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('ups')
                    ->label('UPS')
                    ->badge()
                    ->alignment(Alignment::Center)
                    ->color('gray')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('daps')
                    ->label('DAPS')
                    ->badge()
                    ->alignment(Alignment::Center)
                    ->color('gray')
                    ->sortable(),
                Tables\Columns\TextColumn::make('cctv')
                    ->label('CCTV')
                    ->badge()
                    ->alignment(Alignment::Center)
                    ->color('gray')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('date_contract_manager')
                    ->label('Solicitada')
                    ->sortable(),
                Tables\Columns\TextColumn::make('date_planned_delivery')
                    ->label('Planificada')
                    ->sortable(),
                Tables\Columns\TextColumn::make('type_controller')
                    ->label('Tipo de controlador')
                    ->sortable()
                    ->searchable(),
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
            'index' => Pages\ListRequests::route('/'),
            'create' => Pages\CreateRequest::route('/create'),
            'edit' => Pages\EditRequest::route('/{record}/edit'),
        ];
    }
}
