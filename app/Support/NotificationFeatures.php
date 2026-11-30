<?php

namespace App\Support;

/**
 * Pusat aturan notifikasi menu.
 *
 * Setiap fitur memiliki kelompok notifikasi sendiri
 * agar badge tampil pada menu yang benar.
 */
class NotificationFeatures
{
    public const MAX_BADGE = 99;

    public static function menus(): array
    {
        return [
            'raw_materials' => ['raw_materials'],
            'stock_transactions' => ['stock_transactions'],
            'purchase_requests' => ['purchase_requests'],
            'raw_material_damages' => ['raw_material_damages'],

            'products' => ['products'],
            'product_batches' => ['product_batches'],
            'product_damages' => ['product_damages'],
            'distributions' => ['distributions'],

            // Produksi hanya untuk aktivitas rencana/proses produksi.
            'production' => ['production'],

            // Kebutuhan bahan baku dipisahkan.
            'material_requirements' => ['material_requirements'],

            // QC memiliki badge sendiri.
            'quality_control' => ['quality_control'],

            'contacts' => ['contacts'],

            'history' => [
                'contacts',
                'stock_transactions',
                'raw_material_damages',
                'product_damages',
                'distributions',
            ],
        ];
    }

    public static function routes(): array
    {
        return [
            'raw_materials' => [
                'raw-materials.',
                'owner.raw-materials.',
            ],

            'stock_transactions' => [
                'stock-transactions.',
            ],

            'purchase_requests' => [
                'purchase-requests.',
                'owner.purchase-requests.',
            ],

            'raw_material_damages' => [
                'raw-material-batch-damages.',
            ],

            'products' => [
                'products.',
                'owner.products.',
            ],

            'product_batches' => [
                'product-batches.',
                'owner.product-batches.',
            ],

            'product_damages' => [
                'product-batch-damages.',
            ],

            'distributions' => [
                'product-stock-transactions.',
            ],

            'production' => [
                'production-plans.',
                'owner.production.',
            ],

            'material_requirements' => [
                'material-requirements.',
            ],

            'quality_control' => [
                'quality-controls.',
                'owner.quality-controls.',
            ],

            'contacts' => [
                'material-purchase-contacts.',
            ],

            'history' => [
                'owner.history.',
            ],
        ];
    }

    public static function featuresFor(string|array $menus): array
    {
        $map = self::menus();
        $features = [];

        foreach ((array) $menus as $menu) {
            foreach ($map[$menu] ?? [] as $feature) {
                $features[$feature] = true;
            }
        }

        return array_keys($features);
    }

    public static function featuresForRoute(?string $routeName): array
    {
        if (! is_string($routeName) || $routeName === '') {
            return [];
        }

        foreach (self::routes() as $menu => $prefixes) {
            foreach ($prefixes as $prefix) {
                if (str_starts_with($routeName, $prefix)) {
                    return self::featuresFor($menu);
                }
            }
        }

        return [];
    }

    public static function formatBadge(int $count): string
    {
        return $count > self::MAX_BADGE
            ? self::MAX_BADGE . '+'
            : (string) $count;
    }
}
