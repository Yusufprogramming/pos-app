<?php

namespace App\Livewire;

use App\Models\Customer;
use Livewire\Component;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use App\Models\Regency;
use App\Models\District;
use App\Models\Village;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Notifications\Notification;

class CustomerForm extends Component implements HasForms
{
    use InteractsWithForms;

    public $name;
    public $email;
    public $phone;
    public $address;
    public $province_id;
    public $regency_id;
    public $district_id;
    public $village_id;

    public function getFormSchema(): array
    {
        return [
            Section::make('Company Information')
                ->schema([
                    TextInput::make('name')->required()->maxLength(100),
                    TextInput::make('email')->email()->required()->maxLength(100),
                    TextInput::make('phone')->tel()->required()->maxLength(20),
                ])
                ->columns(3),
            Section::make('Company Address')
                ->schema([
                    TextInput::make('address')->required()->maxLength(100)->columnSpanFull(),
                    Select::make('province_id')
                        ->options(fn() => \App\Models\Province::pluck('name', 'id')->toArray())
                        ->searchable()
                        ->preload()
                        ->live()
                        ->afterStateUpdated(fn(Set $set) => $set('regency_id', null))
                        ->required(),
                    Select::make('regency_id')
                        ->options(fn(Get $get) => Regency::where('province_id', $get('province_id'))->pluck('name', 'id'))
                        ->searchable()
                        ->preload()
                        ->live()
                        ->afterStateUpdated(fn(Set $set) => $set('district_id', null))
                        ->required(),
                    Select::make('district_id')
                        ->options(fn(Get $get) => District::where('regency_id', $get('regency_id'))->pluck('name', 'id'))
                        ->searchable()
                        ->preload()
                        ->live()
                        ->afterStateUpdated(fn(Set $set) => $set('village_id', null))
                        ->required(),
                    Select::make('village_id')
                        ->options(fn(Get $get) => Village::where('district_id', $get('district_id'))->pluck('name', 'id'))
                        ->searchable()
                        ->preload()
                        ->required(),
                ])
                ->columns(2),
        ];
    }

    public function save()
    {
        Customer::create([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'province_id' => $this->province_id,
            'regency_id' => $this->regency_id,
            'district_id' => $this->district_id,
            'village_id' => $this->village_id,
        ]);

        // Kirim notifikasi menggunakan Filament
        Notification::make()
            ->title('Success')
            ->body('Customer successfully added!')
            ->success()
            ->send();

        // Emit event jika perlu
        $this->dispatch('customerSaved');

        // Reset form setelah simpan
        $this->reset();
    }

    public function render()
    {
        return view('livewire.customer-form');
    }
}
