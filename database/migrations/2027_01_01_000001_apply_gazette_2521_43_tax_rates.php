<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Gazette 2521/43 of 31 Dec 2026, effective 1 Jan 2027.
 *
 * - The 50% customs surcharge expired on 31 Dec 2026, so SUR becomes 0%.
 * - The excise schedule now reads "Rs. X per cc and 10%": a 10% ad valorem
 *   part is added on the vehicle value (new xav_* settings, editable in admin).
 *   The value base is the one in Sri Lanka Customs' "Computation of Import
 *   Levies": CIF + 15% of CIF + customs duty (cess and PAL are exempt for vehicles).
 * - Confirms petrol hybrid cars up to 1,000 cc at Rs. 1,810,900 per unit.
 * - Adds the diesel car (8703.31-.33) per-cc rates, which were missing.
 *
 * Only these values are touched, so other rates an admin has edited stay as they are.
 */
return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        $settings = [
            'sur_rate_on_cid'     => '0',
            'xav_rate'            => '10',
            'xav_base_cif_uplift' => '15',
            'xav_base_cid_share'  => '100',
            'gazette_reference'   => '2521/43 of 31.12.2026',
            'rates_last_updated'  => '2027-01-01',
        ];
        foreach ($settings as $key => $value) {
            DB::table('tax_settings')->updateOrInsert(['key' => $key], ['value' => $value, 'updated_at' => $now]);
        }

        $hybrid = DB::table('tax_fuel_classes')->where('key', 'hybrid')->first();
        if ($hybrid) {
            DB::table('tax_fuel_classes')->where('id', $hybrid->id)->update([
                'xid_status' => 'GAZETTE_VERIFIED',
                'xid_source' => 'Gazette 2521/43, HS 8703.40.2x-.9x (motor cars). Up to 1,000 cc: Rs 1,810,900 per unit (8703.40.28/.29).',
                'updated_at' => $now,
            ]);
            DB::table('tax_xid_bands')->where('fuel_class_id', $hybrid->id)->where('kind', 'flat')->delete();
            DB::table('tax_xid_bands')->insert([
                'fuel_class_id' => $hybrid->id, 'kind' => 'flat', 'min_capacity' => 1, 'max_capacity' => 1000,
                'hs_code' => '8703.40.28/.29', 'rate' => 1810900, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        $diesel = DB::table('tax_fuel_classes')->where('key', 'diesel')->first();
        if ($diesel) {
            DB::table('tax_fuel_classes')->where('id', $diesel->id)->update([
                'xid_status' => 'GAZETTE_VERIFIED',
                'xid_source' => 'Gazette 2521/43, HS 8703.31-.33 (motor cars, diesel only).',
                'updated_at' => $now,
            ]);
            DB::table('tax_xid_bands')->where('fuel_class_id', $diesel->id)->delete();
            $bands = [[1500, 5550], [1600, 6950], [1800, 8300], [2000, 9650], [2500, 9650],
                      [2750, 10850], [3000, 12050], [4000, 13300], [null, 14500]];
            DB::table('tax_xid_bands')->insert(array_map(fn ($b) => [
                'fuel_class_id' => $diesel->id, 'kind' => 'per_unit', 'max_capacity' => $b[0],
                'rate' => $b[1], 'created_at' => $now, 'updated_at' => $now,
            ], $bands));
        }
    }

    public function down(): void
    {
        // Rates are data: restore older ones from Admin > Tax Rates > Import if needed.
    }
};
