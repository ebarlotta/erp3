<?php

namespace App\Http\Livewire\Modulo;

use App\Models\EmpresaModulo;
use App\Models\Modulo;
use App\Models\EmpresaUsuario;
use App\Models\Roles;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

use App\Models\erp\Comprobante as Compra;
use App\Models\erp\Venta as Venta;
use Illuminate\Support\Facades\DB;

class ModuloComponent extends Component
{
    public $empresa_id;
    public $modulos;
    public $porc;

    // Propiedades públicas = accesibles en la vista
    // public $compras = [];
    // public $ventas = [];
    // public $compras_areas = [];
    // public $compras_cuentas = [];
    // public $evolucion_compras = [
    //     'labels' => [],
    //     'data' => [],
    // ];

    public function mount() {
        $this->evolucion_compras = $this->obtenerEvolucionPorCuenta('comprobantes', 6);
    }

    public function render()
    {
        if(session('empresa_id')) {
            // dd(session('empresa_id'));
            $empresa_modulos = EmpresaModulo::where('empresa_id',session('empresa_id'))
            ->join('modulo_usuarios','modulo_usuarios.modulo_id','empresa_modulos.modulo_id')
            ->where('modulo_usuarios.user_id','=',Auth()->user()->id)
            ->get('empresa_modulos.modulo_id');

            // dd($empresa_modulos);

            if(count($empresa_modulos)) {
                // dd(count($empresa_modulos));
                $rol = new Roles;
                $rol->Permisos();

                // a ----> b    a * b
                // c ----> d    -----
                //                c
                if(count($empresa_modulos)>5) {
                    $this->porc = 1 * 10 / count($empresa_modulos);   // Se utiliza la variable porc para calcular el tamaño de cada uno de los íconos
                    if($this->porc<2) $this->porc = 0.85;
                } else { $this->porc = 1; }

                $this->modulos=Modulo::find($empresa_modulos);
                
                // $this->compras = $this->obtenerDatosGrafico('comprobantes', 'NetoComp',12);
                // $this->ventas  = $this->obtenerDatosGrafico('ventas', 'NetoComp',12);

                // $this->compras_areas = $this->obtenerDatosGrafico2('comprobantes', 'NetoComp', 'area_id', 'areas', 12);
                // $this->compras_cuentas = $this->obtenerDatosGrafico2('comprobantes', 'NetoComp', 'cuenta_id', 'cuentas', 12);                
                //dd($this->compras);

                //$evolucion_compras = $this->obtenerEvolucionCompras('comprobantes', 6);

                return view('livewire.modulo.modulo-component', [
                    'compras'           => $this->obtenerDatosGrafico('comprobantes', 'NetoComp', 12),
                    'ventas'            => $this->obtenerDatosGrafico('ventas', 'NetoComp', 12),
                    'compras_areas'     => $this->obtenerDatosGrafico2('comprobantes', 'NetoComp', 'area_id', 'areas', 12),
                    'compras_cuentas'   => $this->obtenerDatosGrafico2('comprobantes', 'NetoComp', 'cuenta_id', 'cuentas', 12),
                    'evolucion_compras' => $this->obtenerEvolucionPorCuenta('comprobantes', 6),
                ])->extends('layouts.adminlte')->section('content');

            } else { return view('livewire.solicitarhabilitarmodulo')->extends('layouts.adminlte'); }
        } else {
            return view('livewire.llevaralogin')->extends('layouts.adminlte');

            // $empresas= EmpresaUsuario::where('user_id',$userid)->get();
            // $empresa_modulos = EmpresaModulo::where('empresa_id',session('empresa_id'))->get('modulo_id');

            // return view('livewire.empresa.empresa-component')->extends('layouts.adminlte');
        }
    }

    private function obtenerDatosGrafico2(string $tabla, string $campoMonto, string $campo, $tablajoin, int $meses = 6 ): array
    {
        $datos = DB::table($tabla)
            ->selectRaw($tablajoin.'.name, '.$campo.', SUM(' . $campoMonto . ') as total')
            ->join($tablajoin, $tablajoin.'.id',$tabla.'.'.$campo)
            ->whereBetween('fecha', [
                now()->subMonths($meses)->startOfMonth(),
                now()->endOfMonth()
            ])
            ->where($tabla.'.empresa_id',session('empresa_id'))
            ->groupBy($campo)
            ->groupBy($tablajoin.'.name')
            ->get();
            
        return [
            'labels' => $datos->map(fn($r) => ($r->name))->toArray(),
            'data' => $datos->map(fn($r) => round(floatval($r->total), 2))->toArray(),
        ];
    }

    private function obtenerDatosGrafico(string $tabla, string $campoMonto, int $meses = 6): array
    {
        $datos = DB::table($tabla)
            ->selectRaw('DATE_FORMAT(fecha, "%Y-%m") as periodo, SUM(' . $campoMonto . ') as total')
            ->whereBetween('fecha', [
                now()->subMonths($meses)->startOfMonth(),
                now()->endOfMonth()
            ])
            ->where('empresa_id',session('empresa_id'))
            ->groupBy('periodo')
            ->orderBy('periodo')
            ->get();

        return [
            'labels' => $datos->map(fn($r) => $this->formatearMes($r->periodo))->toArray(),
            'data' => $datos->map(fn($r) => round(floatval($r->total), 2))->toArray(),
        ];
    }

    private function formatearMes(string $periodo): string
    {
        $meses = [
            '01' => 'Ene', '02' => 'Feb', '03' => 'Mar', '04' => 'Abr',
            '05' => 'May', '06' => 'Jun', '07' => 'Jul', '08' => 'Ago',
            '09' => 'Sep', '10' => 'Oct', '11' => 'Nov', '12' => 'Dic'
        ];
        [$anio, $mes] = explode('-', $periodo);
        return $meses[$mes] . ' ' . $anio;
    }

    public function LlevarALogin() {
        return redirect('login');
    }

    public function EnrutarModulo($NombreModulo) {
        session(['moduloactivo' => $NombreModulo]);
        return redirect(strtolower($NombreModulo));
    }


    private function obtenerEvolucionCompras(string $tabla, int $meses = 6, $cuentaId = null, $areaId = null): array {
        $fechaInicio = now()->subMonths($meses)->startOfMonth();
        $fechaFin = now()->endOfMonth();

        // Convertimos las fechas a formato numérico YYYYMM (ej: 202606 y 202612)
        $periodoInicio = ($fechaInicio->year * 100) + $fechaInicio->month;
        $periodoFin = ($fechaFin->year * 100) + $fechaFin->month;

        $query = DB::table($tabla)
            ->selectRaw('Anio, PasadoEnMes, (SUM(COALESCE(NetoComp, 0)) - SUM(COALESCE(MontoPagadoComp, 0))) as total')
            ->where('empresa_id', session('empresa_id'))
            ->whereRaw('(Anio * 100 + PasadoEnMes) BETWEEN ? AND ?', [$periodoInicio, $periodoFin]);

        // Filtros opcionales por cuenta o área
        if (!empty($cuentaId)) {
            $query->where('cuenta_id', $cuentaId);
        }

        if (!empty($areaId)) {
            $query->where('area_id', $areaId);
        }

        $datos = $query->groupBy('Anio', 'PasadoEnMes')
            ->orderBy('Anio')
            ->orderBy('PasadoEnMes')
            ->get();

        return [
            'labels' => $datos->map(function ($r) {
                // Arma "2026-05" con cero a la izquierda para pasarlo a tu formatearMes()
                $periodo = $r->Anio . '-' . str_pad($r->PasadoEnMes, 2, '0', STR_PAD_LEFT);
                return $this->formatearMes($periodo);
            })->toArray(),
            'data' => $datos->map(fn($r) => round(floatval($r->total), 2))->toArray(),
        ];
    }

    private function obtenerEvolucionPorCuenta(string $tabla = 'comprobantes', int $meses = 6, $areaId = null): array {
        $fechaInicio = now()->subMonths($meses)->startOfMonth();
        $fechaFin = now()->endOfMonth();

        $periodoInicio = ($fechaInicio->year * 100) + $fechaInicio->month;
        $periodoFin = ($fechaFin->year * 100) + $fechaFin->month;

        // 1. Consultamos agrupando también por cuenta_id y traemos el nombre de la cuenta
        $query = DB::table($tabla)
            ->leftJoin('cuentas', $tabla . '.cuenta_id', '=', 'cuentas.id')
            ->selectRaw("
                {$tabla}.Anio,
                {$tabla}.PasadoEnMes,
                {$tabla}.cuenta_id,
                COALESCE(cuentas.name, CONCAT('Cuenta #', {$tabla}.cuenta_id)) as nombre_cuenta,
                (SUM(COALESCE({$tabla}.NetoComp, 0)) - SUM(COALESCE({$tabla}.MontoPagadoComp, 0))) as total
            ")
            ->where($tabla . '.empresa_id', session('empresa_id'))
            ->whereRaw("({$tabla}.Anio * 100 + {$tabla}.PasadoEnMes) BETWEEN ? AND ?", [$periodoInicio, $periodoFin]);

        if (!empty($areaId)) {
            $query->where($tabla . '.area_id', $areaId);
        }

        $registros = $query->groupBy($tabla . '.Anio', $tabla . '.PasadoEnMes', $tabla . '.cuenta_id', 'cuentas.name')
            ->orderBy($tabla . '.Anio')
            ->orderBy($tabla . '.PasadoEnMes')
            ->get();

        // 2. Obtenemos todos los meses únicos ordenados para el eje X (labels)
        $periodosUnicos = $registros->map(function ($r) {
            return $r->Anio . '-' . str_pad($r->PasadoEnMes, 2, '0', STR_PAD_LEFT);
        })->unique()->values();

        $labels = $periodosUnicos->map(fn($p) => $this->formatearMes($p))->toArray();

        // 3. Paleta de colores para diferenciar cada línea de cuenta
        $colores = [
            'rgba(54, 162, 235, 1)',   // Azul
            'rgba(255, 99, 132, 1)',   // Rojo/Rosa
            'rgba(46, 204, 113, 1)',   // Verde esmeralda
            'rgba(255, 159, 64, 1)',   // Naranja
            'rgba(153, 102, 255, 1)',  // Violeta
            'rgba(255, 206, 86, 1)',   // Amarillo
            'rgba(75, 192, 192, 1)',   // Turquesa
            'rgba(231, 76, 60, 1)',    // Rojo intenso
            'rgba(52, 73, 94, 1)',     // Azul oscuro
            'rgba(232, 67, 147, 1)',   // Magenta
        ];

        // 4. Armamos un dataset (una línea) por cada cuenta
        $datasets = [];
        $porCuenta = $registros->groupBy('cuenta_id');
        $indiceColor = 0;

        foreach ($porCuenta as $cuentaId => $itemsCuenta) {
            $nombreCuenta = $itemsCuenta->first()->nombre_cuenta;
            $color = $colores[$indiceColor % count($colores)];
            $indiceColor++;

            // Mapeamos los montos mes a mes (si una cuenta no tuvo movimiento en un mes, pone 0)
            $valoresMes = $periodosUnicos->map(function ($periodo) use ($itemsCuenta) {
                $encontrado = $itemsCuenta->first(function ($item) use ($periodo) {
                    $pItem = $item->Anio . '-' . str_pad($item->PasadoEnMes, 2, '0', STR_PAD_LEFT);
                    return $pItem === $periodo;
                });

                return $encontrado ? round(floatval($encontrado->total), 2) : 0;
            })->toArray();

            $datasets[] = [
                'label' => $nombreCuenta,
                'data' => $valoresMes,
                'borderColor' => $color,
                'backgroundColor' => str_replace(', 1)', ', 0.15)', $color),
                'borderWidth' => 2,
                'pointRadius' => 4,
                'fill' => false,
                'tension' => 0.3,
            ];
        }

        // 5. Calculamos el total general por cada mes para trazar la tendencia
        $totalesPorMes = $periodosUnicos->map(function ($periodo) use ($registros) {
            return $registros->filter(function ($item) use ($periodo) {
                $pItem = $item->Anio . '-' . str_pad($item->PasadoEnMes, 2, '0', STR_PAD_LEFT);
                return $pItem === $periodo;
            })->sum(fn($r) => floatval($r->total));
        })->values()->toArray();

        // 6. Calculamos la recta de tendencia (Regresión Lineal Mínimos Cuadrados)
        $n = count($totalesPorMes);
        if ($n > 1) {
            $sumaX = 0;
            $sumaY = 0;
            $sumaXY = 0;
            $sumaXX = 0;

            for ($i = 0; $i < $n; $i++) {
                $sumaX += $i;
                $sumaY += $totalesPorMes[$i];
                $sumaXY += $i * $totalesPorMes[$i];
                $sumaXX += $i * $i;
            }

            $divisor = ($n * $sumaXX) - ($sumaX * $sumaX);
            $pendiente = $divisor != 0 ? (($n * $sumaXY) - ($sumaX * $sumaY)) / $divisor : 0;
            $interseccion = ($sumaY - ($pendiente * $sumaX)) / $n;

            $datosTendencia = [];
            for ($i = 0; $i < $n; $i++) {
                $datosTendencia[] = round($interseccion + ($pendiente * $i), 2);
            }

            // Agregamos la línea de tendencia al principio del gráfico
            array_unshift($datasets, [
                'label' => 'Tendencia General',
                'data' => $datosTendencia,
                'borderColor' => 'rgba(0, 0, 0, 0.85)',
                'backgroundColor' => 'rgba(0, 0, 0, 0.85)',
                'borderWidth' => 2.5,
                'borderDash' => [6, 6], // Línea punteada
                'pointRadius' => 0,     // Sin puntos para que sea una recta limpia
                'pointHoverRadius' => 4,
                'fill' => false,
                'tension' => 0,         // Totalmente recta
                'order' => 0            // Se dibuja por encima de las demás líneas
            ]);
        }

    return [
        'labels' => $labels,
        'datasets' => $datasets,
    ];
}

}
// INSERT INTO `empresa_usuarios` (`id`, `empresa_id`, `user_id`, `created_at`, `updated_at`) VALUES
// (4,  4, 11, 2,'2022-07-27 07:36:07', '2022-07-27 07:36:07'),
// (5,  1, 11, 2,'2022-07-27 07:36:07', '2022-07-27 07:36:07'),
// (7,  1, 11, 2, '2022-07-27 07:36:07', '2022-07-27 07:36:07'),
// (9,  4, 11, 2,'2022-07-27 07:36:07', '2022-07-27 07:36:07'),
// (10, 1, 11, 2, '2022-07-27 07:36:07', '2022-07-27 07:36:07'),
// (11, 1, 11, 2, NULL, NULL),
// (12, 1, 11, 2, '2023-02-03 17:39:29', '2023-02-03 17:39:29'),
// (15, 2, 11, 2, '2023-02-21 06:30:35', '2023-02-21 06:30:35'),
// (20, 4, 11, 2, '2024-05-05 05:50:46', '2024-05-05 05:50:46'),
// (21, 5, 11, 2,'2024-05-05 05:50:57', '2024-05-05 05:50:57'),
// (22, 5, 11, 2, '2024-05-05 05:51:08', '2024-05-05 05:51:08'),
// (23, 6, 11, 2,'2024-05-05 05:51:20', '2024-05-05 05:51:20'),
// (24, 6, 11, 2, '2024-05-05 05:51:29', '2024-05-05 05:51:29');
