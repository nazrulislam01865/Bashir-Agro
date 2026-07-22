@props(['name'=>'is_active','label'=>'Active','checked'=>true, 'description'=>null])
<label class="toggle-control">
    <input type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $checked))>
    <span class="toggle-track"><span></span></span>
    <span class="toggle-copy"><b>{{ $label }}</b>@if($description)<small>{{ $description }}</small>@endif</span>
</label>
