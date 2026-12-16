<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserAddress;
use Illuminate\Support\Facades\DB;

class AddressService
{
    public static function normalizePhone(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);
        if (strlen($digits) > 10) {
            return substr($digits, -10);
        }

        return $digits;
    }

    public function saveAddress(User $user, array $data, ?int $addressId = null): UserAddress
    {
        return DB::transaction(function () use ($user, $data, $addressId): UserAddress {
            $isDefault = (bool) ($data['is_default'] ?? false);
            $hasAny = $user->addresses()->exists();
            if (! $hasAny) {
                $isDefault = true;
            }

            if ($isDefault) {
                $user->addresses()->update(['is_default' => false]);
            }

            $payload = [
                'label' => $data['label'] ?: 'Home',
                'name' => $data['name'] ?: ($user->name ?? 'Customer'),
                'phone' => self::normalizePhone($data['phone'] ?? ''),
                'email' => $data['email'] ?? $user->email,
                'address' => $data['address'],
                'city' => $data['city'],
                'state' => $data['state'],
                'zip' => $data['zip'],
                'country' => $data['country'] ?: 'India',
                'is_default' => $isDefault,
            ];

            if ($addressId) {
                $address = $user->addresses()->findOrFail($addressId);
                $address->update($payload);
            } else {
                $address = $user->addresses()->create($payload);
            }

            if ($isDefault) {
                $this->syncDefaultUserSnapshot($user, $address);
            }

            return $address;
        });
    }

    public function saveFromCheckout(User $user, array $addr, bool $forceSave): void
    {
        $hasSavedAddresses = $user->addresses()->exists();
        if (! $forceSave && $hasSavedAddresses) {
            return;
        }

        DB::transaction(function () use ($user, $addr, $hasSavedAddresses): void {
            $fullName = trim((string) ($addr['name'] ?? (($addr['firstname'] ?? '').' '.($addr['lastname'] ?? ''))));
            $addressText = trim((string) ($addr['address'] ?? ''));
            $zipText = trim((string) ($addr['zip'] ?? ''));

            $existingAddress = $user->addresses()
                ->where('address', $addressText)
                ->where('zip', $zipText)
                ->first();

            $addressPayload = [
                'label' => $existingAddress?->label ?: 'Home',
                'name' => $fullName !== '' ? $fullName : ($user->name ?? 'Customer'),
                'phone' => self::normalizePhone((string) ($addr['mobile'] ?? $user->phone ?? '')),
                'email' => $addr['email'] ?? $user->email,
                'address' => $addressText,
                'city' => (string) ($addr['city'] ?? ''),
                'state' => (string) ($addr['state'] ?? ''),
                'zip' => $zipText,
                'country' => (string) ($addr['country'] ?? 'India'),
                'is_default' => $existingAddress ? $existingAddress->is_default : ! $hasSavedAddresses,
            ];

            if ($existingAddress) {
                $existingAddress->update($addressPayload);
            } else {
                $user->addresses()->create($addressPayload);
            }

            if (! $hasSavedAddresses) {
                $user->update(['default_shipping_address' => $addr]);
            }
        });
    }

    public function setDefault(User $user, int $addressId): UserAddress
    {
        return DB::transaction(function () use ($user, $addressId): UserAddress {
            $address = $user->addresses()->findOrFail($addressId);
            $user->addresses()->update(['is_default' => false]);
            $address->update(['is_default' => true]);
            $this->syncDefaultUserSnapshot($user, $address);

            return $address;
        });
    }

    public function deleteAddress(User $user, ?int $addressId = null): void
    {
        DB::transaction(function () use ($user, $addressId): void {
            if ($addressId === null) {
                $user->addresses()->where('is_default', true)->update(['is_default' => false]);
                $user->update(['default_shipping_address' => null]);

                return;
            }

            $address = $user->addresses()->findOrFail($addressId);
            $wasDefault = (bool) $address->is_default;
            $address->delete();

            if ($wasDefault) {
                $nextDefault = $user->addresses()->latest()->first();
                if ($nextDefault) {
                    $nextDefault->update(['is_default' => true]);
                    $this->syncDefaultUserSnapshot($user, $nextDefault);
                } else {
                    $user->update(['default_shipping_address' => null]);
                }
            }
        });
    }

    protected function syncDefaultUserSnapshot(User $user, UserAddress $address): void
    {
        $parts = preg_split('/\s+/', trim($address->name), 2);
        $user->update([
            'default_shipping_address' => [
                'name' => $address->name,
                'firstname' => $parts[0] ?? 'Customer',
                'lastname' => $parts[1] ?? '',
                'mobile' => $address->phone,
                'email' => $address->email ?: $user->email,
                'address' => $address->address,
                'city' => $address->city,
                'state' => $address->state,
                'zip' => $address->zip,
                'country' => $address->country,
            ],
        ]);
    }
}
