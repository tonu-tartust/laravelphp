<fieldset class="fieldset">
    <label for="title" class="fieldset-legend">Pealkiri</label>
    <input type="text" id="title" name="title" value="{{ old('title', $post->title ?? '') }}"
        class="input w-full @error('title') input-error @enderror" />
    @error('title')
        <p class="text-error">{{ $message }}</p>
    @enderror
</fieldset>

<fieldset class="fieldset">
    <label for="body" class="fieldset-legend">Sisu</label>
    <textarea id="body" name="body" rows="10"
        class="textarea w-full @error('body') textarea-error @enderror">{{ old('body', $post->body ?? '') }}</textarea>
    @error('body')
        <p class="text-error">{{ $message }}</p>
    @enderror
</fieldset>
