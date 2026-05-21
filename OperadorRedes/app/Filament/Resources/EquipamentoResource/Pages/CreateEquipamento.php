<?php

namespace App\Filament\Resources\EquipamentoResource\Pages;

use App\Filament\Resources\EquipamentoResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;

class CreateEquipamento extends CreateRecord
{
    protected static string $resource = EquipamentoResource::class;
    protected function beforeCreate(): void
    {
         // Gera código automático
         $this->data['codigo'] = rand(10000, 99999);

            // MAC único
        do {

            $mac = strtoupper(fake()->macAddress());

        } while (
            \App\Models\Equipamento::where('mac_andress', $mac)->exists()
        );

    $this->data['mac_andress'] = $mac;
 
         // Nome sempre maiúsculo
         $this->data['fabricante'] = strtoupper($this->data['fabricante']);
    }

    protected function afterCreate(): void
    {
        Notification::make()
            ->title('Equipamento cadastrado com sucesso!')
            ->success()
            ->send();
    }
}
