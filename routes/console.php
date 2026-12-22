<?php

use App\Models\Actor;
use App\Models\Propiedad;
use App\Models\Audit;
use App\Models\Representado;
use Illuminate\Support\Facades\DB;
use App\Models\MovimientoRegistral;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Certificaciones\CertificadoPropiedadController;
use App\Models\FolioReal;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


Artisan::command('usuario', function(){

    $movimientosRegistrales = MovimientoRegistral::all();

    foreach ($movimientosRegistrales as $movimientoRegistral) {

        $tramite = DB::connection('mysql2')->table('tramites')->where('año', $movimientoRegistral->año)->where('numero_control', $movimientoRegistral->tramite)->first();

        if($tramite)
            $movimientoRegistral->update(['usuario' =>  $tramite->usuario]);

    }

});

Artisan::command('representanes', function(){

    $representados = Actor::whereNotNull('representado_por')->get();

    $this->info('Incian ' . $representados->count());

    foreach($representados as $representado){

        Representado::create([
            'representante_id' => $representado->representado_por,
            'representado_id' => $representado->id,
        ]);

    }

});

Artisan::command('bienestar', function(){

    $cert_bienestar = MovimientoRegistral::with('firmaElectronica')->where(
        "servicio_nombre",
        "Certificado negativo de vivienda bienestar"
      )
        ->where("updated_at", "<", now()->startOfDay())
        ->get();

        foreach($cert_bienestar as $cert)
            (new CertificadoPropiedadController())->test($cert);


    info("Proceso de genrar imagen de caratulas finalizado.");

});

Artisan::command('pase_a_folio', function(){

    DB::transaction(function () {

        $folio_real_ids = FolioReal::pluck('id');

        DB::table('movimiento_registrals')->where('folio', 1)->whereIn('folio_real', $folio_real_ids)->update(['pase_a_folio' => true]);

        DB::table('movimiento_registrals')->join('propiedads', 'movimiento_registrals.id', '=', 'propiedads.movimiento_registral_id')->where('folio', 1)->whereNull('folio_real')->update(['pase_a_folio' => true]);

        DB::table('movimiento_registrals')->join('cancelacions', 'movimiento_registrals.id', '=', 'cancelacions.movimiento_registral_id')->where('folio', 1)->whereNull('folio_real')->update(['pase_a_folio' => true]);

        DB::table('movimiento_registrals')->join('gravamens', 'movimiento_registrals.id', '=', 'gravamens.movimiento_registral_id')->where('folio', 1)->whereNull('folio_real')->update(['pase_a_folio' => true]);

        DB::table('movimiento_registrals')->join('sentencias', 'movimiento_registrals.id', '=', 'sentencias.movimiento_registral_id')->where('folio', 1)->whereNull('folio_real')->update(['pase_a_folio' => true]);

        DB::table('movimiento_registrals')->join('varios', 'movimiento_registrals.id', '=', 'varios.movimiento_registral_id')->where('folio', 1)->whereNull('folio_real')->update(['pase_a_folio' => true]);

        DB::table('movimiento_registrals')->join('certificacions', 'movimiento_registrals.id', '=', 'certificacions.movimiento_registral_id')
                                            ->where('certificacions.servicio', 'DL07')
                                            ->where('folio', 1)
                                            ->whereNull('movimiento_registrals.folio_real')
                                            ->update(['pase_a_folio' => true]);

        DB::table('movimiento_registrals')->join('certificacions', 'movimiento_registrals.id', '=', 'certificacions.movimiento_registral_id')
                                            ->where('certificacions.servicio', 'DL10')
                                            ->where('folio', 1)
                                            ->whereNull('movimiento_registrals.folio_real')
                                            ->whereNotNull('tomo')
                                            ->whereNotNull('registro')
                                            ->whereNotNull('numero_propiedad')
                                            ->update(['pase_a_folio' => true]);

    });

    info("Proceso actualizar condicion de pase a folio finalizado.");

});

Artisan::command('notario', function(){

    $count = 0;

    $folios_reales = FolioReal::with('predio.escritura')
                        ->whereIn('folio', [
                            18202,
                            18213,
                            18217,
                            18219,
                            18221,
                            18222,
                            18225,
                            18230,
                            18231,
                            18232,
                            18233,
                            18234,
                            18238,
                            18239,
                            18240,
                            18241,
                            18242,
                            18243,
                            18244,
                            18245,
                            18246,
                            18247,
                            18249,
                            18250,
                            18251,
                            18252,
                            18253,
                            18255,
                            18256,
                            18257,
                            18258,
                            18260,
                            18261,
                            18262,
                            18263,
                            18264,
                            18265,
                            18266,
                            18267,
                            18268,
                            18269,
                            18270,
                            18271,
                            18272,
                            18273,
                            18274,
                            18275,
                            18276,
                            18277,
                            18278,
                            18279,
                            18280,
                            18281,
                            18282,
                            18283,
                            18284,
                            18285,
                            18286,
                            18287,
                            18288,
                            18289,
                            18290,
                            18291,
                            18292,
                            18293,
                            18294,
                            18295,
                            18296,
                            18297,
                            18298,
                            18299,
                            18300,
                            18301,
                            18302,
                            18303,
                            18304,
                            18305,
                            18306,
                            18307,
                            18308,
                            18309,
                            18310,
                            18311,
                            18312,
                            18313,
                            18314,
                            18315,
                            18316,
                            18317,
                            18318,
                            18319,
                            18320,
                            18321,
                            18322,
                            18323,
                            18324,
                            18325,
                            18326,
                            18327,
                            18328,
                            18329,
                            18330,
                            18331,
                            18332,
                            18333,
                            18334,
                            18335,
                        ])
                        ->get();

    $progressbar = $this->output->createProgressBar($folios_reales->count());

    $progressbar->start();

    foreach($folios_reales as $folio_real){

        try {

            $folio_real->predio->escritura->update(['estado_notario' => 'SINALOA']);

            $progressbar->advance();

            $count ++;

        } catch (\Throwable $th) {
            $this->info($th);

        }

    }

    $progressbar->finish();

    $this->info($count);

});

Artisan::command('folios_reales', function(){

    $count = 0;

    $folios_reales = FolioReal::with('predio:id,folio_real,descripcion,observaciones')
                            ->whereKey([                            ])
                        ->get();

    $progressbar = $this->output->createProgressBar($folios_reales->count());

    $progressbar->start();

    $path = storage_path('app/public/folios.csv');

    $file = fopen($path, 'w');

    $columns = array('Folio real', 'Tomo', 'Registro', 'Numero de propiedad', 'Primer propietario', 'Descripcion');

    fputcsv($file, $columns);

    foreach($folios_reales as $folio_real){

        try {

            $data = [
                'Folio real' => $folio_real->folio,
                'Tomo' => $folio_real->tomo_antecedente,
                'Registro' => $folio_real->registro_antecedente,
                'Numero de propiedad' => $folio_real->numero_propiedad_antecedente,
                'Primer propietario' => $folio_real->predio->primerPropietario(),
                'Descripcion' => $folio_real->predio->descripcion . ' Observaciones: ' . $folio_real->predio->observaciones,
            ];

            fputcsv($file, $data);

            $progressbar->advance();

            $count ++;

        } catch (\Throwable $th) {
            $this->info($th);

        }

    }

    fclose($file);

    $progressbar->finish();

    $this->info($count);

});

Artisan::command('folios', function(){

    $count = 0;

    $audits = Audit::where('user_id', 1)
                ->whereBetween('created_at', ['2026-10-29 00:00:00', '2026-10-29 23:59:59'])
                ->get();

    $progressbar = $this->output->createProgressBar($audits->count());

    $progressbar->start();

    $path = storage_path('app/public/folios.csv');

    $file = fopen($path, 'w');

    $columns = array('Movimiento id', 'Old values', 'New values', 'BD Folio real', 'BD Folio', 'BD estado');

    fputcsv($file, $columns);

    foreach($audits as $audit){

        $movimientoRegistral = MovimientoRegistral::with('folioReal:id,folio')->find($audit->auditable_id);

        if (!$movimientoRegistral) {
            continue;
        }

        $mov_audits = Audit::where('user_id', 1)
                            ->where('auditable_type', MovimientoRegistral::class)
                            ->where('auditable_id', $audit->auditable_id)
                            ->whereBetween('created_at', [
                                '2026-10-29 00:00:00',
                                '2026-10-29 23:59:59'
                            ])
                            ->orderBy('id', 'asc')
                            ->get();

        $primer_audit = $mov_audits->first();

        if (!$primer_audit) {
            continue;
        }

        $old_values = json_decode($primer_audit->old_values);

        if(! isset($old_values->folio)) continue;

        if(is_object($old_values) && property_exists($old_values, 'estado')){

            $movimientoRegistral->estado = $old_values->estado;
        }

        $movimientoRegistral->folio = $old_values->folio;

        $movimientoRegistral->save();

        $data = [
            $primer_audit->auditable_id,
            $primer_audit->old_values,
            $primer_audit->new_values,
            $movimientoRegistral->folioReal?->folio,
            $movimientoRegistral->folio,
            $movimientoRegistral->estado
        ];

        fputcsv($file, $data);

        $progressbar->advance();

        $count ++;

    }

    fclose($file);

    $progressbar->finish();

    $this->info($count);

});

Artisan::command('csv', function(){

    $count = 0;

    $folios = FolioReal::with('predio')
                            ->where('tomo_antecedente', 445)
                            ->where('registro_antecedente', 23)
                            ->get();

    $progressbar = $this->output->createProgressBar($folios->count());

    $progressbar->start();

    $handle = fopen(storage_path('app/public/folio.csv'), 'w');

    fputcsv($handle,[
        'Folio real',
        'Tomo',
        'Registro',
        'Número de propiedad',
        'Distrito',
        'Descripción',
        'Superficie',
        'Propietario'
    ]);

    foreach($folios as $folio){

        fputcsv($handle,[
            $folio->folio,
            $folio->tomo_antecedente,
            $folio->registro_antecedente,
            $folio->distrito_antecedente,
            $folio->predio->descripcion . ' ' . $folio->predio->observaciones,
            $folio->predio->superficie_terreno,
            $folio->predio->primerPropietario()
        ]);

    }

    rewind($handle);

    fclose($handle);

    $progressbar->finish();

    $this->info($count);

});

Artisan::command('autorizados', function(){

    $count = 0;

    $audits = Audit::select('id', 'tags', 'auditable_id', 'created_at', 'user_id')
                    ->with('user:id,name')
                    ->whereIn('user_id', [226, 249])
                    ->where('tags', 'Autorizó impresión anticipada')
                    ->get();

    $progressbar = $this->output->createProgressBar($audits->count());

    $progressbar->start();

    $handle = fopen(storage_path('app/public/autorizados.csv'), 'w');

    fputcsv($handle,[
        'Folio real',
        'Movimiento Registral',
        'Servicio',
        'Año',
        'Tramite',
        'Usuario',
        'Tag',
        'Usuario',
        'Registrado en'
    ]);

    foreach($audits as $audit){

        $movimiento = MovimientoRegistral::with('folioReal:id,folio')->whereKey($audit->auditable_id)->first();

        if(!$movimiento) continue;

        fputcsv($handle,[
            $movimiento->folioReal?->folio,
            $movimiento->folio,
            $movimiento->servicio_nombre,
            $movimiento->año,
            $movimiento->tramite,
            $movimiento->usuario,
            $audit->tags,
            $audit->user->name,
            $audit->created_at
        ]);

    }

    rewind($handle);

    fclose($handle);

    $progressbar->finish();

    $this->info($count);

});

Artisan::command('fideicomiso', function(){

    $count = 0;

    $movimientos_registrales = MovimientoRegistral::with('fideicomiso')->where('año', 2026)
                                                    ->where('usuario', 8)
                                                    ->whereIn('tramite', [
                                                        2696,
                                                        2697,
                                                        2698,
                                                        2699,
                                                        2700,
                                                        2701,
                                                        2702,
                                                        2703,
                                                        2704,
                                                        2705,
                                                        2706,
                                                        2707,
                                                        2708,
                                                        2709,
                                                        2710,
                                                        2711,
                                                        2712,
                                                        2713,
                                                        2714,
                                                        2715,
                                                        2716,
                                                        2717,
                                                        2718,
                                                        2719,
                                                        2720,
                                                        2721,
                                                        2722,
                                                        2723,
                                                        2724,
                                                        2725,
                                                        2726,
                                                        2727,
                                                        2728,
                                                        2729,
                                                        2730,
                                                        2731,
                                                        2732,
                                                        2733,
                                                        2734,
                                                        2735,
                                                        2736,
                                                        2737,
                                                        2738,
                                                        2739,
                                                        2740,
                                                        2741,
                                                        2743,
                                                        2744,
                                                        2748,
                                                        2749,
                                                        2750,
                                                        2751,
                                                        2752,
                                                        2753,
                                                        2754,
                                                        2755,
                                                        2756,
                                                        2757,
                                                        2758,
                                                        2759,
                                                        2760,
                                                        2761,
                                                        2762,
                                                        2763,
                                                        2764,
                                                        2765,
                                                        2766,
                                                        2767,
                                                        2768,
                                                        2769,
                                                        2770,
                                                        2771,
                                                        2772,
                                                        2773,
                                                        2774,
                                                        2775,
                                                        2776,
                                                        2777,
                                                        2778,
                                                        2779,
                                                        2780,
                                                        2781,
                                                        2782,
                                                        2783,
                                                        2784,
                                                        2785,
                                                        2786,
                                                        2787,
                                                        2788,
                                                        2789,
                                                        2790,
                                                        2791,
                                                        2792,
                                                        2793,
                                                        2794,
                                                        2795,
                                                        2796,
                                                        2797,
                                                        2798,
                                                        2799,
                                                        2800,
                                                        2801,
                                                        2802,
                                                        2803,
                                                        2804,
                                                        2805,
                                                        2806,
                                                        2807,
                                                        2808,
                                                        2809,
                                                        2810,
                                                        2811,
                                                        2812,
                                                        2813,
                                                        2814,
                                                        2815,
                                                        2816,
                                                        2817,
                                                        2818,
                                                        2819,
                                                        2820,
                                                        2821,
                                                        2822,
                                                        2823,
                                                        2824,
                                                        2825,
                                                        2826,
                                                        2827,
                                                        2828,
                                                        2829,
                                                        2830,
                                                        2831,
                                                        2832,
                                                        2833,
                                                        2834,
                                                        2835,
                                                        2836,
                                                        2837,
                                                        2838,
                                                        2839,
                                                        2840,
                                                        2841,
                                                        2842,
                                                        2843,
                                                        2844,
                                                        2845,
                                                        2846,
                                                        2847,
                                                        2848,
                                                        2849,
                                                        2850,
                                                        2851,
                                                        2852,
                                                        2853,
                                                        2854,
                                                        2855,
                                                        2856,
                                                        2857,
                                                        2858,
                                                        2859,
                                                        2860,
                                                        2861,
                                                        2862,
                                                        2863,
                                                        2864,
                                                        2865,
                                                        2866,
                                                        2867,
                                                        2868,
                                                        2869,
                                                        2870,
                                                        2871,
                                                        2872,
                                                        2873,
                                                        2874
                                                    ])
                                                    ->get();

    $progressbar = $this->output->createProgressBar($movimientos_registrales->count());

    $progressbar->start();

    foreach($movimientos_registrales as $movimiento){

        $movimiento->fideicomiso->delete();

        $movimiento->update([
            'pase_a_folio' => 0,
            'servicio_nombre' => 'Habitacional cuyo valor no exceda $1,031,838.00'
        ]);

        Propiedad::create([
            'servicio' => 'D115',
            'movimiento_registral_id' => $movimiento->id,

        ]);

        $progressbar->advance();

    }

    $progressbar->finish();

    $this->info($count);

});

