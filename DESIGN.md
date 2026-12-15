---
name: Tenkaichi
description: Sistema de torneos de artes marciales con papel, tinta y un sello para cada estado.
colors:
  papel: "#F2F0E9"
  papel-alto: "#F8F6EF"
  papel-hondo: "#E9E5DA"
  tinta: "#17181A"
  tinta-suave: "#46433C"
  gris: "#6E6A61"
  regla: "#D2CDC1"
  bermellon: "#A83A2E"
  bermellon-oscuro: "#8B2C22"
  bermellon-tenue: "#F3E4E0"
  cinta-blanca: "#E8E4D8"
  cinta-naranja: "#C4763A"
  cinta-azul: "#2F5D8A"
  cinta-negra: "#1B1B1B"
typography:
  display:
    fontFamily: "Shippori Mincho, Times New Roman, serif"
    fontSize: "42px"
    fontWeight: 700
    lineHeight: 1.02
    letterSpacing: "-0.015em"
  combate:
    fontFamily: "Shippori Mincho, Times New Roman, serif"
    fontSize: "40px"
    fontWeight: 700
    lineHeight: 1.03
    letterSpacing: "-0.015em"
  title:
    fontFamily: "Shippori Mincho, Times New Roman, serif"
    fontSize: "22px"
    fontWeight: 700
    lineHeight: 1.2
  body:
    fontFamily: "Zen Kaku Gothic New, system-ui, sans-serif"
    fontSize: "15px"
    fontWeight: 400
    lineHeight: 1.55
  label:
    fontFamily: "Zen Kaku Gothic New, system-ui, sans-serif"
    fontSize: "10.5px"
    fontWeight: 700
    letterSpacing: "0.16em"
rounded:
  none: "0"
  sm: "2px"
spacing:
  xs: "6px"
  sm: "10px"
  md: "18px"
  lg: "26px"
  xl: "34px"
  container: "1200px"
  gutter: "40px"
components:
  boton-primario:
    backgroundColor: "{colors.tinta}"
    textColor: "{colors.papel-alto}"
    rounded: "{rounded.sm}"
    padding: "9px 16px"
    height: "42px"
  boton-linea:
    backgroundColor: "transparent"
    textColor: "{colors.tinta}"
    rounded: "{rounded.sm}"
    padding: "9px 16px"
    height: "42px"
  campo:
    backgroundColor: "{colors.papel-alto}"
    textColor: "{colors.tinta}"
    rounded: "{rounded.sm}"
    padding: "9px 12px"
    height: "44px"
  sello:
    backgroundColor: "transparent"
    textColor: "{colors.tinta}"
    rounded: "{rounded.sm}"
    padding: "2px 8px"
---

# Design System: Tenkaichi

## Overview

**Creative North Star: "El certificado de grado"**

El torneo no se administra con un tablero de tarjetas: se asienta como un certificado de grado. Papel piedra, tinta sumi y un sello hanko para cada estado. La interfaz toma la densidad y la autoridad de una hoja oficial de la oficina del torneo, no la ligereza de una app de consumo. El resultado es ceremonial en la tipografía y estrictamente funcional en las tablas.

La tensión central es entre la ceremonia y la prisa: un nombre de peleador merece 40 px de Mincho, pero el estado de un combate tiene que leerse en un segundo, en una tabla densa y a plena luz del pabellón. Por eso el mundo entra sólo por cuatro vías —tipografía, paleta, densidad y el sello— y la navegación, las tablas y los formularios son los estándar de la web.

Nada simula materiales que la página no tiene: no hay biseles, relieves ni texturas falsas. El papel es plano, la tinta es tinta y el sello es un rectángulo girado con una palabra dentro.

**Key Characteristics:**
- Papel piedra continuo; el fondo no compite con los datos.
- Bermellón reservado a la acción y al estado vivo.
- Sellos cuadrados girados; ningún estado depende sólo del color.
- Cintas de nivel como único uso decorativo del color.
- Reglas de 1–1,5 px y cifras tabulares; cero sombras y cero vidrio.

## Colors

Paleta de papel sin blanquear, tinta y un único acento de sello; los colores de cinta entran sólo como dato de nivel.

### Primary
- **Bermellón de sello** (#A83A2E): acción principal, navegación activa, estado "en curso", errores obligatorios y sellos. No cubre más del 10 % de una pantalla.

### Secondary
- **Cinta blanca** (#E8E4D8): nivel básico, siempre con un borde hairline para no desaparecer sobre el papel.
- **Cinta naranja** (#C4763A): nivel intermedio.
- **Cinta azul** (#2F5D8A): nivel avanzado.
- **Cinta negra** (#1B1B1B): nivel maestro.

### Neutral
- **Papel piedra** (#F2F0E9): fondo global.
- **Papel alto** (#F8F6EF): campos, placas y avisos.
- **Papel hondo** (#E9E5DA): cabeceras de tabla y zonas hundidas.
- **Tinta** (#17181A): texto principal, botones y reglas fuertes.
- **Tinta suave** (#46433C): texto secundario y botones en hover.
- **Gris** (#6E6A61): etiquetas, ayudas y placeholders (4,98:1 sobre papel alto).
- **Regla** (#D2CDC1): bordes de 1 px y separadores.

### Named Rules
**The Seal Rule.** Ningún estado se comunica sólo con color: es una palabra dentro de un sello cuadrado girado. Si se imprime en blanco y negro, sigue siendo legible.

**The One Accent Rule.** El bermellón hace dos trabajos: acción y estado vivo. Todo lo demás es tinta o papel.

## Typography

**Display Font:** Shippori Mincho (con Times New Roman, serif)
**Body Font:** Zen Kaku Gothic New (con system-ui, sans-serif)
**Label Font:** Zen Kaku Gothic New, versalitas simuladas con mayúsculas y tracking

**Character:** Un mincho japonés para los nombres y los títulos, y una gótica de interfaz, también japonesa, para el trabajo diario. El contraste no es decorativo: el Mincho marca lo que se recuerda, la gótica marca lo que se opera. Ambas se autoalojan en `public/fonts`; el subconjunto kanji sólo cubre 天 y 対.

### Hierarchy
- **Display** (700, 42 px, 1.02, -0.015em): títulos de página. Máximo 6 rem.
- **Combate** (700, 40 px, 1.03): nombres de peleadores en la placa y en las fichas.
- **Título** (700, 22 px, 1.2): cabeceras de sección y leyendas de formulario.
- **Cuerpo** (400, 15 px, 1.55): texto corrido, 65–75 caracteres por línea.
- **Etiqueta** (700, 10.5 px, 0.16em, mayúsculas): campos, cabeceras de tabla y metadatos.
- **Tabla** (400/500, 13.5 px): datos; siempre `font-variant-numeric: tabular-nums` en fechas, horas y duraciones.

### Named Rules
**The Name Rule.** Los nombres de peleadores van siempre en Shippori Mincho. La interfaz —botones, campos, tablas— nunca usa Mincho.

## Layout

Contenedor de 1200 px con 40 px de margen; barra superior de 68 px; encabezado de página con regla inferior de 1,5 px y contexto alineado a la derecha. El panel usa dos columnas de 1,62 fr / 1 fr con 34 px de separación: placa certificada a la izquierda, rail de acciones y jornada a la derecha, y tablas debajo de la placa.

Ritmo vertical de 34 px entre secciones; más espacio arriba de un título que abajo. Formularios en dos o tres columnas, con campos de 44 px. Las tablas ocupan todo el ancho del contenedor y no se encierran en tarjetas.

Responsive: a 1040 px el panel pasa a una columna y el rail de Acciones sube antes de las tablas; a 720 px la placa apila sus datos y las tablas esconden las columnas secundarias, que reaparecen como línea de contexto bajo el dato principal; a 600 px los dos peleadores se muestran lado a lado para que la acción quede en el primer scroll.

## Elevation & Depth

Plano por defecto. No hay sombras, vidrio, desenfoques ni degradados. La profundidad se construye con tres recursos: reglas de 1–1,5 px, tintes de papel (alto/hondo) y los sellos. Una placa se distingue por su borde completo, nunca por una sombra.

El único movimiento autoral es el estampado de un resultado: `estampar` (450 ms, `cubic-bezier(0.2, 0.8, 0.2, 1)`) escala el sello de 1,35 a 0,96 y lo asienta en 1, con una rotación de -9° a -7°. Se usa una vez, al mostrar un resultado cerrado. `prefers-reduced-motion` lo desactiva.

## Shapes

Esquinas de 2 px como máximo; los sellos son cuadrados y giran entre -1,5° y -7°. Sin píldoras ni círculos: el "versus" es un sello cuadrado con 対, no un medallón. Las placas y avisos usan borde completo; nunca una barra lateral ni un borde de un solo lado. Los iconos son SVG de trazo 1,6 px, dibujados en el mismo peso.

## Components

### Botones
- **Forma:** rectángulo de 2 px, 42 px de alto, padding 9×16.
- **Primario:** tinta sobre papel alto; hover tinta suave.
- **Secundario:** transparente con borde de 1,5 px de tinta; hover se invierte.
- **Peligro:** bermellón con borde; hover relleno.
- **Foco:** contorno de 2 px bermellón con offset de 3 px; nunca se elimina.

### Sellos
- **Forma:** cuadrado de 2 px, borde de 1,5 px en `currentColor`, padding 2×8, 9,5 px en mayúsculas con tracking 0,14em, rotado -1,5°.
- **Estados:** programado en tinta suave; en curso relleno de bermellón con texto papel; finalizado con borde de tinta; cancelado en gris y tachado.
- **Grande:** 84–108 px para el cierre de un resultado, con la animación de estampado.

### Cintas
- **Forma:** barra de 24×6 px y etiqueta de 12,5 px.
- **Color:** blanco, naranja, azul y negro por nivel; el blanco lleva un hairline de tinta al 24 %.

### Placa de combate
- **Forma:** borde completo de 1,5 px, cabecera de 10,5 px en mayúsculas, nombres a 40 px, sello 対 de 62 px girado -4°, tres campos separados por reglas y pie con acciones.
- **Uso:** sólo el próximo combate y las fichas de duelo; no se repite como tarjeta genérica.

### Tablas
- **Estilo:** cabeceras de 9,5 px en mayúsculas con regla inferior de 1,5 px; celdas de 13,5 px con 12×10 de padding y regla de 1 px.
- **Estados:** hover de tinta al 2,8 %; sin cebreado; sellos en la columna de estado; cifras tabulares.

### Campos
- **Estilo:** 44 px, fondo papel alto, borde de 1,5 px regla, 2 px de radio.
- **Foco:** borde tinta y halo bermellón al 18 %; error con borde bermellón y mensaje de 12 px bajo el campo.
- **Placeholder:** gris #6E6A61 al 100 % de opacidad.

### Navegación
- **Estilo:** barra de 68 px; sello 天 de 36 px, wordmark a 20 px en Mincho, enlaces de 14 px.
- **Activo:** regla inferior de 2 px bermellón; hover con regla papel. En móvil los enlaces pasan a una fila desplazable de 12,5 px.

## Do's and Don'ts

### Do:
- **Do** mantener el papel visible: los datos viven sobre el fondo, no dentro de tarjetas.
- **Do** usar un sello con texto para cada estado, incluido el color.
- **Do** poner los nombres de peleadores en Shippori Mincho y la interfaz en Zen Kaku Gothic New.
- **Do** alinear fechas, horas y duraciones con cifras tabulares.
- **Do** repetir el ritmo de 34 px y las reglas de 1–1,5 px.

### Don't:
- **Don't** introducir sombras, vidrio, degradados o biseles.
- **Don't** comunicar un estado sólo con color.
- **Don't** usar píldoras, radios mayores a 2 px ni bordes de un solo lado.
- **Don't** agregar una etiqueta pequeña encima de un título; el título se sostiene solo.
- **Don't** usar emojis o glifos como iconos: sólo el set SVG de trazo 1,6 px.
- **Don't** convertir la placa del combate en una tarjeta repetible de dashboard.
