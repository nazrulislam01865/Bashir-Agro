@props([
    'name' => 'image',
    'label' => 'Image',
    'current' => null,
    'required' => false,
    'help' => 'JPG, PNG or WebP. Maximum 5 MB.',
    'full' => true,
    'maxKb' => 5120,
    'accept' => 'image/png,image/jpeg,image/webp',
    'allowedTypes' => 'image/jpeg,image/png,image/webp',
    'allowedExtensions' => 'jpg,jpeg,png,webp',
    'typeMessage' => 'Please select a JPG, JPEG, PNG or WebP image.',
    'ratioWidth' => null,
    'ratioHeight' => null,
    'orientation' => null,
    'ratioMessage' => 'The selected image has the wrong aspect ratio.',
])
<div class="field {{ $full ? 'full' : '' }} image-field {{ $errors->has($name) ? 'has-error' : '' }}" data-image-field>
    <label for="{{ $name }}"><span>{{ $label }}</span>@if($required)<em>Required</em>@endif</label>
    <label class="image-dropzone" for="{{ $name }}">
        <input
            id="{{ $name }}"
            name="{{ $name }}"
            type="file"
            accept="{{ $accept }}"
            @if($required) required @endif
            data-image-input
            data-max-kb="{{ $maxKb }}"
            data-allowed-types="{{ $allowedTypes }}"
            data-allowed-extensions="{{ $allowedExtensions }}"
            data-type-message="{{ $typeMessage }}"
            data-ratio-width="{{ $ratioWidth }}"
            data-ratio-height="{{ $ratioHeight }}"
            data-orientation="{{ $orientation }}"
            data-ratio-message="{{ $ratioMessage }}"
        >
        <span class="image-dropzone-icon"><x-admin.icon name="image" :size="26" /></span>
        <span class="image-dropzone-copy"><strong>Choose an image</strong><small>or drag and drop it here</small></span>
        <span class="image-file-name" data-image-file-name>No new file selected</span>
    </label>
    @error($name)<span class="field-error">{{ $message }}</span>@else<span class="help">{{ $help }}</span>@enderror
    <div class="image-preview-wrap {{ $current ? 'has-image' : '' }}" data-image-preview-wrap>
        <img class="image-preview" src="{{ $current ?: '' }}" alt="{{ $current ? 'Current image' : 'Selected image preview' }}" data-image-preview @if(!$current) hidden @endif>
        <div class="image-preview-meta"><strong>{{ $current ? 'Current image' : 'Image preview' }}</strong><span data-image-preview-note>{{ $current ? 'Uploading a new image will replace this one.' : 'Your selected image will appear here.' }}</span></div>
    </div>
</div>
