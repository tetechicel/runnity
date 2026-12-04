<div
    id="editCommunityModal-{{ $community->id }}"
    class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-sm"
    role="dialog"
    aria-modal="true"
    aria-labelledby="editCommunityModal-title-{{ $community->id }}"
>
    <form
        action="{{ route('admin.communities.update', $community->id) }}"
        method="POST"
        enctype="multipart/form-data"
        class="flex max-h-[92vh] w-full max-w-[448px] flex-col rounded-[32px] bg-white shadow-[0_25px_50px_-12px_rgba(0,0,0,0.35)]"
    >
        @csrf
        @method('PUT')

        <div class="flex items-center justify-between px-7 pb-3 pt-7">
            <h2
                id="editCommunityModal-title-{{ $community->id }}"
                class="font-display text-xl font-bold tracking-[-0.02em]"
            >
                Edit community
            </h2>

            <button
                type="button"
                onclick="closeModal('editCommunityModal-{{ $community->id }}')"
                aria-label="Close"
                class="grid size-9 place-items-center rounded-full text-ink/60 transition hover:bg-paper hover:text-ink"
            >
                <svg class="size-4"><use href="#i-x" /></svg>
            </button>
        </div>

        <div class="space-y-5 overflow-y-auto px-7 pb-2 pt-3">

            <!-- COMMUNITY NAME -->
            <div>
                <label for="edit-name-{{ $community->id }}" class="lbl mb-2">
                    Community name
                </label>
                <input
                    id="edit-name-{{ $community->id }}"
                    name="name"
                    type="text"
                    class="field"
                    value="{{ $community->name }}"
                    required
                />
            </div>

            <!-- CITY -->
            <div>
                <label for="edit-city-{{ $community->id }}" class="lbl mb-2">
                    City
                </label>
                <select
                    id="edit-city-{{ $community->id }}"
                    name="city_id"
                    class="field"
                    required
                >
                    @foreach ($cities as $city)
                        <option
                            value="{{ $city->id }}"
                            @selected($community->city_id == $city->id)
                        >
                            {{ $city->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- CATEGORY -->
            <div>
                <label for="edit-category-{{ $community->id }}" class="lbl mb-2">
                    Category
                </label>
                <input
                    id="edit-category-{{ $community->id }}"
                    name="category"
                    type="text"
                    class="field"
                    value="{{ $community->category }}"
                    required
                />
            </div>

            <!-- LOCATION -->
            <div>
                <label for="edit-location-{{ $community->id }}" class="lbl mb-2">
                    Meeting location
                </label>
                <input
                    id="edit-location-{{ $community->id }}"
                    name="location"
                    type="text"
                    class="field"
                    value="{{ $community->location }}"
                    required
                />
            </div>

            <!-- MEMBERS -->
            <div>
                <label for="edit-members-{{ $community->id }}" class="lbl mb-2">
                    Members
                </label>
                <input
                    id="edit-members-{{ $community->id }}"
                    name="members"
                    type="number"
                    class="field"
                    min="0"
                    value="{{ $community->members }}"
                    required
                />
            </div>

            <!-- SHORT DESCRIPTION -->
            <div>
                <label for="edit-short-{{ $community->id }}" class="lbl mb-2">
                    Short description
                </label>
                <textarea
                    id="edit-short-{{ $community->id }}"
                    name="short_description"
                    rows="3"
                    class="field"
                >{{ $community->short_description }}</textarea>
            </div>

            <!-- FULL DESCRIPTION -->
            <div>
                <label for="edit-full-{{ $community->id }}" class="lbl mb-2">
                    Full description
                </label>
                <textarea
                    id="edit-full-{{ $community->id }}"
                    name="description"
                    rows="3"
                    class="field"
                    required
                >{{ $community->description }}</textarea>
            </div>

           <!-- WHATSAPP URL -->
            <div>
                <div class="mb-2">
                    <label for="edit-whatsapp-{{ $community->id }}" class="lbl mb-0">
                        WhatsApp Group URL
                    </label>
                </div>

                <input
                    id="edit-whatsapp-{{ $community->id }}"
                    name="whatsapp_url"
                    type="url"
                    placeholder="https://chat.whatsapp.com/..."
                    class="field"
                    value="{{ $community->whatsapp_url }}"
                />

                <p class="err hidden" role="alert"></p>
            </div>

            <!-- INSTAGRAM URL -->
            <div>
                <div class="mb-2">
                    <label for="edit-instagram-{{ $community->id }}" class="lbl mb-0">
                        Instagram URL
                    </label>
                </div>

                <input
                    id="edit-instagram-{{ $community->id }}"
                    name="instagram_url"
                    type="url"
                    placeholder="https://instagram.com/..."
                    class="field"
                    value="{{ $community->instagram_url }}"
                />

                <p class="err hidden" role="alert"></p>
            </div>

            <!-- SCHEDULE -->
            <div>
                <label class="lbl mb-2 block">
                    Schedule
                </label>

                <div class="grid grid-cols-2 gap-3">

                    <!-- DAY -->
                    <select
                        id="edit-schedule-day-{{ $community->id }}"
                        class="field"
                    >
                        <option value="">Select Day</option>
                        <option value="Monday">Monday</option>
                        <option value="Tuesday">Tuesday</option>
                        <option value="Wednesday">Wednesday</option>
                        <option value="Thursday">Thursday</option>
                        <option value="Friday">Friday</option>
                        <option value="Saturday">Saturday</option>
                        <option value="Sunday">Sunday</option>
                    </select>

                    <!-- TIME -->
                    <select
                        id="edit-schedule-time-{{ $community->id }}"
                        class="field"
                    >
                        <option value="">Select Time</option>

                        @foreach (['05:00', '05:30', '06:00', '06:30', '07:00', '07:30', '08:00', '08:30', '09:00', '09:30', '10:00', '10:30', '11:00', '11:30', '12:00', '12:30', '13:00', '13:30', '14:00', '14:30', '15:00', '15:30', '16:00', '16:30', '17:00', '17:30', '18:00', '18:30', '19:00', '19:30', '20:00'] as $time)
                            <option value="{{ $time }}">{{ $time }}</option>
                        @endforeach
                    </select>

                </div>

                <!-- ADD SCHEDULE BUTTON -->
                <button
                    type="button"
                    onclick="addEditSchedule({{ $community->id }})"
                    class="mt-3 text-sm font-semibold text-brand"
                >
                    + Add Schedule
                </button>

                <!-- SCHEDULE LIST -->
                <div
                    id="edit-schedule-list-{{ $community->id }}"
                    class="mt-3 space-y-2"
                >

                    @foreach ($community->schedules as $index => $schedule)
                        <div
                            id="edit-schedule-row-{{ $community->id }}-{{ $index }}"
                            class="flex items-center justify-between rounded-xl border border-line p-3"
                        >
                            <span class="text-sm font-medium">
                                {{ $schedule->day }} - {{ \Carbon\Carbon::parse($schedule->time)->format('H:i') }}
                            </span>

                            <button
                                type="button"
                                onclick="removeEditSchedule('{{ $community->id }}', '{{ $index }}')"
                                class="text-sm font-medium text-red-500"
                            >
                                Remove
                            </button>
                        </div>

                        <input
                            type="hidden"
                            name="schedules[]"
                            value="{{ json_encode(['day' => $schedule->day, 'time' => substr($schedule->time, 0, 5)]) }}"
                            id="edit-schedule-input-{{ $community->id }}-{{ $index }}"
                        />
                    @endforeach

                </div>
            </div>

            <!-- COMMUNITY IMAGE -->
            <div>
                <label for="edit-image-{{ $community->id }}" class="lbl mb-2">
                    Community image
                </label>

                @if ($community->image)
                    <img
                        src="{{ asset('storage/' . $community->image) }}"
                        alt="{{ $community->name }}"
                        class="mb-3 h-24 w-32 rounded-xl object-cover"
                    />
                @endif

                <input
                    id="edit-image-{{ $community->id }}"
                    name="image"
                    type="file"
                    accept="image/*"
                    class="field"
                />
            </div>

        </div>

        <!-- SAVE BUTTON -->
        <div class="px-7 pb-7 pt-5">
            <button type="submit" class="btn-primary h-12 w-full">
                Save Community
            </button>
        </div>

    </form>
</div>


<!-- EDIT SCHEDULE JAVASCRIPT -->
<script>
    function addEditSchedule(communityId) {
        const daySelect = document.getElementById(`edit-schedule-day-${communityId}`);
        const timeSelect = document.getElementById(`edit-schedule-time-${communityId}`);

        const day = daySelect.value;
        const time = timeSelect.value;

        if (!day || !time) {
            alert('Please select day and time first.');
            return;
        }

        const list = document.getElementById(`edit-schedule-list-${communityId}`);

        const id = Date.now() + Math.floor(Math.random() * 1000);

        // Create schedule row
        const row = document.createElement('div');
        row.id = `edit-schedule-row-${communityId}-${id}`;
        row.className = 'flex items-center justify-between rounded-xl border border-line p-3';

        const label = document.createElement('span');
        label.className = 'text-sm font-medium';
        label.textContent = `${day} - ${time}`;

        const removeButton = document.createElement('button');
        removeButton.type = 'button';
        removeButton.className = 'text-sm font-medium text-red-500';
        removeButton.textContent = 'Remove';
        removeButton.onclick = function () {
            removeEditSchedule(communityId, id);
        };

        row.appendChild(label);
        row.appendChild(removeButton);

        list.appendChild(row);

        // Create hidden input
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'schedules[]';
        input.value = JSON.stringify({
            day: day,
            time: time
        });
        input.id = `edit-schedule-input-${communityId}-${id}`;

        list.appendChild(input);

        // Reset dropdown
        daySelect.value = '';
        timeSelect.value = '';
    }

    function removeEditSchedule(communityId, id) {
        const row = document.getElementById(`edit-schedule-row-${communityId}-${id}`);
        const input = document.getElementById(`edit-schedule-input-${communityId}-${id}`);

        if (row) row.remove();
        if (input) input.remove();
    }
</script>