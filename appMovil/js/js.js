var hoy = new Date(Date.now()).toISOString(); 

function existe(valor) {
    if (valor == "" | valor == undefined | valor == null | String(valor).trim() == "" || valor == "[]" ) {
        return false;
    } else {
        return true;
    }
}


function fechaEUR(fecha) {
    var fechaArray = fecha.split("-");
    var salida = fechaArray[2] + "/" + fechaArray[1] + "/" + fechaArray[0];
    return salida;
}

function EURO(importe) {
    var moneda = importe.toString();
    var importeArray = moneda.split(".");
    var salida = "";
    $.each(importeArray,function(index,value){
        if(index == 1){
            salida +=",";
        }
        if (value == 'undefined'){
            salida += "00"
        }else{
            salida += value;
        }
    });
    salida +=" €";
    return salida;
}


// REVISIONES

function vacio(texto) {
    if (texto == "") {
        return true;
    } else {
        return false;
    }
}

function revisaTexto(texto) {
    var revisado = texto;
    if(revisado === undefined){
        return false;
    }else if(revisado.length > 255)  {
        return false;
    } else {
        return true;
    }
}

function revisaEmail(texto) {
    var revisado = texto;
    if (revisado.length > 255) {
        return false;
    } else {
        var re = /^([\da-zñ_\.-]+)@([\da-zñ\.-]+)\.([a-z\.]{2,6})$/;
        if (!re.exec(revisado)) {
            return false;
        } else {
            return true;
        }
    }
}

function revisaNumero(texto) {
    var revisado = texto;
    if (revisado.length > 255) {
        return false;
    } else {
        var re = /^-?[0-9]+([,\.][0-9]*)?$/;
        if (!re.exec(revisado)) {
            return false;
        } else {
            return true;
        }
    }
}

function revisaIBAN(texto) {
    var salida = function fn_ValidateIBAN(texto) {

        //Se pasa a Mayusculas
        IBAN = IBAN.toUpperCase();
        //Se quita los blancos de principio y final.
        IBAN = IBAN.trim();
        IBAN = IBAN.replace(/\s/g, ""); //Y se quita los espacios en blanco dentro de la cadena

        var letra1, letra2, num1, num2;
        var isbanaux;
        var numeroSustitucion;
        //La longitud debe ser siempre de 24 caracteres
        if (IBAN.length != 24) {
            return false;
        }

        // Se coge las primeras dos letras y se pasan a números
        letra1 = IBAN.substring(0, 1);
        letra2 = IBAN.substring(1, 2);
        num1 = getnumIBAN(letra1);
        num2 = getnumIBAN(letra2);
        //Se sustituye las letras por números.
        isbanaux = String(num1) + String(num2) + IBAN.substring(2);
        // Se mueve los 6 primeros caracteres al final de la cadena.
        isbanaux = isbanaux.substring(6) + isbanaux.substring(0, 6);

        //Se calcula el resto, llamando a la función modulo97, definida más abajo
        resto = modulo97(isbanaux);
        if (resto == 1) {
            return true;
        } else {
            return false;
        }
        return salida;
    }

    function modulo97(iban) {
        var parts = Math.ceil(iban.length / 7);
        var remainer = "";

        for (var i = 1; i <= parts; i++) {
            remainer = String(parseFloat(remainer + iban.substr((i - 1) * 7, 7)) % 97);
        }

        return remainer;
    }

    function getnumIBAN(letra) {
        ls_letras = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        return ls_letras.search(letra) + 10;
    }
}


function validarDNI(value) {
    var validChars = 'TRWAGMYFPDXBNJZSQVHLCKET';
    var nifRexp = /^[0-9]{8}[TRWAGMYFPDXBNJZSQVHLCKET]{1}$/i;
    var nieRexp = /^[XYZ]{1}[0-9]{7}[TRWAGMYFPDXBNJZSQVHLCKET]{1}$/i;
    var pasaRexp = /^[a-z]{3}[0-9]{6}[a-z]?$/i;
    var str = value.toString().toUpperCase();
    var validar = false;
    if (!nifRexp.test(str)){
        validar = true;
    }
    if (!nieRexp.test(str)){
        validar = true;
    }
    if (!pasaRexp.test(str)){
        validar = true;
    }

    return validar;
//    var nie = str
//            .replace(/^[X]/, '0')
//            .replace(/^[Y]/, '1')
//            .replace(/^[Z]/, '2');
//
//    var letter = str.substr(-1);
//    var charIndex = parseInt(nie.substr(0, 8)) % 23;
//
//    if (validChars.charAt(charIndex) === letter)
//        return true;
//
//    return false;
}

function validarCIF(abc) {
    par = 0;
    non = 0;
    letras = "ABCDEFGHKLMNPQS";
    let = abc.charAt(0);

    if (abc.length != 9) {
        //alert('El Cif debe tener 9 dígitos');
        return false;
    }

    if (letras.indexOf(let.toUpperCase()) == -1) {
        //alert("El comienzo del Cif no es válido");
        return false;
    }

    for (zz = 2; zz < 8; zz += 2) {
        par = par + parseInt(abc.charAt(zz));
    }

    for (zz = 1; zz < 9; zz += 2) {
        nn = 2 * parseInt(abc.charAt(zz));
        if (nn > 9)
            nn = 1 + (nn - 10);
        non = non + nn;
    }

    parcial = par + non;
    control = (10 - (parcial % 10));
    if (control == 10)
        control = 0;

    if (control != abc.charAt(8)) {
        //alert("El Cif no es válido");
        return false;
    }
    //alert("El Cif es válido");
    return true;
}

function validarTelefono(tel) {
     
     if(/^[0-9]{9}$/.test(parseInt(tel,10))) {
       return true;
     }
     else {
       return false;
     }
}

function modalShow(titulo,cuerpo){
    $("#modal-titulo").html(titulo);
    $("#modal-body").html(titulo);
    $("#modal").modal("show");
}

function modalHide(){
    $("modal").modal("hide");
}

// GALERIA DE IMAGENES

(function($) {
    "use strict";
    $.fn.bsPhotoGallery = function(options) {
  
        var settings = $.extend({}, $.fn.bsPhotoGallery.defaults, options);
        var id = generateId();
        var classesString = settings.classes;
        var classesArray = classesString.split(" ");
        var clicked = {};
  
        function getCurrentUl(){
          return 'ul[data-bsp-ul-id="'+clicked.ulId+'"][data-bsp-ul-index="'+clicked.ulIndex+'"]';
        }
        function generateId() {
          var ALPHABET = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
          var ID_LENGTH = 4;
          var out = '';
          for (var i = 0; i < ID_LENGTH; i++) {
            out += ALPHABET.charAt(Math.floor(Math.random() * ALPHABET.length));
          }
          return 'bsp-'+out;
        }
        function createModalWrap(){
  
          if($('#bsPhotoGalleryModal').length !== 0){
            return false;
          }
  
          var modal = '';
          modal += '<div class="modal fade" id="bsPhotoGalleryModal" tabindex="-1" role="dialog"';
          modal += 'aria-labelledby="myModalLabel" aria-hidden="true">';
          modal += '<div class="modal-dialog modal-lg"><div class="modal-content">';
          modal += '<div class="modal-body"></div></div></div></div>';
          $('body').append(modal);
  
        }
        function showHideControls(){
              var total = $(getCurrentUl()+' li[data-bsp-li-index]').length;
  
              if(total === clicked.nextImg){
                  $('a.next').hide();
              }else{
                  $('a.next').show()
              }
              if(clicked.prevImg === -1){
                  $('a.previous').hide();
              }else{
                  $('a.previous').show()
              }
        }
        
        function getSrcfromStyle(istr){
          // return istr.replace(/url\(\"/g,'').replace(/\"\)/g,'');  //**DOESNT WORK IN SAFARI/MAC https://github.com/michaelsoriano/bootstrap-photo-gallery/issues/17
          return istr.replace('"','')
                  .replace("'",'')
                  .replace('"','')
                  .replace("'",'')
                  .replace('url(','')
                  .replace(')','');
        }     
  
        function showModal(){
  
            var bImgString = $(this).find('.bspImgWrapper')[0].style.backgroundImage;
            var src = getSrcfromStyle(bImgString);
            var index = $(this).attr('data-bsp-li-index');
            var ulIndex = $(this).parent('ul').attr('data-bsp-ul-index');
            var ulId = $(this).parent('ul').attr('data-bsp-ul-id');
            var pText = $(this).find('p').html();        
            var modalText = typeof pText !== 'undefined' ? pText : 'undefined';
  
            
            clicked.img = src;
            clicked.prevImg = parseInt(index) - parseInt(1);
                clicked.nextImg = parseInt(index) + parseInt(1);
            clicked.ulIndex = ulIndex;
            clicked.ulId = ulId;
  
            $('#bsPhotoGalleryModal').modal();
  
            var html = '';
            var img = '<img src="' + clicked.img + '" class="img-responsive bsp-modal-main-image"/>';
  
            html += img;
            html += '<span class="bsp-close"><img src="data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiA/PjwhRE9DVFlQRSBzdmcgIFBVQkxJQyAnLS8vVzNDLy9EVEQgU1ZHIDEuMS8vRU4nICAnaHR0cDovL3d3dy53My5vcmcvR3JhcGhpY3MvU1ZHLzEuMS9EVEQvc3ZnMTEuZHRkJz48c3ZnIGVuYWJsZS1iYWNrZ3JvdW5kPSJuZXcgMCAwIDEyOCAxMjgiIGhlaWdodD0iMTI4cHgiIGlkPSLQodC70L7QuV8xIiB2ZXJzaW9uPSIxLjEiIHZpZXdCb3g9IjAgMCAxMjggMTI4IiB3aWR0aD0iMTI4cHgiIHhtbDpzcGFjZT0icHJlc2VydmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgeG1sbnM6eGxpbms9Imh0dHA6Ly93d3cudzMub3JnLzE5OTkveGxpbmsiPjxnPjxwb2x5Z29uIGZpbGw9IiMzNzM3MzciIHBvaW50cz0iMTIzLjU0Mjk2ODgsMTEuNTkzNzUgMTE2LjQ3NjU2MjUsNC41MTg1NTQ3IDY0LjAwMTk1MzEsNTYuOTMwNjY0MSAxMS41NTk1NzAzLDQuNDg4MjgxMyAgICAgNC40ODgyODEzLDExLjU1OTU3MDMgNTYuOTI3MjQ2MSw2My45OTcwNzAzIDQuNDU3MDMxMywxMTYuNDA1MjczNCAxMS41MjQ0MTQxLDEyMy40ODE0NDUzIDYzLjk5ODUzNTIsNzEuMDY4MzU5NCAgICAgMTE2LjQ0MjM4MjgsMTIzLjUxMTcxODggMTIzLjUxMjY5NTMsMTE2LjQ0MTQwNjMgNzEuMDczMjQyMiw2NC4wMDE5NTMxICAgIi8+PC9nPjwvc3ZnPg=="></span>';
            html += '<div class="bsp-text-container">';          
        
            if(typeof pText !== 'undefined'){
              html += '<p class="pText">'+pText+'</p>'
            }        
            html += '</div>';
          
                  if(settings.showControl){
              html += '<a class="bsp-controls next" data-bsp-id="'+clicked.ulId+'" href="'+ (clicked.nextImg) + '">';
              html += '<img src="data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiA/PjwhRE9DVFlQRSBzdmcgIFBVQkxJQyAnLS8vVzNDLy9EVEQgU1ZHIDEuMS8vRU4nICAnaHR0cDovL3d3dy53My5vcmcvR3JhcGhpY3MvU1ZHLzEuMS9EVEQvc3ZnMTEuZHRkJz48c3ZnIGhlaWdodD0iNTEycHgiIGlkPSJMYXllcl8xIiBzdHlsZT0iZW5hYmxlLWJhY2tncm91bmQ6bmV3IDAgMCA1MTIgNTEyOyIgdmVyc2lvbj0iMS4xIiB2aWV3Qm94PSIwIDAgNTEyIDUxMiIgd2lkdGg9IjUxMnB4IiB4bWw6c3BhY2U9InByZXNlcnZlIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIj48cGF0aCBkPSJNMjk4LjMsMjU2TDI5OC4zLDI1NkwyOTguMywyNTZMMTMxLjEsODEuOWMtNC4yLTQuMy00LjEtMTEuNCwwLjItMTUuOGwyOS45LTMwLjZjNC4zLTQuNCwxMS4zLTQuNSwxNS41LTAuMmwyMDQuMiwyMTIuNyAgYzIuMiwyLjIsMy4yLDUuMiwzLDguMWMwLjEsMy0wLjksNS45LTMsOC4xTDE3Ni43LDQ3Ni44Yy00LjIsNC4zLTExLjIsNC4yLTE1LjUtMC4yTDEzMS4zLDQ0NmMtNC4zLTQuNC00LjQtMTEuNS0wLjItMTUuOCAgTDI5OC4zLDI1NnoiLz48L3N2Zz4="/></a>';
              html += '<a class="bsp-controls previous" data-bsp-id="'+clicked.ulId+'" href="' + (clicked.prevImg) + '">'; 
              html += '<img src="data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiA/PjwhRE9DVFlQRSBzdmcgIFBVQkxJQyAnLS8vVzNDLy9EVEQgU1ZHIDEuMS8vRU4nICAnaHR0cDovL3d3dy53My5vcmcvR3JhcGhpY3MvU1ZHLzEuMS9EVEQvc3ZnMTEuZHRkJz48c3ZnIGhlaWdodD0iNTEycHgiIGlkPSJMYXllcl8xIiBzdHlsZT0iZW5hYmxlLWJhY2tncm91bmQ6bmV3IDAgMCA1MTIgNTEyOyIgdmVyc2lvbj0iMS4xIiB2aWV3Qm94PSIwIDAgNTEyIDUxMiIgd2lkdGg9IjUxMnB4IiB4bWw6c3BhY2U9InByZXNlcnZlIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHhtbG5zOnhsaW5rPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5L3hsaW5rIj48cG9seWdvbiBwb2ludHM9IjM1MiwxMjguNCAzMTkuNyw5NiAxNjAsMjU2IDE2MCwyNTYgMTYwLDI1NiAzMTkuNyw0MTYgMzUyLDM4My42IDIyNC43LDI1NiAiLz48L3N2Zz4="/></a></a>';
            }
            $('#bsPhotoGalleryModal .modal-body').html(html);
            $('.bsp-close').on('click', closeModal);
            showHideControls();
        }
  
        function closeModal(){
          $('#bsPhotoGalleryModal').modal('hide');
        }
  
        function nextPrevHandler(){
  
            var ul = $(getCurrentUl());
            var index = $(this).attr('href');
  
            var istr = ul.find('li[data-bsp-li-index="'+index+'"] .bspImgWrapper')[0].style.backgroundImage;           
            var src = getSrcfromStyle(istr);
            var pText = ul.find('li[data-bsp-li-index="'+index+'"] p').html();             
            var modalText = typeof pText !== 'undefined' ? pText : 'undefined';
  
             
            $('#bsPhotoGalleryModal .modal-body img.bsp-modal-main-image').attr('src', src);
            var txt = '';     
            if(typeof pText !== 'undefined'){
              txt += '<p class="pText">'+pText+'</p>'
            }                  
            $('.bsp-text-container').html(txt); 
  
            clicked.prevImg = parseInt(index) - 1;
            clicked.nextImg = parseInt(clicked.prevImg) + 2;
  
            if($(this).hasClass('previous')){
                $(this).attr('href', clicked.prevImg);
                $('a.next').attr('href', clicked.nextImg);
            }else{
                $(this).attr('href', clicked.nextImg);
                $('a.previous').attr('href', clicked.prevImg);
            }
  
          showHideControls();
          return false;
        }
        function clearModalContent(){
          $('#bsPhotoGalleryModal .modal-body').html('');
          clicked = {};
        }
  
  
        //START OF LOGIC//
  
        this.each(function(i){
          //ul
          var items = $(this).find('li');
          $(this).attr('data-bsp-ul-id', id);
          $(this).attr('data-bsp-ul-index', i);
  
          items.each(function(x){
            var theImg = $(this).find('img');
            var theText = $(this).find('p');   
            var src = theImg.attr('src');
         
            $(this).addClass(classesString);
            $(this).attr('data-bsp-li-index', x);
         
            
            theImg.wrap('<div class="bspImgWrapper" style="background:url(\''+src+'\');"></div>');
            theText.addClass('bspText');
  
            if(settings.shortText === true){
              theText.addClass('bspShortText');
            }
  
            theImg.remove();
           
            if(settings.hasModal === true){
              $(this).addClass('bspHasModal');
              $(this).on('click', showModal);
            }
          });
        })
  
        if(settings.hasModal === true){
          //this is for the next / previous buttons
          $(document).on('click', 'a.bsp-controls[data-bsp-id="'+id+'"]', nextPrevHandler);
          $(document).on('hidden.bs.modal', '#bsPhotoGalleryModal', clearModalContent);
          //start init methods
          createModalWrap();
        }
  
        return this;
    };
    /*defaults*/
    $.fn.bsPhotoGallery.defaults = {
      'classes' : 'col-xl-2 col-lg-2 col-md-2 col-sm-4',
      'showControl' : true,
      'hasModal' : true, 
      'shortText' : true
    }
  
  
  }(jQuery));