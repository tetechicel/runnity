        <!-- Modal -->
        <div id="editEventModal" class="hidden absolute inset-0 flex items-start justify-center p-3 sm:items-center">          
            <div role="dialog" aria-modal="true" aria-labelledby="modalTitle" class="flex max-h-[860px] w-full max-w-md flex-col rounded-3xl bg-white p-7 shadow-2xl">
            <h2 id="modalTitle" class="font-display text-xl font-bold">Edit event</h2>

            <form id="eventForm" class="mt-5 min-h-0 flex-1 space-y-3.5 overflow-y-auto text-sm [scrollbar-width:none]">
              <label class="block">
                <span class="font-medium">Event name</span>
                <input name="name" type="text" value="Jakarta City Run" class="field">
              </label>
              <label class="block">
                <span class="font-medium">City</span>
                <input name="city" type="text" value="Jakarta" class="field">
              </label>
              <div class="grid grid-cols-2 gap-3">
                <label class="block min-w-0">
                  <span class="font-medium">Date</span>
                  <input name="date" type="date" class="field">
                </label>
                <label class="block min-w-0">
                  <span class="font-medium">Time</span>
                  <input name="time" type="time" class="field">
                </label>
              </div>
              <label class="block">
                <span class="font-medium">Venue</span>
                <input name="venue" type="text" value="Monumen Nasional (Monas)" class="field">
              </label>
              <label class="block">
                <span class="font-medium">Location</span>
                <input name="location" type="text" value="Monas, Gambir, Jakarta Pusat" class="field">
              </label>
              <label class="block">
                <span class="font-medium">Registration fee (IDR)</span>
                <input name="fee" type="number" min="0" value="150000" class="field">
              </label>
              <label class="block">
                <span class="font-medium">Categories (comma separated)</span>
                <input name="categories" type="text" value="5K Fun Run, 10K Open, Half Marathon (21K)" class="field">
              </label>
              <label class="block">
                <span class="font-medium">Description</span>
                <textarea name="description" rows="4" class="field resize-none leading-6">Jakarta City Run takes over the capital's most iconic boulevards for one morning. The route starts at the National Monument (Monas), heads down Jalan M.H. Thamrin to Bundaran HI and </textarea>
              </label>

              <div class="flex justify-end gap-3 pt-2">
                <button type="button" onclick="closeModal('editEventModal')" id="cancelBtn" class="rounded-full border border-line px-6 py-3 font-semibold text-muted hover:bg-neutral-50">Cancel</button>
                <button type="submit" class="rounded-full bg-brand px-6 py-3 font-semibold text-white shadow-lg shadow-brand/30 hover:bg-brand-dark">
                    Save changes
                </button>
              </div>
            </form>
          </div>
        </div>