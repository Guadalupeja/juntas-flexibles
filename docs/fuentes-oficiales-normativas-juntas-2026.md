# Fuentes oficiales y cobertura de normas de brida

Fecha de consulta: 2026-12-02.
Proyecto: juntasflexibles.com, rama `feature/normativas-juntas-20261201`.

**Separar tres verificaciones:** (1) existencia y alcance de una norma;
(2) coincidencia de dimensiones y patrón de taladros, incluidos su edición y
tipo de cara/brida; (3) aprobación de fabricación, presión y materiales para
una junta de expansión BSH específica. Una prueba de software NO constituye
certificación normativa ni aprobación de ingeniería.

## Fuentes primarias, revisión por familia

| Designación existente en selector | Fuente del organismo editor | Edición verificada y alcance | Conclusión para este proyecto |
|---|---|---|---|
| `ANSI B16.5 #150` y `ANSI B16.5 #300` | ASME B16.5 | 2025, NPS 1/2–24; clases 150, 300, 400, 600, 900 y 1500; Clase 2500 hasta NPS 12 | Tenemos tablas para 150 y 300, no para otras clases; ANSI/ASME B16.5 no cubre NPS mayores de 24 |
| `ASME B16.47 Serie A Clase 150` y `Serie B Clase 150` | ASME B16.47 | 2025, NPS 26–60, clases 75, 150, 300, 400, 600, 900 | Solo está implementada Clase 150; los demás grados requieren datos verificables, no extrapolación |
| `ASME 125/150 A`, `ASME 250/300 A` | Ninguna norma ASME autónoma con esos títulos: son denominaciones comerciales de perforación | Manual técnico de Garlock, tablas combinadas de perforación B16.5/B16.47 y patrones propios de fabricante | Mantener la nomenclatura por compatibilidad, aclarar que no equivale a certificación ASME ni a aprobación de presión del cuerpo |
| `DIN 2501 PN6/PN10/PN16/PN25` | DIN Media / CEN, DIN EN 1092-1 | DIN EN 1092-1:2018-12 (bridas de acero). DIN 2501-1 fue reemplazada en la normalización posterior. EN 1092-2 se aplica a bridas de fundición | No asignar automáticamente EN 1092-1 a cualquier tipo/material de brida; revisar DN, PN, tipo/cara, material, tornillos, edición y equivalencia del proveedor |
| `SAE 3000` | SAE J518/1:2023, ISO 6162-1:2012 | Conexión hidráulica de cuatro tornillos Code 61; ISO 6162-1 cubre DN 13–127 y sistemas hidráulicos | No equivalente a una brida circular ANSI/ASME de junta de expansión; faltan diseño aplicable y tabla validada para estas juntas |
| `DIN 20504` | No se identificó una norma de bridas publicada con esa designación en fuentes oficiales consultadas | DIN EN ISO 20504:2023-03 es una norma de ensayos de materiales cerámicos, NO una norma de bridas | Conservar bloqueada; solicitar al fabricante número exacto, título, edición y plano. No sustituir por DIN EN ISO 20504 |

## URLs oficiales consultadas

1. ASME B16.5:2025 — https://www.asme.org/codes-standards/find-codes-standards/b16-5-pipe-flanges-flanged-fittings-nps-1-2-nps-24-metric-inch-standard/2025
2. ASME B16.47:2025 — https://www.asme.org/codes-standards/find-codes-standards/b16-47-large-diameter-steel-flanges-nps-26-nps-60-metric-inch-standard/2025
3. DIN EN 1092-1:2018-12 — https://www.dinmedia.de/en/standard/din-en-1092-1/276418798
4. EN 1092-2 (fierro fundido) — https://www.intertekinform.com/en-au/standards/din-en-1092-2-1997-06-418006_saig_din_din_901517/ (distribuidor de la norma; no equivale al texto oficial abierto)
5. SAE J518/1:2023 — https://saemobilus.sae.org/standards/j5181_202303-hydraulic-flange-tube-pipe-hose-connections-four-screw-flange-connection-part-1-35-35-mpa-code-61
6. ISO 6162-1:2012 — https://www.iso.org/standard/52096.html
7. DIN EN ISO 20504:2023-03 (cerámicos, no bridas) — https://www.dinmedia.de/en/standard/din-en-iso-20504/362885427
8. Manual técnico Garlock, fuente DE FABRICANTE y no sustituto de ASME — https://garlock.com.au/wp-content/uploads/2024/11/EJ-9-15-Expansion-Joints-Technical-Manual-2018.pdf

## Brechas por familia: 36 NPS originales en FJ-1110/2210

Las 36 medidas originales son:
`1, 1 1/4, 1 1/2, 2, 2 1/2, 3, 4, 5, 6, 8, 10, 12,
14, 16, 18, 20, 22, 24, 26, 28, 30, 32, 34, 36, 38, 40, 42,
44, 48, 50, 54, 56, 60, 62, 66, 72`.

- **B16.5:** en catálogo local hay NPS 1/2–24, pero el proveedor
  lista algunas medidas grandes que no están dentro del alcance formal
  de esta norma. No habilitar en B16.5 ningún NPS >24.
- **B16.47:** tenemos Clase 150 A/B para 15 de las medidas originales,
  de 26 a 60; NPS 62, 66 y 72 están fuera del alcance de B16.47,
  aunque el proveedor pueda fabricar una conexión especial.
- **Garlock 125/150 A y 250/300 A:** los catálogos internos contienen
  25 entradas; 24 coinciden con las medidas originales (incluida NPS 22),
  y faltan 12 tamaños originales. Algunos están documentados por Garlock
  para ciertos patrones/clases, pero deben almacenarse como patrón de
  fabricante con trazabilidad, no confundirse con alcance normativo.
- **DIN 2501 PN6/10/16/25:** los catálogos internos cubren seis
  equivalencias NPS–DN (8→200, 10→250, 12→300, 14→350, 16→400,
  20→500) para modelos 1110/2210. No implican que las tablas DIN/EN
  tengan únicamente seis tamaños. Sigue pendiente la aplicación
  exacta a tipo y cuerpo BSH.
- **SAE Code 61:** se requieren planos específicos de cabezal,
  abrazadera/puerto de cuatro tornillos y confirmación de que el
  modelo de junta permite esa conexión. No mezclar con NPS de
  bridas de cuello convencionales.
- **DIN 20504:** referencia ambigua o posiblemente equivocada; no crear
  catálogo para un título que no se puede verificar.

## Protocolo para cargar nuevas dimensiones

Por cada combinación guardar:
`modelo`, `nps/dn`, `norma`, `edicion`, `serie`, `clase/PN`,
`tipo/cara`, `OD`, `PCD`, `numero_barrenos`, `diametro_barreno`,
`unidades`, `url/pagina/tabla`, `revision_fabricante`,
`aprobacion_ingenieria`.

1. Confirmar contra la tabla completa y autorizada de la edición
   correspondiente de la norma. Las fichas editoriales públicas
   generalmente describen alcance, pero **no ofrecen todas las
   tablas dimensionales**. No tomar números de snippets o
   búsquedas como prueba suficiente.
2. Contrastar la fila con plano y tabla del fabricante de la junta.
3. Incorporar tests para NPS/PN/clase permitidos y rechazados,
   conversiones exactas, preservación de dimensiones originales y
   protección HTTP.
4. Activar el selector **solo tras aprobación técnica documentada**,
   nunca por el mero hecho de hallar cifras en otro fabricante.

## Estado de despliegue

La investigación y sus pruebas no autorizan despliegue ni
modifican la rama principal o el sitio productivo.

## Verificación complementaria del 2 de diciembre de 2026

- **DIN 2501**: se contrastaron las 60 filas internas PN6/PN10/PN16/PN25
  para 15 DN usando SAMSON AB 02 EN (DN25–400, edición 2018) y ASC
  Armaturen TA 2.0 (DN500, edición 2013). Ver
  `docs/verificacion-din-2501-pn-20261202.md`. Las tablas son de
  fabricantes y no sustituyen la copia autorizada de DIN EN 1092-1.
  El selector sigue mostrando solo `DIN 2501` y no recibe PN; por
  tanto, **no se debe activar un ajuste DIN automático**.
- **SAE 3000**: la norma oficial SAE J518/1:2023 se refiere a una
  conexión hidráulica Code 61 mediante cuatro tornillos;
  ISO 6162-1:2012 describe conexiones de este tipo desde DN13
  hasta DN127. No es una tabla circular equivalente a las cuatro
  dimensiones del configurador de juntas. Falta plano de
  fabricación del proveedor y confirmación de modelos aplicables.
  Fuentes: https://saemobilus.sae.org/standards/j5181_202303-hydraulic-flange-tube-pipe-hose-connections-four-screw-flange-connection-part-1-35-35-mpa-code-61
  y https://www.iso.org/standard/52096.html.
- **DIN 20504**: no se encontró una referencia oficial de
  conexión de bridas con ese identificador. La norma DIN EN ISO
  20504:2023-03 identificada por DIN Media pertenece a ensayos
  de cerámicos técnicos, no a bridas. No debe equipararse por
  coincidencia parcial de número. Se requiere ficha/plano del
  fabricante con denominación exacta.
  Fuente: https://www.dinmedia.de/en/standard/din-en-iso-20504/362885427.

**Sin cambios en las dimensiones originales ni en las opciones
del selector.** Los bloqueos técnicos actuales se conservan.
