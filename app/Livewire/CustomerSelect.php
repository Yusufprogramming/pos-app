<?php

namespace App\Livewire;

use App\Filament\Resources\CustomerResource;
use Filament\Forms\Components\Select;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Livewire\Component;
use App\Models\Customer;
use App\Models\District;
use App\Models\Regency;
use App\Models\Village;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Get;
use Filament\Forms\Set;

class CustomerSelect extends Component implements HasForms
{
    use InteractsWithForms;

    public $customerId;

    protected function getFormSchema(): array
    {
        return [
            Select::make('customerId')
                ->label('Select Member')
                ->searchable()
                ->options(Customer::orderBy('name', 'asc')
                    ->limit(2)
                    ->pluck('name', 'id')
                    ->toArray()) // Ambil semua produk sejak awal
                ->getSearchResultsUsing(
                    fn(string $search) =>
                    Customer::where('name', 'like', "%{$search}%")
                        ->limit(2)
                        ->orderBy('name', 'asc')
                        ->pluck('name', 'id')
                        ->toArray()
                )
                // ->relationship('customers', 'name')
                // ->createOptionForm([
                //     Section::make('Company Information')
                //         ->schema([
                //             TextInput::make('name')
                //                 ->required()
                //                 ->maxLength(100),
                //             TextInput::make('email')
                //                 ->email()
                //                 ->required()
                //                 ->maxLength(100),
                //             TextInput::make('phone')
                //                 ->tel()
                //                 ->required()
                //                 ->maxLength(20),
                //         ])
                //         ->columns(3),
                //     Section::make('Company Address')
                //         ->schema([
                //             TextInput::make('address')
                //                 ->required()
                //                 ->maxLength(100)
                //                 ->columnSpanFull(),
                //             Select::make('province_id')
                //                 ->relationship('province', 'name')
                //                 ->searchable()
                //                 ->preload()
                //                 ->live()
                //                 ->afterStateUpdated(function (Set $set) {
                //                     $set('regency_id', null);
                //                     $set('district_id', null);
                //                     $set('village_id', null);
                //                 })
                //                 ->required(),
                //             Select::make('regency_id')
                //                 ->options(fn(Get $get) => Regency::query()->where('province_id', $get('province_id'))->pluck('name', 'id'))
                //                 ->searchable()
                //                 ->preload()
                //                 ->live()
                //                 ->afterStateUpdated(function (Set $set) {
                //                     $set('district_id', null);
                //                     $set('village_id', null);
                //                 })
                //                 ->required(),
                //             Select::make('district_id')
                //                 ->options(fn(Get $get) => District::query()->where('regency_id', $get('regency_id'))->pluck('name', 'id'))
                //                 ->searchable()
                //                 ->preload()
                //                 ->live()
                //                 ->afterStateUpdated(function (Set $set) {
                //                     $set('village_id', null);
                //                 })
                //                 ->required(),
                //             Select::make('village_id')
                //                 ->options(fn(Get $get) => Village::query()->where('district_id', $get('district_id'))->pluck('name', 'id'))
                //                 ->searchable()
                //                 ->preload()
                //                 ->required(),
                //         ])
                //         ->columns(2)
                // ])
                // ->createOptionAction(fn (Action $action) => $action->modalHeading('Add Customer'))
                ->live()
                ->preload(),
        ];
    }

    public function getCustomerFormSchema(): array
    {
        return [
            Section::make('Company Information')
                ->schema([
                    TextInput::make('name')
                        ->required()
                        ->maxLength(100),
                    TextInput::make('email')
                        ->email()
                        ->required()
                        ->maxLength(100),
                    TextInput::make('phone')
                        ->tel()
                        ->required()
                        ->maxLength(20),
                ])
                ->columns(3),
            Section::make('Company Address')
                ->schema([
                    TextInput::make('address')
                        ->required()
                        ->maxLength(100)
                        ->columnSpanFull(),
                    Select::make('province_id')
                        ->relationship('province', 'name')
                        ->searchable()
                        ->preload()
                        ->live()
                        ->afterStateUpdated(function (Set $set) {
                            $set('regency_id', null);
                            $set('district_id', null);
                            $set('village_id', null);
                        })
                        ->required(),
                    Select::make('regency_id')
                        ->options(fn(Get $get) => Regency::query()->where('province_id', $get('province_id'))->pluck('name', 'id'))
                        ->searchable()
                        ->preload()
                        ->live()
                        ->afterStateUpdated(function (Set $set) {
                            $set('district_id', null);
                            $set('village_id', null);
                        })
                        ->required(),
                    Select::make('district_id')
                        ->options(fn(Get $get) => District::query()->where('regency_id', $get('regency_id'))->pluck('name', 'id'))
                        ->searchable()
                        ->preload()
                        ->live()
                        ->afterStateUpdated(function (Set $set) {
                            $set('village_id', null);
                        })
                        ->required(),
                    Select::make('village_id')
                        ->options(fn(Get $get) => Village::query()->where('district_id', $get('district_id'))->pluck('name', 'id'))
                        ->searchable()
                        ->preload()
                        ->required(),
                ])
                ->columns(2)
        ];
    }

    public function updatedCustomerId($value)
    {
        $this->dispatch('customerSelected', $value)->to('App\\Filament\\Pages\\Shop'); // Pastikan target page
    }


    public function render()
    {
        return view('livewire.customer-select');
    }
}
