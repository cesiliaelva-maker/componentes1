function calcular(){
let nombre;
let cantidad;
const tragos_botella=16;
let tragos_existente;
let ventas;
let tragos_actual;
const stock=8;
let prevision1;
let prevision;


nombre=prompt("nombre de la bebida:");
cantidad=prompt("cantidad de botella");
ventas=prompt("cuantos tragos se vendio");
tragos_existente=cantidad*tragos_botella;
tragos_actual=tragos_existente-ventas;
prevision=tragos_actual-stock;


document.getElementById('demo').innerHTML=nombre;
document.getElementById('demo2').innerHTML=cantidad;
document.getElementById('demo3').innerHTML=ventas;
document.getElementById('demo4').innerHTML=tragos_existente;
document.getElementById('demo5').innerHTML=tragos_actual;
document.getElementById('demo6').innerHTML=prevision;
if(tragos_actual > stock){
    alert("su stock esta adecuado");
}else{
    alert("reponer el stock" );
}

}