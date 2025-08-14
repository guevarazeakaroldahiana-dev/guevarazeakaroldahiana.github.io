<?php
// Fecha de inicio de relación (10 de julio de 2025)
$fecha_inicio = new DateTime("2025-07-10");
$hoy = new DateTime();
$dias_juntos = $hoy->diff($fecha_inicio)->days;
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>❤️ Para Ti ❤️</title>
<link rel="stylesheet" href="style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<div class="corazones">
    <span>❤️</span><span>❤️</span><span>❤️</span><span>❤️</span><span>❤️</span>
    <span>❤️</span><span>❤️</span><span>❤️</span><span>❤️</span><span>❤️</span>
</div>

<img src="img/dragonn.png.png" alt="Dragón" class="dragon">

<div class="container">
    <h1>Feliz primer mes, mi amor ❤️</h1>
    <p>Hoy llevamos <strong><?php echo $dias_juntos; ?></strong> días juntos</p>

    <button id="mostrarMensaje">Haz clic aquí</button>

    <div id="mensajeSecreto" class="oculto">
        <p>Quiero pasar muchos días, meses y años a tu lado, porque realmente siento que eres la persona indicada para mí. Fuiste, y sigues siendo, quien me ayuda a mejorar cada día y quien me da aliento para seguir adelante con mis cosas, incluso cuando mi mente me engaña y me juega en contra.

Eres esa motivación diaria que llegó justo en el momento más bajo de mi vida, cuando me sentía perdida y sin fuerzas. Y me rescataste de una forma que solo tú sabes hacer, porque nadie más lo hizo, ni lo habría hecho. Por eso te amaré siempre y estaré infinitamente agradecida contigo.

Te amo demasiado y quiero que te quedes conmigo para siempre, de la manera más egoísta posible. Porque aunque a veces creas cosas equivocadas sobre ti, quiero que veas que lograste que una persona con la mente hecha pedacitos quisiera levantarse y hacer algo con su vida, solo por la motivación y la admiración que le generas cada día.

Eres mi mayor inspiración y estoy muy orgullosa de ti. Tal vez no pueda ser la mejor persona en muchas ocasiones, pero siempre tendrás mi apoyo incondicional mientras me lo permitas. No volverás a estar solito con tus cosas, y espero que quieras seguir compartiendo mucho más tiempo conmigo. ❤️</p>
    </div>

    <a href="galeria.php" class="galeria-btn">foticos :3</a>
</div>

<script>
document.getElementById("mostrarMensaje").addEventListener("click", function(){
    document.getElementById("mensajeSecreto").classList.toggle("oculto");
});
</script>

</body>
</html>

