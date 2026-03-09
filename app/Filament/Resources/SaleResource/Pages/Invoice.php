<?php

namespace App\Filament\Resources\SaleResource\Pages;

use App\Filament\Resources\SaleResource;
use App\Models\Sale;
use Filament\Actions\Action;
use Filament\Resources\Pages\Page;

class Invoice extends Page
{
    protected static string $resource = SaleResource::class;

    protected static string $view = 'filament.resources.sale-resource.pages.invoice';

    public $record;
    public $sale;

    public function mount($record)
    {
        $this->record = $record;
        $this->sale = Sale::find($record);

    }

    public function getHeaderActions() : array
    {
        return [
           Action::make('print')
           ->label(__("Print"))
           ->icon('heroicon-o-printer')
           ->requiresConfirmation()
        ];
    }

    
}
