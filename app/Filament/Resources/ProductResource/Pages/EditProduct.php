<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    // ✅ Alert after update
    protected function afterSave(): void
    {
        Notification::make()
            ->title('Product Updated')
            ->body('Changes saved successfully.')
            ->success()
            ->send();
    }

    // ✅ Modify form data before saving (optional)
    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Example: trim name or enforce lowercase
        $data['name'] = trim($data['name']);
        return $data;
    }

    // ✅ Optional: redirect after save
    protected function getRedirectUrl(): string
    {
        return ProductResource::getUrl(); // back to list
    }

    // ✅ Enable soft deletes (if model uses SoftDeletes)
    public function hasSoftDeletes(): bool
    {
        return true;
    }
}
