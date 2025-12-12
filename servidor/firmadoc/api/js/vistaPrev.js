
//div . Nombre del contenedor con #
function addFoto(nombre,div){
    var peso = 0;
    fotoHtml = '<div id="'+nombre+'">'; 
    fotoHtml += '<div class="content_uploader"><div class="box"><a class="remove_img"><span class="fas fa-trash-can"></span></a>';
    fotoHtml += '<input class="filefield" type="file" name="foto_'+nombre+'" value="">';
    fotoHtml += '<p class="select_bottom text-center" style="opacity:0.5; color:blue"><span class="fas fa-camera" style="font-size:52px"></span></p><div class="spinner"></div><div class="overlay_uploader">';
    fotoHtml += '</div></div>';
    fotoHtml +='<label style="font-size:10px">Descripción foto</label><input class="form-control w-100 tipoTexto" name="texto_'+nombre+'"></div>';
    fotoHtml += '</div>';
    $(div).append(fotoHtml);

    $('#'+nombre+' .select_bottom').click(function () {
        $('#'+nombre+' .filefield').trigger('click');
    })
    $('#'+nombre+' .filefield').change(function () {
        if ($(this).val() !== '') {
            $('#'+nombre+' .overlay_uploader').show();
            $('#'+nombre+' .spinner').show();
            peso = readURL2(this,nombre);
        }
    });
    $('#'+nombre+' .remove_img').click(function () {
        $("#"+nombre).remove();
        
    })
    //
    $('#'+nombre+' .filefield').trigger('click');
}


function readURL2(input,div) {
    if (input.files[0].type == 'image/jpeg' || input.files[0].type == 'image/png') {
        $.each(jQuery(input)[0].files, function (i, file) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $('#'+div+' .overlay_uploader').hide();
                $('#'+div+' .spinner').hide();
                $('#'+div+' .box').css('background-image', 'url(' + e.target.result + ')');
            }
            reader.readAsDataURL(input.files[0]);
           
        });
        console.log("datos: "+ input.files[0].size);
        return input.files[0].size;
    } else {
        $('#'+div+' .overlay_uploader').hide();
        $('#'+div+' .spinner').hide();
        alert("Solo se permiten archivos .jpg y .png");
        return 0;
    }
} 

function handleDragOver(evt) {
    evt.stopPropagation();
    evt.preventDefault();
    evt.dataTransfer.dropEffect = 'copy'; // Explicitly show this is a copy.
    $(evt.target).addClass('act');
}
function handledragleave(evt) {
    element = $(evt.target);
    $(element).removeClass('act');
}
function handleFileSelect(evt) {
    evt.stopPropagation();
    evt.preventDefault();
    var files = evt.dataTransfer.files; // FileList object.
    element = $(evt.target);
    var reader = new FileReader();
    reader.onload = function (e) {
        element.css({ 'background-image': 'url(' + e.target.result + ')' });
        $(element).children('.filefield').prop('files', files);
        $(element).removeClass('act');
        console.log(e.target);
    };
    reader.readAsDataURL(files[0]);
}