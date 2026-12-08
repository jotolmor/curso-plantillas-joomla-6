# Lección 0 · Preparar PHP para practicar

**Objetivo:** ejecutar PHP desde la consola, comprobar la sintaxis de un archivo y ver los errores de Joomla en lugar de una página en blanco.

Ejemplos: [`codigo/php/`](../codigo/php/)

## Por qué un curso de PHP solo para plantillas

En los cursos 1 y 2 has escrito PHP copiando recetas. Este curso explica **qué hace cada línea** para que puedas escribir las tuyas. No es un curso de PHP completo: solo cubre lo que aparece en `index.php`, en los overrides y en los layouts. Nada de bases de datos, formularios ni programación de extensiones.

| Lo que verás | Dónde se usa |
|---|---|
| Etiquetas `<?php ?>`, `echo`, sintaxis alternativa | En todo archivo de plantilla |
| Variables, arrays, condiciones, bucles | Clases del `<body>`, columnas, listas de artículos |
| Funciones, closures, clases | `$rejilla`, `Text::_()`, `$this->params->get()` |
| La aplicación, el menú, el usuario | Saber en qué página estás |
| Escapar y filtrar | Que nadie te cuele un `<script>` |
| El Web Asset Manager desde PHP | CSS y JS según la página |
| Variables de un override | `$this->item`, `$displayData`, campos personalizados |

## El PHP de XAMPP en la consola

XAMPP trae su propio PHP en `C:\xampp\php\php.exe`. Abre una terminal **en la carpeta del curso** y comprueba la versión:

```powershell
C:\xampp\php\php.exe -v
```

Joomla 6 necesita **PHP 8.3 o superior** (lo comprueba el propio `index.php` de Joomla con la constante `JOOMLA_MINIMUM_PHP`). Todo el código del curso funciona con 8.3.

> Si quieres escribir solo `php`, añade `C:\xampp\php` a la variable de entorno **Path** de Windows y abre una terminal nueva.

## Ejecutar un ejemplo

Cada lección trae un script en `codigo/php/` que funciona **sin Joomla**:

```powershell
C:\xampp\php\php.exe codigo\php\01-php-en-html.php
```

Si el script genera HTML, guárdalo en un archivo y ábrelo en el navegador:

```powershell
C:\xampp\php\php.exe codigo\php\01-php-en-html.php > prueba.html
```

## Comprobar la sintaxis antes de subir un archivo

Un punto y coma olvidado en `index.php` deja **todo el sitio** en blanco. Antes de copiar un archivo a Joomla, compruébalo con `-l` (*lint*):

```powershell
C:\xampp\php\php.exe -l codigo\miplantilla\index.php
```

Respuestas posibles:

- `No syntax errors detected` → puedes copiarlo.
- `PHP Parse error: syntax error, unexpected token "}" in ... on line 42` → mira esa línea **y la anterior**: el fallo suele estar justo antes.

## Ver los errores en Joomla

En **Sistema → Configuración global**:

| Pestaña | Opción | Valor mientras desarrollas |
|---|---|---|
| Servidor | Informe de errores | **Máximo** |
| Sistema | Depurador del sistema | **Sí** (barra de depuración abajo) |
| Sistema | Depurador del idioma | **Sí** cuando trabajes con `Text::_()` |

Con *Máximo*, un error de PHP muestra el mensaje, el archivo y la línea en lugar de "Error 500". Vuelve a ponerlo en *Predeterminado del sistema* en un sitio real.

Si aun así ves una página en blanco, el error está en el registro de Apache: `C:\xampp\apache\logs\error.log` (las últimas líneas).

## Probar la plantilla del curso sin cambiar la predeterminada

Añade `templateStyle=ID` a la URL para ver un estilo de plantilla concreto solo en esa petición:

```
http://localhost/joomla/index.php?templateStyle=13
```

El ID está en la columna **ID** de **Sistema → Estilos de plantillas del sitio**.

## Ejercicio

1. Ejecuta `php -v` y apunta tu versión.
2. Ejecuta los seis scripts de `codigo/php/` uno detrás de otro y mira qué imprime cada uno.
3. Abre `codigo/php/02-variables-y-arrays.php`, borra un punto y coma y pasa `-l`. Lee el mensaje y vuelve a ponerlo.
4. Pon el informe de errores en *Máximo* y busca el ID de tu estilo `miplantilla`.

➡️ Siguiente: [01 · PHP dentro del HTML](01-php-dentro-del-html.md)
