function loadCities(){
    var id = document.getElementById('province').value;

    $.ajax({
        url: url+'cities/'+id,
        data: {
        },
        type : 'GET',
        success: function(result){
            var data = '<option disabled selected>انتخاب شهر</option>';
            result.data.forEach(option => {
                data += '<option value="'+option.id+'">'+option.title+'</option>';
            })

            document.getElementById('city').innerHTML = data;
        },
        error: function(result){

        }
    });
}

function saveAddress(){
    var title = document.getElementById('title');
    var zipCode = document.getElementById('zip_code');
    var city = document.getElementById('city');
    var detail = document.getElementById('detail');

    var errors = document.getElementsByClassName("error");

    for (var i = 0; i < errors.length; i++) {
        errors[i].innerHTML = "";
    }

    $.ajax({
        url: url+'client/address/add',
        data: {
            title: title.value,
            zip_code: zipCode.value,
            city: city.value,
            detail: detail.value
        },
        type : 'POST',
        success: function(result){
            $.notify(
                result.msg,
                result.class,
                { position:"right" }
            );
            $('#addressModal').modal('hide');
            if(document.getElementById('addressList') === null){
                window.location.reload();
            }
            else{
                document.getElementById('addressList').innerHTML = result.addresses;
            }

        },
        error: function(result){
            var res = JSON.parse(result.responseText);
            Object.keys(res).forEach(key => {
                document.getElementById("error-"+key).innerHTML = res[key];
            });
        }
    });
}
