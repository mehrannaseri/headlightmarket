/*
 * Shipping labels printed from the orders pages. The page defines `fontUrl`, `url` (for the bulk
 * print) and `printSender` ({name, address, phone}: the address managed in panel/support/contact).
 */

// customer data goes into the print window as text, never as markup
function escapeHtml(value){
    return String(value === null || value === undefined ? '' : value)
        .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
}

function askPrintDescription(){
    return Swal.fire({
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
    }).then(function(result){ return result.isConfirmed; });
}

function openLabelWindow(){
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
    return mywindow;
}

function labelHtml(address, customer, notes, printDesc){
    var sender = window.printSender || {};
    customer = customer || {};
    notes = notes || {};

    var html = '<div class="main right">';

    html += '<div style="width: 50%">';
    html += '<div><b class="header">نشانی فرستنده :</b></div><br>';
    html += '<div class="addressInfo">';
    if (sender.address)
        html += '<div>' + escapeHtml(sender.address) + '</div>';
    html += '<div>' + escapeHtml(sender.name) + '</div>';
    if (sender.phone)
        html += '<div> شماره تماس : ' + escapeHtml(sender.phone) + '</div>';
    html += '</div>';
    html += '</div>';

    html += '<div style="width: 50%; height: auto">';
    html += '<div><b class="header">نشانی گیرنده :</b></div><br>';
    html += '<div class="addressInfo">';
    html += '<div>استان ' + escapeHtml(address.city.province.title) + '- ' + escapeHtml(address.city.title) + ' - ' + escapeHtml(address.detail) + '</div>';
    html += '<div>کد پستی: ' + escapeHtml(address.zip_code) + '</div>';
    html += '<div> شماره تماس : ' + escapeHtml(customer.mobile) + '</div>';
    html += '<div> ' + escapeHtml(customer.name) + '</div>';
    if (printDesc === true && notes.description)
        html += '<div>توضیحات گیرنده: ' + escapeHtml(notes.description) + ' </div>';
    html += '</div>';
    html += '</div>';

    return html + '</div>';
}

function printLabels(window_){
    window_.document.write('</body></html>');
    window_.print();
    window_.close();
}

function printAddress(address, customer, notes){
    askPrintDescription().then(function(printDesc){
        var mywindow = openLabelWindow();
        mywindow.document.write(labelHtml(address, customer, notes, printDesc));
        printLabels(mywindow);
    });
}

function printAllAccepted(){

    $.ajax({
        url: url+'/print-all',
        data: {
        },
        type : 'GET',
        success: function(success){
            askPrintDescription().then(function(printDesc){
                var mywindow = openLabelWindow();
                success.data.forEach(function(order){
                    mywindow.document.write(labelHtml(order.address, order.customer, order.notes, printDesc));
                });
                printLabels(mywindow);
            });
        },
        error: function(result){
        }
    });
}
