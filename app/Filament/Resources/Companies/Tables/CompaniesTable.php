<?php

namespace App\Filament\Resources\Companies\Tables;

use App\Mail\CompanyVerifiedMail;
use App\Models\ActivityLog;
use App\Models\Company;
use App\Models\PriceGroup;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Mail;

class CompaniesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('legal_name')->searchable()->sortable(),
                TextColumn::make('unp_inn')->label('Tax ID')->searchable(),
                TextColumn::make('user.email')->label('Client E-mail')->searchable(),
                IconColumn::make('is_verified')->boolean()->label('Verified'),
                TextColumn::make('verified_at')->dateTime('d.m.Y')->sortable(),
            ])
            ->recordActions([
                Action::make('verify_wholesale')
                    ->label('Confirm as Wholesale')
                    ->color('success')
                    ->visible(fn (Company $record) => ! $record->is_verified)
                    ->form([
                        Select::make('price_group_id')
                            ->label('Assign Price Group')
                            ->options(PriceGroup::pluck('name', 'id'))
                            ->required(),
                    ])
                    ->action(function (Company $record, array $data) {
                        $record->update([
                            'is_verified' => true,
                            'verified_by' => auth()->id(),
                            'verified_at' => now(),
                        ]);
                        if ($record->user) {
                            $record->user->update(['price_group_id' => $data['price_group_id']]);
                            Mail::to($record->user->email)->queue(new CompanyVerifiedMail($record));
                        }
                        ActivityLog::record('company.verified', $record, "Company {$record->legal_name} verified");
                        Notification::make()->title('Company verified as wholesale')->success()->send();
                    }),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
