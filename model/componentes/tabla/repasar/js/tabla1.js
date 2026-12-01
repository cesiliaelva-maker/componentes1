
function planificacion(){

    let plan,lunes,martes,miercoles,jueves,viernes,sabado,domingo;

    domingo=prompt("que actividad tienes para el domingo");
    lunes=prompt("que actividad tienes para el lunes");
    martes=prompt("que actividad tienes para el martes");
    miercoles=prompt("que actividad tienes para el miercoles");
    jueves=prompt("que actividad tienes para el jueves");
    viernes=prompt("que actividad tienes para el viernes");
    sabado=prompt("que actividad tienes para el sabado");

    document.getElementById("demo").innerHTML=domingo;
    document.getElementById("demo1").innerHTML=lunes;
    document.getElementById("demo2").innerHTML=martes;
    document.getElementById("demo3").innerHTML=miercoles;
    document.getElementById("demo4").innerHTML=jueves;
    document.getElementById("demo5").innerHTML=viernes;
    document.getElementById("demo6").innerHTML=sabado;

    
}