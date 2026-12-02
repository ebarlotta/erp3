<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Empresa; // Ajusta el namespace si es diferente

class SetEmpresaAdminLTE
{
    public function handle(Request $request, Closure $next)
    {
        if (session()->has('empresa_id')) {
            $empresa = Empresa::find(session('empresa_id'));

            // Cambia 'logo_url' por el nombre exacto de tu columna en la tabla empresas
            if ($empresa && !empty($empresa->imagen)) {
                config([
                    'adminlte.logo_img' => $empresa->imagen,
                    'adminlte.preloader.img.path' => $empresa->imagen,
                    'adminlte.logo' => '<b>' . $empresa->name . '</b>', // Opcional: cambia también el texto
                    'adminlte.preloader.img.width' => 60,
                    'adminlte.preloader.img.height' => 60,
                ]);
            }
        }

        return $next($request);
    }
}
