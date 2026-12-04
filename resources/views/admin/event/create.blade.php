<div
    id="addEventModal"
    class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-sm"
    role="dialog"
    aria-modal="true"
    aria-labelledby="addEventModal-title">
    <div
        id="addEventModal-form"
        class="flex max-h-[92vh] w-full max-w-[448px] flex-col rounded-[32px] bg-white shadow-[0_25px_50px_-12px_rgba(0,0,0,0.35)]">
        <div class="flex items-center justify-between px-7 pb-3 pt-7">
            <h2
              id="addEventModal-title"
              class="font-display text-xl font-bold tracking-[-0.02em]">
              Add event
            </h2>
            <a
              onclick="closeModal('addEventModal')"
              aria-label="Close"
              class="grid size-9 place-items-center rounded-full text-ink/60 transition hover:bg-paper hover:text-ink">
              <svg class="size-4"><use href="#i-x" /></svg>
            </a>
          </div>
          <div class="space-y-5 overflow-y-auto px-7 pb-2 pt-3">
            <div>
              <div class="mb-2">
                <label for="e-name" class="lbl mb-0">Event name</label>
              </div>
              <input
                id="e-name"
                type="text"
                placeholder="Bandung Night Run"
                class="field"
              />
              <p class="err hidden" role="alert"></p>
            </div>
            <div>
              <div class="mb-2">
                <label for="e-city" class="lbl mb-0">City</label>
              </div>
              <input
                id="e-city"
                type="text"
                placeholder="Bandung"
                class="field"
              />
              <p class="err hidden" role="alert"></p>
            </div>
            <div class="grid grid-cols-2 gap-3">
              <div>
                <div class="mb-2">
                  <label for="e-date" class="lbl mb-0">Date</label>
                </div>
                <input id="e-date" type="date" placeholder="" class="field" />
                <p class="err hidden" role="alert"></p>
              </div>
              <div>
                <div class="mb-2">
                  <label for="e-time" class="lbl mb-0">Time</label>
                </div>
                <input id="e-time" type="time" placeholder="" class="field" />
                <p class="err hidden" role="alert"></p>
              </div>
            </div>
            <div>
              <div class="mb-2">
                <label for="e-venue" class="lbl mb-0">Venue</label>
              </div>
              <input
                id="e-venue"
                type="text"
                placeholder="Gedung Sate"
                class="field"
              />
              <p class="err hidden" role="alert"></p>
            </div>
            <div>
              <div class="mb-2">
                <label for="e-loc" class="lbl mb-0">Location</label>
              </div>
              <input
                id="e-loc"
                type="text"
                placeholder="Jl. Diponegoro No.22, Bandung"
                class="field"
              />
              <p class="err hidden" role="alert"></p>
            </div>
            <div>
              <div class="mb-2">
                <label for="e-fee" class="lbl mb-0"
                  >Registration fee (IDR)</label
                >
              </div>
              <input
                id="e-fee"
                type="number"
                placeholder=""
                class="field"
                min="0"
                step="1000"
                value="150000"
              />
              <p class="err hidden" role="alert"></p>
            </div>
            <div>
              <div class="mb-2">
                <label for="e-cats" class="lbl mb-0"
                  >Categories (comma separated)</label
                >
              </div>
              <input
                id="e-cats"
                type="text"
                placeholder=""
                class="field"
                value="5K Fun Run, 10K Open"
              />
              <p class="err hidden" role="alert"></p>
            </div>
            <div>
              <div class="mb-2">
                <label for="e-desc" class="lbl mb-0">Description</label>
              </div>
              <textarea
                id="e-desc"
                rows="4"
                placeholder="What makes this event special?"
                class="field"
              ></textarea>
              <p class="err hidden" role="alert"></p>
            </div>
          </div>
          <div class="px-7 pb-7 pt-5">
            <a href="adminEvents.html" class="btn-primary h-12 w-full">
              Save Event
            </a>
          </div>
        </div>
      </div>