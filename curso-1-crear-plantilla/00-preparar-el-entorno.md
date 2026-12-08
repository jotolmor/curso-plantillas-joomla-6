# Lección 0 · Preparar el entorno de trabajo

**Objetivo:** tener un Joomla 6 en tu ordenador donde puedas romper cosas sin miedo.

## Lo que necesitas

| Pieza | Para qué | Recomendación |
|---|---|---|
| Servidor local | Ejecutar PHP y MySQL en tu PC | **Laragon** o **XAMPP** (Windows) |
| PHP | Joomla 6 está escrito en PHP | 8.3 o superior |
| Base de datos | Guardar artículos, módulos, menús… | MySQL 8 o MariaDB reciente |
| Joomla 6 | El CMS | Descárgalo de downloads.joomla.org |
| Editor de código | Escribir la plantilla | **VS Code** |

> Comprueba siempre los requisitos exactos de tu versión en
> https://downloads.joomla.org/technical-requirements — cambian entre versiones menores.

## Pasos

1. Instala Laragon/XAMPP y arráncalo (Apache + MySQL).
2. Crea una carpeta para el sitio, por ejemplo `C:\laragon\www\curso-joomla` (o `C:\xampp\htdocs\curso-joomla`).
3. Descomprime el ZIP de Joomla 6 dentro.
4. Abre `http://localhost/curso-joomla` y sigue el instalador. Crea una base de datos vacía (en Laragon se crea sola; en XAMPP con phpMyAdmin).
5. Al terminar, **instala los datos de ejemplo** o crea a mano 3–4 artículos y un menú: necesitas contenido para ver la plantilla funcionando.

## Ajustes imprescindibles para desarrollar

En **Sistema → Configuración global**:

- **Servidor → Informe de errores:** *Máximo* (verás los errores de PHP en lugar de una página en blanco).
- **Sistema → Depurar sistema:** *Sí* mientras desarrollas (muestra información y la posición de los módulos).
- **Sistema → Caché:** *Desactivada* (si no, no verás tus cambios).

Y en **Sistema → Plantillas del sitio → Opciones**:

- **Vista previa de posiciones de módulos:** *Activada*. Después podrás añadir `?tp=1` a cualquier URL del sitio para ver dónde cae cada posición.

## Dónde vive todo (mapa mental)

```
curso-joomla/
├── templates/                 ← código PHP de las plantillas del SITIO
│   └── cassiopeia/
├── media/templates/site/      ← CSS, JS e imágenes de esas plantillas
│   └── cassiopeia/
├── administrator/templates/   ← plantillas del PANEL (Atum); no las tocamos
└── language/es-ES/            ← archivos de idioma del sitio
```

> 🔑 **Idea clave de Joomla 4/5/6:** el *código* de la plantilla va en `templates/nombre`,
> pero sus *recursos* (CSS/JS/imágenes) van en `media/templates/site/nombre`.

## ✅ Comprueba que lo tienes

- [ ] Ves el sitio con Cassiopeia en `http://localhost/curso-joomla`.
- [ ] Entras al panel en `/administrator`.
- [ ] `?tp=1` te muestra las posiciones de módulos.

➡️ Siguiente: [01 · Anatomía de una plantilla](01-anatomia-de-una-plantilla.md)
