<div class="form-group">
    <label for="name" class="form-label">Title</label>
    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $discussion->name) }}" required>
</div>

<div class="form-group mt-3">
    <label class="form-label" for="description">Description</label>
    <textarea class="form-control" id="discussioneditdtl" name="description" rows="4" required>{{ old('description', $discussion->description) }}</textarea>
</div>