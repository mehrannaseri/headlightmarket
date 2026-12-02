var attribute = document.querySelector('input[name="prices"]:checked');
if(attribute == null && typeof variableProduct !== 'undefined' && variableProduct){
    document.getElementById("addToCartBTN").disabled = true;
}
if(attribute != null){
    // a variant is pre-selected on page load
    checkQuantity(attribute.value, attribute.getAttribute('data-quantity'));
}
function checkQuantity(id, quantity){
    quantity = parseInt(quantity, 10);
    var text = document.getElementById('quantity_text');
    var btn = document.getElementById("addToCartBTN");
    if(text){
        text.style.display = quantity < 3 ? 'block' : 'none';
    }
    if(quantity === 0){
        var input = document.getElementById('variant-' + id);
        if(input) input.checked = false;
        if(btn) btn.disabled = true;
        if(text) text.innerText = 'ناموجود';
    }
    else {
        if(btn) btn.disabled = false;
        if(text) text.innerText = quantity+' عدد در انبار';
    }
    // the stepper may not exceed the stock of the chosen variant
    if(typeof setMaxQuantity === 'function'){
        setMaxQuantity(quantity);
    }
}
function addToCart(id, variableAttribute){
    var attributeValue = null;
    if(variableAttribute !== ''){
        var selected = document.querySelector('input[name="prices"]:checked');
        if(selected == null){
            $.notify("لطفا یکی از گزینه ها را انتخاب کنید", "warning", { position:"right" });
            return;
        }
        attributeValue = selected.value;
    }

    document.getElementById('addToCartBTN').setAttribute('disabled', 'true');
    var count = document.getElementById("cartNum").value;
    if(count === 0){
        $.notify(
            "حداقل یک عدد از محصول برای اضافه کردن به سبد خرید الزامی است",
            "warning",
            { position:"right" }
        );
        document.getElementById('addToCartBTN').removeAttribute('disabled');
    }
    else{
        $.ajax({
            url: url+'cart',
            data: {
                'id'  : id ,
                'quantity' : count,
                'attributeValue': attributeValue
            },
            type : 'POST',
            success: function(result){
                $.notify(
                    result.msg,
                    result.class,
                    { position:"right" }
                );
                useResponse(result)
            },
            error: function(result){
                $.notify(
                    result.responseJSON.msg,
                    result.responseJSON.class,
                    { position:"right" }
                );
                document.getElementById('addToCartBTN').removeAttribute('disabled');
            }
        });
    }
}

function updateCart(item, product, quantity){
    var count = document.getElementById("cartNum"+item).value;


    var newQuantity = parseInt(count) + parseInt(quantity);

    if(newQuantity === 0){
        Swal.fire({
                title: "محصول از سبد خرید حذف می شود",
                text: "با انجام این عملیات، محصول مورد نظر از سبد خرید شما حذف می شود. آیا میخواهید ادامه دهید؟",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "بله، حذف کن",
                cancelButtonText: "خیر!",
            }).then(function(isConfirm){
            if (isConfirm.isConfirmed) {
                deleteFromCart(item);
            } else {
                document.getElementById("cartNum"+item).value = 1;
            }
        });

    }
    else{
        sendUpdateCart(item, product, newQuantity);
    }
    document.getElementById("cartNum"+item).value = newQuantity;

}

function sendUpdateCart(item, id, quantity){
    $.ajax({
        url: url+'cart',
        data: {
            'id'  : id ,
            'item' : item,
            'quantity' : quantity,
        },
        type : 'PATCH',
        success: function(result){
            $.notify(
                result.msg,
                result.class,
                { position:"right" }
            );
            const itemData = result.data.items.find(i => i.id === item);

            document.getElementById('totalAmount'+item).innerText = moneyFormat(itemData.amount);
            updatePreInvoice(result);
            useResponse(result);
        },
        error: function(result){
            $.notify(
                result.responseJSON.msg,
                result.responseJSON.class,
                { position:"right" }
            );
            document.getElementById('totalAmount'+item).innerText = moneyFormat(itemData.amount);
            document.getElementById('cartNum'+id).value = item.quantity;
            updatePreInvoice(result);
            useResponse(result);
        }
    });
}

function deleteFromCart(id){
    $.ajax({
        url: url+'cart/'+id,
        data: {
        },
        type : 'DELETE',
        success: function(result){
            $.notify(
                result.msg,
                result.class,
                { position:"right" }
            );

            // if(result.data.items.length == 0){
                window.location.reload();
            // }
            // document.getElementById(id).style.display = 'none';
            // updatePreInvoice(result);
            // useResponse(result);
        },
        error: function(result){
            document.getElementById('addToCartBTN').removeAttribute('disabled');
        }
    });
}

function useResponse(result){
    document.getElementById("cartTotalPrice").innerText = moneyFormat(result.data.amount);
    document.getElementById("cartBadge").innerText = result.data.items.length;
    document.getElementById("cartBadgeFooter").innerText = result.data.items.length;
    document.getElementById("cartItems").innerHTML = result.itemsHtml;
    document.getElementById('addToCartBTN').removeAttribute('disabled');
    document.getElementById('cart-btns').style.display = 'block';

}

function updatePreInvoice(result){
    document.getElementById("total").innerText = moneyFormat(parseInt(result.data.amount) + parseInt(result.data.discount))+ ' تومان ';
    document.getElementById("discount").innerText = moneyFormat(parseInt(result.data.discount))+ ' تومان ';
    document.getElementById("payable").innerText = moneyFormat(parseInt(parseInt(result.data.amount) + parseInt(result.data.shipping)))+ ' تومان ';
    document.getElementById("shippingPrice").innerText = result.data.shipping > 0
        ? moneyFormat(parseInt(result.data.shipping))+ ' تومان '
        : "رایگان";
}
