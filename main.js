async function obtenerDatos() {
    const response = await fetch('http://localhost/json/datos.json');
   // const json = await response.text();
    const json = await response.json();

    //console.log(json);
    //console.log(JSON.parse(json));

    console.log(json.nombre)
}

obtenerDatos();