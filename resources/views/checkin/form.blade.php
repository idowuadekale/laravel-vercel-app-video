<form method="POST" action="{{ route('checkin.in', $program->checkin_token) }}" class="mt-5 space-y-4">
    @csrf
    <div class="hidden" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
    <div>
        <label for="ci_name" class="field-label">Full name <span class="text-cross-600">*</span></label>
        <input id="ci_name" name="name" type="text" value="{{ old('name') }}" required minlength="3" maxlength="120" autocomplete="name" class="field-input">
        @error('name')<p class="field-error">{{ $message }}</p>@enderror
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="ci_dept" class="field-label">Department <span class="font-normal text-brand-950/40">(optional)</span></label>
            <input id="ci_dept" name="department" type="text" value="{{ old('department') }}" maxlength="120" class="field-input">
        </div>
        <div>
            <label for="ci_level" class="field-label">Level <span class="font-normal text-brand-950/40">(optional)</span></label>
            <select id="ci_level" name="level" class="field-input">
                <option value="">Select</option>
                @foreach ($levels as $level)<option value="{{ $level }}" @selected(old('level') === $level)>{{ $level }}</option>@endforeach
            </select>
        </div>
    </div>
    <button type="submit" class="btn btn-gold w-full">Check in</button>
</form>
