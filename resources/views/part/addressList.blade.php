@foreach($addresses as $address)
<div class="col-xs-12 padding_x_0">
    <label>{{$address->name}}</label>
    <label class="control control--radio text-black">
        {{"{$address->city->title} - {$address->detail} -کد پستی: {$address->zip_code}" }}
        <input type="radio" name="address" value="{{$address->id}}"/>
        <div class="control__indicator"></div>
    </label>
</div>
@endforeach
