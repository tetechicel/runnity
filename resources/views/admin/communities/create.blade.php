<div
    id="addCommunityModal"
    class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-sm"
    role="dialog"
    aria-modal="true"
    aria-labelledby="community-modal-title"
>
    <form
        id="community-modal-form"
        action="{{ route('admin.communities.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="flex max-h-[92vh] w-full max-w-[448px] flex-col rounded-[32px] bg-white shadow-[0_25px_50px_-12px_rgba(0,0,0,0.35)]"
    >
        @csrf

        <!-- HEADER -->
        <div class="flex items-center justify-between px-7 pb-3 pt-7">
            <h2
                id="community-modal-title"
                class="font-display text-xl font-bold tracking-[-0.02em]"
            >
                Add community
            </h2>

            <button
                type="button"
                onclick="closeModal('addCommunityModal')"
                aria-label="Close"
                class="grid size-9 place-items-center rounded-full text-ink/60 transition hover:bg-paper hover:text-ink"
            >
                <svg class="size-4">
                    <use href="#i-x" />
                </svg>
            </button>
        </div>

        <!-- FORM INPUTS -->
        <div class="space-y-5 overflow-y-auto px-7 pb-2 pt-3">

            <!-- COMMUNITY NAME -->
            <div>
                <div class="mb-2">
                    <label for="c-name" class="lbl mb-0">
                        Community name
                    </label>
                </div>

                <input
                    id="c-name"
                    name="name"
                    type="text"
                    placeholder="Jakarta Running Club"
                    class="field"
                    maxlength="150"
                    required
                />

                <p class="err hidden" role="alert"></p>
            </div>

            <!-- CITY -->
            <div>
                <div class="mb-2">
                    <label for="c-city" class="lbl mb-0">
                        City
                    </label>
                </div>

                <select
                    id="c-city"
                    name="city_id"
                    class="field"
                    required
                >
                    <option value="">Select city</option>

                    @foreach ($cities as $city)
                        <option value="{{ $city->id }}">
                            {{ $city->name }}
                        </option>
                    @endforeach
                </select>

                <p class="err hidden" role="alert"></p>
            </div>

            <!-- CATEGORY -->
            <div>
                <div class="mb-2">
                    <label for="c-cat" class="lbl mb-0">
                        Category
                    </label>
                </div>

                <input
                    id="c-cat"
                    name="category"
                    type="text"
                    placeholder="Road Running"
                    class="field"
                    maxlength="100"
                    value="Road Running"
                    required
                />

                <p class="err hidden" role="alert"></p>
            </div>

            <!-- COMMUNITY IMAGE -->
            <div>
                <div class="mb-2">
                    <label for="c-image" class="lbl mb-0">
                        Community Image
                    </label>
                </div>

                <input
                    id="c-image"
                    name="image"
                    type="file"
                    accept="image/png, image/jpeg, image/webp"
                    class="field"
                />

                <p class="err hidden" role="alert"></p>
            </div>

            <!-- MEETING LOCATION -->
            <div>
                <div class="mb-2">
                    <label for="c-meet" class="lbl mb-0">
                        Meeting location
                    </label>
                </div>

                <input
                    id="c-meet"
                    name="location"
                    type="text"
                    placeholder="Gelora Bung Karno, Pintu 7"
                    class="field"
                    required
                />

                <p class="err hidden" role="alert"></p>
            </div>

            <!-- MEMBERS -->
            <div>
                <div class="mb-2">
                    <label for="c-members" class="lbl mb-0">
                        Members
                    </label>
                </div>

                <input
                    id="c-members"
                    name="members"
                    type="number"
                    placeholder="100"
                    class="field"
                    min="0"
                    value="100"
                    required
                />

                <p class="err hidden" role="alert"></p>
            </div>

            <!-- SHORT DESCRIPTION -->
            <div>
                <div class="mb-2">
                    <label for="c-short" class="lbl mb-0">
                        Short description
                    </label>
                </div>

                <textarea
                    id="c-short"
                    name="short_description"
                    rows="3"
                    placeholder="One or two sentences shown on the card."
                    class="field"
                    required
                ></textarea>

                <p class="err hidden" role="alert"></p>
            </div>

            <!-- FULL DESCRIPTION -->
            <div>
                <div class="mb-2">
                    <label for="c-full" class="lbl mb-0">
                        Full description
                    </label>
                </div>

                <textarea
                    id="c-full"
                    name="description"
                    rows="3"
                    placeholder="Tell runners what this community is about."
                    class="field"
                    required
                ></textarea>

                <p class="err hidden" role="alert"></p>
            </div>

            <!-- WHATSAPP URL -->
            <div>
                <div class="mb-2">
                    <label for="c-whatsapp" class="lbl mb-0">
                        WhatsApp Group URL
                    </label>
                </div>

                <input
                    id="c-whatsapp"
                    name="whatsapp_url"
                    type="url"
                    placeholder="https://chat.whatsapp.com/..."
                    class="field"
                />

                <p class="err hidden" role="alert"></p>
            </div>

            <!-- INSTAGRAM URL -->
            <div>
                <div class="mb-2">
                    <label for="c-instagram" class="lbl mb-0">
                        Instagram URL
                    </label>
                </div>

                <input
                    id="c-instagram"
                    name="instagram_url"
                    type="url"
                    placeholder="https://instagram.com/..."
                    class="field"
                />

                <p class="err hidden" role="alert"></p>
            </div>

            <!-- SCHEDULE -->
            <div>
                <label class="lbl mb-2 block">Schedule</label>

                <div class="grid grid-cols-2 gap-3">
                    <!-- DAY -->
                    <select id="schedule-day" class="field">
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
                    <select id="schedule-time" class="field">
                        <option value="">Select Time</option>
                        @foreach (['05:00', '05:30', '06:00', '06:30', '07:00', '07:30', '08:00', '08:30', '09:00', '09:30', '10:00', '10:30', '11:00', '11:30', '12:00', '12:30', '13:00', '13:30', '14:00', '14:30', '15:00', '15:30', '16:00', '16:30', '17:00', '17:30', '18:00', '18:30', '19:00', '19:30', '20:00'] as $time)
                            <option value="{{ $time }}">{{ $time }}</option>
                        @endforeach
                    </select>
                </div>

                <button
                    type="button"
                    onclick="addSchedule()"
                    class="mt-3 text-sm font-semibold text-brand"
                >
                    + Add Schedule
                </button>

                <div id="schedule-list" class="mt-3 space-y-2"></div>

                <div id="schedule-inputs"></div>
            </div>
        </div>

        <!-- FOOTER -->
        <div class="px-7 pb-7 pt-5">
            <button
                type="submit"
                class="btn-primary h-12 w-full"
            >
                Save Community
            </button>
        </div>
    </form>
    <script>
    let scheduleCount = 0;

    function addSchedule() {
        const day = document.getElementById('schedule-day').value;
        const time = document.getElementById('schedule-time').value;

        if (!day || !time) {
            alert('Please select day and time first.');
            return;
        }

        const scheduleList = document.getElementById('schedule-list');
        const scheduleInputs = document.getElementById('schedule-inputs');

        const id = scheduleCount++;

        const row = document.createElement('div');
        row.className = 'flex items-center justify-between rounded-xl border p-3';

        row.innerHTML = `
            <span class="text-sm font-medium">${day} - ${time}</span>
            <button type="button" onclick="removeSchedule(${id})" class="text-red-500">
                Remove
            </button>
        `;

        row.id = `schedule-row-${id}`;
        scheduleList.appendChild(row);

        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'schedules[]';
        input.value = JSON.stringify({ day: day, time: time });
        input.id = `schedule-input-${id}`;

        scheduleInputs.appendChild(input);

        document.getElementById('schedule-day').value = '';
        document.getElementById('schedule-time').value = '';
    }

    function removeSchedule(id) {
        document.getElementById(`schedule-row-${id}`).remove();
        document.getElementById(`schedule-input-${id}`).remove();
    }
</script>
</div>