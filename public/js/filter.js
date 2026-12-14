var data = [];
var filters = [];
var check_count = 0;
function filter(elem,category, base_url, name, id){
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
        // a GET: the next-page link it returns keeps these filters for the endless list (js/theme-2026.js)
        var query = {};
        for (var key in filters) {
            query["filter["+key+"]"] = filters[key].join(',');
        }
        $.ajax({
            type:'GET',
            dataType: 'json',
            url: base_url+'products/filter/'+category,
            data: query,
            success:function(data) {
                document.getElementById('carts').innerHTML = data.list;
                document.getElementById('paginate').innerHTML = data.paginate;
                document.dispatchEvent(new CustomEvent('mp:list-change'));
                $('.description .title').matchHeight();
                $('.description .price').matchHeight();
            }
        });
    }


}
