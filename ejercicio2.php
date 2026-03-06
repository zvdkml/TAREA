<?php
    #CULMINAR LA LÓGICA PARA OBTENER EL DÍA
    $dia= isset($_GET['dia']) ? $_GET['dia'] : 0;
    $dia_sel = "";
    $dia_sel1 = ""; $hora_sel1 = ""; $prof1 = ""; $curso1 = ""; $entorno1 = ""; $ambien1 = "";
    $dia_sel2 = ""; $hora_sel2 = ""; $prof2 = ""; $curso2 = ""; $entorno2 = ""; $ambien2 = "";

    switch($dia){
        case 1:
        $dia_sel = "Lunes";
        $dia_sel1="P-A Lunes";
        $hora_sel1="1:30pm-3:45pm";
        $prof1="LUIGI VICTOR COLQUE CARCAUSTO";
        $curso1="BACKEND DEVELOPER WEB - TEC";
        $entorno1="Presencial";
        $ambien1="Aula 204";
        $dia_sel2="P-A Lunes";
        $hora_sel2="4:00pm-5:30pm";
        $prof2="LUIGI VICTOR COLQUE CARCAUSTO";
        $curso2="BACKEND DEVELOPER WEB - TEC";
        $entorno2="Presencial";
        $ambien2="Aula 204";
    break;
    case 2:
        $dia_sel = "Martes";
        $dia_sel1="P-A Martes";
        $hora_sel1="1:30pm-3:45pm";
        $prof1="LUIGI VICTOR COLQUE CARCAUSTO";
        $curso1="BACKEND DEVELOPER WEB - TEC";
        $entorno1="Presencial";
        $ambien1="Aula 204";
        $dia_sel2="P-A Martes";
        $hora_sel2="4:00pm-5:30pm";
        $prof2="LUIGI VICTOR COLQUE CARCAUSTO";
        $curso2="BACKEND DEVELOPER WEB - TEC";
        $entorno2="Presencial";
        $ambien2="Aula 204";
    break;
    case 3:
        $dia_sel = "Miércoles";
        $dia_sel1="P-A Miércoles";
        $hora_sel1="10:15am-11:45am";
        $prof1="JULISSA KARINA GONZALES";
        $curso1="INGLÉS";
        $entorno1="Virtual";
        $ambien1="Teams";
        $dia_sel2="P-A Miércoles";
        $hora_sel2="4:00pm-6:00pm";
        $prof2="JOSSELYN MAMANI BELLIDO";
        $curso2="TÉCNICAS DE LA COMUNICACIÓN";
        $entorno2="Virtual";
        $ambien2="Teams";
    break;
    case 4:
        $dia_sel = "Jueves";
        $dia_sel1="P-A Jueves";
        $hora_sel1="1:30pm-3:45pm";
        $prof1="JESUS ROMERO VILLANUEVA";
        $curso1="BACKEND DEVELOPER WEB - TEC";
        $entorno1="Presencial";
        $ambien1="Aula 307";
        $dia_sel2="P-A Jueves";
        $hora_sel2="4:00pm-5:30pm";
        $prof2="JESUS ROMERO VILLANUEVA";
        $curso2="BACKEND DEVELOPER WEB - TEC";
        $entorno2="Presencial";
        $ambien2="Aula 304";
    break;
    case 5:
        $dia_sel = "Viernes";
        $dia_sel1="P-A Viernes";
        $hora_sel1="1:00pm-5:45pm";
        $prof1="JESUS ROMERO VILLANUEVA";
        $curso1="PYTHON";
        $entorno1="Presencial";
        $ambien1="Aula 309";
        $dia_sel2="";
        $hora_sel2="";
        $prof2="";
        $curso2="";
        $entorno2="";
        $ambien2="";
    break;
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Horario</title>
<style>
    body {
        font-family: "Poppins", Arial, sans-serif;
        background: linear-gradient(135deg, #74ABE2, #5563DE);
        margin: 0;
        padding: 40px;
        color: #333;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    h1 {
        color: #ffffffff;
        text-shadow: 1px 1px 4px rgba(0,0,0,0.4);
        margin-bottom: 20px;
        font-size: 2rem;
    }
    hr {
        width: 60%;
        border: 1px solid #5d4bffff;
        margin-bottom: 30px;
    }
    table {
        border-collapse: collapse;
        width: 80%;
        max-width: 900px;
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    th {
        background-color: #5563DE;
        color: white;
        padding: 15px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    td {
        padding: 12px 15px;
        text-align: center;
        border-bottom: 1px solid #eee;
    }
    tr:hover {
        background-color: #f4f6ff;
        transition: background 0.3s;
    }
    footer {
        margin-top: 30px;
        color: #eee;
        font-size: 0.9em;
    }
</style>
</head>
<body>
<h1>
    Horario: <?=$dia_sel?>
</h1>

<table border="1">
    <tr>
        <th>Dia</th>
        <th>Hora</th>
        <th>Docente</th>
        <th>Curso</th>
        <th>Entorno</th>
        <th>Ambiente</th>
    </tr>
    <tr>
        <td><?=$dia_sel1?></td>
        <td><?=$hora_sel1?></td>
        <td><?=$prof1?></td>
        <td><?=$curso1?></td>
        <td><?=$entorno1?></td>
        <td><?=$ambien1?></td>
    </tr>
    <tr>
        <td><?=$dia_sel2?></td>
        <td><?=$hora_sel2?></td>
        <td><?=$prof2?></td>
        <td><?=$curso2?></td>
        <td><?=$entorno2?></td>
        <td><?=$ambien2?></td>
    </tr>
</table>

