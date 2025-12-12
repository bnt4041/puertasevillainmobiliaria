$('#warning').hide();
$('#espera').hide();

function warning(html) {
    $('#warning').html(html);
    $('#warning').fadeIn('slow');
    setTimeout(function () {
        $('#warning').fadeOut('slow')
    }
        , 2500)

}

function espera(){
    $('#espera').fadeIn('slow');
}

function finEspera(){
    $('#espera').fadeOut('slow');
}

finEspera();