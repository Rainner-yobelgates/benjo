<?php

namespace App\Filament\Forms\Components;

use Filament\Forms\Components\Select;

class CommissionParticipantSelect extends Select
{
    public function getLivewireKey(): ?string
    {
        $key = parent::getLivewireKey();

        // Filament's select uses wire:ignore; remount when commission labels change.
        return $key === null ? null : $key.'.'.md5(serialize($this->getOptions()));
    }
}
