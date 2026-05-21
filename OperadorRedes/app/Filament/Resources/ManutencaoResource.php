<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ManutencaoResource\Pages;
use App\Models\Equipamento;
use App\Models\Manutencao;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ManutencaoResource extends Resource
{
    protected static ?string $model = Manutencao::class;

    protected static ?string $navigationIcon = 'heroicon-o-wrench-screwdriver';

    protected static ?string $navigationLabel = 'Manutenções';

    protected static ?string $navigationGroup = 'Infraestrutura';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Section::make('Informações da Manutenção')
                    ->schema([

                        Forms\Components\Select::make('equipamento_id')
                            ->label('Equipamento')
                            ->relationship('equipamento', 'codigo')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Forms\Components\TextInput::make('funcionario')
                            ->label('Funcionário Responsável')
                            ->required(),

                        Forms\Components\Select::make('status')
                            ->options([
                                'Operacional' => 'Operacional',
                                'Em manutenção' => 'Em manutenção',
                                'Preventiva pendente' => 'Preventiva pendente',
                                'Crítico' => 'Crítico',
                                'Offline' => 'Offline',
                            ])
                            ->required(),

                        Forms\Components\DatePicker::make('data_preventiva')
                            ->label('Data Preventiva')
                            ->required(),

                        Forms\Components\Textarea::make('observacao')
                            ->label('Observações')
                            ->placeholder('Digite detalhes da manutenção...')
                            ->rows(5)
                            ->columnSpanFull(),

                    ])
                    ->columns(2),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('equipamento.codigo')
                    ->label('Equipamento')
                    ->badge()
                    ->color('primary')
                    ->searchable(),

                Tables\Columns\TextColumn::make('funcionario')
                    ->label('Funcionário')
                    ->searchable(),

                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'success' => 'Operacional',
                        'warning' => 'Preventiva pendente',
                        'danger' => 'Crítico',
                        'gray' => 'Offline',
                        'info' => 'Em manutenção',
                    ]),

                Tables\Columns\TextColumn::make('data_preventiva')
                    ->label('Data Preventiva')
                    ->date('d/m/Y')
                    ->sortable(),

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
            'index' => Pages\ListManutencaos::route('/'),
            'create' => Pages\CreateManutencao::route('/create'),
            'edit' => Pages\EditManutencao::route('/{record}/edit'),
        ];
    }
}