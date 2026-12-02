function printAddress(address, customer, notes){

    var printDesc = false;
    Swal.fire({
        title: 'توضیحات مشتری چاپ شود؟',
        showDenyButton: true,
        showCancelButton: false,
        confirmButtonText: 'بله',
        denyButtonText: 'خیر',
        customClass: {
            actions: 'my-actions',
            cancelButton: 'order-1 right-gap',
            confirmButton: 'order-2',
            denyButton: 'order-3',
        },
    }).then((result) => {
        if (result.isConfirmed) {
            printDesc = true;
        } else if (result.isDenied) {
        }

        var myFont = new FontFace('iranSansMedium', fontUrl);

        var mywindow = window.open('', 'my div', 'height=800,width=600');
        mywindow.document.fonts.add(myFont);
        mywindow.document.write('<html lang="fa"><head>');
        mywindow.document.write(`<style type="text/css" media="print">

            @page {
                    size: auto;   /* auto is the initial value */
                    margin: 0;  /* this affects the margin in the printer settings */
                }

            body{
                color: black;
                font-family: iranSansMedium, Arial, sans-serif;
                box-sizing: border-box;
            }

            .header{
                font-size: 25px;
            }
            .right{
                direction: rtl;
                text-align: right;
                float: right;
            }
            .main{
                margin: 20px 20px;
                font-family: iranSansMedium, Arial, sans-serif;
                display: flex;
                width: 100%;
            }
            .addressInfo{
                margin-right: 35px;
                margin-left: 10px;
                line-height: 2rem;
                font-size: 20px;
                word-wrap: break-word;
                height: auto;
            }
    </style>`);
        mywindow.document.write('</head><body >');
        mywindow.document.write('<div class="main right">');

        mywindow.document.write('<div style="width: 50%">');
        mywindow.document.write('<div><b class="header">نشانی فرستنده :</b></div><br>');
        mywindow.document.write('<div class="addressInfo">');
        mywindow.document.write('<div>سنندج خ فردوسی پاساژ آشنا طبقه پایین </div>');
        mywindow.document.write('<div>فروشگاه موبوپلاس</div>');
        mywindow.document.write('<div> شماره تماس : 09027351490</div>');
        mywindow.document.write('</div>');
        mywindow.document.write('</div>');

        mywindow.document.write('<div style="width: 50%; height: auto">');
        mywindow.document.write('<div><b class="header">نشانی گیرنده :</b></div><br>');
        mywindow.document.write('<div class="addressInfo">');
        mywindow.document.write(`<div>استان `+address.city.province.title+`- `+address.city.title+` - `+address.detail+`</div>`);
        mywindow.document.write(`<div>کد پستی: `+address.zip_code+`</div>`);
        mywindow.document.write('<div> شماره تماس : '+customer.mobile+'</div>');
        mywindow.document.write('<div> '+customer.name+'</div>');
        if (printDesc === true && notes.description){
            mywindow.document.write('<div>توضیحات گیرنده: '+notes.description+' </div>');
        }

        mywindow.document.write('</div>');
        mywindow.document.write('</div>');

        mywindow.document.write('</div>');
        mywindow.document.write('</body></html>');

        mywindow.print();
        mywindow.close();
    })
}

function printAllAccepted(){

    $.ajax({
        url: url+'/print-all',
        data: {
        },
        type : 'GET',
        success: function(success){

            var printDesc = false;
            Swal.fire({
                title: 'توضیحات مشتری چاپ شود؟',
                showDenyButton: true,
                showCancelButton: false,
                confirmButtonText: 'بله',
                denyButtonText: 'خیر',
                customClass: {
                    actions: 'my-actions',
                    cancelButton: 'order-1 right-gap',
                    confirmButton: 'order-2',
                    denyButton: 'order-3',
                },
            }).then((result) => {
                if (result.isConfirmed) {
                    printDesc = true;
                } else if (result.isDenied) {
                }

                var myFont = new FontFace('iranSansMedium', fontUrl);

                var mywindow = window.open('', 'my div', 'height=800,width=600');
                mywindow.document.fonts.add(myFont);
                mywindow.document.write('<html lang="fa"><head>');
                mywindow.document.write(`<style type="text/css" media="print">

                    @page {
                            size: auto;   /* auto is the initial value */
                            margin: 0;  /* this affects the margin in the printer settings */
                        }

                    body{
                        color: black;
                        font-family: iranSansMedium, Arial, sans-serif;
                        box-sizing: border-box;
                    }

                    .header{
                        font-size: 25px;
                    }
                    .right{
                        direction: rtl;
                        text-align: right;
                        float: right;
                    }
                    .main{
                        margin: 20px 20px;
                        font-family: iranSansMedium, Arial, sans-serif;
                        display: flex;
                        width: 100%;
                    }
                    .addressInfo{
                        margin-right: 35px;
                        margin-left: 10px;
                        line-height: 2rem;
                        font-size: 20px;
                        word-wrap: break-word;
                        height: auto;
                    }
                </style>`);
                mywindow.document.write('</head><body >');
                success.data.forEach(order => {
                    mywindow.document.write('<div class="main right">');

                    mywindow.document.write('<div style="width: 50%">');
                    mywindow.document.write('<div><b class="header">نشانی فرستنده :</b></div><br>');
                    mywindow.document.write('<div class="addressInfo">');
                    mywindow.document.write('<div>سنندج - بلوار مرزبان - شهرک بعثت</div>');
                    mywindow.document.write('<div>فروشگاه لوازم جانبی بانه‌سرا</div>');
                    mywindow.document.write('<div> شماره تماس : 09939631742</div>');
                    mywindow.document.write('</div>');
                    mywindow.document.write('</div>');

                    mywindow.document.write('<div style="width: 50%">');
                    mywindow.document.write('<div><b class="header">نشانی گیرنده :</b></div><br>');
                    mywindow.document.write('<div class="addressInfo">');
                    mywindow.document.write(`<div>استان `+order.address.city.province.title+`- `+order.address.city.title+` - `+order.address.detail+`</div>`);
                    mywindow.document.write(`<div>کد پستی: `+order.address.zip_code+`</div>`);
                    mywindow.document.write('<div> شماره تماس : '+order.customer.mobile+'</div>');
                    mywindow.document.write('<div> '+order.customer.name+'</div>');
                    if (printDesc === true && order.notes.description){
                        mywindow.document.write('<div>توضیحات گیرنده: '+order.notes.description+' </div>');
                    }
                    mywindow.document.write('</div>');
                    mywindow.document.write('</div>');

                    mywindow.document.write('</div>');
                });
                mywindow.document.write('</body></html>');

                mywindow.print();
                mywindow.close();
            })

        },
        error: function(result){
        }
    });


}
