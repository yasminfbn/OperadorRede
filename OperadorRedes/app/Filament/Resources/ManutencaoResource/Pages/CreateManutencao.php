<?php

namespace App\Filament\Resources\ManutencaoResource\Pages;

use App\Filament\Resources\ManutencaoResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;

class CreateManutencao extends CreateRecord
{
    protected static string $resource = ManutencaoResource::class;

    protected function beforeCreate(): void
    {
        // Primeira letra maiúscula
        $this->data['funcionario'] = ucwords($this->data['funcionario']);

        // Observação padrão
        if (empty($this->data['observacao'])) {

            $this->data['observacao'] =
                'Manutenção registrada no sistema.';
        }
    }

    protected function afterCreate(): void
    {
        // Notificação padrão
        Notification::make()
            ->title('Manutenção registrada com sucesso!')
            ->success()
            ->icon('heroicon-o-wrench-screwdriver')
            ->send();

        // Alerta crítico
        if ($this->data['status'] === 'Crítico') {

            Notification::make()
                ->title('ALERTA CRÍTICO!')
                ->body('Equipamento com falha crítica detectada.')
                ->danger()
                ->persistent()
                ->icon('heroicon-o-exclamation-triangle')
                ->send();
        }

        // Equipamento offline
        if ($this->data['status'] === 'Offline') {

            Notification::make()
                ->title('Equipamento Offline')
                ->body('O dispositivo foi marcado como offline.')
                ->warning()
                ->icon('heroicon-o-signal-slash')
                ->send();
        }
    }
}