<?php
// Lectura y validación de lo que llega de los formularios (la validación que cuenta es esta,
// porque el navegador se puede saltar)

// Lee un texto del formulario sin espacios de más; si viene vacío regresa null
function texto(string $campo): ?string
{
    $valor = trim($_POST[$campo] ?? '');
    return $valor === '' ? null : $valor;
}

// Qué se permite en cada tipo de campo. El HTML (pattern) y js/08_validacion.js (data-filtro) siguen las mismas
// reglas, pero esta es la que cuenta porque el navegador se puede saltar.
// Además de limitar los caracteres, los signos no pueden ir al inicio ni uno junto a otro
// (así no se aceptan cosas como ".-.-..." ni "Ana--"):
//   nombre   palabras de letras; dentro de una palabra solo ' o - entre letras; un punto al final ("Ing.")
//   catalogo palabras de letras y números separadas por espacio, guion o " & "
//   texto    empieza con letra o número, sin signos pegados ni espacios dobles
//   notas    texto libre con puntuación normal, sin repetir un mismo signo más de 3 veces
//   clave    letras y números separados por un solo punto o guion (LAP-001, LAP.001)
//   usuario  minúsculas y números separados por un solo punto o guion bajo
const REGLAS_TEXTO = [
    'nombre'   => ['/^\p{L}+(?:[\'-]\p{L}+)*\.?(?: \p{L}+(?:[\'-]\p{L}+)*\.?)*$/u',
                   'solo puede llevar letras (con punto, apóstrofo o guion entre palabras), sin signos repetidos'],
    'catalogo' => ['/^[\p{L}\p{N}]+\.?(?:(?: & | - |[ \/-])[\p{L}\p{N}]+\.?)*$/u',
                   'debe empezar con letra o número y solo puede llevar letras, números, espacios, punto, &, guion y diagonal, sin signos repetidos'],
    'texto'    => ['/^(?=[\p{L}\p{N}])(?!.*[.,&\/#+\'-]{2})(?!.* {2})(?!.*\( )(?!.* \))(?!.* [.,\/+\'-])[\p{L}\p{N} .,&()\/#+\'-]+(?<![ ,&\/#+\'(-])$/u',
                   'debe empezar con letra o número y solo puede llevar letras, números, espacios y . , & ( ) / # + \' - sin signos repetidos'],
    'notas'    => ['/^(?=[\p{L}\p{N}¿¡("])(?=.*[\p{L}\p{N}])(?!.*([^\p{L}\p{N}\s])\1{3})[\p{L}\p{N}\s.,;:¿?¡!()\/#%+&"\'-]+$/u',
                   'debe llevar texto normal, sin signos como < > { } $ @ * ni un mismo signo repetido muchas veces'],
    'clave'    => ['/^[A-Za-z0-9]+(?:[.-][A-Za-z0-9]+)*$/',
                   'solo puede llevar letras y números separados por un solo punto o guion'],
    'usuario'  => ['/^[a-z0-9]+(?:[._][a-z0-9]+)*$/',
                   'solo puede llevar minúsculas y números separados por un solo punto o guion bajo'],
];

// Revisa un texto del formulario: obligatorio, largo máximo y caracteres permitidos.
// Si algo está mal lanza una RuntimeException con el mensaje para mostrar; si está vacío y es opcional regresa null
function validar_texto(?string $valor, string $regla, int $max, string $etiqueta, bool $obligatorio = false, int $min = 1): ?string
{
    if ($valor === null || $valor === '') {
        if ($obligatorio) {
            throw new RuntimeException($etiqueta . ' es obligatorio');
        }
        return null;
    }
    $largo = mb_strlen($valor);
    if ($largo > $max) {
        throw new RuntimeException($etiqueta . ' no puede pasar de ' . $max . ' caracteres');
    }
    if ($largo < $min) {
        throw new RuntimeException($etiqueta . ' debe tener al menos ' . $min . ' caracteres');
    }
    [$patron, $explicacion] = REGLAS_TEXTO[$regla];
    if (!preg_match($patron, $valor)) {
        throw new RuntimeException($etiqueta . ' ' . $explicacion);
    }
    return $valor;
}

// Lee un número entero del formulario; si no es válido regresa null
function entero(string $campo): ?int
{
    $valor = filter_var($_POST[$campo] ?? '', FILTER_VALIDATE_INT);
    return $valor === false ? null : $valor;
}
