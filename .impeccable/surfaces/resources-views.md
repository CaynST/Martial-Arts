---
version: 1
slug: "resources-views"
primary_target: "resources/views"
related_targets: []
---

# Superficie: Panel del torneo

- Ruta primaria: `/` y `/panel`
- Modo: Operate
- Audiencia: administradores de la oficina del torneo (y espectadores registrados en modo lectura)
- Trabajo: ver el próximo combate, seguir la jornada y registrar resultados sin dudar
- Restricciones: Laravel + Blade + CSS propio, SQLite, sin frameworks de frontend, español, sin ilustraciones oficiales de la franquicia

## Direction contract

THESIS: El torneo se lleva como un certificado de grado: papel, tinta y un sello hanko para cada estado; rechaza el panel de tarjetas redondeadas y el disfraz de HUD de videojuego.

OWN-WORLD: Papel piedra #F2F0E9, tinta #17181A, bermellón #A83A2E, escala de cinturones (blanco, naranja, azul, negro). Display Shippori Mincho, UI Zen Kaku Gothic New. Esquinas de 2 px, reglas de 1–1,5 px, sellos cuadrados girados, cifras tabulares.

STORY: El administrador entra, ve el próximo combate y el orden de la jornada, y registra un resultado en un formulario breve; el espectador lee la cartelera y los resultados sin ruido.

FIRST VIEWPORT: Barra superior de 68 px con sello 天, wordmark y navegación estándar; título de 42 px en Mincho con el contexto a la derecha; debajo, a la izquierda, placa certificada de 2/3 con los dos nombres a 40 px, sello 対, fecha/hora/arena y acción principal al pie; a la derecha, acciones, datos de la jornada y plantel reciente; bajo la placa, el orden de hoy y los últimos resultados en tablas.

FORM: code-led, candidata propia n.º 4 de 7, seed:f76b13883bb15898. Aportes: palabras guía del tramo activo (léxico), un solo material en toda la superficie (Saville), jerarquía por escala y reglas (atlas).

FINISH: unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, DESIGN.md, and every shipping raster carrying its provenance.
