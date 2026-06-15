<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

// Funciones de ayuda globales que queremos probar (lógica pura, sin BD).
require_once __DIR__ . '/../views/common/functions.php';

/**
 * Pruebas unitarias de las funciones de ayuda de views/common/functions.php.
 */
class FunctionsTest extends TestCase
{
    // -------------------------------------------------
    // colorEstado(): mapea el estado de un pedido al
    // color de Bootstrap correspondiente.
    // -------------------------------------------------

    /**
     * Cada fila es [estado del pedido, color de Bootstrap esperado].
     */
    public static function estadosConocidos(): array
    {
        return [
            'pendiente' => ['pendiente', 'warning'],
            'pagado'    => ['pagado',    'success'],
            'enviado'   => ['enviado',   'primary'],
            'cancelado' => ['cancelado', 'danger'],
        ];
    }

    #[DataProvider('estadosConocidos')]
    public function testColorEstadoDevuelveElColorCorrecto(string $estado, string $colorEsperado): void
    {
        $this->assertSame($colorEsperado, colorEstado($estado));
    }

    public function testColorEstadoNoDistingueMayusculas(): void   // "PAGADO" == "pagado"
    {
        $this->assertSame('success', colorEstado('PAGADO'));
    }

    public function testColorEstadoDesconocidoDevuelveSecondary(): void   // caso por defecto
    {
        $this->assertSame('secondary', colorEstado('estado_que_no_existe'));
    }

    // -------------------------------------------------
    // formatDate(): formatea una fecha a d/m/Y.
    // -------------------------------------------------

    public function testFormatDateFormateaADiaMesAnio(): void
    {
        $this->assertSame('15/05/2020', formatDate('2020-05-15'));
    }
}
