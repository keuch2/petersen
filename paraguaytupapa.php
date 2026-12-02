<?php
// Iniciar sesión y headers ANTES de cualquier output
require_once 'cms/includes/config.php';
require_once 'cms/includes/security.php';
Security::setSecurityHeaders();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<?php include 'includes/analytics.php'; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Bases y condiciones de la promoción Paraguay Tu Papá de Petersen. Vigencia del 12 de junio al 18 de julio de 2026.">
    <title>Bases y Condiciones - Paraguay Tu Papá | Petersen</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css?v=<?php echo @filemtime(__DIR__ . '/assets/css/styles.css'); ?>">
    <link rel="icon" type="image/png" href="assets/images/favicon.png">

    <style>
        .bases-page {
            max-width: 900px;
            margin: 0 auto;
            padding: 40px 20px 80px;
            color: #2c3e5c;
            line-height: 1.75;
            font-size: 16px;
        }
        .bases-page h1 {
            text-align: center;
            font-size: 2rem;
            font-weight: 700;
            color: #2c3e5c;
            margin-bottom: 4px;
        }
        .bases-page .bases-subtitle {
            text-align: center;
            font-size: 1.4rem;
            font-weight: 600;
            color: #f26522;
            margin: 0 0 40px;
            text-transform: uppercase;
        }
        .bases-page h2 {
            font-size: 1.15rem;
            font-weight: 700;
            color: #2c3e5c;
            margin: 36px 0 12px;
            padding-bottom: 6px;
            border-bottom: 2px solid #f26522;
        }
        .bases-page h3 {
            font-size: 1.02rem;
            font-weight: 600;
            color: #2c3e5c;
            margin: 24px 0 8px;
        }
        .bases-page p {
            margin: 0 0 16px;
            text-align: justify;
        }
        .bases-page ul,
        .bases-page ol {
            margin: 0 0 16px;
            padding-left: 28px;
        }
        .bases-page li {
            margin-bottom: 8px;
            text-align: justify;
        }
        .bases-page .sorteo-list {
            list-style: none;
            padding-left: 0;
        }
        .bases-page .sorteo-list li {
            background: #f7f8fa;
            border-left: 4px solid #f26522;
            padding: 12px 16px;
            margin-bottom: 10px;
            border-radius: 4px;
        }
        .bases-page table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0 28px;
            font-size: 0.95rem;
        }
        .bases-page table th,
        .bases-page table td {
            border: 1px solid #d6dae0;
            padding: 10px 12px;
            text-align: left;
            vertical-align: top;
        }
        .bases-page table th {
            background: #2c3e5c;
            color: #fff;
            font-weight: 600;
        }
        .bases-page table tbody tr:nth-child(even) {
            background: #f7f8fa;
        }
        .bases-page .bases-firma {
            margin-top: 48px;
            text-align: left;
        }
        .bases-page .bases-firma strong {
            display: block;
            font-size: 1.05rem;
        }
        @media (max-width: 768px) {
            .bases-page { font-size: 15px; }
            .bases-page h1 { font-size: 1.5rem; }
            .bases-page .bases-subtitle { font-size: 1.15rem; }
            .bases-page table { font-size: 0.85rem; }
            .bases-page table th,
            .bases-page table td { padding: 8px; }
        }
    </style>
</head>
<body>
<?php include 'includes/header.php'; ?>

<!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <h1>Bases y Condiciones</h1>
        </div>
    </div>

    <main class="bases-page">
        <h1>Bases y Condiciones</h1>
        <p class="bases-subtitle">Promoción &ldquo;Paraguay Tu Papá&rdquo;</p>

        <h2>Organizador</h2>
        <p>Petersen Industria y Hogar S.A en adelante el ORGANIZADOR, con RUC N° 80032641-5, domicilio situado en la calle Santo Tomas N° 1653 casi Avenida Artigas de la ciudad de Asunción, teléfono +595 21 206 131, realizará la promoción denominada PARAGUAY TU PAPÁ, en adelante la PROMOCIÓN.</p>

        <h2>Vigencia</h2>
        <p>La PROMOCIÓN tendrá vigencia desde el 12 de junio del 2026 hasta el 18 de Julio de 2026 y será válida para todo el territorio nacional.</p>

        <h2>Participantes</h2>
        <p>Pueden participar de los sorteos las personas que cumplan con la totalidad de los siguientes requisitos:</p>
        <ol type="a">
            <li>Ser persona física mayor de dieciocho (18) años al momento de la compra.</li>
            <li>Residir legalmente en el territorio de la República del Paraguay.</li>
            <li>Contar con cédula de identidad paraguaya o documento de residencia válido.</li>
            <li>Haber realizado al menos una compra igual o superior a Gs. 400.000 en productos comercializados por Petersen durante el período de vigencia, en cualquiera de los canales habilitados.</li>
            <li>Haber registrado correctamente sus datos de contacto al momento de la compra: nombre y apellido completos, número de cédula de identidad, número de teléfono celular y dirección de correo electrónico.</li>
            <li>Conservar el comprobante de compra (ticket o factura) hasta la fecha del sorteo correspondiente, en caso de que sea necesario requerir como respaldo si resultase ganador.</li>
        </ol>

        <h2>4. Sistema de Participación</h2>
        <p>La promoción contempla dos mecánicas independientes y compatibles entre sí.</p>

        <h3>4.1 Combo del Capitán (regalo directo)</h3>
        <p>Todo cliente que adquiera el &ldquo;Combo del Capitán&rdquo; por el precio promocional de Gs. 930.000 (novecientos treinta mil guaraníes) durante el período de vigencia recibirá, como regalo directo y sin sorteo, una chopera oficial &ldquo;Paraguay tu Papá&rdquo;.</p>
        <p>El Combo del Capitán está compuesto por: una soldadora inverter Gladiator Pro 200 AMP, una careta fotosensible, un par de guantes de protección, lentes de soldar y un peto de carnaza. El regalo se entrega en el mismo acto de compra hasta agotar stock. Petersen comunicará oportunamente la finalización del stock disponible.</p>

        <h3>4.2 Sorteos semanales (premios por compra)</h3>
        <p>Por cada compra igual o superior a Gs. 400.000 realizada durante el período de vigencia, ya sea en sucursales físicas o en tiendapetersen.com.py, el cliente obtiene un (1) cupón para participar de los sorteos semanales. Las compras son acumulables: cada Gs. 400.000 de compra equivale a un cupón adicional. Por ejemplo, una compra de Gs. 800.000 otorga dos (2) cupones, una de Gs. 1.200.000 otorga tres (3) cupones, y así sucesivamente.</p>

        <p>Fechas previstas de sorteo y distribución semanal de premios:</p>
        <ul class="sorteo-list">
            <li><strong>Sorteo Semana 1:</strong> viernes 19 de junio de 2026 — dos (2) ganadores. Un ganador recibe una (1) remera oficial de Paraguay y otro ganador recibe una (1) pelota oficial del Mundial.</li>
            <li><strong>Sorteo Semana 2:</strong> viernes 26 de junio de 2026 — dos (2) ganadores. Un ganador recibe un (1) televisor LED de 43 pulgadas y otro ganador recibe una (1) remera oficial de Paraguay.</li>
            <li><strong>Sorteo Semana 3:</strong> viernes 3 de julio de 2026 — dos (2) ganadores. Un ganador recibe una (1) remera oficial de Paraguay y otro ganador recibe una (1) pelota oficial del Mundial.</li>
            <li><strong>Sorteo Semana 4:</strong> viernes 10 de julio de 2026 — dos (2) ganadores. Un ganador recibe un (1) televisor LED de 43 pulgadas y otro ganador recibe una (1) remera oficial de Paraguay.</li>
            <li><strong>Sorteo Semana 5:</strong> viernes 17 de julio de 2026 — dos (2) ganadores. Un ganador recibe una (1) remera oficial de Paraguay y otro ganador recibe una (1) pelota oficial del Mundial.</li>
            <li><strong>Sorteo Semana 6:</strong> lunes 20 de julio de 2026 — dos (2) ganadores. Un ganador recibe un (1) televisor LED de 43 pulgadas y otro ganador recibe una (1) remera oficial de Paraguay.</li>
        </ul>
        <p>Petersen se reserva el derecho de modificar las fechas de sorteo por razones operativas o de fuerza mayor, comunicando oportunamente los cambios por sus canales oficiales.</p>

        <h2>Premios</h2>
        <p>El Organizador entregará un total de 42 (Cuarenta y dos) premios, durante la vigencia de la promoción. Los premios entregados se detallan en el Anexo &ldquo;Listado de premios&rdquo; al final de estas bases.</p>

        <h2>Notificación</h2>
        <p>Las personas que resulten ganadores deben comunicarse con Petersen Industria y Hogar S.A, número de teléfono 021 206 131/6 - en el horario de atención al cliente: 8:00 hs. a 17:30 hs. de lunes a viernes. Posteriormente deberán presentarse con su cédula de identidad, en las oficinas de Marketing del ORGANIZADOR, para el retiro del premio, en el caso de que deban retirar de las sucursales dentro del área metropolitana o interior, lo podrán hacer luego de 72hs. Los premios sólo podrán ser retirados presentando su cédula de identidad policial vigente. En ningún caso EL ORGANIZADOR se hará cargo de los gastos en que deba incurrir el ganador, ya sea traslados o fletes para llegar a los lugares de canje de los premios citados. Los premios instantáneos serán entregados en las 6 sucursales de Petersen, según adjudicación correspondiente, con su factura de compra del combo promocional (combo soldador).</p>

        <h2>Retiro de Premios</h2>
        <p>El ganador tendrá un plazo improrrogable de 60 días posteriores a la finalización de la promoción para retirar el premio, y a tal efecto deberá presentarse en el lugar indicado por el ORGANIZADOR. (El ganador debe presentar su cédula de identidad policial vigente.) Cumplido el plazo sin que se haya presentado el ganador, el valor del premio será destinado al financiamiento del FONARESS, conforme a lo establecido en la Ley 6703/20.</p>

        <h2>Responsabilidad</h2>
        <p>El ORGANIZADOR no será responsable del uso o destino que el ganador otorgue a los premios recibidos.</p>

        <h2>Publicidad</h2>
        <p>El ganador, al momento de aceptar y retirar el premio, otorga de manera gratuita al ORGANIZADOR el derecho a publicitar su nombre e imagen, para la difusión en comerciales de televisión, radio, prensa o redes sociales, por un plazo de 12 meses de finalizada la PROMOCIÓN. La cesión de derechos será otorgada al solo efecto de publicitar el resultado de la promoción de referencia, y no será utilizada para otros fines.</p>

        <h2>Privacidad</h2>
        <p>El ORGANIZADOR se compromete a dar un tratamiento prudente y cuidadoso a los datos personales entregados por el PARTICIPANTE y almacenados al momento del registro de la PROMOCIÓN. En caso de que el registro de participación sea realizado por medios electrónicos, el ORGANIZADOR informará al PARTICIPANTE del uso o destino que hará de la información personal recopilada, mediante mensaje que será publicado en la misma plataforma de registro.</p>

        <h2>Modificaciones</h2>
        <p>El ORGANIZADOR podrá, previa autorización de CONAJZAR, modificar, extender, ampliar, suspender o cancelar esta PROMOCIÓN cuando circunstancias imprevistas así lo justifiquen. En todos los casos, las modificaciones introducidas deberán ajustarse a la legislación vigente y no afectarán derechos adquiridos.</p>

        <h2>Reglamento de la Promoción</h2>
        <p>La participación en esta promoción implica la aceptación de lo establecido en estas bases y condiciones, documento que estará a disposición de los participantes en el sitio web del organizador y en sus redes sociales. La eventual declaración de nulidad de una o más cláusulas de estas Bases y Condiciones, no afectará la validez de las demás cláusulas.</p>

        <h2>Condiciones de Uso de la Plataforma Web</h2>
        <p>Además de cumplir con lo establecido en las presentes Bases y Condiciones, el PARTICIPANTE se compromete a cumplir con los requisitos y disposiciones establecidas en el reglamento de condiciones de uso de la plataforma web tienda online www.tiendapetersen.com.py que el ORGANIZADOR pondrá a disposición de los participantes durante la vigencia de la PROMOCIÓN.</p>

        <h2>Interpretación</h2>
        <p>Ante cualquier discrepancia o contradicción que pudiese existir entre las disposiciones establecidas en las presentes Bases y Condiciones y en los reglamentos de condiciones de uso mencionados en el artículo anterior, prevalecerá lo establecido en las presentes Bases y Condiciones.</p>

        <h2>Jurisdicción</h2>
        <p>Toda situación que pudiera derivar en un conflicto entre el ORGANIZADOR y el PARTICIPANTE podrá ser resuelta, a pedido de las partes, por la CONAJZAR. Queda además expedita la vía jurisdiccional, en caso de que los interesados así lo consideren para la mejor defensa de sus derechos, y a tal efecto, se establece la Circunscripción Judicial correspondiente a la ciudad de Asunción de la República del Paraguay.</p>

        <div class="bases-firma">
            <strong>LUIS PETERSEN</strong>
            C.I. N° 390.119
        </div>

        <h2>Anexo — Listado de Premios</h2>
        <table>
            <thead>
                <tr>
                    <th>Sorteo</th>
                    <th>Fecha</th>
                    <th>Premio</th>
                    <th>Cantidad</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Semana 1</td>
                    <td>Viernes 19 de junio de 2026</td>
                    <td>Remera oficial de Paraguay</td>
                    <td>1</td>
                </tr>
                <tr>
                    <td>Semana 1</td>
                    <td>Viernes 19 de junio de 2026</td>
                    <td>Pelota oficial del Mundial</td>
                    <td>1</td>
                </tr>
                <tr>
                    <td>Semana 2</td>
                    <td>Viernes 26 de junio de 2026</td>
                    <td>Televisor LED de 43 pulgadas</td>
                    <td>1</td>
                </tr>
                <tr>
                    <td>Semana 2</td>
                    <td>Viernes 26 de junio de 2026</td>
                    <td>Remera oficial de Paraguay</td>
                    <td>1</td>
                </tr>
                <tr>
                    <td>Semana 3</td>
                    <td>Viernes 3 de julio de 2026</td>
                    <td>Remera oficial de Paraguay</td>
                    <td>1</td>
                </tr>
                <tr>
                    <td>Semana 3</td>
                    <td>Viernes 3 de julio de 2026</td>
                    <td>Pelota oficial del Mundial</td>
                    <td>1</td>
                </tr>
                <tr>
                    <td>Semana 4</td>
                    <td>Viernes 10 de julio de 2026</td>
                    <td>Televisor LED de 43 pulgadas</td>
                    <td>1</td>
                </tr>
                <tr>
                    <td>Semana 4</td>
                    <td>Viernes 10 de julio de 2026</td>
                    <td>Remera oficial de Paraguay</td>
                    <td>1</td>
                </tr>
                <tr>
                    <td>Semana 5</td>
                    <td>Viernes 17 de julio de 2026</td>
                    <td>Remera oficial de Paraguay</td>
                    <td>1</td>
                </tr>
                <tr>
                    <td>Semana 5</td>
                    <td>Viernes 17 de julio de 2026</td>
                    <td>Pelota oficial del Mundial</td>
                    <td>1</td>
                </tr>
                <tr>
                    <td>Semana 6</td>
                    <td>Lunes 20 de julio de 2026</td>
                    <td>Televisor LED de 43 pulgadas</td>
                    <td>1</td>
                </tr>
                <tr>
                    <td>Semana 6</td>
                    <td>Lunes 20 de julio de 2026</td>
                    <td>Remera oficial de Paraguay</td>
                    <td>1</td>
                </tr>
            </tbody>
        </table>
        <p><em>Total de premios de los sorteos semanales: 12. El resto de los premios hasta completar los 42 (cuarenta y dos) corresponden a los regalos directos del Combo del Capitán (chopera oficial &ldquo;Paraguay tu Papá&rdquo;) entregados hasta agotar stock.</em></p>
    </main>

<?php include 'includes/footer.php'; ?>
</body>
</html>
