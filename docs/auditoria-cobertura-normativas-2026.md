# Auditoría de cobertura dimensional de normativas de juntas

Fecha: 2026-12-02. Rama: `feature/normativas-juntas-20261201`.

## Conclusión

El catálogo de medidas de los modelos FJ-1110 y FJ-2210 no debe confundirse
con la cobertura de cada norma de brida. Además, algunos catálogos de
conexión cargados en el configurador están incompletos respecto de
tablas publicadas por Garlock.

**No habilitar opciones automáticamente** al identificar datos de
perforación: confirmar correspondencia con el modelo BSH, presión
admisible, fabricación y designación técnica.

## Fuentes independientes consultadas

- ASME, B16.5, alcance NPS 1/2–24:
  https://www.asme.org/codes-standards/find-codes-standards/b16-5-pipe-flanges-flanged-fittings-nps-1-2-nps-24-metric-inch-standard
- ASME, B16.47:2025, alcance NPS 26–60 y clases 75/150/300/400/600/900:
  https://www.asme.org/codes-standards/find-codes-standards/b16-47-large-diameter-steel-flanges-nps-26-nps-60-metric-inch-standard/2025
- Garlock, Expansion Joints Technical Manual (2018), p. 27,
  tablas de perforación B16.5/B16.47 clases 125/150 y 250/300, Serie A:
  https://garlock.com.au/wp-content/uploads/2024/11/EJ-9-15-Expansion-Joints-Technical-Manual-2018.pdf#page=27
- Garlock, ejemplo de producto de expansión de 66 pulgadas con
  patrón ASME Class 125/150 A:
  https://www.garlock.com/product/94231-6648
- Garlock, Expansion Joints Technical Manual (2018), p. 28,
  tablas EN 1092-1 PN10:
  https://garlock.com.au/wp-content/uploads/2024/11/EJ-9-15-Expansion-Joints-Technical-Manual-2018.pdf#page=28

## Medidas originales en el repositorio

Los modelos FJ-1110 y FJ-2210 incluyen 36 tamaños originales cada uno
en `resources/data/juntas-originales-1110-2210.json`.

El catálogo `BridasAsmeSerieACatalogo.php` contiene 25 NPS
para cada grupo de presión, de los cuales 24 pertenecen a las 36
medidas originales. Está implementado solamente hasta NPS 36.

En ambos grupos faltan 12 NPS originales:

`38, 40, 42, 44, 48, 50, 54, 56, 60, 62, 66, 72`.

### Cobertura documentada en manual Garlock

- Clase **125/150 Serie A**, valores publicados para
  **38, 40, 42, 48, 50, 54, 60, 66 y 72**.
  Son **9 tamaños adicionales** respecto del catálogo actual.
- Clase **250/300 Serie A**, valores publicados para
  **40, 42, 48, 50, 54 y 60**, entre los faltantes del software
  y presentes en la tabla examinada. No inferir datos para otros NPS.
- En esa tabla examinada no se documentan **44, 56 o 62**
  para 125/150; sus dimensiones deben obtenerse de otra referencia
  trazable antes de habilitar el selector.

Los datos Garlock para NPS superiores a 60 deben tratarse
como **patrones de fabricante / conexiones especiales**,
no como tamaños normativos cubiertos por ASME B16.47.

### Alcance formal de las normas

- **ASME B16.5** se limita a NPS 1/2–24, aunque las
  tablas suministradas por un fabricante puedan combinar
  designaciones y medidas adicionales.
- **ASME B16.47** se limita a NPS 26–60 y tiene más clases
  de presión que la Clase 150 actualmente incorporada.
- **DIN 2501 / EN 1092-1** requieren identificación de tipo
  de brida, PN y DN. Las seis equivalencias NPS/DN internas
  no deben tratarse como un catálogo completo ni habilitarse
  sin revisión técnica del modelo.

## Propuesta técnica

1. Crear un catálogo separado para **patrones de perforación
   de fabricante** que no se describan incorrectamente como
   ASME B16.47 fuera del alcance de esa norma.
2. Incorporar únicamente filas con las cuatro dimensiones
   verificadas: diámetro exterior, círculo, cantidad y diámetro
   de barrenos. Registrar URL, página, edición y versión.
3. Diferenciar en el selector:
   - fuera del alcance formal de la norma;
   - dato dimensional faltante en software;
   - patrón de fabricante documentado pendiente de aprobación;
   - combinación validada y habilitada.
4. Verificar aprobación del fabricante BSH por modelo, NPS,
   clase, cuerpo y presión antes de activar nuevas opciones.
5. Ampliar pruebas de regresión para cobertura completa
   y mantener reconstrucción de dimensiones originales en el servidor.

## Restricciones actuales

Esta auditoría **no modifica catálogos**, **no autoriza**
presiones de operación ni **habilita opciones**.
Las pruebas de software previas verifican consistencia de datos
implementados, no conformidad integral con normas ASME oficiales.
