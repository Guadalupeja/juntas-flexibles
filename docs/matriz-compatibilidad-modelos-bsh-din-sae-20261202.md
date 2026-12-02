# Matriz de evidencia de conexiones por modelo BSH

Revisión: 2026-12-02. Trabajo de contraste documental, **sin cambios de producción ni habilitación de normativas**.

## Fuentes

- Página pública de BSH: https://www.juntasflexibles.com/estilos-juntas-de-expansion-bsh
- STENFLEX, ficha GR-SAE (producto de **otro fabricante**, no prueba de conexión BSH):
  https://www.stenflex.com/en/product-filter/productdetail/expansion-joints-rubber-gr-sae
- STENFLEX, catálogo técnico, esquema de brida SAE y tabla DN32–125:
  https://www.stenflex.com/index.php?eID=dumpFile&f=6714&t=f&token=c4dd11707582f024cb7f69f16f77fe720d92d9a1#page=57
- Blog comercial de BSH (no es una norma de ingeniería):
  https://blog.juntasflexibles.com/blog/normativas-bridas-ansi-din-junta-expansion

## Correspondencia verificable por producto

| Modelo | Descripción de BSH | Evidencia DIN | Evidencia SAE 3000 |
|---|---|---|---|
| 1110 | Bridas de hule ANSI B16.5; otras configuraciones sobre pedido | **EN 1092-1 PN10 y PN16** explícitos | No identificada en la ficha pública BSH |
| 2210 | Bridas de acero A-36 ANSI B16.5 | **DIN sobre petición**, sin clase PN | No identificada |
| 111C | Reductor cónico concéntrico, bridas de hule ANSI B16.5 | **ANSI/DIN metálicas sobre pedido**, sin PN | No identificada |
| 111E | Reductor excéntrico, bridas de hule ANSI B16.5 | **ANSI/DIN metálicas sobre pedido**, sin PN | No identificada |
| 1120 | Dos arcos, bridas integrales de hule ANSI B16.5 | No identificada en la ficha | No identificada |
| 1130 | Tres arcos, bridas integrales de hule | No identificada en la ficha | No identificada |

**No identificada** no significa imposible de fabricar; significa que la página revisada no documenta dicha configuración.

## Implicaciones de ingeniería y software

1. **1110 + DIN:** PN10 y PN16 están respaldados como configuraciones disponibles *sobre pedido* por BSH. La clase PN debe elegirse explícitamente antes de sustituir diámetro exterior, círculo, número y diámetro de barrenos.
2. **2210 / 111C / 111E + DIN:** la página menciona DIN pero no confirma PN concreto ni geometría por modelo/tamaño. No transferir automáticamente las cuatro tablas PN6/10/16/25.
3. **1120 / 1130:** la fuente pública no documenta variantes DIN o SAE; mantener sin cambios.
4. **SAE 3000:** STENFLEX GR-SAE posee un patrón de cuatro tornillos con distancias rectangulares L1/L2, no un único círculo PCD. El esquema no corresponde a las cuatro columnas de brida circular de FJ-1110/2210. No copiar su tabla a esos modelos.
5. **DIN 20504:** el blog comercial de BSH lo menciona pero no aporta edición ni tabla verificable. No utilizar esa mención como evidencia de una geometría.
6. **NPS/DN y PN:** la equivalencia nominal no prueba que el diseño específico de la junta, cara, tornillería y materiales admitan la conexión.

## Próximo cambio viable (requiere definición)

Para habilitar DIN 2501 en FJ-1110 sin inventar una clase, el selector debe **recibir PN10 o PN16 explícitamente** manteniendo la única opción histórica DIN 2501. Esa decisión introduciría un campo secundario y validaciones HTTP; no implementarla sin que la parte comercial/técnica confirme ese comportamiento.

No agregar PN como cuatro nuevas normativas; no cambiar las 36 filas originales; no introducir valores `Por definir`. En PDF, el PN debe permanecer inequívocamente asociado al patrón generado.

## Corrección documental

El texto previo en `docs/fuentes-oficiales-normativas-juntas-2026.md` que alude a **seis** equivalencias para DIN está desactualizado: `BridasDin2501Catalogo::NPS_A_DN` contiene **15 equivalencias** para DN25–DN500. La verificación de 60 entradas PN6/10/16/25 en
`docs/verificacion-din-2501-pn-20261202.md` refleja la cobertura real. La existencia de 60 entradas **no autoriza** todas las combinaciones en BSH.

## Estado

Solo contraste documental. No certificación de fabricación; sin cambios al selector, controladores, tablas, tests ni PDFs.

## Implementación local posterior (sin despliegue)

Por instrucción del usuario, el selector conserva exactamente sus nueve
opciones originales y las tres históricas `SAE 3000`, `DIN 20504`
y `DIN 2501` están habilitadas.

- `SAE 3000` y `DIN 20504`: nunca se inventan o sustituyen las
  cuatro dimensiones; la tabla original de cada modelo permanece intacta.
- `DIN 2501` sin PN: conserva íntegra la tabla original.
- `DIN 2501` en **FJ-1110** con `PN10` o `PN16` seleccionado:
  se utilizan exclusivamente las cuatro dimensiones de conexión
  verificadas en el catálogo DIN, para las equivalencias NPS/DN
  disponibles; las ocho columnas restantes no cambian.
- Para los demás modelos, DIN conserva la tabla original y no se
  permite inyectar una clase PN por HTTP.
- El resumen de selección, el PDF y el número de parte identifican
  explícitamente el PN utilizado cuando existe.

Estas opciones son **referencias de configuración**; poder
seleccionarlas no equivale a afirmar conformidad del producto con SAE,
DIN o EN ni a autorizar fabricación. Las pruebas automatizadas nuevas
deben ejecutarse en local. No se modificó producción ni `main`.
