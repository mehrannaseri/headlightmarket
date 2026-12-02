var data = [];
var filters = [];
var filtering = false;
var elmnt = {};
var url = '';
var filter_name = '';
var filter_id = '';
var cat = '';
var check_count = 0;
function filter(elem,category, base_url, name, id, page = 1){
    elmnt = elem;
    url = base_url;
    filter_name = name;
    filter_id = id;
    filtering = true;
    cat = category;
    if(elem.checked == true){
        check_count++;
        if(!data.includes(name)){
            data.push(name);
            filters[name] = [];
        }
        for(var i = 0; i < data.length; i++){
            if(name === data[i]){
                filters[name].push(id);
            }
        }
    }
    else{
        check_count--;
        for(var i = 0; i < data.length; i++){
            if(name === data[i]){
                var index = filters[name].indexOf(id);
                filters[name].splice(index, 1);
            }
        }
    }
    if(check_count <= 0){
        window.location.reload();
    }
    else{
        var formData = new FormData();
        // formData.append("filter[category]", category);
        var i = 0;
        for (var key in filters) {
            formData.append("filter["+key+"]", filters[key]);
        }
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type:'POST',
            dataType: 'json',
            url: base_url+'products/filter/'+category+'?page='+page,
            data: formData,
            processData: false,
            contentType: false,
            success:function(data) {
                document.getElementById('carts').innerHTML = data.list;
                document.getElementById('paginate').innerHTML = data.paginate;
                $('.description .title').matchHeight();
                $('.description .price').matchHeight();
            }
        });
    }


}
$(document).ready(function () {
    $('#paginate').on('click', '.pagination a', function (e) {
        if(filtering === true){
            filter(elmnt, cat, url,filter_name, filter_id, $(this).attr('href').split('page=')[1]);
            e.preventDefault();
        }

    });
});

