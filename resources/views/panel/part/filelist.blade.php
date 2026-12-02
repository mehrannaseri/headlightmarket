<div class="modal  fade" id="select_file">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"> انتخاب عکس (برای انتخاب روی عکس کلیک کنید)</h4>
            </div>
            <div class="modal-body" style="min-height: 500px; overflow: scroll">
                {!! \App\Libraries\FileManager::get($type, isset($id) ? $id : 0, isset($size) ? $size : []) !!}
            </div>
            <script>
                var type = '{{$type}}';
                var data = []; //for checkbox define here
                function addTo(elem, id){
                    if(type === 'radio'){
                        data = []; //for radio define here , for check
                    }
                    if(elem.checked === true){
                        data.push(id);
                    }
                    else{
                        var index = data.indexOf(id);
                        data.splice( index, 1 );
                    }
                    document.getElementById('images').value = data;
                }
            </script>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">خروج</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
