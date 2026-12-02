# Estado del configurador de juntas y solicitudes especiales

Actualizado: 2026-12-02. Rama: `feature/normativas-juntas-20261201`.

## Objetivo

Conservar las **nueve normativas/opciones originales** del selector
y todas las medidas originales del fabricante. Distinguir:

- **Ficha con geometria de conexion catalogada**: se ajustan exclusivamente
  las cuatro columnas de conexión de los modelos 1110/2210.
- **Solicitud de fabricacion especial / bajo especificacion**: cuando
  la geometria correspondiente a medida+normativa no esta verificada,
  la junta puede consultarse con BSH; no se inventan perforaciones
  ni se declara cumplimiento normativo.

No se agregan clases PN ni nuevas normas al selector. El casillero
`fabricacion_especial` es una modalidad de cotizacion, NO otra norma.

## Modelos y preservacion de dimensiones

- FJ-1110 y FJ-2210: reconstruir siempre la fila desde
  `resources/data/juntas-originales-1110-2210.json` en servidor.
  Si es especial: reemplazar en pantalla/PDF unicamente las columnas
  de conexion 2-5 (OD, PCD, numero y diametro de barrenos) por
  `Por definir`; mantener largo, anillos, dimensiones A-E y NPS.
- FJ-111C y FJ-111E: mantener tres columnas originales; sin conversion
  de geometria de brida. Se documenta como referencia comercial y
  solicitud especial.
- FJ-1120 y FJ-1130: mantener nueve columnas originales, incluidos
  presion, vacio y movimientos; sin inferencia de geometria de brida.
  Se documenta como referencia comercial y solicitud especial.

`tipo_brida` (fijas, giratorias, hule con anillos) se conserva y
se incluye en el identificador de solicitudes especiales. Por si solo
no autoriza calcular nuevas dimensiones.

## Normativas visibles

Las mismas de la version anterior: ASME 125/150 A,
ASME 250/300 A, ASME B16.47 Serie A Clase 150,
ASME B16.47 Serie B Clase 150, ANSI B16.5 #150,
ANSI B16.5 #300, SAE 3000, DIN 20504, DIN 2501.

- Conexiones con geometria disponible: ficha normal, cuando proceda.
- Opciones originalmente deshabilitadas: se pueden seleccionar
  **solo tras marcar expresamente fabricacion especial**.
- La modalidad especial tambien permite consultar tamaños que
  existen en el catalogo del proveedor pero quedan fuera de un
  rango normativo; el documento deja claro que son referencia
  de conexion y no conformidad normativa.
- En 1110 y 2210, solicitudes especiales sin casilla marcada se
  rechazan por validacion de servidor.
- SAE 3000 y DIN 20504 siguen sin ficha de geometria verificada;
  jamas convertir sus opciones en una ficha normal por seleccionar
  la modalidad especial.
- DIN 2501 cuenta con datos internos PN6/PN10/PN16/PN25, pero
  esos PN NO se agregan al selector ni se publican como normas
  aprobadas; seleccionar DIN 2501 en modalidad especial no
  activa esas dimensiones.

## Flujo HTTP

`FiltrosController` recupera las dimensiones y distingue modalidad
normal/especial; `CotizacionController` verifica de nuevo, sin
confiar en medidas ocultas enviadas por el navegador. Solo se aceptan
seis modelos y las nueve opciones originales.

La ficha normal usa prefijo `FT-`. La solicitud especial se
identifica como `SOL-ESPECIAL-` y muestra leyendas sobre
dimensiones pendientes, validacion de presion y aprobacion BSH.

## Condiciones para aprobar fabricacion

BSH debera confirmar geometria de brida, material, elementos de
retencion, presion admisible del cuerpo, dibujo de fabricacion y
compatibilidad. Ninguna prueba PHP certifica esos requisitos.

## Validacion local previa a despliegue

```powershell
& 'C:\php\php.exe' artisan test
& 'C:\php\php.exe' artisan view:cache
git status --short
```

No desplegar sin revisar y aprobar la presentacion final de los PDF
reales de los seis modelos. No incluir respaldos, archivos generados
ni cambios locales no relacionados.
