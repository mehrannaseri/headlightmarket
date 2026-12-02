function subscribe_newsletter(e){var t=$("#txtemail").val(),s="email="+t;return""!=t?/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/.test(t)?($.ajaxSetup({headers:{"X-CSRF-TOKEN":$('meta[name="csrf-token"]').attr("content")}}),$.ajax({url:e+"/subscribe",type:"post",data:s,dataType:"json",success:function(e){$(".show-error").remove(),200==e.status?($(".send-mail").after('<span class="show-error" style="color: #04bf23;margin-left: 10px"> '+e.message+"</span>"),setTimeout(function(){var e=$(".popup-close");e.parent().css("display","none"),e.parents().find(".so_newletter_custom_popup_bg").removeClass("popup_bg")},3e3)):$(".send-mail").after('<span class="show-error" style="color: red;margin-left: 10px"> '+e.message+"</span>"),document.getElementById("signup").reset()}}),!1):($(".show-error").remove(),$(".send-mail").after('<span class="show-error" style="color: red;margin-left: 10px"> آدرس ایمیل نامعتبر است </span>'),!1):($(".send-mail").after('<span class="show-error" style="color: red;margin-left: 10px"> آدرس ایمیل را وارد کنید</span>'),setTimeout(function(){$(".show-error").remove()},1e3),$(t).focus(),!1)}
function openCity(e,t){var s,a,n;for(a=document.getElementsByClassName("tabcontent"),s=0;s<a.length;s++)a[s].style.display="none";for(n=document.getElementsByClassName("tablinks"),s=0;s<n.length;s++)n[s].className=n[s].className.replace(" active","");document.getElementById(t).style.display="block",e.currentTarget.className+=" active"}
$(document).ready(function(){$(".description .title").matchHeight(),$(".description .price").matchHeight(),$(".description .blog_title").matchHeight(),$(".category_card").matchHeight()}),
    $(document).on('click', function (event) {
        if ($(event.target).closest('.shopping_card').length === 0 && $(event.target).closest('.shopping_toggle').length === 0) {
            $('.shopping_toggle').slideUp();
            $('.shopping_toggle').slideUp();
        }
        if ($( window ).width() > 767) {
            if ($(event.target).closest('#show-megamenu').length === 0 && $(event.target).closest('#show-megamenu-mobile').length === 0 && $(event.target).closest('.megamenu-wrapper').length === 0) {
                $('.megamenu-wrapper').removeClass('so-megamenu-active');
            }
        }
        if ($(event.target).closest('.toggle_box').length === 0 && $(event.target).closest('.toggle_btn').length === 0) {
            $('.toggle_box').slideUp();
        }

    });
var videos = document.getElementsByTagName('video');
for(var v = 0; v < videos.length; v++ ){
    videos[v].removeAttribute('width');
    videos[v].removeAttribute('height');
    videos[v].setAttribute('class', 'video_responsive');
}
function toggle(className) {
    $(".toggle_box").not("."+className).slideUp();
    $("."+className).slideToggle();
}
function openMenuBox(className){
    if (className == 'search_box') {
        $('.phone_box').removeClass('open');
    }
    else if (className == 'phone_box'){
        $('.search_box').removeClass('open');
    }
    $('.megamenu-wrapper').removeClass('so-megamenu-active');
    $('.' + className).toggleClass('open','');
}
function scrollToMe(id){
    $([document.documentElement, document.body]).animate({
        scrollTop: $("#" + id).offset().top
    }, 600);

}
function show_side(sideId){
    $('#' + sideId).toggleClass('show');
}

function eventCollector(eventName, mobile){
    document.location.href = "tel:"+mobile;
}
