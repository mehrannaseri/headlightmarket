<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html lang="en">
@include('panel.part.head')
<body>

@include('panel.part.header')
@include('panel.part.aside')

<main role="main">

    <section class="panel important">
        <div class="container">
            <div class="row">
                @include('panel.part.message')
                <div class="col-xs-12">
                    <span class="title">{{$product->name}}</span>
                    <form action="{{URL::asset('panel/products/price')}}" method="post" enctype="multipart/form-data">
                        {{csrf_field()}}
                        <input type="hidden" name="product" value="{{$product->id}}" >
                        <div class="twothirds">
                            price:<br/>
                            <input type="text" value="{{old('price')}}" name="price"/><br/><br/>
                        </div>
                        <div class="twothirds">
                            discount ( % ):<br/>
                            <input type="text" value="{{old('discount')}}" name="discount"/><br/><br/>
                        </div>
                        <div class="twothirds">
                            discount expire at (yyyy-mm-dd):<br/>
                            <input type="text" value="{{old('expire_at')}}" name="expire_at"/><br/><br/>
                        </div>
                        <div>
                            <input type="submit" name="submit" value="Save" />
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </section>

</main>
@include('panel.part.footer')
</body>
</html>
