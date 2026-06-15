<?php

namespace App\Filament\Resources\RewardCardOrders\Pages;

use App\Enums\RewardCardOrderStatus;
use App\Filament\Resources\RewardCardOrders\RewardCardOrderResource;
use App\Services\RewardCardCodeService;
use App\Services\RewardCardOrderService;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Facades\Session;

class ViewRewardCardOrder extends ViewRecord
{
    protected static string $resource = RewardCardOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('markShipped')
                ->label('Marquer expédiée')
                ->icon('heroicon-o-truck')
                ->color('info')
                ->visible(fn () => $this->record->status === RewardCardOrderStatus::Pending)
                ->action(function (RewardCardOrderService $orderService) {
                    $orderService->markShipped($this->record);
                    $this->refreshFormData(['status', 'shipped_at']);

                    Notification::make()
                        ->title('Commande expédiée')
                        ->success()
                        ->send();
                }),
            Action::make('markDelivered')
                ->label('Livrée + payée (générer codes)')
                ->icon('heroicon-o-check-badge')
                ->color('success')
                ->requiresConfirmation()
                ->modalDescription('Confirmez que le client a payé à la livraison. Les codes d\'activation seront générés pour impression sur les cartes.')
                ->visible(fn () => in_array($this->record->status, [RewardCardOrderStatus::Pending, RewardCardOrderStatus::Shipped], true))
                ->action(function (RewardCardOrderService $orderService, RewardCardCodeService $codeService) {
                    $plainCodes = $orderService->markDelivered($this->record, $codeService);

                    Session::flash('reward_card_plain_codes', $plainCodes);
                    $this->record->refresh();

                    $body = collect($plainCodes)->map(fn (string $code, int $id) => "#{$id}: {$code}")->implode("\n");

                    Notification::make()
                        ->title('Codes générés — copiez-les maintenant')
                        ->body($body ?: 'Codes déjà générés.')
                        ->success()
                        ->persistent()
                        ->send();
                }),
            Action::make('cancel')
                ->label('Annuler')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->requiresConfirmation()
                ->visible(fn () => $this->record->status !== RewardCardOrderStatus::Delivered
                    && $this->record->status !== RewardCardOrderStatus::Cancelled)
                ->action(function (RewardCardOrderService $orderService) {
                    $orderService->cancel($this->record);
                    $this->refreshFormData(['status']);

                    Notification::make()
                        ->title('Commande annulée')
                        ->success()
                        ->send();
                }),
            Action::make('adminNotes')
                ->label('Notes admin')
                ->icon('heroicon-o-pencil-square')
                ->form([
                    Textarea::make('admin_notes')
                        ->label('Notes')
                        ->default(fn () => $this->record->admin_notes),
                ])
                ->action(function (array $data) {
                    $this->record->update(['admin_notes' => $data['admin_notes']]);

                    Notification::make()
                        ->title('Notes enregistrées')
                        ->success()
                        ->send();
                }),
        ];
    }
}
