<?php

namespace App\Filament\Widgets;

use App\Models\Company;
use Filament\Widgets\Widget;

class CompanyWidget extends Widget
{
    protected static string $view = 'filament.widgets.company-widget';
    protected static ?int $sort = -1;
    protected static bool $isLazy = false;

    public ?array $data = [];

    public function mount(): void
    {
        $company = Company::first();

        if ($company) {
            $this->data = $company->toArray();
        } else {
            $this->data = [
                'name' => 'Nama Perusahaan',
                'email' => 'email@perusahaan.com',
                'phone' => '08123456789',
                'no_rekening' => '1234567890',
                'address' => 'Jl. Contoh Alamat',
            ];
        }
    }
}
