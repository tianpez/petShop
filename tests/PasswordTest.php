<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Pruebas unitarias del hashing de contraseñas (bcrypt).
 *
 * Cubren dos cosas:
 *   1. Que el ciclo hash/verify funciona (un caso que SÍ debe pasar y otro que NO).
 *   2. Regresión: que los hashes del seed (models/esquema_bd.sql) siguen
 *      correspondiendo a las contraseñas documentadas. Si alguien vuelve a
 *      cambiar el método de hash y no regenera el seed, este test se pone rojo.
 */
class PasswordTest extends TestCase
{
    // -------------------------------------------------
    // 1. Ciclo hash/verify
    // -------------------------------------------------

    public function testPasswordCorrectaSeVerifica(): void   // caso SÍ
    {
        $hash = password_hash('mariaPass', PASSWORD_DEFAULT);

        $this->assertTrue(password_verify('mariaPass', $hash));
    }

    public function testPasswordIncorrectaFalla(): void       // caso NO
    {
        $hash = password_hash('mariaPass', PASSWORD_DEFAULT);

        $this->assertFalse(password_verify('otraClave', $hash));
    }

    // -------------------------------------------------
    // 2. Regresión de los hashes del seed
    // -------------------------------------------------

    /**
     * Cada fila es [contraseña en claro, hash bcrypt tal cual está en el seed].
     */
    public static function hashesDelSeed(): array
    {
        return [
            'admin'  => ['admiN',      '$2y$10$DNsnCbqOioIIFkw6ShETsOtEw0cEBfGdoK2CSOAVVocX9bzI.BR1W'],
            'sebas'  => ['123456',     '$2y$10$5s0C3Ng4DOHiC6tdWuXhyOvZxWhFKUbC7AyVmFWV1MC80CVgMi4hy'],
            'maria'  => ['mariaPass',  '$2y$10$xXrmRD5D0C28//NR7eVtDe03NJT9BGLGRs8ADI7ucflSB9SW3Qh7K'],
            'carlos' => ['carlosPass', '$2y$10$VbaIXtfiofGvSTq0PO2tNOFUQau1Qv6YhpRUMwNd/FNHX8K6mTJ4u'],
        ];
    }

    #[DataProvider('hashesDelSeed')]
    public function testHashDelSeedCoincideConPasswordDocumentada(string $passwordEnClaro, string $hashDelSeed): void
    {
        $this->assertTrue(
            password_verify($passwordEnClaro, $hashDelSeed),
            "El hash del seed no corresponde a la contraseña documentada '$passwordEnClaro'."
        );
    }
}
