<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EquipamentoResource\Pages;
use App\Models\Equipamento;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EquipamentoResource extends Resource
{
    protected static ?string $model = Equipamento::class;

    protected static ?string $navigationIcon = 'heroicon-o-cpu-chip';

    protected static ?string $navigationLabel = 'Equipamentos';

    protected static ?string $modelLabel = 'Equipamento';

    protected static ?string $pluralModelLabel = 'Equipamentos';

    protected static ?string $navigationGroup = 'Infraestrutura';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Section::make('Informações do Funcionário')
                    ->schema([

                        Forms\Components\TextInput::make('nome_funcionario')
                            ->label('Funcionário Responsável')
                            ->placeholder('Digite o nome do funcionário')
                            ->required()
                            ->maxLength(255),

                    ])
                    ->columns(1),

                Forms\Components\Section::make('Informações do Equipamento')
                    ->schema([

                        Forms\Components\TextInput::make('mac_andress')
                            ->label('MAC Address')
                            ->placeholder('AA:BB:CC:DD:EE:FF')
                            ->required()
                            ->maxLength(17),

                        Forms\Components\TextInput::make('endereco_ip')
                            ->label('Endereço IP')
                            ->placeholder('192.168.0.1')
                            ->required()
                            ->maxLength(45),

                        Forms\Components\Select::make('voltagem')
                            ->options([
                                '110V' => '110V',
                                '220V' => '220V',
                                'BIVOLT' => 'BIVOLT',
                            ])
                            ->required(),

                        Forms\Components\TextInput::make('codigo')
                            ->label('Código')
                            ->numeric()
                            ->required(),

                        Forms\Components\TextInput::make('fabricante')
                            ->placeholder('Cisco, Intelbras, TP-Link...')
                            ->required(),

                        Forms\Components\TextInput::make('preco')
                            ->label('Preço')
                            ->prefix('R$')
                            ->numeric()
                            ->required(),

                        Forms\Components\TextInput::make('quantidade')
                            ->numeric()
                            ->required(),

                    ])
                    ->columns(2),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('nome_funcionario')
                    ->label('Funcionário')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('mac_andress')
                    ->label('MAC Address')
                    ->searchable()
                    ->copyable()
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('endereco_ip')
                    ->label('IP')
                    ->searchable()
                    ->copyable()
                    ->badge()
                    ->color('info'),

                Tables\Columns\BadgeColumn::make('voltagem')
                    ->colors([
                        'success' => 'BIVOLT',
                        'warning' => '110V',
                        'danger' => '220V',
                    ]),

                Tables\Columns\TextColumn::make('codigo')
                    ->sortable(),

                Tables\Columns\TextColumn::make('fabricante')
                    ->searchable()
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('preco')
                    ->money('BRL')
                    ->sortable(),

                Tables\Columns\TextColumn::make('quantidade')
                    ->badge()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Criado em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

            ])

            ->filters([
                //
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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEquipamentos::route('/'),
            'create' => Pages\CreateEquipamento::route('/create'),
            'edit' => Pages\EditEquipamento::route('/{record}/edit'),
        ];
    }
}