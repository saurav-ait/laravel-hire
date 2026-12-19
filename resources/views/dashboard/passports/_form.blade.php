<form method="POST" action="{{ $formAction }}" class="db-passport-form" enctype="multipart/form-data">
  @csrf
  @if ($isEdit)
    @method('PUT')
  @endif

  <fieldset class="db-passport-fieldset">
    <legend>Personal information</legend>
    <div class="db-passport-grid">
      <label>
        <span>Family name</span>
        <input name="familyname" value="{{ old('familyname', $passport?->familyname) }}" required maxlength="255">
      </label>
      <label>
        <span>Given name</span>
        <input name="givenname" value="{{ old('givenname', $passport?->givenname) }}" required maxlength="255">
      </label>
      <label>
        <span>Father's name</span>
        <input name="father_name" value="{{ old('father_name', $passport?->father_name) }}" required maxlength="255">
      </label>
      <label>
        <span>Mother's name</span>
        <input name="mother_name" value="{{ old('mother_name', $passport?->mother_name) }}" required maxlength="255">
      </label>
      <label>
        <span>Date of birth</span>
        <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $passport?->date_of_birth?->format('Y-m-d')) }}" required>
      </label>
      <label>
        <span>Place of birth</span>
        <input name="place_of_birth" value="{{ old('place_of_birth', $passport?->place_of_birth) }}" required maxlength="255">
      </label>
      <label>
        <span>Gender</span>
        <select name="gender" required>
          <option value="">Select gender</option>
          @foreach (\App\Models\Passport::GENDERS as $gender)
            <option value="{{ $gender }}" @selected(old('gender', $passport?->gender) === $gender)>{{ $gender }}</option>
          @endforeach
        </select>
      </label>
      <label>
        <span>Nationality</span>
        <input name="nationality" value="{{ old('nationality', $passport?->nationality) }}" required maxlength="255">
      </label>
      <label>
        <span>Marital status</span>
        <select name="marital_status" id="passportMaritalStatus" required>
          @foreach (\App\Models\Passport::MARITAL_STATUSES as $maritalStatus)
            <option value="{{ $maritalStatus }}" @selected(old('marital_status', $passport?->marital_status ?? 'Single') === $maritalStatus)>{{ $maritalStatus }}</option>
          @endforeach
        </select>
      </label>
      <label>
        <span>Spouse name</span>
        <input name="spouse_name" id="passportSpouseName" value="{{ old('spouse_name', $passport?->spouse_name) }}" maxlength="255">
      </label>
      <label>
        <span>Occupation</span>
        <input name="occupation" value="{{ old('occupation', $passport?->occupation) }}" maxlength="255">
      </label>
    </div>
  </fieldset>

  <fieldset class="db-passport-fieldset">
    <legend>Passport details</legend>
    <div class="db-passport-grid">
      <label>
        <span>Passport number</span>
        <input name="passport_number" value="{{ old('passport_number', $passport?->passport_number) }}" required maxlength="255" autocomplete="off">
      </label>
      <label>
        <span>Place of issue</span>
        <input name="place_of_issue" value="{{ old('place_of_issue', $passport?->place_of_issue) }}" required maxlength="255">
      </label>
      <label>
        <span>Issue date</span>
        <input type="date" name="issue_date" value="{{ old('issue_date', $passport?->issue_date?->format('Y-m-d')) }}" required>
      </label>
      <label>
        <span>Expiry date</span>
        <input type="date" name="expiry_date" value="{{ old('expiry_date', $passport?->expiry_date?->format('Y-m-d')) }}" required>
      </label>
      <label>
        <span>Interested country</span>
        <select name="country_id">
          <option value="">No country selected</option>
          @foreach ($countries as $country)
            <option value="{{ $country->id }}" @selected((string) old('country_id', $passport?->country_id) === (string) $country->id)>{{ $country->name }}</option>
          @endforeach
        </select>
      </label>
      <div class="db-passport-job-types">
        <span class="db-passport-label">Interested job types</span>
        @php($selectedJobTypes = old('job_types', $passport ? $passport->interestedJobTypes->pluck('job_type')->all() : []))
        <div class="db-passport-job-types__options">
          @foreach ($jobTypes as $jobType)
            <label>
              <input type="checkbox" name="job_types[]" value="{{ $jobType }}" @checked(is_array($selectedJobTypes) && in_array($jobType, $selectedJobTypes, true))>
              <span>{{ $jobType }}</span>
            </label>
          @endforeach
        </div>
      </div>
    </div>
  </fieldset>

  <fieldset class="db-passport-fieldset">
    <legend>Contact information</legend>
    <div class="db-passport-grid">
      <label class="db-passport-grid__wide">
        <span>Address</span>
        <input name="address" value="{{ old('address', $passport?->address) }}" maxlength="255">
      </label>
      <label>
        <span>Phone number</span>
        <input type="tel" name="phone" value="{{ old('phone', $passport?->phone) }}" maxlength="30">
      </label>
      <label>
        <span>Email</span>
        <input type="email" name="email" value="{{ old('email', $passport?->email) }}" maxlength="255">
      </label>
    </div>
  </fieldset>

  <fieldset class="db-passport-fieldset">
    <legend>Public candidate listing</legend>
    <label class="db-passport-public-option">
      <input type="checkbox" name="is_public" value="1" @checked(old('is_public', $passport?->is_public ?? false))>
      <span>Show this candidate in the public Candidate Listing</span>
    </label>
    <p class="db-passport-help">
      Only the candidate's name, occupation, nationality, interested country, and selected job types will be displayed publicly.
      Passport and contact details remain private.
    </p>
  </fieldset>

  <fieldset class="db-passport-fieldset">
    <legend>Passport files</legend>
    <p class="db-passport-help">Upload PDF, JPG, PNG, DOC, or DOCX files (up to 10 MB each). Files are stored privately.</p>
    <label class="db-passport-profile-photo">
      <span>First upload: candidate profile picture</span>
      <input type="file" name="profile_photo" accept="image/*">
      <small>Choose an image up to 5 MB. It is shown only when the candidate profile is public.</small>
    </label>
    @php($documentRows = old('documents', [[]]))
    <div class="db-passport-media-list" id="passportDocuments">
      @foreach ($documentRows as $index => $documentRow)
        <div class="db-passport-media-row">
          <label>
            <span>File type</span>
            <input name="documents[{{ $index }}][file_type]" value="{{ $documentRow['file_type'] ?? '' }}" maxlength="100" placeholder="e.g. Passport scan">
          </label>
          <label>
            <span>File</span>
            <input type="file" name="documents[{{ $index }}][file]" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
          </label>
          <button type="button" class="db-btn db-btn--ghost db-passport-remove-row">Remove</button>
        </div>
      @endforeach
    </div>
    <button type="button" class="db-btn db-btn--ghost" id="addPassportDocument">Add another file</button>
    <template id="passportDocumentTemplate">
      <div class="db-passport-media-row">
        <label>
          <span>File type</span>
          <input name="documents[__INDEX__][file_type]" maxlength="100" placeholder="e.g. Passport scan">
        </label>
        <label>
          <span>File</span>
          <input type="file" name="documents[__INDEX__][file]" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
        </label>
        <button type="button" class="db-btn db-btn--ghost db-passport-remove-row">Remove</button>
      </div>
    </template>
  </fieldset>

  <fieldset class="db-passport-fieldset">
    <legend>Video links</legend>
    <div class="db-passport-media-list" id="passportVideoLinks">
      @php($videoLinkRows = old('video_links', $passport ? $passport->videoLinks->pluck('url')->all() : ['']))
      @foreach ($videoLinkRows as $videoLink)
        <div class="db-passport-media-row db-passport-media-row--video">
          <label>
            <span>Video URL</span>
            <input type="url" name="video_links[]" value="{{ $videoLink }}" maxlength="2048" placeholder="https://...">
          </label>
          <button type="button" class="db-btn db-btn--ghost db-passport-remove-row">Remove</button>
        </div>
      @endforeach
    </div>
    <button type="button" class="db-btn db-btn--ghost" id="addPassportVideoLink">Add video link</button>
    <template id="passportVideoLinkTemplate">
      <div class="db-passport-media-row db-passport-media-row--video">
        <label>
          <span>Video URL</span>
          <input type="url" name="video_links[]" maxlength="2048" placeholder="https://...">
        </label>
        <button type="button" class="db-btn db-btn--ghost db-passport-remove-row">Remove</button>
      </div>
    </template>
  </fieldset>

  <div class="db-passport-form__actions">
    <a href="{{ route('admin.passports.index') }}" class="db-btn db-btn--ghost">Cancel</a>
    <button type="submit" class="db-btn">{{ $isEdit ? 'Save changes' : 'Create passport' }}</button>
  </div>
</form>

<script>
  (() => {
    const maritalStatus = document.getElementById('passportMaritalStatus');
    const spouseName = document.getElementById('passportSpouseName');

    const updateSpouseField = () => {
      const single = maritalStatus.value === 'Single';
      spouseName.disabled = single;
      spouseName.required = !single;
      if (single) spouseName.value = '';
    };

    maritalStatus.addEventListener('change', updateSpouseField);
    updateSpouseField();

    const addRow = (containerId, templateId) => {
      const container = document.getElementById(containerId);
      const template = document.getElementById(templateId);
      let documentIndex = container.querySelectorAll('.db-passport-media-row').length;

      container.addEventListener('click', (event) => {
        if (event.target.closest('.db-passport-remove-row')) {
          event.target.closest('.db-passport-media-row').remove();
        }
      });

      return () => {
        container.insertAdjacentHTML('beforeend', template.innerHTML.replace(/__INDEX__/g, String(documentIndex++)));
      };
    };

    document.getElementById('addPassportDocument').addEventListener('click', addRow('passportDocuments', 'passportDocumentTemplate'));
    document.getElementById('addPassportVideoLink').addEventListener('click', addRow('passportVideoLinks', 'passportVideoLinkTemplate'));
  })();
</script>
