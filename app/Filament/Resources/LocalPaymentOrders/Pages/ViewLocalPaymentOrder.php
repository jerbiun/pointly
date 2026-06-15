<?php

namespace App\Filament\Resources\LocalPaymentOrders\Pages;

use App\Enums\LocalPaymentOrderStatus;
use App\Filament\Resources\LocalPaymentOrders\LocalPaymentOrderResource;
use App\Services\LocalPaymentService;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Facades\Storage;

class ViewLocalPaymentOrder extends ViewRecord
{
    protected static string $resource = LocalPaymentOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('downloadProof')
                ->label('Télécharger la preuve')
                ->icon('heroicon-o-arrow-down-tray')
                ->visible(fn () => (bool) $this->record->proof_path)
                ->action(fn () => Storage::disk('local')->download(
                    $this->record->proof_path,
                    'payment-proof-'.$this->record->id.'.'.pathinfo($this->record->proof_path, PATHINFO_EXTENSION),
                )),
            Action::make('approve')
                ->label('Approuver et activer Pro')
                ->icon('heroicon-o-check-badge')
                ->color('success')
                ->requiresConfirmation()
                ->visible(fn () => in_array($this->record->status, [
                    LocalPaymentOrderStatus::Pending,
                    LocalPaymentOrderStatus::UnderReview,
                ], true))
                ->action(function (LocalPaymentService $paymentService) {
                    $paymentService->approve($this->record, auth()->user());
                    $this->record->refresh();

                    Notification::make()
                        ->title('Paiement approuvé — Pro activé')
                        ->success()
                        ->send();
                }),
            Action::make('reject')
                ->label('Rejeter')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->requiresConfirmation()
                ->form([
                    Textarea::make('admin_notes')->label('Motif du rejet'),
                ])
                ->visible(fn () => in_array($this->record->status, [
                    LocalPaymentOrderStatus::Pending,
                    LocalPaymentOrderStatus::UnderReview,
                ], true))
                ->action(function (array $data, LocalPaymentService $paymentService) {
                    $paymentService->reject($this->record, auth()->user(), $data['admin_notes'] ?? null);
                    $this->record->refresh();

                    Notification::make()
                        ->title('Paiement rejeté')
                        ->warning()
                        ->send();
                }),
        ];
    }
}
