@extends('panel.part.master')

@section('css')
@stop

@section('content')
    <section class="content">
        <div class="row">
        <div class="col-md-12">
            <div class="box">
                <form action="{{asset('panel/schema/save')}}" role="form" method="post" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <input type="hidden" value="{{get_class($model)}}" name="model_type">
                    <input type="hidden" value="{{$model->id}}" name="model_id">
                    <div class="box-body" id="area">
                        <?php
                        $counter = 0;
                        ?>
                        @if(sizeof($schema) > 0)

                            @foreach($schema as $schem)
                            <div class="form-group">
                                <label for="exampleInputEmail1">سوال</label>
                                <input type="text" name="question[]" value="{{$schem['name']}}" class="form-control" id="exampleInputEmail1" placeholder="">

                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">جواب</label>
                                <textarea name="answer[]" id="mytextarea{{$counter}}" style="">{{$schem['acceptedAnswer']['text']}}</textarea>
                            </div>
                                <?php
                                $counter++;
                                ?>

                            @endforeach
                        @else
                            <div class="form-group">
                                <label for="exampleInputEmail1">سوال</label>
                                <input type="text" name="question[]" class="form-control" id="exampleInputEmail1" placeholder="">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">جواب</label>
                                <textarea name="answer[]" id="mytextarea0" style="width: 100%; height: 40px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;"></textarea>
                            </div>
                        @endif
                    </div>
                    <!-- /.box-body -->

                    <div class="box-footer">
                        <button type="button" onclick="add_section()" class="btn btn-default">افزودن سوال جدید</button>
                        <a href="" onclick="add_section()" class="btn btn-danger">حذف FAQ</a>
                        <button type="submit" class="btn btn-primary">ارسال</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </section>
@stop
<!-- ./wrapper -->
@section('js')
    <script src="{{asset('bower_components/tinymce/tinymce.min.js')}}"></script>
<script>
    @for($i = 0; $i < $counter; $i++)
    editor('{{$i}}');
    @endfor
    editor('0');
    function editor(id){
        tinymce.init({
            selector: 'textarea#mytextarea'+id,
            plugins : 'advlist autolink link lists preview table code pagebreak',
            menubar: false,
            language: 'fa',
            height: 75,
            relative_urls: false,
            toolbar: 'heading | undo redo | preview code | fontsizeselect bullist numlist | alignleft aligncenter alignright alignjustify | bold italic | pagebreak link',
        });
    }
    var counter = parseInt('{{$counter}}');

    function add_section(){
        counter++;
        $("#area").append('<div class="form-group">\n' +
'                            <label for="exampleInputEmail1">سوال</label>\n' +
'                            <input type="text" name="question[]" class="form-control" id="exampleInputEmail1" placeholder="">\n' +
'                        </div>\n' +
'                        <div class="form-group">\n' +
'                            <label for="exampleInputEmail1">جواب</label>\n' +
'                            <textarea name="answer[]" id="mytextarea'+counter+'" style="width: 100%; height: 40px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;"></textarea>\n' +
'                        </div>');
        editor(counter);

    }
</script>
@stop
