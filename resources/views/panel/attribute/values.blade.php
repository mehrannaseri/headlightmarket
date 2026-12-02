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
                    <span class="title">{{$attribute->name}}</span>
                    <form action="{{URL::asset('panel/values/save/'.$attribute->id)}}" method="post" enctype="multipart/form-data">
                        {{csrf_field()}}
                        <div class="twothirds">
                            title:<br/>
                            <input type="text" name="title"/><br/><br/>
                        </div>
                        <div>
                            <input type="submit" name="submit" value="Save" />
                        </div>
                    </form>
                    <div class="table-responsive">
                        <table summary="This table shows how to create responsive tables using Bootstrap's default functionality" class="table table-bordered table-hover">
                            <caption class="text-center"></caption>
                            <thead>
                            <tr>
                                <th>Title</th>
                                <th></th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($attribute->values as $item)
                                <tr>
                                    <td>{{$item->value}}</td></tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div><!--end of .table-responsive-->
                    <div class="pagination">

                    </div>

                </div>
            </div>
        </div>
    </section>

</main>
@include('panel.part.footer')
</body>
</html>
