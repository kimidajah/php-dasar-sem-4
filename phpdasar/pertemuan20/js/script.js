$(document).ready(function() {
    // hilangkan tombol cari
    $('#tombol_cari').hide();

    // event ketika keyword di ketik
    $('#keyword').on('keyup', function(){
        $('.loader').show();

        // ajax menggunakan load
        // $('#table').load('ajax/mahasiswa.php?keyword=' + $('#keyword'). val());

        // $.get()
        $.get('ajax/mahasiswa.php?keyword=' + $('#keyword'). val(), function(data){

            $('table').html(data);
            $('.loader').hide();

        });
    });


});