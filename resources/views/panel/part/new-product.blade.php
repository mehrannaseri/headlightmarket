@foreach($products as $item)
    <tr>
        <td>{{$item->id}}</td>
        <td> {{$item->name}}</td>
        <td> {{number_format($item->price)}}</td>
        <td><span class="label {{$item->available === 1 ? 'label-success' : 'label-danger'}}">
                                        {{$item->available ? 'موجود' : 'ناموجود'}}
                                    </span></td>
        <td nowrap>
            <a  style="font-size:20px" href="#" onclick="open_model('{{$item->id}}')" class="btn-sm btn-info"><i class="fa fa-edit"></i></a>
        </td>
    </tr>
@endforeach
