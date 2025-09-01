$(buscar_Datos());

    function buscardatos(consulta){
        $.ajax({
            url: 'buscar_datos.php',
            type:'POST',
            dataType: 'html',
            dara:{consulta:consulta},
        })
    
    .done(function(respuesta){
        $("#datos").html(respuesta);
    })
    .fail(function(){
        console.log("error")
    })
}