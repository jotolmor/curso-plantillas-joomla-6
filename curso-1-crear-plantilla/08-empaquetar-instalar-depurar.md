# Lección 8 · Empaquetar, instalar y depurar

**Objetivo:** convertir tu carpeta en un ZIP que se instale en cualquier Joomla 6.

## Crear el ZIP

El script [`codigo/empaquetar.ps1`](../codigo/empaquetar.ps1) lo hace por ti:

```powershell
cd "codigo"; .\empaquetar.ps1
```

Genera `codigo/dist/tpl_miplantilla.zip` y `codigo/dist/tpl_cassiopeia_mihija.zip`.

Si lo haces a mano, recuerda las dos reglas:

1. `templateDetails.xml` en la **raíz** del ZIP. Si al abrirlo ves una carpeta `miplantilla/` y dentro los archivos, está mal.
2. Todo lo que liste el XML tiene que estar en el ZIP, y viceversa.

## Instalar

**Sistema → Instalar → Extensiones → Subir paquete** → arrastra el ZIP.
Después: **Sistema → Estilos de plantillas del sitio** → estrella para hacerla predeterminada.

Para actualizar: sube la versión nueva y aumenta `<version>` en el XML. Como usamos `method="upgrade"`, se reemplazan los archivos y **se conservan los parámetros** guardados.

## Depurar: lista de comprobación

| Problema | Mira esto |
|---|---|
| "No se puede encontrar el archivo XML de instalación" | El XML no está en la raíz del ZIP. |
| "Error al copiar el archivo…" | Un archivo listado en `<files>`/`<media>` no está en el ZIP. |
| Página en blanco | *Informe de errores: Máximo* y revisa el log de PHP del servidor local. |
| Los cambios de CSS no se ven | Caché del navegador (Ctrl+F5) y caché de Joomla desactivada. |
| Aparecen claves como `TPL_MIPLANTILLA_…` | Falta la clave en el `.ini`, o el idioma no se instaló (revisa `<languages>`). |
| Un módulo no aparece | `?tp=1`, asignación de menú, estado publicado, nivel de acceso. |

**Herramientas:**

- `?tp=1` → ver posiciones.
- *Depurar sistema* → consultas, idioma (marca con `**` los textos traducidos y con `??` los que faltan).
- Herramientas de desarrollo del navegador (F12) → inspeccionar HTML/CSS y ver la pestaña Red.

## Comprobar la sintaxis PHP sin abrir el navegador

```powershell
Get-ChildItem codigo -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
```

## Ejercicio

Sube la versión a `1.0.1`, cambia un color, empaqueta e instala encima. Comprueba que tus parámetros siguen ahí.

➡️ Siguiente: [09 · Proyecto final](09-proyecto-final.md)
