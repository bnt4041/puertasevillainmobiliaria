$('#push').hide();
$('#espera').hide();

function push(html) {
    $('#push').html(html);
    $('#push').fadeIn('slow');
    setTimeout(function () {
        $('#push').fadeOut('slow')
    }
        , 4000)

}

function espera(){
    $('#espera').fadeIn('slow');
}

function finEspera(){
    $('#espera').fadeOut('slow');
}

finEspera();