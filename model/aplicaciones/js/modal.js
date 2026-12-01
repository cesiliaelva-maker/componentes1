const botones = document.querySelectorAll('.botonTabla');

let arra = {
  "1": ["Crm", "../img/crm.png","Crm","descargar.php?archivo=crm","../web/proyectocmr/index.php","https://github.com/cesiliaelva-maker/Gesti-n-de-clientes-cmr"],
  "2": ["Landing Page", "img/plantilla_landing_page.jpg","Landing page","descargar.php?archivo=landing","landingpage/index.php","https://github.com/alvarosanz122/landing_page"],
  "3": ["Página Corporativa", "img/plantilla_corporativa.jpg","Página Corporativa","descargar.php?archivo=corporativa","paginacorporativa/index.php","https://github.com/alvarosanz122/pagina_corporativa"]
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