<?php

namespace App\Http\Controllers\Certificaciones;

use Carbon\Carbon;
use App\Models\File;
use App\Models\User;
use App\Models\Gravamen;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\FirmaElectronica;
use App\Models\MovimientoRegistral;
use App\Traits\NombreServicioTrait;
use PhpCfdi\Credentials\Credential;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Luecano\NumeroALetras\NumeroALetras;
use App\Traits\Inscripciones\FirmaElectronicaTrait;
use App\Traits\Inscripciones\RevisarUsuarioRegionalTrait;
use Imagick;

class CertificadoGravamenController extends Controller
{

    use NombreServicioTrait;
    use FirmaElectronicaTrait;
    use RevisarUsuarioRegionalTrait;

    public function certificadoGravamen(MovimientoRegistral $movimientoRegistral){

        $this->resetCaratula($movimientoRegistral->id);

        $formatter = new NumeroALetras();

        $director = User::where('status', 'activo', 'efirma')
                            ->whereHas('roles', function($q){
                                $q->where('name', 'Director');
                            })->first();

        $gravamenes = Gravamen::with('deudores', 'acreedores', 'movimientoRegistral.folioReal')
                                ->WhereHas('movimientoRegistral', function($q) use($movimientoRegistral){
                                    $q->where('folio_real', $movimientoRegistral->folio_real);
                                })
                                ->where('estado', 'activo')
                                ->get();

        $gravamenesCollection = collect();

        if($gravamenes->count()){

            foreach($gravamenes as $gravamen){

                $item = $this->gravamen($gravamen);

                if($item->valor_gravamen < 999999999){

                    $item->valor_gravamen_letras = $formatter->toWords($item->valor_gravamen);

                }else{

                    $item->valor_gravamen_letras = '';

                }

                if(isset($item->valor_gravamen_2) && $item->valor_gravamen_2< 999999999){

                    $item->valor_gravamen_letras_2 = $formatter->toWords($item->valor_gravamen_2);

                }else{

                    $item->valor_gravamen_letras_2 = '';

                }

                if(isset($item->valor_gravamen_3) && $item->valor_gravamen_3< 999999999){

                    $item->valor_gravamen_letras_3 = $formatter->toWords($item->valor_gravamen_3);

                }else{

                    $item->valor_gravamen_letras_3 = '';

                }

                $gravamenesCollection->push($item);

            }

        }

        $folioReal = (object)[];

        $folioReal->folio = $movimientoRegistral->folioReal->folio;
        $folioReal->seccion = $movimientoRegistral->folioReal->seccion_antecedente;
        $folioReal->distrito = $movimientoRegistral->folioReal->distrito;
        $folioReal->tomo = $movimientoRegistral->folioReal->tomo_antecedente;
        $folioReal->registro = $movimientoRegistral->folioReal->registro_antecedente;
        $folioReal->numero_propiedad = $movimientoRegistral->folioReal->numero_propiedad_antecedente;

        $datos_control = (object)[];

        $datos_control->numero_control = $movimientoRegistral->año . '-' . $movimientoRegistral->tramite . '-' . $movimientoRegistral->usuario;
        $datos_control->verificado_por = auth()->user()->name;
        $datos_control->elaborado_en = Carbon::now()->locale('es')->translatedFormat('H:i:s \d\e\l l d \d\e F \d\e\l Y');
        $datos_control->servicio = $this->nombreServicio($movimientoRegistral->año, $movimientoRegistral->tramite, $movimientoRegistral->usuario);
        $datos_control->solicitante = $movimientoRegistral->solicitante;
        $datos_control->monto = $movimientoRegistral->monto;
        $datos_control->tipo_servicio = $movimientoRegistral->tipo_servicio;
        $datos_control->movimiento_folio  = $movimientoRegistral->folio;
        $datos_control->asigno_folio = $movimientoRegistral->folioReal->asignado_por;

        $regional = $this->revisarUsuarioRegional($movimientoRegistral->usuario);

        if($regional){

            $datos_control->nombre_regional = $regional->nombre;
            $datos_control->titular_regional = $regional->titular;
            $datos_control->ciudad_regional = $regional->ciudad;

        }

        $variosCollection = collect();

        if($movimientoRegistral->folioReal->varios){

            $movimientoRegistral->folioReal->load('varios.movimientoRegistral');

            foreach($movimientoRegistral->folioReal->varios as $vario){

                if($vario->estado === 'activo'){

                    $item = $this->vario($vario);

                    $variosCollection->push($item);

                }

            }

        }

        $sentenciasCollection = collect();

        if($movimientoRegistral->folioReal->sentencias){

            $movimientoRegistral->folioReal->load('sentencias.movimientoRegistral');

            foreach($movimientoRegistral->folioReal->sentencias as $sentencia){

                if($sentencia->estado != 'activo' || $sentencia->acto_contenido == 'CANCELACIÓN DE SENTENCIA') continue;

                $item = $this->sentencia($sentencia);

                $sentenciasCollection->push($item);

            }

        }

        $fideicomiso = $movimientoRegistral->folioReal->fideicomisoActivo();

        if($fideicomiso){

            $fideicomiso = $this->fideicomiso($fideicomiso);

        }else{

            $fideicomiso = null;

        }

        $object = (object)[];

        $object->predio = $this->predio($movimientoRegistral->folioReal->predio);
        $object->director = $director->name;
        $object->datos_control = $datos_control;
        $object->folioReal = $folioReal;
        $object->varios = $variosCollection;
        $object->sentencias = $sentenciasCollection;
        $object->gravamenes = $gravamenesCollection;
        $object->fideicomiso = $fideicomiso;

        $fielDirector = Credential::openFiles(Storage::disk('efirmas')->path($director->efirma->cer),
                                                Storage::disk('efirmas')->path($director->efirma->key),
                                                $director->efirma->contraseña
                                            );

        $firmaDirector = $fielDirector->sign(json_encode($object));

        FirmaElectronica::where('movimiento_registral_id', $movimientoRegistral->id)->first()?->delete();

        $firmaElectronica = FirmaElectronica::create([
            'movimiento_registral_id' => $movimientoRegistral->id,
            'cadena_original' => json_encode($object),
            'cadena_encriptada' => base64_encode($firmaDirector),
            'estado' => 'activo'
        ]);

        $qr = $this->generadorQr($firmaElectronica->uuid);

        $pdf = Pdf::loadView('certificaciones.certificadoGravamen', [
            'predio' => $object->predio,
            'director' => $object->director,
            'gravamenes' => $object->gravamenes,
            'folioReal' => $object->folioReal,
            'varios' => $object->varios,
            'sentencias' => $object->sentencias,
            'fideicomiso' => $object->fideicomiso,
            'datos_control' => $object->datos_control,
            'firma_electronica' => base64_encode($firmaDirector),
            'qr'=> $qr
        ]);

        $pdf->render();

        $dom_pdf = $pdf->getDomPDF();

        $canvas = $dom_pdf->get_canvas();

        $canvas->page_text(480, 745, "Página: {PAGE_NUM} de {PAGE_COUNT}", $dom_pdf->getFontMetrics()->getFont('helvetica'), 9, array(1,1,1));

        $canvas->page_text(35, 745, 'I-' . $movimientoRegistral->folioReal->folio . '-' .$movimientoRegistral->folio, $dom_pdf->getFontMetrics()->getFont('helvetica'), 9, array(1, 1, 1));

        $nombre = Str::random(40);

        $nombreFinal = $nombre . '.pdf';

        if(app()->isProduction()){

            Storage::disk('s3')->put(config('services.ses.ruta_pdfs') . $nombreFinal, $pdf->output());

        }else{

            Storage::disk('pdfs')->put($nombreFinal, $pdf->output());

        }

        File::create([
            'fileable_id' => $movimientoRegistral->id,
            'fileable_type' => 'App\Models\MovimientoRegistral',
            'descripcion' => 'pdf',
            'url' => $nombreFinal
        ]);

        $objeto = json_decode($firmaElectronica->cadena_original);

        $pdfFirmado = Pdf::loadView('certificaciones.certificadoGravamen', [
            'predio' => $objeto->predio,
            'director' => $objeto->director,
            'gravamenes' => $objeto->gravamenes,
            'folioReal' => $objeto->folioReal,
            'varios' => $object->varios,
            'sentencias' => $object->sentencias,
            'fideicomiso' => $object->fideicomiso,
            'datos_control' => $objeto->datos_control,
            'firma_electronica' => base64_encode($firmaDirector),
            'qr'=> $qr
        ]);

        $this->pdfFirmado($pdfFirmado, $movimientoRegistral->id, $movimientoRegistral->folioReal->folio . '-' .$movimientoRegistral->folio);

        return $pdf->stream('documento.pdf');

    }

    public function pdfFirmado($pdf, $id, $folio){

        $pdf->render();

        $dom_pdf = $pdf->getDomPDF();

        $canvas = $dom_pdf->get_canvas();

        $canvas->page_text(35, 745, $folio, $dom_pdf->getFontMetrics()->getFont('helvetica'), 9, array(1, 1, 1));

        $canvas->page_text(480, 745, "Página: {PAGE_NUM} de {PAGE_COUNT}", $dom_pdf->getFontMetrics()->getFont('helvetica'), 9, array(1, 1, 1));

        $canvas->page_script(function ($pageNumber, $pageCount, $canvas, $fontMetrics) {
            $w = $canvas->get_width();
            $h = $canvas->get_height();

            $canvas->image(public_path('storage/img/watermark.png'), 0, 0, $w, $h, $resolution = "normal");

        });

        $nombre = Str::random(40);

        $nombreFinal = $nombre . '.pdf';

        Storage::disk('caratulas')->put($nombre . '.pdf', $pdf->output());

        $pdfImagen = new \Spatie\PdfToImage\Pdf('caratulas/' . $nombre . '.pdf');

        $all = new Imagick();

        for ($i=1; $i <= $pdfImagen->pageCount(); $i++) {

            $nombre_img = $nombre . '_' . $i . '.jpg';

            $pdfImagen->selectPage($i)->save('caratulas/'. $nombre_img);

            $im = new Imagick(Storage::disk('caratulas')->path($nombre_img));

            $all->addImage($im);

            unlink('caratulas/' . $nombre_img);

        }

        $all->resetIterator();
        $combined = $all->appendImages(true);
        $combined->setImageFormat("jpg");

        if(app()->isProduction()){

            Storage::disk('s3')->put(config('services.ses.ruta_caratulas') . $nombre . '.jpg', $combined);

        }else{

            file_put_contents("caratulas/" . $nombre . '.jpg', $combined);

        }

        File::create([
            'fileable_id' => $id,
            'fileable_type' => 'App\Models\MovimientoRegistral',
            'descripcion' => 'caratula',
            'url' => $nombre . '.jpg'
        ]);

        unlink('caratulas/' . $nombreFinal);

    }

    public function reimprimirFirmado(FirmaElectronica $firmaElectronica){

        if($firmaElectronica->movimientoRegistral->pdf){

            File::where('fileable_type', MovimientoRegistral::class)
                        ->where('fileable_id', $firmaElectronica->movimientoRegistral->id)
                        ->where('descripcion', 'pdf')
                        ->get()
                        ->each(function(File $anterior){

                            if(app()->isProduction()){

                                Storage::disk('s3')->delete(config('services.ses.ruta_pdfs'). $anterior->url);

                            }else{

                                Storage::disk('s3')->delete('pdfs/'. $anterior->url);

                            }

                            $anterior->delete();

                        });

        }

        $objeto = json_decode($firmaElectronica->cadena_original);

        $qr = $this->generadorQr($firmaElectronica->uuid);

        $pdf = Pdf::loadView('certificaciones.certificadoGravamen', [
            'predio' => $objeto->predio,
            'director' => $objeto->director,
            'gravamenes' => $objeto->gravamenes,
            'folioReal' => $objeto->folioReal,
            'varios' => $objeto->varios,
            'sentencias' => $objeto->sentencias,
            'fideicomiso' => $objeto->fideicomiso,
            'datos_control' => $objeto->datos_control,
            'firma_electronica' => base64_encode($firmaElectronica->cadena_encriptada),
            'qr'=> $qr
        ]);

        $pdf->render();

        $dom_pdf = $pdf->getDomPDF();

        $canvas = $dom_pdf->get_canvas();

        $canvas->page_text(480, 745, "Página: {PAGE_NUM} de {PAGE_COUNT}", $dom_pdf->getFontMetrics()->getFont('helvetica'), 9, array(1,1,1));

        $canvas->page_text(35, 745, 'I-' . $firmaElectronica->movimientoRegistral->folioReal->folio . '-' .$firmaElectronica->movimientoRegistral->folio, $dom_pdf->getFontMetrics()->getFont('helvetica'), 9, array(1, 1, 1));

        $nombre = Str::random(40);

        $nombreFinal = $nombre . '.pdf';

        if(app()->isProduction()){

            Storage::disk('s3')->put(
                config('services.ses.ruta_pdfs') . $nombreFinal,
                $pdf->output(),
                [
                    'ContentType' => 'application/pdf',
                    'ContentDisposition' => 'attachment; filename="' . $nombreFinal . '"',
                ]
            );

        }else{

            Storage::put('pdfs/' . $nombreFinal, $pdf->output());

        }

        File::create([
            'fileable_type' => MovimientoRegistral::class,
            'fileable_id' => $firmaElectronica->movimientoRegistral->id,
            'url' => $nombreFinal,
            'descripcion' => 'pdf',
        ]);

        return $pdf;

    }

    public function reimprimir(FirmaElectronica $firmaElectronica){

        $objeto = json_decode($firmaElectronica->cadena_original);

        $qr = $this->generadorQr($firmaElectronica->uuid);

        $pdf = Pdf::loadView('certificaciones.certificadoGravamen', [
            'predio' => $objeto->predio,
            'director' => $objeto->director,
            'gravamenes' => $objeto->gravamenes,
            'folioReal' => $objeto->folioReal,
            'varios' => $objeto->varios,
            'sentencias' => $objeto->sentencias,
            'fideicomiso' => $objeto->fideicomiso,
            'datos_control' => $objeto->datos_control,
            'firma_electronica' => base64_encode($firmaElectronica->cadena_encriptada),
            'qr'=> $qr
        ]);

        $pdf->render();

        $dom_pdf = $pdf->getDomPDF();

        $canvas = $dom_pdf->get_canvas();

        $canvas->page_text(480, 745, "Página: {PAGE_NUM} de {PAGE_COUNT}", $dom_pdf->getFontMetrics()->getFont('helvetica'), 9, array(1,1,1));

        $canvas->page_text(35, 745, 'I-' . $firmaElectronica->movimientoRegistral->folioReal->folio . '-' .$firmaElectronica->movimientoRegistral->folio, $dom_pdf->getFontMetrics()->getFont('helvetica'), 9, array(1, 1, 1));

        return $pdf;

    }

}
