<?php
$CALIFICACIONES = [
    ["Omar", "Kevin", "Magda", "Miriam", "Alejandra"],
    [90, 80, 85, 91, 65]
];

$indiceMayor = 0;
$indiceMenor = 0;
$notaMayor = $CALIFICACIONES[1][$indiceMayor];
$notaMenor = $CALIFICACIONES[1][$indiceMenor];
$nombreAlumno = $CALIFICACIONES[0][$indiceMayor];

//determina el indice de la nota mayor dentro del arreglo.
for ($i = 1; $i < count($CALIFICACIONES[1]); $i++) {
    if ($CALIFICACIONES[1][$i] > $CALIFICACIONES[1][$indiceMayor]) {
        $indiceMayor = $i;
    }
}

//determina el indice de la nota menor dentro del arreglo.
for ($i = 1; $i < count($CALIFICACIONES[1]); $i++) {
    if ($CALIFICACIONES[1][$indiceMenor] < $CALIFICACIONES[1][$i]) {
        $indiceMenor = $i;
    }
}

echo "<br>El alumno " . $nombreAlumno . " tiene la mayor nota del grupo, " . $notaMayor . " puntos.";
echo "<br>El alumno " . $nombreAlumno . " tiene la peor nota del grupo, " . $notaMenor . " puntos.";