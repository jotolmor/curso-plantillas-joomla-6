<?php

/**
 * Funciones propias de la plantilla, agrupadas en una clase.
 *
 * Se carga con require_once desde index.php y desde los overrides que la necesiten.
 * Al ser métodos estáticos de una clase con nombre propio, no chocan con funciones
 * de Joomla ni de otras extensiones (curso 3, lección 10).
 */

\defined('_JEXEC') or die;

if (!class_exists('MiplantillaUtilidades')) {
    final class MiplantillaUtilidades
    {
        /** Palabras que lee una persona por minuto (valor habitual en español). */
        public const PALABRAS_POR_MINUTO = 200;

        /**
         * Minutos que se tarda en leer un texto HTML. Nunca devuelve menos de 1.
         */
        public static function tiempoLectura(string $html, int $palabrasPorMinuto = self::PALABRAS_POR_MINUTO): int
        {
            $texto    = trim(strip_tags($html));
            $palabras = $texto === '' ? 0 : count(preg_split('/\s+/u', $texto, -1, PREG_SPLIT_NO_EMPTY));

            return max(1, (int) ceil($palabras / max(1, $palabrasPorMinuto)));
        }

        /**
         * ¿Es un color hexadecimal válido (#abc, #aabbcc, #aabbccdd)?
         * Lo usamos antes de meter un parámetro dentro de CSS.
         */
        public static function esColorHex(string $valor): bool
        {
            return (bool) preg_match('/^#(?:[0-9a-fA-F]{3,4}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})$/', $valor);
        }

        /**
         * Convierte los campos personalizados de un artículo ($item->jcfields, indexados por id)
         * en un array indexado por su NOMBRE, que es lo que conoces al escribir el override.
         *
         * @return array<string, object>
         */
        public static function camposPorNombre(object $item): array
        {
            $campos = [];

            foreach ($item->jcfields ?? [] as $campo) {
                $campos[$campo->name] = $campo;
            }

            return $campos;
        }
    }
}
