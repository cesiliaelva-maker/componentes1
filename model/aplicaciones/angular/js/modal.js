const botones = document.querySelectorAll('.botonTabla');

let arra = {
  "1": ["Refugio de dragones", "img/dragones.png","Refugio de dragones","descargar.php?archivo=dragones","dragones/index.html","https://github.com/alvarosanz122/dragones"],
  "2": ["Hospital", "img/hospital.png","Hospital","descargar.php?archivo=hospital","hospital/index.html","https://github.com/alvarosanz122/hospital"],
  "3": ["Clima", "img/clima.png","Clima","descargar.php?archivo=clima","clima/index.html","https://github.com/alvarosanz122/clima"]
}; 
 
botones.forEach(boton => {
  boton.addEventListener('click', () => {

    const id = boton.dataset.id;

    const modal = new bootstrap.Modal(
      document.querySelector('#modalId')
    );

    modal.show();

   let arra2 = {
    tituloModal: "html",
    imagenModal: "img",
    descripcionModal: "html",
    descargaModal: "href",
    demoModal:"href",
    gitModal:"href"
};
let cont = 0;
Object.entries(arra2).forEach(function([indice, value]) {
    if(value === "img"){
        document.getElementById(indice).src = arra[id][cont];
    }else if(value === "href"){
        document.getElementById(indice).href = arra[id][cont];
    }else{
        document.getElementById(indice).innerHTML=arra[id][cont];

    }
    cont++;
});
    
  });
});