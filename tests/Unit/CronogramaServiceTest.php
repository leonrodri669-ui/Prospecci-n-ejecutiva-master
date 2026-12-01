<?php

use App\Models\ProgramacionProyecto;
use App\Models\Proyecto;
use App\Models\TipoActividad;
use App\Models\TipoProyecto;
use App\Services\CronogramaService;
use Carbon\Carbon;

beforeEach(function () {
    $this->servicio = new CronogramaService();

    /**
     * Construye una programación y sus relaciones en memoria.
     * Estos tests no necesitan consultar ni modificar la base de datos.
     */
    $this->crearProgramacion = function (array $sobrescrituras = []): ProgramacionProyecto {
        $datos = array_merge([
            'tipo_proyecto' => 'ISO 27001',
            'tipo_actividad' => 'Escaneo Externo',
            'fecha_inicio_proyecto' => '2026-09-28',
            'fecha_fin_proyecto' => '2027-12-31',
            'tipo_actividad_id' => 1,
            'periodicidad' => 'mensual',
            'fecha_inicio' => '2026-09-28',
            'fecha_fin' => '2027-12-31',
            'duracion_planeacion_dias' => 7,
            'duracion_ejecucion_dias' => 7,
            'duracion_reporte_dias' => 7,
            'activo' => true,
        ], $sobrescrituras);

        $tipoProyecto = new TipoProyecto([
            'nombre' => $datos['tipo_proyecto'],
        ]);

        $proyecto = new Proyecto([
            'fecha_inicio' => $datos['fecha_inicio_proyecto'],
            'fecha_fin' => $datos['fecha_fin_proyecto'],
        ]);

        $proyecto->setRelation('tipoProyecto', $tipoProyecto);

        $tipoActividad = new TipoActividad([
            'nombre' => $datos['tipo_actividad'],
        ]);

        $programacion = new ProgramacionProyecto([
            'tipo_actividad_id' => $datos['tipo_actividad_id'],
            'periodicidad' => $datos['periodicidad'],
            'fecha_inicio' => $datos['fecha_inicio'],
            'fecha_fin' => $datos['fecha_fin'],
            'duracion_planeacion_dias' => $datos['duracion_planeacion_dias'],
            'duracion_ejecucion_dias' => $datos['duracion_ejecucion_dias'],
            'duracion_reporte_dias' => $datos['duracion_reporte_dias'],
            'activo' => $datos['activo'],
        ]);

        $programacion->setRelation('proyecto', $proyecto);
        $programacion->setRelation('tipoActividad', $tipoActividad);

        return $programacion;
    };
});

test('genera doce ciclos cuando la periodicidad es mensual', function () {
    $programacion = ($this->crearProgramacion)([
        'periodicidad' => 'mensual',
    ]);

    $ciclos = $this->servicio->previsualizar($programacion);

    expect($ciclos)->toHaveCount(12)
        ->and(array_column($ciclos, 'etiqueta'))->toBe([
            'M1', 'M2', 'M3', 'M4', 'M5', 'M6',
            'M7', 'M8', 'M9', 'M10', 'M11', 'M12',
        ]);
});

test('genera cuatro ciclos cuando la periodicidad es trimestral', function () {
    $programacion = ($this->crearProgramacion)([
        'periodicidad' => 'trimestral',
    ]);

    $ciclos = $this->servicio->previsualizar($programacion);

    expect($ciclos)->toHaveCount(4)
        ->and(array_column($ciclos, 'etiqueta'))->toBe([
            'Q1', 'Q2', 'Q3', 'Q4',
        ]);
});

test('genera dos ciclos cuando la periodicidad es semestral', function () {
    $programacion = ($this->crearProgramacion)([
        'periodicidad' => 'semestral',
    ]);

    $ciclos = $this->servicio->previsualizar($programacion);

    expect($ciclos)->toHaveCount(2)
        ->and(array_column($ciclos, 'etiqueta'))->toBe([
            'S1', 'S2',
        ]);
});

test('usa meses calendario para el trimestre que no es ASV', function () {
    $programacion = ($this->crearProgramacion)([
        'tipo_proyecto' => 'ISO 27001',
        'tipo_actividad' => 'Escaneo Externo',
        'periodicidad' => 'trimestral',
    ]);

    $ciclos = $this->servicio->previsualizar($programacion);

    expect(array_column($ciclos, 'fecha_ejecucion_inicio_programada'))
        ->toBe([
            '2026-10-05',
            '2027-01-05',
            '2027-04-05',
            '2027-07-05',
        ]);
});

test('calcula el semestral mediante seis meses calendario', function () {
    $programacion = ($this->crearProgramacion)([
        'periodicidad' => 'semestral',
    ]);

    $ciclos = $this->servicio->previsualizar($programacion);

    expect(array_column($ciclos, 'fecha_ejecucion_inicio_programada'))
        ->toBe([
            '2026-10-05',
            '2027-04-05',
        ]);
});

test('PCI DSS Escaneo Interno trimestral conserva intervalos de meses calendario', function () {
    $programacion = ($this->crearProgramacion)([
        'tipo_proyecto' => 'PCI DSS',
        'tipo_actividad' => 'Escaneo Interno',
        'periodicidad' => 'trimestral',
    ]);

    $ciclos = $this->servicio->previsualizar($programacion);

    expect(array_column($ciclos, 'fecha_ejecucion_inicio_programada'))
        ->toBe([
            '2026-10-05',
            '2027-01-05',
            '2027-04-05',
            '2027-07-05',
        ]);
});

test('programa ASV trimestral con intervalos exactos de noventa días', function () {
    $programacion = ($this->crearProgramacion)([
        'tipo_proyecto' => 'PCI DSS',
        'tipo_actividad' => 'Escaneo Externo',
        'periodicidad' => 'trimestral',
    ]);

    $ciclos = $this->servicio->previsualizar($programacion);

    $fechasEjecucion = array_map(
        fn (array $ciclo) => Carbon::parse(
            $ciclo['fecha_ejecucion_inicio_programada']
        ),
        $ciclos
    );

    $intervalos = [];

    for ($indice = 1; $indice < count($fechasEjecucion); $indice++) {
        $intervalos[] = (int) $fechasEjecucion[$indice - 1]
            ->diffInDays($fechasEjecucion[$indice]);
    }

    expect($ciclos)->toHaveCount(4)
        ->and($intervalos)->toBe([90, 90, 90])
        ->and(array_column($ciclos, 'fecha_ejecucion_inicio_programada'))
        ->toBe([
            '2026-10-05',
            '2027-01-03',
            '2027-04-03',
            '2027-07-02',
        ]);
});

test('calcula correctamente las fechas cuando las duraciones de las fases son diferentes', function () {
    $programacion = ($this->crearProgramacion)([
        'fecha_fin' => '2026-10-20',
        'duracion_planeacion_dias' => 5,
        'duracion_ejecucion_dias' => 10,
        'duracion_reporte_dias' => 3,
    ]);

    $ciclos = $this->servicio->previsualizar($programacion);

    expect($ciclos)->toHaveCount(1)
        ->and($ciclos[0]['fecha_planeacion_inicio'])->toBe('2026-09-28')
        ->and($ciclos[0]['fecha_planeacion_fin'])->toBe('2026-10-02')
        ->and($ciclos[0]['fecha_ejecucion_inicio_programada'])->toBe('2026-10-03')
        ->and($ciclos[0]['fecha_ejecucion_fin_programada'])->toBe('2026-10-12')
        ->and($ciclos[0]['fecha_reporte_inicio'])->toBe('2026-10-13')
        ->and($ciclos[0]['fecha_reporte_fin'])->toBe('2026-10-15');
});

test('usa la fecha fin de la programación antes que la fecha fin del proyecto', function () {
    $programacion = ($this->crearProgramacion)([
        'fecha_fin' => '2026-10-18',
        'fecha_fin_proyecto' => '2027-12-31',
    ]);

    $ciclos = $this->servicio->previsualizar($programacion);

    expect($ciclos)->toHaveCount(1)
        ->and($ciclos[0]['fecha_reporte_fin'])->toBe('2026-10-18');
});

test('usa la fecha fin del proyecto cuando la programación no tiene fecha fin', function () {
    $programacion = ($this->crearProgramacion)([
        'fecha_fin' => null,
        'fecha_fin_proyecto' => '2026-10-18',
    ]);

    $ciclos = $this->servicio->previsualizar($programacion);

    expect($ciclos)->toHaveCount(1)
        ->and($ciclos[0]['fecha_reporte_fin'])->toBe('2026-10-18');
});

test('no aplica límite de vigencia cuando ambas fechas fin son nulas', function () {
    $programacion = ($this->crearProgramacion)([
        'fecha_fin' => null,
        'fecha_fin_proyecto' => null,
        'periodicidad' => 'mensual',
    ]);

    $ciclos = $this->servicio->previsualizar($programacion);

    expect($ciclos)->toHaveCount(12);
});

test('no incluye un ciclo cuyo reporteo termina después de la fecha límite', function () {
    $programacion = ($this->crearProgramacion)([
        'periodicidad' => 'mensual',
        'fecha_fin' => '2026-11-17',
    ]);

    $ciclos = $this->servicio->previsualizar($programacion);

    expect($ciclos)->toHaveCount(1)
        ->and($ciclos[0]['fecha_reporte_fin'])->toBe('2026-10-18');
});

test('rechaza una programación que comienza antes del proyecto', function () {
    $programacion = ($this->crearProgramacion)([
        'fecha_inicio_proyecto' => '2026-10-01',
        'fecha_inicio' => '2026-09-28',
    ]);

    $this->expectException(InvalidArgumentException::class);
    $this->expectExceptionMessage(
        'La programación no puede comenzar antes de la fecha inicial del proyecto.'
    );

    $this->servicio->previsualizar($programacion);
});

test('rechaza una fecha límite anterior al inicio de la programación', function () {
    $programacion = ($this->crearProgramacion)([
        'fecha_inicio' => '2026-09-28',
        'fecha_fin' => '2026-09-27',
    ]);

    $this->expectException(InvalidArgumentException::class);
    $this->expectExceptionMessage(
        'La fecha límite no puede ser anterior al inicio de la programación.'
    );

    $this->servicio->previsualizar($programacion);
});

test('rechaza una programación inactiva', function () {
    $programacion = ($this->crearProgramacion)([
        'activo' => false,
    ]);

    $this->expectException(InvalidArgumentException::class);
    $this->expectExceptionMessage('La programación se encuentra inactiva.');

    $this->servicio->previsualizar($programacion);
});

test('rechaza una periodicidad no válida', function () {
    $programacion = ($this->crearProgramacion)([
        'periodicidad' => 'anual',
    ]);

    $this->expectException(InvalidArgumentException::class);
    $this->expectExceptionMessage('Periodicidad no válida.');

    $this->servicio->previsualizar($programacion);
});

test('rechaza duraciones de fase menores que un día', function () {
    $programacion = ($this->crearProgramacion)([
        'duracion_ejecucion_dias' => 0,
    ]);

    $this->expectException(InvalidArgumentException::class);
    $this->expectExceptionMessage(
        'Las duraciones de las fases deben ser mayores que cero.'
    );

    $this->servicio->previsualizar($programacion);
});

test('rechaza una combinación de proyecto y evaluación no reconocida', function () {
    $programacion = ($this->crearProgramacion)([
        'tipo_proyecto' => 'PCI DSS',
        'tipo_actividad' => 'Auditoría Externa',
    ]);

    $this->expectException(InvalidArgumentException::class);
    $this->expectExceptionMessage('No se pudo determinar el tipo de servicio.');

    $this->servicio->previsualizar($programacion);
});

test('rechaza un número de año operativo menor que uno', function () {
    $programacion = ($this->crearProgramacion)();

    $this->expectException(InvalidArgumentException::class);
    $this->expectExceptionMessage(
        'El año operativo debe ser mayor o igual a 1.'
    );

    $this->servicio->previsualizar($programacion, 0);
});
