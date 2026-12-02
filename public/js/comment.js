function newComment(id) {
    document.getElementById('parent').value = id;
    $([document.documentElement, document.body]).animate({
        scrollTop: $("#new_comment").offset().top
    }, 600);
}
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});
function add_comment(url) {
    document.getElementById('send_comment').setAttribute('disabled', 'true');
    $.ajax({
        url: url,
        data: {
            'parent' : $("#parent").val(),
            'model_type' : $('#model_type').val(),
            'model_id' : $('#model_id').val(),
            'email' : $('#email').val(),
            'name' : $('#name').val(),
            'comment' : $('#comment').val(),
        },
        type : 'POST',
        success: function(result){
            $.notify(
                result.msg,
                result.class,
                { position:"right" }
            );
            if(result.class === 'success'){
                document.getElementById('form_comment').reset();
            }
            document.getElementById('send_comment').removeAttribute('disabled');
        }
    });
}
