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
                    type="number"
                    placeholder="100"
                    class="field"
                    min="0"
                    value="100"
                    disabled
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
                    rows="3"
                    placeholder="One or two sentences shown on the card."
                    class="field"
                    disabled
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

            <!-- SCHEDULE -->
            <div>
                <div class="mb-2">
                    <label for="c-sched" class="lbl mb-0">
                        Schedule (Day|Time|Note, one per line)
                    </label>
                </div>

                <textarea
                    id="c-sched"
                    name="schedule"
                    rows="3"
                    class="field"
                    required
                >Sunday|06:00|Social run</textarea>

                <p class="err hidden" role="alert"></p>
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
</div>