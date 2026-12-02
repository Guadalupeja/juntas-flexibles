<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Cotización Junta Flexible | BSH</title>
    <style>
        /* Estilo al PDF GENERADO */
        header, .encabezado, .encabezado table,
        .encabezado table tr {
            margin: 0;
        }
        .encabezado ul {
            margin-bottom: 6px;
        }
        .encabezado li {
            list-style: none;
            line-height: 14px;
            font-size: 12px;
        }
        .seccion_1 {
            text-align: center;
            margin: 0;
        }
        .seccion_1 h1 {
            font-size: 16px;
            font-family: Arial, Helvetica, sans-serif;
            margin: 0 auto;
        }
        .encabezado img {
            width: 220px;
        }
        .seccion_2 {
            margin: 0;
        }
        .seccion_2 img {
            margin-top: 0;
            margin-bottom: 0;
        }
        .seccion_2 p {
            font-size: 13px;
            text-align: justify;
            font-family: Arial, Helvetica, sans-serif;
        }
                /* Estilo específico para la imagen destacada */
                .imagen-destacada {
            width: 100%;  /* Ajusta el tamaño al 100% del contenedor */
            max-width: 150px;  /* Establece un ancho máximo */
            height: auto;  /* Mantén la proporción */
            margin-top: 0;
            margin-bottom: 0;
        }
        .seccion_3 {
            margin: 0;
        }
        .seccion_3 .materiales {
            margin-top: 0;
            margin-bottom: 0;
        }
        .seccion_3 li {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 13px;
            text-align: justify;
        }
        .seccion_3 img {
            width: 80px;
        }
        .seccion_3 .diagrama-pdf {
            width: 350px;
        }
        .seccion_3 h3 {
            margin-top: 0;
            margin-bottom: 15px;
        }
        .seccion_4 li {
            font-size: 13px;
            font-family: Arial, Helvetica, sans-serif;
            font-weight: lighter;
            list-style: none;
            line-height: 17px;
        }
        .seccion_4 img {
            width: 250px;
            margin: 0;
        }
        .seccion_4 ul {
            margin: 0;
        }
        .rangos {
            margin: 0;
        }
        .rangos ul {
            margin: 5px 0 0 0;
        }
        .rangos li {
            font-size: 13px;
            font-family: Arial, Helvetica, sans-serif;
            list-style: none;
        }
        .parrafo_seleccion {
            margin: 50px;
            font-size: 20px;
        }
        .footer {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
        }
        .footer img {
            width: 100px;
        }

/* Fichas extensas: dimensiones compactas */
body.ficha-extensa .encabezado li {
    font-size: 11px;
    line-height: 12px;
}
body.ficha-extensa .encabezado ul {
    margin-bottom: 2px;
}
body.ficha-extensa .seccion_2 p {
    font-size: 12px;
    line-height: 14px;
    margin: 4px 0;
}
body.ficha-extensa .seccion_3 h3 {
    margin-top: 0;
    margin-bottom: 6px;
}
body.ficha-extensa .seccion_3 li {
    font-size: 11.5px;
    line-height: 14px;
}
body.ficha-extensa .seccion_3 .diagrama-pdf {
    width: 290px;
}
body.ficha-extensa .seccion_4 h3 {
    margin: 4px 0 6px;
}
body.ficha-extensa .seccion_4 li {
    font-size: 11.5px;
    line-height: 13px;
}
body.ficha-extensa .seccion_4 img {
    width: 190px;
}
body.ficha-extensa .rangos li {
    font-size: 11.5px;
    line-height: 14px;
}
body.ficha-extensa .footer {
    font-size: 10.5px;
    line-height: 13px;
}
body.ficha-extensa .footer img {
    width: 85px;
}
/* Reductores conicos 111C/111E: compactar elementos graficos,
   sin reducir ni suprimir dimensiones y sin partir el pie. */
body.ficha-conica .seccion_2 p {
    font-size: 11.5px;
    line-height: 13px;
    margin: 2px 0;
}
body.ficha-conica .seccion_2 td:first-child {
    width: 27%;
    text-align: center;
    vertical-align: middle;
}
body.ficha-conica .seccion_2 td:last-child {
    width: 73%;
    vertical-align: middle;
}
body.ficha-conica .imagen-destacada {
    width: 155px;
    max-width: 155px;
    height: auto;
}
/* La galeria empieza debajo del titulo; evitar superponer imagenes.
   Alinear ambos encabezados desde el borde superior de la fila. */
body.ficha-conica .seccion_3 td {
    vertical-align: top;
}
body.ficha-conica .seccion_3 .galeriaPDF > div {
    padding-top: 10px;
    padding-left: 26px;
}
body.ficha-conica .seccion_3 h3 {
    margin: 0 0 7px;
}
body.ficha-conica .seccion_3 .materiales h3 {
    margin-bottom: 8px;
}
body.ficha-conica .seccion_3 img {
    width: 68px;
}
body.ficha-conica .seccion_3 .diagrama-pdf {
    width: 255px;
}
body.ficha-conica .seccion_3 li {
    font-size: 11.5px;
    line-height: 13px;
}
/* Mantener el listado alineado con la parte superior del diagrama,
   en lugar de centrarlo verticalmente y dejar un hueco grande. */
body.ficha-conica .seccion_4 td {
    vertical-align: top;
}
body.ficha-conica .seccion_4 h3 {
    margin: 3px 0 7px;
    text-align: left !important;
    padding-left: 36px;
}
body.ficha-conica .seccion_4 img {
    width: 195px;
    margin-top: 12px;
}
body.ficha-conica .seccion_4 li,
body.ficha-conica .rangos li {
    font-size: 11.5px;
    line-height: 14px;
}
body.ficha-conica .footer {
    font-size: 10.5px;
    line-height: 13px;
}
body.ficha-conica .footer img {
    width: 80px;
}
.footer {
    page-break-inside: avoid;
}
        /* Separacion entre titulo y galeria de movimientos */
        body.ficha-extensa .seccion_3 .galeriaPDF > div {
            padding-top: 18px;
        }
</style>
</head>
<body class="{{ count($encabezados_tabla) > 8 ? 'ficha-extensa' : '' }} {{ in_array((string) $modelo, ['111C', '111E'], true) ? 'ficha-conica' : '' }}">
    <header>
        <div class="encabezado">
            <table width="100%">
                <tr>
                    <td width="60%">
                        <!-- Logotipo -->
                        <img src="{{ $logo }}" alt="Logotipo">
                    </td>
                    <td>
                        <ul>
                            <li>Prolongación 1ero de Mayo No. 1914, Colonia Loma del Gallo,</li>
                            <li>C.P. 89460, Ciudad Madero, Tamaulipas, México.</li>
                            <li>E-mail: bsh@bombasellos.com.mx</li>
                            <li>RFC: BSH100430862</li>
                            <li>T. 55-5752-1715</li>
                            <li><a href="http://www.bombasellos.com.mx">www.bombasellos.com.mx</a></li>
                        </ul>
                    </td>
                </tr>
            </table>
        </div>
        <hr style="border-color: #174ec9;">
    </header>

    <div class="seccion_1">
        <h1>FICHA TÉCNICA JUNTA DE EXPANSIÓN ESTILO {{ $modelo }}</h1>
    </div>

    <section class="seccion_2">
        <table width="100%">
            <tr>
                <td width="25%">
                    <!-- Imagen 3D de la junta -->
                    <img src="{{ $imagen_destacada }}" alt="Imagen Destacada" class="imagen-destacada">                </td>
                <td width="75%">
                    <p>{{ (string) $modelo === '1110' && in_array($tipos_arco, ['Relleno', 'Fluido'], true)
                ? preg_replace('/(Modelo 1110 arco )estándar/iu', '$1' . mb_strtolower($tipos_arco, 'UTF-8'), $descripcion, 1)
                : $descripcion }}</p>
                </td>
            </tr>
        </table>
    </section>

    <hr style="border-color: #174ec9;">
    <section class="seccion_3">
        <table width="100%">
            <tr>
                <td class="galeriaPDF" width="50%">
                    <h3 style="font-size: 16px; font-family: Arial, sans-serif; text-align: center;">Rango de Movimientos del Estilo</h3>
                    <div>
                        @if(!empty($imagenes))
                        @foreach($imagenes as $imagen)
                            <img src="{{ $imagen }}" alt="Imagen">
                        @endforeach
                    @endif
                        <img class="diagrama-pdf" src="{{ $imagen_diagrama }}" alt="Imagen Diagrama">
                    </div>
                </td>
                <td class="materiales" width="50%">
                    <ul>
                        <h3 style="font-size: 16px; font-family: Arial, sans-serif; text-align: center;">Materiales y Bridas</h3>
                        <li>Material Interior del Fuelle: {{ $materiales }}</li>
                        <li>Material Exterior del Fuelle: {{ $materiales2 }}</li>
                        <li>Refuerzo del Fuelle: {{ $refuerzo }}</li>
                        <li>Tipo de arco para el Fuelle: {{ $tipos_arco }}</li>
                        <li>Material de fabricación de las bridas: {{ $material_bridas }}</li>
                        <li>Tipo de brida: {{ $tipo_brida }}</li>
                    </ul>
                </td>
            </tr>
        </table>
    </section>

    <hr style="border-color: #174ec9;">
    <div class="seccion_4">
        <table width="100%">
            <tr>
                <td>
                    <h3 style="font-size: 16px; font-family: Arial, sans-serif; text-align: center;">Dimensiones y Rango Operativo</h3>
                    <ul>
                        @foreach ($encabezados_tabla as $key => $encabezado)
                            <li><strong>{{ $encabezado }}:</strong> {{ $productos_seleccionados[$key] ?? '' }}</li>
                        @endforeach
                    </ul>

                </td>
                <td width="50%">
                    <!-- Imagen 2D de la junta -->
                    <img src="{{ $imagen_2d }}" alt="Imagen 2D">
                </td>
            </tr>
        </table>
    </div>

    <div class="rangos">
        <ul>
            @if ($materiales == $materiales2)
                <li>{{ $materiales }}: <strong>{{ $temperatura_info2 }}</strong></li>
            @else
                <li>{{ $materiales }}: <strong>{{ $temperatura_info2 }}</strong>; {{ $materiales2 }}: <strong>{{ $temperatura_info }}</strong></li>
            @endif
            <li>Normativa de brida seleccionada: <strong>{{ $normativas_brida }}@if(!empty($din_pn) && $normativas_brida === 'DIN 2501' && (string) $modelo === '1110') {{ $din_pn }}@endif</strong></li>
            @if (!in_array((string) $modelo, ['1110', '2210'], true))
                <li>Referencia comercial. Este modelo no dispone de geometria de conexion de brida validada en el configurador; las dimensiones originales no se recalculan. Confirmar conexion y presion admisible con el fabricante.</li>
            @endif
            @if (in_array((string) $modelo, ['1110', '2210'], true) && preg_match('/^DIN 2501 PN(?:6|10|16|25)$/', (string) $normativas_brida))
                <li>Nota DIN: Las dimensiones de conexión se convierten de milímetros a pulgadas (cuatro decimales). Las dimensiones originales del cuerpo de la junta permanecen sin cambios.</li>
            @endif
        </ul>
    </div>

    <hr style="border-color: #174ec9;">
    <footer class="footer">
        <table width="100%">
            <tr>
                <td width="20%">
                    <img src="{{ $logo_footer }}" alt="Logo-footer">
                </td>
                <td width="80%">
                    @php
                    // El número de parte ya viene calculado por
                    // CotizacionController::generarCotizacion() (única fuente de
                    // verdad); aquí solo se imprime, no se recalcula.
                    $current_date = date('d/m/Y');
                @endphp

                Fecha de elaboración: {{ $current_date }}<br>
                Número de parte: {{ $numero_parte }}<br><br>

                    Esta Ficha Técnica es un instrumento informativo;
                    Las configuraciones y rangos operativos reales podrían variar acorde a otras especificaciones del cliente para la fabricación,
                    así como particularidades de su aplicación, instalación, proceso.
                </td>
            </tr>
        </table>
    </footer>
</body>
</html>