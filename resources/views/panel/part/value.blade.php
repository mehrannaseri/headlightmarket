<p>{{$attribute->name}}</p>
<ul>
    @foreach($attribute->values as $val)
        <li>{{$val->value}} &nbsp;&nbsp;
            <a href="{{asset('panel/values/remove/'.$val->id)}}" class="text-danger"><i class="fa fa-remove"></i></a>
            <a href="#" onclick="edit_value('#value','{{$val}}', '{{asset('panel/values/update')}}')" class="text-success"><i class="fa fa-pencil"></i></a>

        </li>
    @endforeach
</ul>

