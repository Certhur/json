<?php

header('Content-Type: application/json');// Indicamos que el contenido es JSON
/*echo ''. json_encode([
    'nombre' => 'Juan',
    'apellido' => 'Perez',
    'edad' => 30,
    'ciudad' => 'Madrid'
]);
echo '{
    "nombre": "Juan",
    "apellido": "Perez",
    "edad": 30,
    "ciudad": "Madrid"
}';*/




$datos =[
    'nombre' => 'Juan',
    'apellido' => 'Perez',
    'edad' => 30,
    'ciudad' => 'Madrid'
];


$objeto = array('experiencia' => [[
    'programacion' => 'PHP',
    'base de datos' => 'MySQL',
    'framework' => 'Laravel'],['programacion' => 'JavaScript',
    'base de datos' => 'MongoDB', 'framework' => 'React']]);

//en la version nueva de php se puede escribir asi y se debe 
//poner entre parentesis para que lo reconozca como un objeto
$objetos = [
    'experiencia' => [
        (object) [
            'programacion'  => 'PHP',
            'base de datos' => 'MySQL',
            'framework'     => 'Laravel'
        ],
        (object) [
            'programacion'  => 'JavaScript',
            'base de datos' => 'MongoDB',
            'framework'     => 'React'
        ]
    ]
];
    echo json_encode($objetos);

?>

 