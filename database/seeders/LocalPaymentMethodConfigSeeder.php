<?php

namespace Database\Seeders;

use App\Enums\LocalPaymentMethod;
use App\Models\LocalPaymentMethodConfig;
use Illuminate\Database\Seeder;

class LocalPaymentMethodConfigSeeder extends Seeder
{
    public function run(): void
    {
        $methods = [
            [
                'slug' => LocalPaymentMethod::D17->value,
                'name' => 'D17 (application mobile)',
                'sort_order' => 1,
                'settings' => [
                    'd17_number' => '',
                    'account_name' => 'Pointly Famille',
                    'instructions_fr' => 'Envoyez le montant via l\'application D17 au numéro ci-dessus. Indiquez votre référence de commande en commentaire.',
                    'instructions_ar' => 'أرسل المبلغ عبر تطبيق D17 إلى الرقم أعلاه. أضف مرجع الطلب في التعليق.',
                ],
            ],
            [
                'slug' => LocalPaymentMethod::BankTransfer->value,
                'name' => 'Virement bancaire',
                'sort_order' => 2,
                'settings' => [
                    'bank_name' => '',
                    'rib' => '',
                    'account_holder' => 'Pointly Famille',
                    'instructions_fr' => 'Effectuez un virement du montant exact vers le RIB ci-dessus. Joignez une capture ou un reçu.',
                    'instructions_ar' => 'قم بتحويل المبلغ بالضبط إلى RIB أعلاه. أرفق لقطة شاشة أو إيصالاً.',
                ],
            ],
            [
                'slug' => LocalPaymentMethod::PostalTransfer->value,
                'name' => 'Virement postal (CCP)',
                'sort_order' => 3,
                'settings' => [
                    'ccp' => '',
                    'rib' => '',
                    'account_holder' => 'Pointly Famille',
                    'instructions_fr' => 'Effectuez un virement postal vers le compte CCP ci-dessus. Joignez une capture ou un reçu.',
                    'instructions_ar' => 'قم بتحويل بريدي إلى حساب CCP أعلاه. أرفق لقطة شاشة أو إيصالاً.',
                ],
            ],
        ];

        foreach ($methods as $method) {
            LocalPaymentMethodConfig::updateOrCreate(
                ['slug' => $method['slug']],
                [
                    'name' => $method['name'],
                    'enabled' => false,
                    'sort_order' => $method['sort_order'],
                    'settings' => $method['settings'],
                ],
            );
        }
    }
}
