var maxQuantity = parseInt(Productquantity);

function setMaxQuantity(max){
    maxQuantity = parseInt(max);
    var input = $('#cartNum');
    if(input.length && parseInt(input.val()) > maxQuantity){
        input.val(Math.max(maxQuantity, 1));
    }
}

function validateAndSet(val) {
    var input = $('#cartNum');
    val = parseInt(val);
    if (isNaN(val) || val < 1) {
        input.val(1);
    } else if (val > maxQuantity) {
        input.val(maxQuantity);
    } else {
        input.val(val);
    }
}

function addNum(count){
    validateAndSet((parseInt($('#cartNum').val()) || 1) + parseInt(count));
}

$(document).ready(function() {
    $('#cartNum').on('change input keyup', function() {
        validateAndSet($(this).val());
    });
});
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

    $("#rateYo").rateYo({
        rating: rateAverage,
        rtl: true,
        onSet: function (rating, rateYoInstance) {
            setRate(rating);
        }
    });
function setRate(rating){
    $.ajax({
        url: url+'product/rate/save',
        data: {'value' : rating, 'id' : id},
        type : 'POST',
        success: function(result){
            if(result.code == 100){
                $("#rateYo").rateYo("destroy");
                $("#rateYo").rateYo({
                    rating: result.rate,
                    rtl: true,
                    onSet: function (rating, rateYoInstance) {
                        setRate(rating);
                    }
                });
                $("#rate_count").html(result.count+' ');
            }
            $.notify(
                result.msg,
                result.class,
                { position:"right" }
            );
            if(result.code == 0){
                window.location.assign(url+'login?back='+window.location);
            }
        }
    });
}


$(document).ready(function() {
    var spins = document.getElementsByClassName("select_number");
    for (var i = 0, len = spins.length; i < len; i++) {
        var spin = spins[i],
            btn = spin.getElementsByTagName("button"),
            input = spin.getElementsByTagName("input")[0];

        input.onchange = function() { input.value = +input.value || 0; };
        btn[1].onclick = function() { input.value = Math.max(0, input.value - 1); };
        btn[0].onclick = function() { input.value -= -1; };
    }
    // document.getElementById("defaultOpen").click();
});


function OnlineBuy(){
    document.getElementById('buy_online_btn').setAttribute('disabled', 'true');
    $.ajax({
        url: url+'buy/online',
        data: {
            'id'  : parseInt(document.getElementById('product').value) + 12,
            'name' : document.getElementById('name').value,
            'mobile' : document.getElementById('mobile').value,
            'city' : document.getElementById('city').value,
        },
        type : 'POST',
        success: function(result){
            $.notify(
                result.msg,
                result.class,
                { position:"right" }
            );
            if(result.class == 'success'){
                document.getElementById("online_buy_form").reset();
            }
            document.getElementById('buy_online_btn').removeAttribute('disabled');
        }
    });
}

// Get the element with id="defaultOpen" and click on it
function check_number(evt,id){ // for use ->onkeypress ="return check_number(event,this.id)"
    evt = (evt) ? evt : window.event;
    var keycode = (evt.which) ? evt.which : evt.keyCode;
    if( (keycode == 8 || keycode == 9 || keycode == 37 || keycode == 39) || ( keycode >= 48 && keycode <= 57)){
        document.getElementById(id).style.borderColor = "";
        return true;
    }
    else{
        document.getElementById(id).style.borderColor = "red";
        return false;
    }
}
