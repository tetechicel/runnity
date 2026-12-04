      <div
        id="editCommunityModal"
        class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-sm"
        role="dialog"
        aria-modal="true"
        aria-labelledby="editCommunityModal-title"
      >
        <div
          id="editCommunityModal-form"
          class="flex max-h-[92vh] w-full max-w-[448px] flex-col rounded-[32px] bg-white shadow-[0_25px_50px_-12px_rgba(0,0,0,0.35)]"
        >
          <div class="flex items-center justify-between px-7 pb-3 pt-7">
            <h2
              id="editCommunityModal-title"
              class="font-display text-xl font-bold tracking-[-0.02em]"
            >
              Edit community
            </h2>
            <a
                onclick="closeModal('editCommunityModal')"
                aria-label="Close"
                class="grid size-9 place-items-center rounded-full text-ink/60 transition hover:bg-paper hover:text-ink"
            >
              <svg class="size-4"><use href="#i-x" /></svg>
            </a>
          </div>
          <div class="space-y-5 overflow-y-auto px-7 pb-2 pt-3">
            <div>
              <div class="mb-2">
                <label for="c-name" class="lbl mb-0">Community name</label>
              </div>
              <input
                id="c-name"
                type="text"
                placeholder=""
                class="field"
                value="Jakarta Running Club"
              />
              <p class="err hidden" role="alert"></p>
            </div>
            <div>
              <div class="mb-2">
                <label for="c-city" class="lbl mb-0">City</label>
              </div>
              <input
                id="c-city"
                type="text"
                placeholder=""
                class="field"
                value="Jakarta"
              />
              <p class="err hidden" role="alert"></p>
            </div>
            <div>
              <div class="mb-2">
                <label for="c-cat" class="lbl mb-0">Category</label>
              </div>
              <input
                id="c-cat"
                type="text"
                placeholder=""
                class="field"
                value="Road Running"
              />
              <p class="err hidden" role="alert"></p>
            </div>
            <div>
              <div class="mb-2">
                <label for="c-meet" class="lbl mb-0">Meeting location</label>
              </div>
              <input
                id="c-meet"
                type="text"
                placeholder=""
                class="field"
                value="Gelora Bung Karno (GBK), Senayan — meet at Pintu 7"
              />
              <p class="err hidden" role="alert"></p>
            </div>
            <div>
              <div class="mb-2">
                <label for="c-members" class="lbl mb-0">Members</label>
              </div>
              <input
                id="c-members"
                type="number"
                placeholder=""
                class="field"
                min="0"
                value="1240"
              />
              <p class="err hidden" role="alert"></p>
            </div>
            <div>
              <div class="mb-2">
                <label for="c-short" class="lbl mb-0">Short description</label>
              </div>
              <textarea id="c-short" rows="3" class="field">
                Weekday tempo sessions and weekend long runs around the Senayan sports complex.</textarea>
              <p class="err hidden" role="alert"></p>
            </div>
            <div>
              <div class="mb-2">
                <label for="c-full" class="lbl mb-0">Full description</label>
              </div>
              <textarea id="c-full" rows="3" class="field">
                Jakarta Running Club brings together office workers, students and seasoned marathoners who want structured, friendly training in the heart of the capital. Sessions are paced in groups from 5:00 to 7:30 min/km, so nobody runs alone. Beyond training, members share race tips, carpool to events across Java and celebrate personal bests together over post-run coffee.</textarea>
              <p class="err hidden" role="alert"></p>
            </div>
            <div>
              <div class="mb-2">
                <label for="c-sched" class="lbl mb-0"
                  >Schedule (Day|Time|Note, one per line)</label
                >
              </div>
              <textarea id="c-sched" rows="3" class="field">
                Tuesday|05:30|Tempo &amp; interval session
                Thursday|19:00|Easy social run
                Sunday|05:30|Long run (10–21 km)</textarea>
              <p class="err hidden" role="alert"></p>
            </div>
          </div>
          <div class="px-7 pb-7 pt-5">
            <a href="adminDashboard.html" class="btn-primary h-12 w-full">
              Save Community
            </a>
          </div>
        </div>
      </div>